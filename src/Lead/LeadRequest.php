<?php
declare(strict_types=1);

namespace Nha88\Lead;

use Nha88\Model\Design;
use Nha88\Model\Project;
use Nha88\Support\Phone;
use Nha88\Support\Request;

/**
 * Dữ liệu một yêu cầu tư vấn đã làm sạch. Tên dự án / thiết kế server tự lấy theo ID, không tin chữ client gửi.
 */
final class LeadRequest {

	private function __construct(
		public readonly string $name,
		public readonly string $phone,
		public readonly int $project_id,
		public readonly string $project_name,
		public readonly string $unit,
		public readonly int $design_id,
		public readonly string $design_title,
		public readonly string $context,
		public readonly string $estimate,
		public readonly string $page_url,
		public readonly string $referrer,
		public readonly string $source,
		public readonly string $ip,
		public readonly string $user_agent,
	) {}

	/** Trả null nếu số điện thoại không hợp lệ. */
	public static function from_rest( \WP_REST_Request $request ): ?self {
		$text = static fn ( string $key, int $max = 200 ): string => mb_substr( sanitize_text_field( (string) $request->get_param( $key ) ), 0, $max );

		$phone = Phone::normalize( $text( 'phone', 30 ) );

		if ( '' === $phone ) {
			return null;
		}

		$project_raw = $text( 'project_id', 20 );
		$project     = ctype_digit( $project_raw ) ? Project::from( (int) $project_raw ) : null;
		$design      = Design::from( absint( $request->get_param( 'design_id' ) ) );

		if ( ! $project && $design ) {
			$project = $design->project();
		}

		$page_url = esc_url_raw( $text( 'page_url', 500 ) );
		$referrer = esc_url_raw( $text( 'referrer', 500 ) );

		return new self(
			name: $text( 'name', 100 ),
			phone: $phone,
			project_id: $project?->id() ?? 0,
			project_name: $project?->name() ?? ( 'khac' === $project_raw ? 'Dự án khác' : '' ),
			unit: $text( 'unit', 100 ),
			design_id: $design?->id() ?? 0,
			design_title: $design?->title() ?? '',
			context: $text( 'context', 200 ),
			estimate: $text( 'estimate', 200 ),
			page_url: $page_url,
			referrer: $referrer,
			source: Request::source( $page_url, $referrer ),
			ip: Request::ip(),
			user_agent: Request::user_agent(),
		);
	}

	/** @return array<string, string|int> */
	public function to_row(): array {
		return [
			'name'         => $this->name,
			'phone'        => $this->phone,
			'project_id'   => $this->project_id,
			'project_name' => $this->project_name,
			'unit'         => $this->unit,
			'design_id'    => $this->design_id,
			'design_title' => $this->design_title,
			'context'      => $this->context,
			'estimate'     => $this->estimate,
			'page_url'     => $this->page_url,
			'referrer'     => $this->referrer,
			'source'       => $this->source,
			'ip'           => $this->ip,
			'user_agent'   => $this->user_agent,
		];
	}
}
