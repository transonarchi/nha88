<?php
declare(strict_types=1);

namespace Nha88\Contracts;

/** Một service của theme: tự đăng ký hook của mình. */
interface Service {

	public function register(): void;
}
