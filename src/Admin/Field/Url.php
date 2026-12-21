<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

final class Url extends Text {

	protected string $input_type = 'url';

	public function sanitize( mixed $raw ): mixed {
		return is_string( $raw ) ? esc_url_raw( trim( $raw ) ) : '';
	}
}
