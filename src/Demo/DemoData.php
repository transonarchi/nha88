<?php
declare(strict_types=1);

namespace Nha88\Demo;

/**
 * Dữ liệu mẫu, chuyển nguyên từ prototype/assets/js/data.js (tên dự án/tòa tham khảo, chỉ để minh họa).
 * Ảnh là mã ảnh Unsplash; Importer tải về Thư viện Media.
 * Sinh lại bằng tools/demo-data.sh nếu sửa data.js.
 */
final class DemoData {

	/** @return array<string, mixed> */
	public static function get(): array {
		return [
			'brand' => [
				'name' => 'HOME VIỆT',
				'tagline' => 'Nội thất chung cư',
				'hotline' => '0900 000 088',
				'zalo' => '0900000088',
				'email' => 'lienhe@example.com',
				'address' => 'Số 88, đường Mẫu, Nam Từ Liêm, Hà Nội',
			],
			'styles' => [
				[
					'slug' => 'hien-dai',
					'name' => 'Hiện đại',
					'desc' => 'Đường nét gọn, màu trung tính, nhấn kim loại và kính.',
					'img' => '1586023492125-27b2c045efd7',
				],
				[
					'slug' => 'toi-gian',
					'name' => 'Tối giản',
					'desc' => 'Ít đồ, nhiều khoảng trống, tủ âm tường giấu đồ.',
					'img' => '1522708323590-d24dbb6b0267',
				],
				[
					'slug' => 'japandi',
					'name' => 'Japandi',
					'desc' => 'Gỗ sáng, vải thô, giao thoa Nhật Bản và Bắc Âu.',
					'img' => '1618221195710-dd6b41faaea6',
				],
				[
					'slug' => 'bac-au',
					'name' => 'Bắc Âu',
					'desc' => 'Sáng sủa, gỗ tự nhiên, cây xanh, ấm cúng.',
					'img' => '1502672260266-1c1ef2d93688',
				],
				[
					'slug' => 'indochine',
					'name' => 'Indochine',
					'desc' => 'Gạch bông, mây tre, gỗ tối màu, họa tiết Á Đông.',
					'img' => '1583847268964-b28dc8f51f92',
				],
				[
					'slug' => 'tan-co-dien',
					'name' => 'Tân cổ điển',
					'desc' => 'Phào chỉ, đá marble, đèn chùm, sang trọng.',
					'img' => '1560448204-e02f11c3d0e2',
				],
				[
					'slug' => 'wabi-sabi',
					'name' => 'Wabi-sabi',
					'desc' => 'Vật liệu mộc, tường vữa, vẻ đẹp không hoàn hảo.',
					'img' => '1617806118233-18e1de247200',
				],
			],
			'projects' => [
				[
					'slug' => 'vinhomes-smart-city',
					'name' => 'Vinhomes Smart City',
					'sub' => 'Phân khu The Sapphire 1',
					'area' => 'Nam Từ Liêm, Hà Nội',
					'address' => 'Đại lộ Thăng Long, Tây Mỗ, Nam Từ Liêm, Hà Nội',
					'handover' => '2020',
					'img' => '1545324418-cc1a3fa10c00',
					'featured' => true,
					'intro' => 'Khu đô thị thông minh phía Tây Hà Nội. Phân khu The Sapphire 1 gồm các tòa S1.01 – S1.06, căn hộ phổ biến từ studio đến 3 phòng ngủ, diện tích khoảng 28 – 90 m².',
				],
				[
					'slug' => 'masteri-west-heights',
					'name' => 'Masteri West Heights',
					'sub' => '4 tòa West A, B, C, D',
					'area' => 'Nam Từ Liêm, Hà Nội',
					'address' => 'Tây Mỗ, Nam Từ Liêm, Hà Nội',
					'handover' => '2023',
					'img' => '1460317442991-0ec209397118',
					'featured' => true,
					'intro' => 'Bốn tòa tháp 38 – 39 tầng. Tòa A, B hình chữ U (30 căn/sàn), tòa C, D hình chữ Z (20 căn/sàn). Căn 2 phòng ngủ khoảng 54 – 64 m², có loại 2PN+ thêm phòng làm việc.',
				],
				[
					'slug' => 'the-zenpark-ocean-park',
					'name' => 'The Zenpark',
					'sub' => 'Vinhomes Ocean Park',
					'area' => 'Gia Lâm, Hà Nội',
					'address' => 'Đa Tốn, Gia Lâm, Hà Nội',
					'handover' => '2021',
					'img' => '1574362848149-11496d93a7c7',
					'featured' => true,
					'intro' => 'Phân khu cảm hứng Nhật Bản cạnh hồ trung tâm, gồm các tòa R1.01, R1.02, R1.03, R1.05 cao 30 – 31 tầng. Căn 1PN khoảng 43 – 46 m², 2PN 60 – 67 m², 3PN 75 – 98 m².',
				],
				[
					'slug' => 'the-sapphire-2-ocean-park',
					'name' => 'The Sapphire 2',
					'sub' => 'Vinhomes Ocean Park',
					'area' => 'Gia Lâm, Hà Nội',
					'address' => 'Đa Tốn, Gia Lâm, Hà Nội',
					'handover' => '2020',
					'img' => '1486406146926-c627a92ad1ab',
					'featured' => true,
					'intro' => 'Các tòa S2.xx trong đại đô thị Vinhomes Ocean Park, gần hồ nước mặn và trường học. Căn hộ chủ yếu 1PN – 3PN phù hợp gia đình trẻ.',
				],
			],
			'designs' => [
				[
					'slug' => 'can-2pn-japandi-am-ap',
					'title' => 'Căn 2PN Japandi ấm áp',
					'project' => 'vinhomes-smart-city',
					'toa' => 'S1.03',
					'ma_can' => 'Căn 08',
					'area' => 63,
					'bedrooms' => 2,
					'style' => 'japandi',
					'budget' => '260 – 320 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 08 tòa S1.03, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Japandi.',
							'images' => [
								'1586023492125-27b2c045efd7',
								'1600210492486-724fe5c67fb0',
								'1618221195710-dd6b41faaea6',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1565538810643-b5bdb714032a',
								'1556912173-3bb406ef7e77',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1595526114035-0d45ed16cfbf',
								'1617325247661-675ab4b64ae2',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1505691938895-1758d7feb511',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1620626011761-996317b8d101',
							],
						],
					],
				],
				[
					'slug' => 'can-1pn-toi-gian-nguoi-tre',
					'title' => 'Căn 1PN+1 tối giản cho người trẻ',
					'project' => 'vinhomes-smart-city',
					'toa' => 'S1.03',
					'ma_can' => 'Căn 12',
					'area' => 47,
					'bedrooms' => 1,
					'style' => 'toi-gian',
					'budget' => '180 – 220 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 12 tòa S1.03, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Tối giản.',
							'images' => [
								'1600210492486-724fe5c67fb0',
								'1618221195710-dd6b41faaea6',
								'1616486338812-3dadae4b4ace',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1556912173-3bb406ef7e77',
								'1617104551722-3b2d51366400',
							],
						],
						[
							'name' => 'Phòng ngủ',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1617325247661-675ab4b64ae2',
								'1505691938895-1758d7feb511',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1620626011761-996317b8d101',
							],
						],
					],
				],
				[
					'slug' => 'can-3pn-hien-dai-gia-dinh',
					'title' => 'Căn 3PN hiện đại cho gia đình 5 người',
					'project' => 'vinhomes-smart-city',
					'toa' => 'S1.01',
					'ma_can' => 'Căn 02',
					'area' => 82,
					'bedrooms' => 3,
					'style' => 'hien-dai',
					'budget' => '380 – 460 triệu',
					'kind' => 'thuc-te',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 02 tòa S1.01, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Hiện đại.',
							'images' => [
								'1618221195710-dd6b41faaea6',
								'1616486338812-3dadae4b4ace',
								'1600607687939-ce8a6c25118c',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1617104551722-3b2d51366400',
								'1615873968403-89e068629265',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1505691938895-1758d7feb511',
								'1615874959474-d609969a20ed',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1616594039964-ae9021a400a0',
							],
						],
						[
							'name' => 'Phòng ngủ 3',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1540518614846-7eded433c457',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1620626011761-996317b8d101',
							],
						],
					],
				],
				[
					'slug' => 'can-2pn-bac-au-sang-sua',
					'title' => 'Căn 2PN Bắc Âu sáng sủa',
					'project' => 'vinhomes-smart-city',
					'toa' => 'S1.01',
					'ma_can' => 'Căn 15',
					'area' => 59,
					'bedrooms' => 2,
					'style' => 'bac-au',
					'budget' => '240 – 290 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 15 tòa S1.01, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Bắc Âu.',
							'images' => [
								'1616486338812-3dadae4b4ace',
								'1600607687939-ce8a6c25118c',
								'1631679706909-1844bbd07221',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1615873968403-89e068629265',
								'1484154218962-a197022b5858',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1615874959474-d609969a20ed',
								'1616594039964-ae9021a400a0',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1540518614846-7eded433c457',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1620626011761-996317b8d101',
							],
						],
					],
				],
				[
					'slug' => 'can-studio-thong-minh',
					'title' => 'Căn studio thông minh 31 m²',
					'project' => 'vinhomes-smart-city',
					'toa' => 'S1.05',
					'ma_can' => 'Căn 21',
					'area' => 31,
					'bedrooms' => 0,
					'style' => 'toi-gian',
					'budget' => '120 – 150 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 21 tòa S1.05, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Không gian chính',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Tối giản.',
							'images' => [
								'1600607687939-ce8a6c25118c',
								'1631679706909-1844bbd07221',
								'1522708323590-d24dbb6b0267',
							],
						],
						[
							'name' => 'Bếp',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1484154218962-a197022b5858',
								'1556911220-bff31c812dba',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1552321554-5fefe8c9ef14',
							],
						],
					],
				],
				[
					'slug' => 'can-2pn-indochine-s105',
					'title' => 'Căn 2PN Indochine',
					'project' => 'vinhomes-smart-city',
					'toa' => 'S1.05',
					'ma_can' => 'Căn 06',
					'area' => 64,
					'bedrooms' => 2,
					'style' => 'indochine',
					'budget' => '300 – 360 triệu',
					'kind' => 'thuc-te',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 06 tòa S1.05, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Indochine.',
							'images' => [
								'1631679706909-1844bbd07221',
								'1522708323590-d24dbb6b0267',
								'1502672260266-1c1ef2d93688',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1556911220-bff31c812dba',
								'1600489000022-c2086d79f9d4',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1540518614846-7eded433c457',
								'1522771739844-6a9f6d5f14af',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1595526114035-0d45ed16cfbf',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1584622650111-993a426fbf0a',
							],
						],
					],
				],
				[
					'slug' => 'can-2pn-cong-phong-lam-viec',
					'title' => 'Căn 2PN+ có phòng làm việc',
					'project' => 'masteri-west-heights',
					'toa' => 'West B',
					'ma_can' => 'Căn 18',
					'area' => 62,
					'bedrooms' => 2,
					'style' => 'hien-dai',
					'budget' => '280 – 340 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 18 tòa West B, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Hiện đại.',
							'images' => [
								'1522708323590-d24dbb6b0267',
								'1502672260266-1c1ef2d93688',
								'1493809842364-78817add7ffb',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1600489000022-c2086d79f9d4',
								'1565538810643-b5bdb714032a',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1522771739844-6a9f6d5f14af',
								'1595526114035-0d45ed16cfbf',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1617325247661-675ab4b64ae2',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1620626011761-996317b8d101',
							],
						],
					],
				],
				[
					'slug' => 'can-2pn-wabi-sabi',
					'title' => 'Căn 2PN Wabi-sabi tĩnh lặng',
					'project' => 'masteri-west-heights',
					'toa' => 'West A',
					'ma_can' => 'Căn 09',
					'area' => 54,
					'bedrooms' => 2,
					'style' => 'wabi-sabi',
					'budget' => '250 – 300 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 09 tòa West A, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Wabi-sabi.',
							'images' => [
								'1502672260266-1c1ef2d93688',
								'1493809842364-78817add7ffb',
								'1554995207-c18c203602cb',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1565538810643-b5bdb714032a',
								'1556912173-3bb406ef7e77',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1595526114035-0d45ed16cfbf',
								'1617325247661-675ab4b64ae2',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1505691938895-1758d7feb511',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1552321554-5fefe8c9ef14',
							],
						],
					],
				],
				[
					'slug' => 'can-3pn-tan-co-dien',
					'title' => 'Căn 3PN tân cổ điển',
					'project' => 'masteri-west-heights',
					'toa' => 'West C',
					'ma_can' => 'Căn 03',
					'area' => 96,
					'bedrooms' => 3,
					'style' => 'tan-co-dien',
					'budget' => '520 – 650 triệu',
					'kind' => 'thuc-te',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 03 tòa West C, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Tân cổ điển.',
							'images' => [
								'1493809842364-78817add7ffb',
								'1554995207-c18c203602cb',
								'1617806118233-18e1de247200',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1556912173-3bb406ef7e77',
								'1617104551722-3b2d51366400',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1617325247661-675ab4b64ae2',
								'1505691938895-1758d7feb511',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1615874959474-d609969a20ed',
							],
						],
						[
							'name' => 'Phòng ngủ 3',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1616594039964-ae9021a400a0',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1620626011761-996317b8d101',
							],
						],
					],
				],
				[
					'slug' => 'can-1pn-hien-dai-cho-thue',
					'title' => 'Căn 1PN hiện đại để cho thuê',
					'project' => 'masteri-west-heights',
					'toa' => 'West D',
					'ma_can' => 'Căn 11',
					'area' => 45,
					'bedrooms' => 1,
					'style' => 'hien-dai',
					'budget' => '160 – 200 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 11 tòa West D, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Hiện đại.',
							'images' => [
								'1554995207-c18c203602cb',
								'1617806118233-18e1de247200',
								'1600121848594-d8644e57abab',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1617104551722-3b2d51366400',
								'1615873968403-89e068629265',
							],
						],
						[
							'name' => 'Phòng ngủ',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1505691938895-1758d7feb511',
								'1615874959474-d609969a20ed',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1584622650111-993a426fbf0a',
							],
						],
					],
				],
				[
					'slug' => 'can-2pn-japandi-go-soi',
					'title' => 'Căn 2PN Japandi gỗ sồi',
					'project' => 'masteri-west-heights',
					'toa' => 'West A',
					'ma_can' => 'Căn 22',
					'area' => 64,
					'bedrooms' => 2,
					'style' => 'japandi',
					'budget' => '270 – 330 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 22 tòa West A, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Japandi.',
							'images' => [
								'1617806118233-18e1de247200',
								'1600121848594-d8644e57abab',
								'1583847268964-b28dc8f51f92',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1615873968403-89e068629265',
								'1484154218962-a197022b5858',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1615874959474-d609969a20ed',
								'1616594039964-ae9021a400a0',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1540518614846-7eded433c457',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1552321554-5fefe8c9ef14',
							],
						],
					],
				],
				[
					'slug' => 'can-2pn-phong-cach-nhat',
					'title' => 'Căn 2PN phong cách Nhật',
					'project' => 'the-zenpark-ocean-park',
					'toa' => 'R1.03',
					'ma_can' => 'Căn 10',
					'area' => 67,
					'bedrooms' => 2,
					'style' => 'japandi',
					'budget' => '280 – 340 triệu',
					'kind' => 'thuc-te',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 10 tòa R1.03, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Japandi.',
							'images' => [
								'1600121848594-d8644e57abab',
								'1583847268964-b28dc8f51f92',
								'1560448204-e02f11c3d0e2',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1484154218962-a197022b5858',
								'1556911220-bff31c812dba',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1616594039964-ae9021a400a0',
								'1540518614846-7eded433c457',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1522771739844-6a9f6d5f14af',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1584622650111-993a426fbf0a',
							],
						],
					],
				],
				[
					'slug' => 'can-3pn-bac-au-zenpark',
					'title' => 'Căn 3PN Bắc Âu',
					'project' => 'the-zenpark-ocean-park',
					'toa' => 'R1.05',
					'ma_can' => 'Căn 01',
					'area' => 91,
					'bedrooms' => 3,
					'style' => 'bac-au',
					'budget' => '400 – 480 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 01 tòa R1.05, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Bắc Âu.',
							'images' => [
								'1583847268964-b28dc8f51f92',
								'1560448204-e02f11c3d0e2',
								'1567016432779-094069958ea5',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1556911220-bff31c812dba',
								'1600489000022-c2086d79f9d4',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1540518614846-7eded433c457',
								'1522771739844-6a9f6d5f14af',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1595526114035-0d45ed16cfbf',
							],
						],
						[
							'name' => 'Phòng ngủ 3',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1617325247661-675ab4b64ae2',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1552321554-5fefe8c9ef14',
							],
						],
					],
				],
				[
					'slug' => 'can-1pn-toi-gian-zenpark',
					'title' => 'Căn 1PN tối giản',
					'project' => 'the-zenpark-ocean-park',
					'toa' => 'R1.01',
					'ma_can' => 'Căn 16',
					'area' => 43,
					'bedrooms' => 1,
					'style' => 'toi-gian',
					'budget' => '150 – 190 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 16 tòa R1.01, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Tối giản.',
							'images' => [
								'1560448204-e02f11c3d0e2',
								'1567016432779-094069958ea5',
								'1555041469-a586c61ea9bc',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1600489000022-c2086d79f9d4',
								'1565538810643-b5bdb714032a',
							],
						],
						[
							'name' => 'Phòng ngủ',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1522771739844-6a9f6d5f14af',
								'1595526114035-0d45ed16cfbf',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1620626011761-996317b8d101',
							],
						],
					],
				],
				[
					'slug' => 'can-2pn-hien-dai-xam-ghi',
					'title' => 'Căn 2PN hiện đại tông xám ghi',
					'project' => 'the-zenpark-ocean-park',
					'toa' => 'R1.03',
					'ma_can' => 'Căn 05',
					'area' => 60,
					'bedrooms' => 2,
					'style' => 'hien-dai',
					'budget' => '250 – 300 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 05 tòa R1.03, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Hiện đại.',
							'images' => [
								'1567016432779-094069958ea5',
								'1555041469-a586c61ea9bc',
								'1513694203232-719a280e022f',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1565538810643-b5bdb714032a',
								'1556912173-3bb406ef7e77',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1595526114035-0d45ed16cfbf',
								'1617325247661-675ab4b64ae2',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1505691938895-1758d7feb511',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1584622650111-993a426fbf0a',
							],
						],
					],
				],
				[
					'slug' => 'can-2pn-indochine-hien-dai',
					'title' => 'Căn 2PN Indochine hiện đại',
					'project' => 'the-sapphire-2-ocean-park',
					'toa' => 'S2.02',
					'ma_can' => 'Căn 07',
					'area' => 65,
					'bedrooms' => 2,
					'style' => 'indochine',
					'budget' => '310 – 370 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 07 tòa S2.02, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Indochine.',
							'images' => [
								'1555041469-a586c61ea9bc',
								'1513694203232-719a280e022f',
								'1615529182904-14819c35db37',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1556912173-3bb406ef7e77',
								'1617104551722-3b2d51366400',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1617325247661-675ab4b64ae2',
								'1505691938895-1758d7feb511',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1615874959474-d609969a20ed',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1620626011761-996317b8d101',
							],
						],
					],
				],
				[
					'slug' => 'can-3pn-toi-gian-s201',
					'title' => 'Căn 3PN tối giản',
					'project' => 'the-sapphire-2-ocean-park',
					'toa' => 'S2.01',
					'ma_can' => 'Căn 19',
					'area' => 82,
					'bedrooms' => 3,
					'style' => 'toi-gian',
					'budget' => '360 – 430 triệu',
					'kind' => 'thuc-te',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 19 tòa S2.01, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Phòng khách',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Tối giản.',
							'images' => [
								'1513694203232-719a280e022f',
								'1615529182904-14819c35db37',
								'1586023492125-27b2c045efd7',
							],
						],
						[
							'name' => 'Bếp & ăn',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1617104551722-3b2d51366400',
								'1615873968403-89e068629265',
							],
						],
						[
							'name' => 'Phòng ngủ master',
							'desc' => 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.',
							'images' => [
								'1505691938895-1758d7feb511',
								'1615874959474-d609969a20ed',
							],
						],
						[
							'name' => 'Phòng ngủ 2',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1616594039964-ae9021a400a0',
							],
						],
						[
							'name' => 'Phòng ngủ 3',
							'desc' => 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.',
							'images' => [
								'1540518614846-7eded433c457',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1584622650111-993a426fbf0a',
							],
						],
					],
				],
				[
					'slug' => 'can-studio-bac-au',
					'title' => 'Căn studio Bắc Âu',
					'project' => 'the-sapphire-2-ocean-park',
					'toa' => 'S2.03',
					'ma_can' => 'Căn 25',
					'area' => 30,
					'bedrooms' => 0,
					'style' => 'bac-au',
					'budget' => '110 – 140 triệu',
					'kind' => 'mau',
					'summary' => 'Phương án bố trí lại công năng theo đúng mặt bằng căn 25 tòa S2.03, tối ưu lưu trữ bằng tủ kịch trần, chọn vật liệu dễ vệ sinh và ánh sáng nhiều lớp cho từng phòng.',
					'rooms' => [
						[
							'name' => 'Không gian chính',
							'desc' => 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách Bắc Âu.',
							'images' => [
								'1615529182904-14819c35db37',
								'1586023492125-27b2c045efd7',
								'1600210492486-724fe5c67fb0',
							],
						],
						[
							'name' => 'Bếp',
							'desc' => 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.',
							'images' => [
								'1615873968403-89e068629265',
								'1484154218962-a197022b5858',
							],
						],
						[
							'name' => 'Phòng tắm',
							'desc' => 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.',
							'images' => [
								'1584622650111-993a426fbf0a',
							],
						],
					],
				],
			],
			'testimonials' => [
				[
					'name' => 'Chị Thu Hà',
					'where' => 'S1.03 Vinhomes Smart City',
					'text' => 'Nhận nhà xong là có ngay phương án đúng căn của mình, chỉ chỉnh lại màu sắc. Thi công đúng hẹn 45 ngày.',
				],
				[
					'name' => 'Anh Minh Tuấn',
					'where' => 'West B Masteri West Heights',
					'text' => 'Căn 2PN+ được tận dụng thành phòng làm việc rất hợp lý, báo giá rõ ràng từng hạng mục.',
				],
				[
					'name' => 'Chị Lan Anh',
					'where' => 'R1.03 The Zenpark',
					'text' => 'Đội ngũ tư vấn kỹ, xem ảnh 3D trước khi làm nên không bị bất ngờ khi bàn giao.',
				],
			],
			'packages' => [
				[
					'id' => 'thiet-ke',
					'name' => 'Chỉ thiết kế',
					'min' => 150000,
					'max' => 250000,
					'note' => 'Hồ sơ 3D + bản vẽ thi công',
				],
				[
					'id' => 'co-ban',
					'name' => 'Trọn gói Cơ bản',
					'min' => 3500000,
					'max' => 4500000,
					'note' => 'Gỗ công nghiệp MDF chống ẩm, phụ kiện tiêu chuẩn',
				],
				[
					'id' => 'tieu-chuan',
					'name' => 'Trọn gói Tiêu chuẩn',
					'min' => 4500000,
					'max' => 6000000,
					'note' => 'An Cường, phụ kiện Hafele/Blum, rèm, đèn',
				],
				[
					'id' => 'cao-cap',
					'name' => 'Trọn gói Cao cấp',
					'min' => 6000000,
					'max' => 9000000,
					'note' => 'Gỗ tự nhiên/veneer, đá, thiết bị thông minh',
				],
			],
		];
	}
}
