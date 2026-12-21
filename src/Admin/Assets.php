<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;
use Nha88\Content\Taxonomy\UnitType;
use Nha88\Core\Assets as FrontAssets;

/** CSS/JS cho các ô nhập trong admin (chọn ảnh, danh sách lặp, tab cài đặt). */
final class Assets extends AdminService {

	public function register(): void {
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
	}

	public function enqueue(): void {
		$screen = get_current_screen();

		if ( ! $screen ) {
			return;
		}

		$needed = in_array( $screen->post_type, [ Project::TYPE, Design::TYPE ], true ) && 'post' === $screen->base
			|| in_array( $screen->taxonomy, [ Style::TAXONOMY, UnitType::TAXONOMY ], true )
			|| str_contains( $screen->id, SettingsPage::SLUG )
			|| str_contains( $screen->id, LeadsPage::SLUG )
			|| str_contains( $screen->id, DemoPage::SLUG );

		if ( ! $needed ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'nha88-admin', FrontAssets::url( 'assets/css/admin.css' ), [], FrontAssets::version( 'assets/css/admin.css' ) );
		wp_enqueue_script( 'nha88-admin-fields', FrontAssets::url( 'assets/js/admin/fields.js' ), [], FrontAssets::version( 'assets/js/admin/fields.js' ), [ 'in_footer' => true ] );
	}
}
