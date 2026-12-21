<?php
/**
 * Trang chủ (bố cục cố định theo prototype/index.html). Chữ/ảnh sửa ở Cài đặt theme > Trang chủ.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Content\Taxonomy\Style;
use Nha88\Frontend\Template;
use Nha88\Repository\DesignRepository;
use Nha88\Repository\ProjectRepository;

$nha88_projects = new ProjectRepository();
$nha88_designs  = new DesignRepository();
$nha88_latest   = $nha88_designs->latest( 8 );
$nha88_styles   = get_terms( [ 'taxonomy' => Style::TAXONOMY, 'hide_empty' => false ] );

get_header();

Template::partial( 'home/hero', [ 'finder' => $nha88_projects->finder_data(), 'fallback_image' => $nha88_latest[0] ?? null ] );
Template::partial( 'home/featured-projects', [ 'projects' => $nha88_projects->featured( 4 ) ] );
Template::partial( 'home/latest-designs', [ 'designs' => $nha88_latest ] );
Template::partial( 'home/styles', [ 'styles' => is_array( $nha88_styles ) ? $nha88_styles : [] ] );
Template::partial( 'home/process' );
Template::partial( 'home/real-works', [ 'designs' => $nha88_designs->real_works( 3 ) ] );
Template::partial( 'home/testimonials' );
Template::partial( 'home/cta-form', [ 'projects' => $nha88_projects->all() ] );

get_footer();
