<?php
/**
 * Khai báo của theme cho plugin Unyson (Unyson đọc file này, vị trí và tên biến do Unyson quy định).
 */

defined( 'FW' ) || die( 'Forbidden' );

$manifest = [
	'id'                   => 'nha88', // Không đổi: Unyson lưu dữ liệu theo id này.
	'supported_extensions' => [
		'page-builder' => [],
	],
];
