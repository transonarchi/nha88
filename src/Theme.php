<?php
declare(strict_types=1);

namespace Nha88;

use Nha88\Contracts\Conditional;
use Nha88\Contracts\Service;

/**
 * Khởi tạo các service của theme theo thứ tự trong SERVICES.
 * Thêm tính năng mới: viết class implement Service rồi thêm vào danh sách này.
 */
final class Theme {

	/** @var list<class-string<Service>> */
	private const SERVICES = [
		Core\Setup::class,
		Core\Assets::class,
		Core\Rewrite::class,
		Content\Meta::class,
		Content\PostType\Project::class,
		Content\PostType\Design::class,
		Content\Taxonomy\Style::class,
		Content\Taxonomy\UnitType::class,
		Repository\CacheInvalidator::class,
		Query\ArchiveQuery::class,
		Lead\LeadController::class,
		Frontend\Seo::class,
		Frontend\CustomCode::class,
		Admin\Assets::class,
		Admin\SettingsPage::class,
		Admin\MetaBox\ProjectMetaBox::class,
		Admin\MetaBox\DesignMetaBox::class,
		Admin\TermFields::class,
		Admin\Columns::class,
		Admin\DesignValidator::class,
		Admin\LeadsPage::class,
		Admin\DemoPage::class,
		Demo\DemoCommand::class,
	];

	public function boot(): void {
		foreach ( self::SERVICES as $class ) {
			if ( is_subclass_of( $class, Conditional::class ) && ! $class::is_needed() ) {
				continue;
			}

			( new $class() )->register();
		}
	}
}
