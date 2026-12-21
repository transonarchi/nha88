<?php
declare(strict_types=1);

namespace Nha88\Contracts;

/** Service chỉ khởi tạo khi cần (vd. chỉ trong admin, chỉ khi có WP-CLI). */
interface Conditional {

	public static function is_needed(): bool;
}
