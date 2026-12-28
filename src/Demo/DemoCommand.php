<?php
declare(strict_types=1);

namespace Nha88\Demo;

use Nha88\Contracts\Conditional;
use Nha88\Contracts\Service;

/**
 * WP-CLI:
 *   wp nha88 demo import   nhập dữ liệu mẫu giống bản dựng tĩnh
 *   wp nha88 demo remove   xoá dữ liệu mẫu (giữ lại mục đã sửa hoặc đang dùng)
 */
final class DemoCommand implements Service, Conditional {

	public static function is_needed(): bool {
		return defined( 'WP_CLI' ) && WP_CLI;
	}

	public function register(): void {
		\WP_CLI::add_command( 'nha88 demo', $this );
	}

	/**
	 * Nhập dữ liệu mẫu.
	 *
	 * @param list<string>          $args
	 * @param array<string, string> $assoc
	 */
	public function import( array $args = [], array $assoc = [] ): void {
		$importer = new Importer();
		$total    = $importer->total_steps();

		for ( $step = 0; $step < $total; $step++ ) {
			\WP_CLI::log( sprintf( 'Bước %d/%d…', $step + 1, $total ) );
			$importer->run_step( $step );
		}

		foreach ( $importer->log() as $line ) {
			\WP_CLI::log( '  ' . $line );
		}

		\WP_CLI::success( 'Đã nhập dữ liệu mẫu.' );
	}

	/**
	 * Xoá dữ liệu mẫu.
	 *
	 * @param list<string>          $args
	 * @param array<string, string> $assoc
	 */
	public function remove( array $args = [], array $assoc = [] ): void {
		$result = ( new Importer() )->remove();

		\WP_CLI::success( sprintf( 'Đã xoá %d mục dữ liệu mẫu, giữ lại %d mục đã sửa hoặc đang dùng.', $result['removed'], $result['kept'] ) );
	}
}
