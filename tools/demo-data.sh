#!/usr/bin/env bash
# LƯU Ý: chưa chạy được với data.js theo bố cục 1.0, sẽ viết lại ở bước dữ liệu.
# Sinh lại src/Demo/DemoData.php từ prototype/assets/js/data.js (cần node và php).
#   bash tools/demo-data.sh
set -euo pipefail
cd "$(git rev-parse --show-toplevel)"
TMP="$(mktemp -d)"; trap 'rm -rf "$TMP"' EXIT

node -e '
global.window = {};
require(process.cwd() + "/prototype/assets/js/data.js");
const S = window.SITE;
// Mô tả phòng: giống roomNote() trong prototype/assets/js/app.js
const note = (name, style) => {
  if (/khách|chính/i.test(name)) return "Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách " + style + ".";
  if (/Bếp/.test(name)) return "Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.";
  if (/master/.test(name)) return "Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.";
  if (/ngủ/.test(name)) return "Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.";
  return "Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.";
};
const styleName = (s) => S.styles.find((x) => x.slug === s).name;
const out = {
  brand: S.brand,
  styles: S.styles.map((s) => ({ slug: s.slug, name: s.name, desc: s.desc, img: s.img })),
  projects: S.projects.map((p) => ({ slug: p.slug, name: p.name, sub: p.sub, area: p.area, address: p.address, handover: p.handover, img: p.img, featured: !!p.featured, intro: p.intro })),
  designs: S.designs.map((d) => ({
    slug: d.slug, title: d.title, project: d.project, toa: d.toa, ma_can: d.maCan, area: d.area, bedrooms: d.bedrooms,
    style: d.style, budget: d.budget, kind: d.kind, summary: d.summary,
    rooms: d.rooms.map((r) => ({ name: r.name, desc: note(r.name, styleName(d.style)), images: r.images })),
  })),
  testimonials: S.testimonials,
  packages: S.packages,
};
require("fs").writeFileSync(process.argv[1], JSON.stringify(out));
' "$TMP/data.json"

php -r '
$d = json_decode( file_get_contents( $argv[1] ), true );
function ex( $v, $i = 2 ) {
	if ( ! is_array( $v ) ) { return var_export( $v, true ); }
	$list = array_is_list( $v ); $pad = str_repeat( "\t", $i ); $s = "[\n";
	foreach ( $v as $k => $x ) { $s .= $pad . ( $list ? "" : var_export( $k, true ) . " => " ) . ex( $x, $i + 1 ) . ",\n"; }
	return $s . str_repeat( "\t", $i - 1 ) . "]";
}
$code = "<?php\ndeclare(strict_types=1);\n\nnamespace Nha88\\Demo;\n\n/**\n * Dữ liệu mẫu, chuyển nguyên từ prototype/assets/js/data.js (tên dự án/tòa tham khảo, chỉ để minh họa).\n * Ảnh là mã ảnh Unsplash; Importer tải về Thư viện Media.\n * Sinh lại bằng tools/demo-data.sh nếu sửa data.js.\n */\nfinal class DemoData {\n\n\t/** @return array<string, mixed> */\n\tpublic static function get(): array {\n\t\treturn " . ex( $d, 3 ) . ";\n\t}\n}\n";
file_put_contents( "src/Demo/DemoData.php", $code );
' "$TMP/data.json"

php -l src/Demo/DemoData.php
