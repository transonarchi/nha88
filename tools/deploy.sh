#!/usr/bin/env bash
# Deploy theme lên 2 web, chạy trên máy anh Sơn bằng Git Bash, trong thư mục repo.
# Dùng khóa SSH sẵn có qua mục Host trong ~/.ssh/config (mặc định: homeviet, khóa homeviet_deploy). Không cần deploy key riêng.
#
#   bash tools/deploy.sh --so-sanh   so sánh code trên server với bản main, không ghi gì
#   bash tools/deploy.sh             sao lưu theme trên server rồi chép bản main lên cả 2 web
#
# Chỉ chép file Git quản lý (git archive). File có export-ignore trong .gitattributes
# (.claude, docs, tools, CLAUDE.md, .github) không lên server. Không xoá file thừa trên server.
set -euo pipefail
export LC_ALL=C   # sort và join cùng một thứ tự

HOST="${DEPLOY_HOST:-homeviet}"
SITES=(
	"homeviet.net|/home/qsvxsqnn/public_html/wp-content/themes/homeviet-v2"
	"transonarchi.com|/home/qsvxsqnn/transonarchi.com/wp-content/themes/homeviet-v2"
)
BACKUP_DIR='~/theme-backups'
KEEP=5   # giữ 5 bản sao lưu gần nhất mỗi web

MODE="${1:-deploy}"
cd "$(git rev-parse --show-toplevel)"

# Chỉ deploy đúng bản main đã có trên GitHub, không deploy code chưa commit
if [ -n "$(git status --porcelain)" ]; then
	echo "Còn thay đổi chưa commit. Dừng."; exit 1
fi
git fetch -q origin main
if [ "$(git rev-parse HEAD)" != "$(git rev-parse origin/main)" ]; then
	echo "Thư mục đang không ở đúng bản origin/main. Chạy: git checkout main && git pull"; exit 1
fi
REV="$(git rev-parse --short HEAD)"
STAMP="$(date +%Y%m%d-%H%M%S)"

# Bản sạch của main (đúng nội dung trong Git, không bị đổi xuống dòng CRLF)
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
git archive --format=tar HEAD | tar -x -C "$TMP"

if [ "$MODE" = "--so-sanh" ]; then
	# md5 của nội dung đã bỏ ký tự CR: file trên server có thể xuống dòng CRLF, Git lưu LF,
	# nên chỉ khác xuống dòng thì không tính là khác. In "md5<TAB>đường/dẫn" (không có "*" hay "./"), chịu được tên file có dấu cách.
	TAB=$'\t'
	HASHER='find . -type f ! -name .deployed-rev ! -name .git ! -path "./.git/*" -print0 | while IFS= read -r -d "" f; do printf "%s\t%s\n" "$(tr -d "\r" < "$f" | md5sum | cut -d" " -f1)" "${f#./}"; done'
	(cd "$TMP" && bash -c "$HASHER") | sort -t"$TAB" -k2,2 > "$TMP.local"
	for s in "${SITES[@]}"; do
		name="${s%%|*}"; path="${s#*|}"
		echo "== $name ($path)"
		ssh "$HOST" "cd '$path' && bash -c '$HASHER'" | sort -t"$TAB" -k2,2 > "$TMP.remote"
		join -t "$TAB" -1 2 -2 2 -a1 -a2 -e MISSING -o 0,1.1,2.1 "$TMP.local" "$TMP.remote" | awk -F"$TAB" '
			$2=="MISSING" {print "  chỉ có trên server: " $1; next}
			$3=="MISSING" {print "  mới, chưa có trên server: " $1; next}
			$2!=$3        {print "  khác nội dung: " $1}' > "$TMP.diff"
		# Không dùng "| head" trực tiếp: với pipefail, head đóng ống sớm làm script dừng (exit 141)
		sed -n '1,200p' "$TMP.diff"
		echo "  Tổng: $(wc -l < "$TMP.diff") file khác (không tính khác xuống dòng)"
		ssh "$HOST" "test -e '$path/.git'" && echo "  Lưu ý: thư mục theme trên server có .git (đang được quản lý bằng git riêng)" || true
	done
	rm -f "$TMP.local" "$TMP.remote" "$TMP.diff"
	exit 0
fi

for s in "${SITES[@]}"; do
	name="${s%%|*}"; path="${s#*|}"
	echo "== $name: sao lưu"
	ssh "$HOST" "set -e; test -d '$path'; mkdir -p $BACKUP_DIR; \
		tar -czf $BACKUP_DIR/$name-$STAMP.tgz -C \"\$(dirname '$path')\" \"\$(basename '$path')\"; \
		ls -1t $BACKUP_DIR/$name-*.tgz | tail -n +$((KEEP+1)) | xargs -r rm -f"
	echo "== $name: chép bản $REV"
	(cd "$TMP" && tar -cf - .) | ssh "$HOST" "tar -xf - -C '$path' && echo '$REV $STAMP' > '$path/.deployed-rev'"
	echo "   xong. Sao lưu: $BACKUP_DIR/$name-$STAMP.tgz"
done
echo "Đã deploy bản $REV lên ${#SITES[@]} web."
