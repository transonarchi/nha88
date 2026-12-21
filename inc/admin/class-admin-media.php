<?php
namespace HomeViet;

class Admin_Media {

	private static $instance = null;

	private function __construct() {
		if(is_admin()) {
			// add_filter( 'media_row_actions', [$this, 'media_row_actions'], 10, 2 );

			// add_filter( 'bulk_actions-upload', [$this, 'bulk_actions_upload'] );
			// add_filter( 'handle_bulk_actions-upload', [$this, 'handle_bulk_actions_upload'], 1000, 3 );

			add_action( 'admin_init', [$this, 'add_media_settings'] );

			add_action( 'admin_footer', [$this, 'fixed_media_toolbar_javascript'] );

			add_filter( 'gettext', [$this, 'custom_rename_media_caption_label'], 20, 3 );

			add_action( 'admin_footer', [$this, 'custom_unyson_multi_upload_focus'] );
			
			add_action( 'admin_print_styles', array($this,'admin_styles') );
		}
	}

	public function admin_styles() {
		?>
		<style>
			.wp-core-ui .attachment:not(:has(.filename))::after {
				display: none;
			}
		</style>
		<?php
	}

	public function custom_unyson_multi_upload_focus() {
	    ?>
	    <script type="text/javascript">
	    jQuery(document).ready(function($) {
	        if (typeof wp === 'undefined' || typeof wp.media === 'undefined') return;

	        var originalWpMedia = wp.media;

	        wp.media = function(attributes) {
	            var frame = originalWpMedia(attributes);

	            frame.on('open', function() {
	                setTimeout(function() {
	                    var isUnyson = false;
	                    if (frame.modal && frame.modal.$el.hasClass('fw-option-type-multi-upload')) {
	                        isUnyson = true;
	                    } else {
	                        var $activeBtn = $(document.activeElement);
	                        if ($activeBtn.closest('.fw-option-type-multi-upload').length > 0) {
	                            isUnyson = true;
	                        }
	                    }
	                    if (!isUnyson) return;

	                    var content = frame.content.get();
	                    if (!content || !content.toolbar) return;

	                    var filtersView = content.toolbar.get('filters');
	                    if (!filtersView) return;

	                    if (!filtersView.filters['unyson_selected']) {
	                        
	                        filtersView.filters['unyson_selected'] = {
	                            text: '★ Ảnh đã chọn',
	                            props: {}, 
	                            priority: 10
	                        };

	                        filtersView.$el.append('<option value="unyson_selected">★ Ảnh đã chọn</option>');
	                        
	                        filtersView.change = function() {
	                            var filterValue = this.el.value; 
	                            var filter = this.filters[filterValue];
	                            if (!filter) return;

	                            // Kiểm tra xem trạng thái trước đó có phải đang kẹt ở Unyson không
	                            var isCurrentlyUnyson = (this.model.get('orderby') === 'post__in');

	                            if (filterValue === 'unyson_selected') {
	                                var selection = frame.state().get('selection');
	                                var selectedIds = selection ? selection.pluck('id') : [];
	                                var includeIds = selectedIds.length > 0 ? selectedIds : [-1];
	                                
	                                filter.props = {
	                                    include: includeIds,
	                                    orderby: 'post__in',
	                                    perPage: includeIds.length
	                                };
	                                
	                                // Áp dụng ngay bộ lọc của Unyson
	                                this.model.set(filter.props);

	                            } else {
	                                // Nếu người dùng chọn All, Image,...
	                                if (isCurrentlyUnyson) {
	                                    // 1. Âm thầm xóa bỏ các cấu hình mượn tạm của Unyson
	                                    this.model.unset('include', { silent: true });
	                                    this.model.unset('perPage', { silent: true });
	                                    this.model.unset('orderby', { silent: true });
	                                    
	                                    // 2. Nạp cấu hình gốc của WP (All, Image,...)
	                                    this.model.set(filter.props, { silent: true });
	                                    
	                                    // 3. BƯỚC QUYẾT ĐỊNH: Quát vào mặt Backbone buộc nó phải làm mới giao diện!
	                                    this.model.trigger('change');
	                                } else {
	                                    // Nếu chuyển đổi bình thường giữa All và Image thì để WP tự lo
	                                    this.model.set(filter.props);
	                                }
	                            }
	                        };

	                        filtersView.delegateEvents();
	                    }

	                    // AUTO-SELECT DEFAULT FILTER
	                    var currentSelection = frame.state().get('selection');
	                    var currentSelectedIds = currentSelection ? currentSelection.pluck('id') : [];
	                    
	                    if (currentSelectedIds.length > 0) {
	                        filtersView.$el.val('unyson_selected').trigger('change');
	                    } else {
	                        filtersView.$el.val('all').trigger('change');
	                    }

	                }, 50); 
	            });

	            return frame;
	        };

	        jQuery.extend(wp.media, originalWpMedia);
	    });
	    </script>
	    <?php
	}

	public function custom_rename_media_caption_label($translated_text, $text, $domain) {
		if ( $text === 'Caption' && $domain === 'default' ) {
            // Đổi thành nhãn bạn mong muốn
            $translated_text = 'Liên kết ngoài';
        }

        return $translated_text;
	}

	public function fixed_media_toolbar_javascript() {
	    $screen = get_current_screen();
	    if ( $screen && $screen->id === 'upload' ) {
	        ?>
	        <style>
	            .wp-filter-fixed-active {
	                position: fixed !important;
	                right: 20px !important; 
	                left: auto !important;  
	                margin-top: 0 !important; 
	                z-index: 99999 !important;
	                box-shadow: 0 4px 10px -2px rgba(0,0,0,0.1) !important;
	            }
	            @media screen and (max-width: 782px) {
	                .wp-filter-fixed-active {
	                    right: 10px !important;
	                }
	            }
	        </style>
	        <script type="text/javascript">
	        jQuery(document).ready(function($) {
	            setTimeout(function() {
	                var $filter = $('.upload-php .wp-filter');
	                
	                if ($filter.length) {
	                    var $placeholder = $('<div></div>').css({
	                        display: 'none',
	                        height: $filter.outerHeight(true) + 'px', 
	                        clear: 'both'
	                    });
	                    $filter.before($placeholder);

	                    var filterOffsetTop = $filter.offset().top;

	                    function updateToolbarPosition() {
	                        // CHỐNG XUNG ĐỘT: Nếu thanh filter có class 'media-toolbar-mode-select'
	                        // Hoặc nằm trong 1 thẻ có class đó (đề phòng cấu trúc DOM thay đổi)
	                        if ($filter.hasClass('media-toolbar-mode-select') || $filter.closest('.media-toolbar').hasClass('media-toolbar-mode-select')) {
	                            // Rút lui, trả lại trạng thái mặc định cho WP xử lý
	                            if ($filter.hasClass('wp-filter-fixed-active')) {
	                                $filter.removeClass('wp-filter-fixed-active').css({
	                                    'top': '', 
	                                    'width': ''
	                                });
	                                $placeholder.hide();
	                            }
	                            return; 
	                        }

	                        // Xử lý bình thường khi không có class xung đột
	                        var scrollTop = $(window).scrollTop();
	                        var adminBarHeight = $('#wpadminbar').height() || 32;

	                        if (scrollTop + adminBarHeight >= filterOffsetTop && filterOffsetTop > 0) {
	                            var contentWidth = $placeholder.parent().width();
	                            
	                            $filter.addClass('wp-filter-fixed-active').css({
	                                'top': adminBarHeight + 'px',
	                                'width': contentWidth + 'px'
	                            });
	                            $placeholder.show(); 
	                        } else {
	                            $filter.removeClass('wp-filter-fixed-active').css({
	                                'top': '',
	                                'width': ''
	                            });
	                            $placeholder.hide();
	                            
	                            if (!$filter.hasClass('wp-filter-fixed-active')) {
	                                filterOffsetTop = $filter.offset().top;
	                            }
	                        }
	                    }

	                    // Sự kiện cuộn trang
	                    $(window).on('scroll', updateToolbarPosition);

	                    // Sự kiện thay đổi kích thước cửa sổ
	                    $(window).on('resize', function() {
	                        if ($filter.hasClass('media-toolbar-mode-select')) return;
	                        
	                        if ($filter.hasClass('wp-filter-fixed-active')) {
	                            $filter.css('width', $placeholder.parent().width() + 'px');
	                        } else {
	                            filterOffsetTop = $filter.offset().top;
	                        }
	                    });

	                    // THEO DÕI SỰ THAY ĐỔI CLASS BẰNG MUTATION OBSERVER
	                    // Phương pháp này nhanh và chính xác hơn việc bắt sự kiện click
	                    var observer = new MutationObserver(function(mutations) {
	                        mutations.forEach(function(mutation) {
	                            if (mutation.attributeName === "class") {
	                                // Nếu WP vừa thêm hoặc bớt class, chạy lại hàm cập nhật vị trí
	                                if (!$filter.hasClass('wp-filter-fixed-active') && !$filter.hasClass('media-toolbar-mode-select')) {
	                                    filterOffsetTop = $filter.offset().top;
	                                }
	                                updateToolbarPosition();
	                            }
	                        });
	                    });
	                    
	                    // Kích hoạt theo dõi thuộc tính (attributes) của thẻ filter
	                    observer.observe($filter[0], { attributes: true });

	                    // Bắt sự kiện click vào nút Hủy/Chọn nhiều (phòng hờ cho observer)
	                    $(document).on('click', '.select-mode-toggle-button', function() {
	                        setTimeout(updateToolbarPosition, 50);
	                        if($filter.hasClass('media-toolbar-mode-select'))
	                        	$(window).scroll();
	                    });
	                }
	            }, 1000); 
	        });
	        </script>
	        <?php
	    }
	}

	public function add_media_settings() {
		
		//register setting to save the data
		register_setting( 'media', 'medium_large_size_w' );
		register_setting( 'media', 'medium_large_size_h' );

		register_setting( 'media', 'extra_large_size_w' );
		register_setting( 'media', 'extra_large_size_h' );

		//add a sample field to this section.
		add_settings_field(
			'medium_large_sizes',
			'Medium large',
			[$this, 'medium_large_sizes_html'],
			'media',
			'default'
		);

		add_settings_field(
			'extra_large_sizes',
			'Extra large',
			[$this, 'extra_large_sizes_html'],
			'media',
			'default'
		);
	}

	public function medium_large_sizes_html($args) {
		?>
		<fieldset>
			<label for="medium_large_size_w"><?php _e( 'Max Width' ); ?></label>
			<input name="medium_large_size_w" type="number" step="1" min="0" id="medium_large_size_w" value="<?php form_option( 'medium_large_size_w' ); ?>" class="small-text" />
			<br />
			<label for="medium_large_size_h"><?php _e( 'Max Height' ); ?></label>
			<input name="medium_large_size_h" type="number" step="1" min="0" id="medium_large_size_h" value="<?php form_option( 'medium_large_size_h' ); ?>" class="small-text" />
		</fieldset>
		<?php
	}

	public function extra_large_sizes_html($args) {
		?>
		<fieldset>
			<label for="extra_large_size_w"><?php _e( 'Max Width' ); ?></label>
			<input name="extra_large_size_w" type="number" step="1" min="0" id="extra_large_size_w" value="<?php form_option( 'extra_large_size_w' ); ?>" class="small-text" />
			<br />
			<label for="extra_large_size_h"><?php _e( 'Max Height' ); ?></label>
			<input name="extra_large_size_h" type="number" step="1" min="0" id="extra_large_size_h" value="<?php form_option( 'extra_large_size_h' ); ?>" class="small-text" />
		</fieldset>
		<?php
	}

	public function handle_bulk_actions_upload($redirect_to, $action_name, $post_ids) {
		

		return $redirect_to;
	}

	public function bulk_actions_upload($actions) {
			$actions['mcloud_regenerate_thumbnail'] = 'Rebuild Thumbnails';

			return $actions;
		}

	public function media_row_actions($actions, $post){
		if (strpos($post->post_mime_type, 'image') === 0) {
			$nonce = wp_create_nonce('media_cloud_regenerate_thumbnail');
			
			$newaction['mcloud_regenerate_thumbnail'] = '<a data-post-id="'.$post->ID.'" data-nonce="'.$nonce.'" class="mcloud-regenerate-thumbnail" href="#" title="Rebuild Thumbnails">Rebuild Thumbnails</a>';

			return array_merge($actions,$newaction);
		}

		return $actions;
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Media::instance();