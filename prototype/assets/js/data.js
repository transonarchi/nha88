/*
 * DỮ LIỆU MẪU cho bản dựng tĩnh. Tên tòa, giá, mô tả chỉ để minh họa bố cục; ảnh trong assets/img/mau là ảnh dựng máy.
 * Tương ứng WordPress:
 *   SITE.projects -> post type du_an     (mỗi "dự án" trên web là MỘT TÒA)
 *   SITE.units    -> post type thiet_ke  (mỗi bài là một loại căn hộ của một dự án)
 *   unit.options -> danh sách lặp "phương án": phong cách (term phong_cach) + mọi dữ liệu của phong cách đó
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

  /*
   * PHƯƠNG ÁN = một loại căn + một phong cách. Mỗi phương án có dữ liệu riêng.
   * Chỉ mặt bằng hiện trạng nhập một lần ở loại căn, vì căn hộ thô giống nhau ở mọi phong cách.
   */
  const NAMES = { hd: 'Hiện đại', tcd: 'Tân cổ điển', jp: 'Japandi' };
  const IMAGES = { hd: HD, tcd: TCD, jp: JP };
  const PRICE = { hd: 1, tcd: 1.35, jp: 1.1 }; // chênh lệch giá minh họa giữa các phong cách
  const THO = {
    hd: ['Cải tạo tường ngăn, trát và sơn bả toàn bộ', 'Trần thạch cao phẳng, đèn âm trần', 'Sàn gỗ công nghiệp các phòng', 'Điện nước, ổ cắm theo bản vẽ thiết kế'],
    tcd: ['Cải tạo tường ngăn, sơn bả, ốp phào chỉ tường', 'Trần thạch cao giật cấp, phào trần', 'Sàn gỗ xương cá phòng khách', 'Điện nước, đèn chùm, ổ cắm theo bản vẽ'],
    jp: ['Cải tạo tường ngăn, sơn hiệu ứng', 'Trần thạch cao phẳng, nẹp gỗ', 'Sàn gỗ sáng màu các phòng', 'Điện nước, ổ cắm theo bản vẽ thiết kế'],
  };
  const GO = {
    hd: ['Tủ bếp trên và dưới, đảo bếp', 'Kệ tivi, vách trang trí phòng khách', 'Giường, tab đầu giường, tủ áo kịch trần', 'Tủ giày và tủ lavabo'],
    tcd: ['Tủ bếp cánh soi huỳnh, đảo bếp', 'Kệ tivi, vách ốp phào', 'Giường bọc nệm, tủ áo cánh soi', 'Tủ giày và tủ lavabo'],
    jp: ['Tủ bếp vân gỗ sồi, đảo bếp', 'Kệ tivi thấp, vách nan gỗ', 'Giường thấp, tủ áo cánh lùa', 'Tủ giày và tủ lavabo'],
  };
  const PANO = [{ name: 'Phòng khách', img: img('360-khach') }, { name: 'Phòng ngủ', img: img('360-ngu') }, { name: 'Bếp', img: img('360-bep') }];
  const round = (n) => Math.round(n / 1e6) * 1e6;

  /* has: phần đã nhập của phương án, vd. 'mb 3d 360 video tho go'. Phần thiếu thì nút không hiện. */
  function option(key, plan, has, tho, go) {
    const on = (k) => has.split(' ').includes(k);
    const im = IMAGES[key];
    return {
      name: NAMES[key],
      images: im,
      plan: on('mb') ? `assets/img/mat-bang-${plan}${key === 'hd' ? '' : '-' + key}.svg` : null,
      render3d: on('3d') ? [im[7], im[4], im[2], im[9], im[8], im[0]] : null,
      pano: on('360') ? PANO : null,
      videos: on('video') ? [{ name: `Tham quan căn ${NAMES[key]}`, cover: im[1] }, { name: 'Phòng ngủ sau hoàn thiện', cover: im[3] }] : null,
      tho: on('tho') ? { price: round(tho * PRICE[key]), items: THO[key] } : null,
      go: on('go') ? { price: round(go * PRICE[key]), items: GO[key] } : null,
    };
  }
  const SIZE = { '1pn': [1300, 950], '2pn': [1280, 840] };
  const unit = (name, plan, tho, go, options) => ({
    name,
    current: `assets/img/hien-trang-${plan}.svg`,
    planSize: SIZE[plan],
    options: Object.entries(options).map(([key, has]) => option(key, plan, has, tho, go)),
  });

  const units = [
    unit('Căn 2PN 63 m²', '2pn', 85e6, 195e6, { hd: 'mb 3d 360 video tho go', tcd: 'mb 3d tho go', jp: 'mb 3d video tho go' }),
    unit('Căn 1PN 47 m²', '1pn', 58e6, 132e6, { hd: 'mb 3d 360 tho go', jp: 'mb tho go' }),
    unit('Căn 3PN 82 m²', '2pn', 120e6, 285e6, { tcd: 'mb 3d video tho go', hd: 'mb 3d tho go' }),
    unit('Căn studio 31 m²', '1pn', 40e6, 88e6, { jp: 'mb go' }),
    unit('Căn 2PN 59 m²', '2pn', 79e6, 182e6, { hd: 'mb 3d tho go', jp: 'mb 3d tho go' }),
    unit('Căn 2PN góc 68 m²', '2pn', 92e6, 21e7, { hd: 'mb 360 video tho go', tcd: 'mb tho go' }),
    unit('Căn 3PN góc 90 m²', '2pn', 135e6, 32e7, { tcd: 'mb 3d tho go' }),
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
