<?php
declare(strict_types=1);

namespace Nha88\Lead;

use Nha88\Core\Settings;

/** Gửi mail báo có yêu cầu tư vấn mới (qua wp_mail; site đang dùng WP Mail SMTP). */
final class LeadMailer {

	public static function send( int $lead_id, LeadRequest $lead ): bool {
		$subject = sprintf( '[%s] %s: %s%s', Settings::text( 'brand_name' ) ?: get_bloginfo( 'name' ), $lead->is_booking ? 'Đặt lịch hẹn' : 'Đăng ký thi công', $lead->phone, '' !== $lead->project_name ? ' – ' . $lead->project_name : '' );

		$lines = array_filter(
			[
				'Họ tên'     => $lead->name,
				'Điện thoại' => $lead->phone,
				'Dự án'      => $lead->project_name,
				'Loại căn'   => $lead->design_title,
				'Phong cách' => $lead->style_name,
				'Quan tâm'   => $lead->context,
				'Nội dung'   => $lead->note,
				'Trang gửi'  => $lead->page_url,
				'Nguồn'      => $lead->source,
				'Thời gian'  => (string) wp_date( 'H:i d/m/Y' ),
			],
			static fn ( string $text ): bool => '' !== $text
		);

		$body = '';
		foreach ( $lines as $label => $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
		$body .= "\nXem tất cả: " . admin_url( 'admin.php?page=' . \Nha88\Admin\LeadsPage::SLUG );

		return wp_mail( Settings::lead_emails(), $subject, $body );
	}
}
