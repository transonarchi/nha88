<?php
declare(strict_types=1);

namespace Nha88\Core;

use Nha88\Contracts\Service;

/**
 * Flush rewrite một lần sau khi kích hoạt theme hoặc khi đổi slug (tăng VERSION),
 * để /du-an/, /thiet-ke/, /phong-cach/ chạy ngay mà không phải vào Đường dẫn tĩnh bấm Lưu.
 */
final class Rewrite implements Service {

	private const VERSION = '1';
	private const OPTION  = 'nha88_rewrite_version';

	public function register(): void {
		add_action( 'after_switch_theme', static fn () => delete_option( self::OPTION ) );
		add_action( 'init', [ $this, 'maybe_flush' ], 99 );
	}

	public function maybe_flush(): void {
		if ( self::VERSION === get_option( self::OPTION ) ) {
			return;
		}

		flush_rewrite_rules( false );
		update_option( self::OPTION, self::VERSION );
	}
}
