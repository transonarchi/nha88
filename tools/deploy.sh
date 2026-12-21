#!/usr/bin/env bash
# Deploy theme nha88 lên nha88.com. Chạy trên máy anh Sơn bằng Git Bash, trong thư mục repo.
# Dùng khóa SSH riêng qua mục Host "nha88" trong ~/.ssh/config (cổng 2210, user qsvxsqnn, khóa nha88_deploy).
#
#   bash tools/deploy.sh --so-sanh   so sánh code trên server với bản main, không ghi gì
#   bash tools/deploy.sh             sao lưu theme trên server rồi chép bản main lên
#
# Chỉ chép file Git quản lý (git archive). Đường dẫn có export-ignore trong .gitattributes
# (prototype, docs, tools, .claude, CLAUDE.md...) không lên server. Không xoá file thừa trên server.
set -euo pipefail
export LC_ALL=C

HOST="${DEPLOY_HOST:-nha88}"
NAME="nha88.com"
THEME_DIR="/home/qsvxsqnn/nha88.com/wp-content/themes/nha88"
BACKUP_DIR='~/theme-backups'
KEEP=5   # giữ 5 bản sao lưu gần nhất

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

# Bản sạch của main, giữ xuống dòng LF (không để Windows đổi sang CRLF)
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP" "$TMP".*' EXIT
git -c core.autocrlf=false -c core.eol=lf archive --format=tar HEAD | tar -x -C "$TMP"

if [ "$MODE" = "--so-sanh" ]; then
	if ! ssh "$HOST" "test -d '$THEME_DIR'"; then
		echo "Chưa có thư mục theme trên server ($THEME_DIR): lần deploy đầu sẽ tạo mới."; exit 0
	fi
	TAB=$'\t'
	HASHER='find . -type f ! -name .deployed-rev ! -path "./.git/*" -print0 | while IFS= read -r -d "" f; do printf "%s\t%s\n" "$(tr -d "\r" < "$f" | md5sum | cut -d" " -f1)" "${f#./}"; done'
	(cd "$TMP" && bash -c "$HASHER") | sort -t"$TAB" -k2,2 > "$TMP.local"
	ssh "$HOST" "cd '$THEME_DIR' && bash -c '$HASHER'" | sort -t"$TAB" -k2,2 > "$TMP.remote"
	join -t "$TAB" -1 2 -2 2 -a1 -a2 -e MISSING -o 0,1.1,2.1 "$TMP.local" "$TMP.remote" | awk -F"$TAB" '
		$2=="MISSING" {print "  chỉ có trên server: " $1; next}
		$3=="MISSING" {print "  mới, chưa có trên server: " $1; next}
		$2!=$3        {print "  khác nội dung: " $1}' > "$TMP.diff"
	echo "== $NAME ($THEME_DIR)"
	sed -n '1,200p' "$TMP.diff"
	echo "  Tổng: $(wc -l < "$TMP.diff") file khác (không tính khác xuống dòng)"
	exit 0
fi

echo "== $NAME: sao lưu"
ssh "$HOST" "set -e; mkdir -p $BACKUP_DIR; \
	if [ -d '$THEME_DIR' ]; then \
		tar -czf $BACKUP_DIR/$NAME-$STAMP.tgz -C \"\$(dirname '$THEME_DIR')\" \"\$(basename '$THEME_DIR')\"; \
		ls -1t $BACKUP_DIR/$NAME-*.tgz | tail -n +$((KEEP+1)) | xargs -r rm -f; \
		echo '   sao lưu: $BACKUP_DIR/$NAME-$STAMP.tgz'; \
	else \
		mkdir -p '$THEME_DIR'; echo '   lần đầu: đã tạo thư mục theme, không có gì để sao lưu'; \
	fi"
echo "== $NAME: chép bản $REV"
(cd "$TMP" && tar -cf - .) | ssh "$HOST" "tar -xf - -C '$THEME_DIR' && echo '$REV $STAMP' > '$THEME_DIR/.deployed-rev'"
echo "Đã deploy bản $REV lên $NAME ($THEME_DIR)."
