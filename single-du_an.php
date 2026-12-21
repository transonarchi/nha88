<?php
/**
 * Chi tiết dự án: thiết kế chia tab theo tòa (?toa= chia sẻ được), lọc nhanh loại căn.
 * Server render đủ mọi thẻ, chỉ hiện tòa đang chọn; project.js chuyển tab không tải lại trang.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Frontend\Template;
use Nha88\Model\Project;
use Nha88\Query\TowerSorter;
use Nha88\Repository\DesignRepository;
use Nha88\Repository\ProjectRepository;

$nha88_project = Project::from( get_queried_object_id() );

if ( ! $nha88_project ) {
	return;
}

$nha88_groups = ( new DesignRepository() )->by_project_grouped_by_tower( $nha88_project->id() );
$nha88_towers = array_map( 'strval', array_keys( $nha88_groups ) );

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$nha88_param  = isset( $_GET['toa'] ) ? TowerSorter::from_param( sanitize_text_field( wp_unslash( (string) $_GET['toa'] ) ) ) : null;
$nha88_active = null !== $nha88_param && in_array( $nha88_param, $nha88_towers, true ) ? $nha88_param : ( $nha88_towers[0] ?? '' );

get_header();

Template::partial( 'project/hero', [ 'project' => $nha88_project, 'tower_count' => count( $nha88_towers ), 'design_count' => array_sum( array_map( 'count', $nha88_groups ) ) ] );
Template::partial( 'project/towers', [ 'project' => $nha88_project, 'groups' => $nha88_groups, 'active' => $nha88_active ] );
Template::partial( 'project/intro', [ 'project' => $nha88_project ] );
Template::partial( 'project/others', [ 'projects' => ( new ProjectRepository() )->others( $nha88_project->id(), 3 ) ] );

get_footer();
