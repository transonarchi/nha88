<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	fw()->theme->get_options( 'general-settings' ),
	fw()->theme->get_options( 'summary-settings' ),
	fw()->theme->get_options( 'survey-settings' ),
	fw()->theme->get_options( 'link-popup-settings' ),
	//fw()->theme->get_options( 'footer-settings' ),
	fw()->theme->get_options( 'google-settings' ),
	fw()->theme->get_options( 'facebook-settings' ),
	fw()->theme->get_options( 'product-settings' ),
	fw()->theme->get_options( 'exterior-settings' ),
	fw()->theme->get_options( 'interior-settings' ),
	fw()->theme->get_options( 'interior_part-settings' ),
	fw()->theme->get_options( 'furniture-settings' ),
	fw()->theme->get_options( 'giuong-settings' ),
	fw()->theme->get_options( 'banan-settings' ),
	fw()->theme->get_options( 'construction-settings' ),
	fw()->theme->get_options( 'townhouse-settings' ),
	fw()->theme->get_options( 'custom-script-settings' ),
);
