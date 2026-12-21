/*
 * DỮ LIỆU MẪU cho bản dựng tĩnh.
 * Tên dự án, tên tòa và khoảng diện tích tham khảo từ tin tức/tin rao trên mạng, CHỈ để minh họa bố cục.
 * Ảnh: Unsplash (hotlink). Khi lên WordPress sẽ thay bằng dữ liệu thật trong trang quản trị.
 *
 * Cấu trúc tương ứng WordPress:
 *   SITE.projects  -> post type "Dự án"      (du_an)
 *   SITE.designs   -> post type "Thiết kế"   (thiet_ke), trường toa là ô chữ
 *   SITE.styles    -> taxonomy "Phong cách"  (phong_cach)
 *   loại căn       -> taxonomy "Loại căn"    (loai_can), suy ra từ số phòng ngủ
 */
(function () {
  const U = (id, w) => `https://images.unsplash.com/photo-${id}?auto=format&fit=crop&w=${w || 1200}&q=70`;

  const POOL = {
    living: [
      '1586023492125-27b2c045efd7', '1600210492486-724fe5c67fb0', '1618221195710-dd6b41faaea6',
      '1616486338812-3dadae4b4ace', '1600607687939-ce8a6c25118c', '1631679706909-1844bbd07221',
      '1522708323590-d24dbb6b0267', '1502672260266-1c1ef2d93688', '1493809842364-78817add7ffb',
      '1554995207-c18c203602cb', '1617806118233-18e1de247200', '1600121848594-d8644e57abab',
      '1583847268964-b28dc8f51f92', '1560448204-e02f11c3d0e2', '1567016432779-094069958ea5',
      '1555041469-a586c61ea9bc', '1513694203232-719a280e022f', '1615529182904-14819c35db37',
    ],
    kitchen: [
      '1484154218962-a197022b5858', '1556911220-bff31c812dba',
      '1600489000022-c2086d79f9d4', '1565538810643-b5bdb714032a', '1556912173-3bb406ef7e77',
      '1617104551722-3b2d51366400', '1615873968403-89e068629265',
    ],
    bedroom: [
      '1505691938895-1758d7feb511', '1615874959474-d609969a20ed', '1616594039964-ae9021a400a0',
      '1540518614846-7eded433c457', '1522771739844-6a9f6d5f14af', '1595526114035-0d45ed16cfbf',
      '1617325247661-675ab4b64ae2',
    ],
    bath: ['1552321554-5fefe8c9ef14', '1584622650111-993a426fbf0a', '1620626011761-996317b8d101'],
    building: [
      '1545324418-cc1a3fa10c00', '1460317442991-0ec209397118', '1574362848149-11496d93a7c7',
      '1486406146926-c627a92ad1ab', '1567496898669-ee935f5f647a', '1502005229762-cf1b2da7c5d6',
    ],
  };
  const pick = (pool, i) => POOL[pool][i % POOL[pool].length];

  const styles = [
    { slug: 'hien-dai', name: 'Hiện đại', img: pick('living', 0), desc: 'Đường nét gọn, màu trung tính, nhấn kim loại và kính.' },
    { slug: 'toi-gian', name: 'Tối giản', img: pick('living', 6), desc: 'Ít đồ, nhiều khoảng trống, tủ âm tường giấu đồ.' },
    { slug: 'japandi', name: 'Japandi', img: pick('living', 2), desc: 'Gỗ sáng, vải thô, giao thoa Nhật Bản và Bắc Âu.' },
    { slug: 'bac-au', name: 'Bắc Âu', img: pick('living', 7), desc: 'Sáng sủa, gỗ tự nhiên, cây xanh, ấm cúng.' },
    { slug: 'indochine', name: 'Indochine', img: pick('living', 12), desc: 'Gạch bông, mây tre, gỗ tối màu, họa tiết Á Đông.' },
    { slug: 'tan-co-dien', name: 'Tân cổ điển', img: pick('living', 13), desc: 'Phào chỉ, đá marble, đèn chùm, sang trọng.' },
    { slug: 'wabi-sabi', name: 'Wabi-sabi', img: pick('living', 10), desc: 'Vật liệu mộc, tường vữa, vẻ đẹp không hoàn hảo.' },
  ];

  const projects = [
    {
      slug: 'vinhomes-smart-city',
      name: 'Vinhomes Smart City',
      sub: 'Phân khu The Sapphire 1',
      area: 'Nam Từ Liêm, Hà Nội',
      address: 'Đại lộ Thăng Long, Tây Mỗ, Nam Từ Liêm, Hà Nội',
      handover: '2020',
      img: pick('building', 0),
      featured: true,
      intro: 'Khu đô thị thông minh phía Tây Hà Nội. Phân khu The Sapphire 1 gồm các tòa S1.01 – S1.06, căn hộ phổ biến từ studio đến 3 phòng ngủ, diện tích khoảng 28 – 90 m².',
    },
    {
      slug: 'masteri-west-heights',
      name: 'Masteri West Heights',
      sub: '4 tòa West A, B, C, D',
      area: 'Nam Từ Liêm, Hà Nội',
      address: 'Tây Mỗ, Nam Từ Liêm, Hà Nội',
      handover: '2023',
      img: pick('building', 1),
      featured: true,
      intro: 'Bốn tòa tháp 38 – 39 tầng. Tòa A, B hình chữ U (30 căn/sàn), tòa C, D hình chữ Z (20 căn/sàn). Căn 2 phòng ngủ khoảng 54 – 64 m², có loại 2PN+ thêm phòng làm việc.',
    },
    {
      slug: 'the-zenpark-ocean-park',
      name: 'The Zenpark',
      sub: 'Vinhomes Ocean Park',
      area: 'Gia Lâm, Hà Nội',
      address: 'Đa Tốn, Gia Lâm, Hà Nội',
      handover: '2021',
      img: pick('building', 2),
      featured: true,
      intro: 'Phân khu cảm hứng Nhật Bản cạnh hồ trung tâm, gồm các tòa R1.01, R1.02, R1.03, R1.05 cao 30 – 31 tầng. Căn 1PN khoảng 43 – 46 m², 2PN 60 – 67 m², 3PN 75 – 98 m².',
    },
    {
      slug: 'the-sapphire-2-ocean-park',
      name: 'The Sapphire 2',
      sub: 'Vinhomes Ocean Park',
      area: 'Gia Lâm, Hà Nội',
      address: 'Đa Tốn, Gia Lâm, Hà Nội',
      handover: '2020',
      img: pick('building', 3),
      featured: true,
      intro: 'Các tòa S2.xx trong đại đô thị Vinhomes Ocean Park, gần hồ nước mặn và trường học. Căn hộ chủ yếu 1PN – 3PN phù hợp gia đình trẻ.',
    },
  ];

  // [slug, tiêu đề, dự án, tòa, mã căn, m², phòng ngủ, phong cách, ngân sách, loại]
  const raw = [
    ['can-2pn-japandi-am-ap', 'Căn 2PN Japandi ấm áp', 'vinhomes-smart-city', 'S1.03', 'Căn 08', 63, 2, 'japandi', '260 – 320 triệu', 'mau'],
    ['can-1pn-toi-gian-nguoi-tre', 'Căn 1PN+1 tối giản cho người trẻ', 'vinhomes-smart-city', 'S1.03', 'Căn 12', 47, 1, 'toi-gian', '180 – 220 triệu', 'mau'],
    ['can-3pn-hien-dai-gia-dinh', 'Căn 3PN hiện đại cho gia đình 5 người', 'vinhomes-smart-city', 'S1.01', 'Căn 02', 82, 3, 'hien-dai', '380 – 460 triệu', 'thuc-te'],
    ['can-2pn-bac-au-sang-sua', 'Căn 2PN Bắc Âu sáng sủa', 'vinhomes-smart-city', 'S1.01', 'Căn 15', 59, 2, 'bac-au', '240 – 290 triệu', 'mau'],
    ['can-studio-thong-minh', 'Căn studio thông minh 31 m²', 'vinhomes-smart-city', 'S1.05', 'Căn 21', 31, 0, 'toi-gian', '120 – 150 triệu', 'mau'],
    ['can-2pn-indochine-s105', 'Căn 2PN Indochine', 'vinhomes-smart-city', 'S1.05', 'Căn 06', 64, 2, 'indochine', '300 – 360 triệu', 'thuc-te'],
    ['can-2pn-cong-phong-lam-viec', 'Căn 2PN+ có phòng làm việc', 'masteri-west-heights', 'West B', 'Căn 18', 62, 2, 'hien-dai', '280 – 340 triệu', 'mau'],
    ['can-2pn-wabi-sabi', 'Căn 2PN Wabi-sabi tĩnh lặng', 'masteri-west-heights', 'West A', 'Căn 09', 54, 2, 'wabi-sabi', '250 – 300 triệu', 'mau'],
    ['can-3pn-tan-co-dien', 'Căn 3PN tân cổ điển', 'masteri-west-heights', 'West C', 'Căn 03', 96, 3, 'tan-co-dien', '520 – 650 triệu', 'thuc-te'],
    ['can-1pn-hien-dai-cho-thue', 'Căn 1PN hiện đại để cho thuê', 'masteri-west-heights', 'West D', 'Căn 11', 45, 1, 'hien-dai', '160 – 200 triệu', 'mau'],
    ['can-2pn-japandi-go-soi', 'Căn 2PN Japandi gỗ sồi', 'masteri-west-heights', 'West A', 'Căn 22', 64, 2, 'japandi', '270 – 330 triệu', 'mau'],
    ['can-2pn-phong-cach-nhat', 'Căn 2PN phong cách Nhật', 'the-zenpark-ocean-park', 'R1.03', 'Căn 10', 67, 2, 'japandi', '280 – 340 triệu', 'thuc-te'],
    ['can-3pn-bac-au-zenpark', 'Căn 3PN Bắc Âu', 'the-zenpark-ocean-park', 'R1.05', 'Căn 01', 91, 3, 'bac-au', '400 – 480 triệu', 'mau'],
    ['can-1pn-toi-gian-zenpark', 'Căn 1PN tối giản', 'the-zenpark-ocean-park', 'R1.01', 'Căn 16', 43, 1, 'toi-gian', '150 – 190 triệu', 'mau'],
    ['can-2pn-hien-dai-xam-ghi', 'Căn 2PN hiện đại tông xám ghi', 'the-zenpark-ocean-park', 'R1.03', 'Căn 05', 60, 2, 'hien-dai', '250 – 300 triệu', 'mau'],
    ['can-2pn-indochine-hien-dai', 'Căn 2PN Indochine hiện đại', 'the-sapphire-2-ocean-park', 'S2.02', 'Căn 07', 65, 2, 'indochine', '310 – 370 triệu', 'mau'],
    ['can-3pn-toi-gian-s201', 'Căn 3PN tối giản', 'the-sapphire-2-ocean-park', 'S2.01', 'Căn 19', 82, 3, 'toi-gian', '360 – 430 triệu', 'thuc-te'],
    ['can-studio-bac-au', 'Căn studio Bắc Âu', 'the-sapphire-2-ocean-park', 'S2.03', 'Căn 25', 30, 0, 'bac-au', '110 – 140 triệu', 'mau'],
  ];

  function roomsFor(bedrooms, i) {
    const rooms = [];
    if (bedrooms === 0) {
      rooms.push({ name: 'Không gian chính', pool: 'living', n: 3 });
      rooms.push({ name: 'Bếp', pool: 'kitchen', n: 2 });
      rooms.push({ name: 'Phòng tắm', pool: 'bath', n: 1 });
    } else {
      rooms.push({ name: 'Phòng khách', pool: 'living', n: 3 });
      rooms.push({ name: 'Bếp & ăn', pool: 'kitchen', n: 2 });
      rooms.push({ name: bedrooms > 1 ? 'Phòng ngủ master' : 'Phòng ngủ', pool: 'bedroom', n: 2 });
      for (let b = 2; b <= bedrooms; b++) rooms.push({ name: 'Phòng ngủ ' + b, pool: 'bedroom', n: 1 });
      rooms.push({ name: 'Phòng tắm', pool: 'bath', n: 1 });
    }
    let k = i; // ảnh bìa = living[i] -> 18 thiết kế không trùng ảnh bìa
    return rooms.map((r) => {
      const images = [];
      for (let j = 0; j < r.n; j++) images.push(pick(r.pool, k++));
      return { name: r.name, images };
    });
  }

  const designs = raw.map((r, i) => {
    const [slug, title, project, toa, maCan, area, bedrooms, style, budget, kind] = r;
    const rooms = roomsFor(bedrooms, i);
    return {
      slug, title, project, toa, maCan, area, bedrooms, style, budget, kind,
      cover: rooms[0].images[0],
      rooms,
      summary: 'Phương án bố trí lại công năng theo đúng mặt bằng căn ' + maCan.replace('Căn ', '') + ' tòa ' + toa +
        ', tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
    };
  });

  const testimonials = [
    { name: 'Chị Thu Hà', where: 'S1.03 Vinhomes Smart City', text: 'Nhận nhà xong là có ngay phương án đúng căn của mình, chỉ chỉnh lại màu sắc. Thi công đúng hẹn 45 ngày.' },
    { name: 'Anh Minh Tuấn', where: 'West B Masteri West Heights', text: 'Căn 2PN+ được tận dụng thành phòng làm việc rất hợp lý, báo giá rõ ràng từng hạng mục.' },
    { name: 'Chị Lan Anh', where: 'R1.03 The Zenpark', text: 'Đội ngũ tư vấn kỹ, xem ảnh 3D trước khi làm nên không bị bất ngờ khi bàn giao.' },
  ];

  const packages = [
    { id: 'thiet-ke', name: 'Chỉ thiết kế', min: 150000, max: 250000, note: 'Hồ sơ 3D + bản vẽ thi công' },
    { id: 'co-ban', name: 'Trọn gói Cơ bản', min: 3500000, max: 4500000, note: 'Gỗ công nghiệp MDF chống ẩm, phụ kiện tiêu chuẩn' },
    { id: 'tieu-chuan', name: 'Trọn gói Tiêu chuẩn', min: 4500000, max: 6000000, note: 'An Cường, phụ kiện Hafele/Blum, rèm, đèn' },
    { id: 'cao-cap', name: 'Trọn gói Cao cấp', min: 6000000, max: 9000000, note: 'Gỗ tự nhiên/veneer, đá, thiết bị thông minh' },
  ];

  window.SITE = {
    brand: { name: 'HOME VIỆT', tagline: 'Nội thất chung cư', hotline: '0900 000 088', zalo: '0900000088', email: 'lienhe@example.com', address: 'Số 88, đường Mẫu, Nam Từ Liêm, Hà Nội' },
    img: U, styles, projects, designs, testimonials, packages,
  };
})();
