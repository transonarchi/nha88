<?php
declare(strict_types=1);

namespace Nha88\Lead;

use Nha88\Contracts\Service;

/**
 * REST POST /wp-json/nha88/v1/leads — form tư vấn công khai.
 * Không dùng nonce vì trang có cache (nonce trong HTML cache sẽ hết hạn, khách thật bị chặn);
 * bảo vệ bằng honeypot + giới hạn theo IP + chống gửi trùng.
 */
final class LeadController implements Service {

	public function register(): void {
		add_action( 'rest_api_init', [ $this, 'routes' ] );
	}

	public function routes(): void {
		register_rest_route(
			'nha88/v1',
			'/leads',
			[
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => [ $this, 'create' ],
				'permission_callback' => '__return_true',
			]
		);
	}

	public function create( \WP_REST_Request $request ): \WP_REST_Response {
		// Bot dính honeypot: trả "thành công" giả để bot không thử cách khác.
		if ( SpamGuard::is_bot( $request->get_param( 'website' ) ) ) {
			return $this->ok();
		}

		$ip = \Nha88\Support\Request::ip();

		if ( SpamGuard::is_rate_limited( $ip ) ) {
			return $this->error( 'Anh/chị đã gửi nhiều lần, vui lòng thử lại sau hoặc gọi hotline.', 429 );
		}

		$lead = LeadRequest::from_rest( $request );

		if ( ! $lead ) {
			return $this->error( 'Số điện thoại chưa đúng, anh/chị kiểm tra lại giúp em.', 400 );
		}

		if ( SpamGuard::is_duplicate( $lead ) ) {
			return $this->ok();
		}

		$id   = LeadRepository::insert( $lead );
		$sent = LeadMailer::send( $id, $lead );

		// Không lưu được và cũng không gửi được mail: phải báo lỗi, nếu không sẽ mất khách mà không ai biết.
		if ( ! $id && ! $sent ) {
			return $this->error( 'Hệ thống đang bận, anh/chị vui lòng gọi hotline giúp em.', 500 );
		}

		SpamGuard::hit( $ip );
		SpamGuard::remember( $lead );

		if ( $id ) {
			LeadRepository::set_mail_status( $id, $sent ? LeadRepository::MAIL_SENT : LeadRepository::MAIL_FAILED );

			/**
			 * Có yêu cầu tư vấn hợp lệ mới. Chỗ nối Zalo/Telegram/CRM sau này.
			 *
			 * @param int         $id   ID dòng trong bảng nha88_leads.
			 * @param LeadRequest $lead Dữ liệu đã làm sạch.
			 */
			do_action( 'nha88/lead/created', $id, $lead );
		}

		return $this->ok();
	}

	private function ok(): \WP_REST_Response {
		return new \WP_REST_Response( [ 'ok' => true ], 200 );
	}

	private function error( string $message, int $status ): \WP_REST_Response {
		return new \WP_REST_Response( [ 'ok' => false, 'message' => $message ], $status );
	}
}
