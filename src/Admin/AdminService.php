<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Contracts\Conditional;
use Nha88\Contracts\Service;

/** Lớp cha cho các service chỉ chạy trong khu quản trị. */
abstract class AdminService implements Service, Conditional {

	public static function is_needed(): bool {
		return is_admin();
	}
}
