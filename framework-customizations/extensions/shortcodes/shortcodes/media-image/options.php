<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	array(
		'type' => 'tab',
		'title' => 'Cài đặt',
		'options' => array(
			'gimage'            => array(
				'type' => 'group',
				'options' => array(
					'image' => array(
						'type'  => 'upload',
						'label' => __( 'Choose Image', 'fw' ),
						'desc'  => __( 'Either upload a new, or choose an existing image from your media library', 'fw' ),
						'sizes' => array_keys($sizes)
					),
					'alt'  => array(
						'type'  => 'text',
						'label' => __( 'Alt', 'fw' ),
						'value' => ''
					),
					'size' => array(
						'type' => 'select',
						'value' => 'large',
						'label' => 'Kích thước',
						'choices' => $sizes
					),
				)
			),
			'image-link-group' => array(
				'type'    => 'group',
				'options' => array(
					'link'   => array(
						'type'  => 'text',
						'label' => __( 'Image Link', 'fw' ),
						'desc'  => __( 'Where should your image link to?', 'fw' )
					),
					'target' => array(
						'type'         => 'switch',
						'label'        => __( 'Open Link in New Window', 'fw' ),
						'desc'         => __( 'Select here if you want to open the linked page in a new window', 'fw' ),
						'right-choice' => array(
							'value' => '_blank',
							'label' => __( 'Yes', 'fw' ),
						),
						'left-choice'  => array(
							'value' => '_self',
							'label' => __( 'No', 'fw' ),
						),
					),
				)
			)
		)
	),
	
);

