<?php
defined( 'FW' ) || die( 'Forbidden' );

// Bỏ jQuery và script nền video; Nha88\Builder\PageBuilder::section_video() nạp lại khi section có nền video.
wp_enqueue_style( 'fw-ext-builder-frontend-grid' );
