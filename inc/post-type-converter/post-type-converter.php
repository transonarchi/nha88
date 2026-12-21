<?php
add_action( 'convert_post_type', function($post, $new_post_type){
	$new_post_types = [
		'interior_part',
		'project',
		'cproject',
	];

	if(in_array($new_post_type, $new_post_types)) {
		delete_post_meta( $post->ID, '_featured' );
		delete_post_meta( $post->ID, '_allow_order' );
		delete_post_meta( $post->ID, '_allow_premium_order' );
		delete_post_meta( $post->ID, '_functions' );
		delete_post_meta( $post->ID, '_breadth' );
		delete_post_meta( $post->ID, '_length' );
		delete_post_meta( $post->ID, '_area_1' );
		delete_post_meta( $post->ID, '_floors' );
		delete_post_meta( $post->ID, '_price' );
		delete_post_meta( $post->ID, '_use_general_price' );
		delete_post_meta( $post->ID, '_total_factor' );
		delete_post_meta( $post->ID, '_footer_content' );
		delete_post_meta( $post->ID, '_allow_save' );
		delete_post_meta( $post->ID, '_area' );
		delete_post_meta( $post->ID, '_location' );
		delete_post_meta( $post->ID, '_total_amount' );
		delete_post_meta( $post->ID, '_design_cost' );
		delete_post_meta( $post->ID, '_get_premium' );
		delete_post_meta( $post->ID, '_show_general_design_cost' );
	}
	
}, 10, 2 );