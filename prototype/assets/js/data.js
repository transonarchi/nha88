/*
 * DỮ LIỆU MẪU cho bản dựng tĩnh. Tên tòa, giá, mô tả chỉ để minh họa bố cục; ảnh trong assets/img/mau là ảnh dựng máy.
 * Tương ứng WordPress:
 *   SITE.projects -> post type du_an     (mỗi "dự án" trên web là MỘT TÒA)
 *   SITE.units    -> post type thiet_ke  (mỗi bài là một loại căn hộ của một dự án)
 *   unit.styles   -> danh sách lặp: phong cách (term phong_cach) + nhiều ảnh
 * Trường nào trống thì nút tương ứng không hiện.
 */
(function () {
  const img = (name) => `assets/img/mau/${name}.jpg`;
  const set = (key) => ['khach-1', 'khach-2', 'ngu-1', 'ngu-2', 'bep-1', 'bep-2', 'khach-3', 'khach-4', 'ngu-3', 'bep-3'].map((n) => img(`${key}-${n}`));
  const HD = set('hd'), TCD = set('tcd'), JP = set('jp');

  const projects = [
    'S1.03 Vinhomes Smart City', 'S1.01 Vinhomes Smart City', 'S1.05 Vinhomes Smart City', 'West A Masteri West Heights',
    'West B Masteri West Heights', 'West C Masteri West Heights', 'West D Masteri West Heights', 'R1.01 The Zenpark',
    'R1.03 The Zenpark', 'R1.05 The Zenpark', 'S2.01 Vinhomes Ocean Park', 'S2.02 Vinhomes Ocean Park',
    'S2.03 Vinhomes Ocean Park', 'S2.05 Vinhomes Ocean Park', 'S1.02 Vinhomes Smart City', 'S1.06 Vinhomes Smart City',
  ].map((name, i) => ({
    name,
    slug: name.toLowerCase().replace(/[^a-z0-9]+/g, '-'),
    img: img('toa-' + ((i % 10) + 1)),
  }));

  const hienDai = { name: 'Hiện đại', images: HD };
  const tanCoDien = { name: 'Tân cổ điển', images: TCD };
  const japandi = { name: 'Japandi', images: JP };
  const plan = (n) => ({ before: `assets/img/hien-trang-${n}.svg`, after: `assets/img/mat-bang-${n}.svg`, size: n === '1pn' ? [1300, 950] : [1280, 840] });
  const render3d = [HD[0], TCD[0], JP[1], HD[3], TCD[2], JP[4], HD[5], TCD[5], JP[2], TCD[6], HD[7], JP[8]];
  const pano = [
    { name: 'Phòng khách', img: img('360-khach') },
    { name: 'Phòng ngủ', img: img('360-ngu') },
    { name: 'Bếp', img: img('360-bep') },
  ];
  const videos = [
    { name: 'Tham quan căn hộ', cover: HD[1] },
    { name: 'Phòng ngủ sau hoàn thiện', cover: HD[3] },
    { name: 'Bếp và đảo bếp', cover: HD[5] },
  ];
  const tho = (price) => ({ price, items: ['Cải tạo tường ngăn, trát và sơn bả toàn bộ', 'Trần thạch cao giật cấp, đèn hắt', 'Sàn gỗ công nghiệp các phòng', 'Điện nước, ổ cắm theo bản vẽ thiết kế'] });
  const go = (price) => ({ price, items: ['Tủ bếp trên và dưới, đảo bếp', 'Kệ tivi, vách trang trí phòng khách', 'Giường, tab đầu giường, tủ áo kịch trần', 'Tủ giày và tủ lavabo'] });

  const units = [
    { name: 'Căn 2PN 63 m²', styles: [hienDai, tanCoDien, japandi], plan: plan('2pn'), render3d, pano, videos, tho: tho(85000000), go: go(195000000) },
    { name: 'Căn 1PN 47 m²', styles: [hienDai, japandi], plan: plan('1pn'), render3d: render3d.slice(0, 6), pano: pano.slice(0, 2), tho: tho(58000000), go: go(132000000) },
    { name: 'Căn 3PN 82 m²', styles: [tanCoDien, hienDai], plan: plan('2pn'), render3d, videos: videos.slice(0, 2), tho: tho(120000000), go: go(285000000) },
    { name: 'Căn studio 31 m²', styles: [japandi], plan: plan('1pn'), go: go(88000000) },
    { name: 'Căn 2PN 59 m²', styles: [hienDai, japandi], plan: plan('2pn'), render3d, tho: tho(79000000), go: go(182000000) },
    { name: 'Căn 2PN góc 68 m²', styles: [hienDai, tanCoDien], plan: plan('2pn'), pano, videos, tho: tho(92000000), go: go(210000000) },
    { name: 'Căn 3PN góc 90 m²', styles: [tanCoDien], plan: plan('2pn'), render3d, tho: tho(135000000), go: go(320000000) },
  ];

  window.SITE = {
    brand: {
      name: 'NỘI THẤT HOME VIỆT',
      info: ['Thiết kế và thi công nội thất chung cư', 'Số 88, đường Mẫu, Nam Từ Liêm, Hà Nội', 'Mã số thuế: 0100000000'],
      hotline: '0900 000 088', zalo: '0900000088', email: 'lienhe@example.com',
    },
    projects, units, projectsPerPage: 12, unitsPerPage: 5,
  };
})();
