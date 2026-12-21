<?php
namespace HomeViet;

class Query {

	private static $instance = null;

	private function __construct() {

		add_filter( 'posts_clauses', [$this, 'post_name_search'], 10, 2 );

	}

	public function post_name_search($pieces, $wp_query) {

		if($wp_query->get('post_type', '')=='post' && $wp_query->get('s')!='' ) {
			global $wpdb;

			/*
			 * Trước đây ghép thẳng từ khoá vào SQL ("... LIKE '%{$word}%'") => rủi ro SQL injection
			 * (chỉ đỡ được nhờ WordPress tự thêm \ vào $_GET). Giờ: esc_like() + $wpdb->prepare().
			 * prepare() tự đổi % thành placeholder escape giống mệnh đề tìm kiếm của WP, nên str_replace bên dưới vẫn khớp.
			 */
			$keywords        = preg_split( '/\s+/', trim( wp_unslash( (string) $wp_query->get('s') ) ), -1, PREG_SPLIT_NO_EMPTY );
			$escaped_percent = $wpdb->placeholder_escape();
			$query           = "";

			if($keywords) {
				$likes = [];
				foreach ($keywords as $word) {
					$likes[] = $wpdb->prepare( "{$wpdb->posts}.post_name LIKE %s", '%' . $wpdb->esc_like( $word ) . '%' );
				}
				$query = '(' . implode( ' OR ', $likes ) . ') OR ';
			}

			if ( ! empty( $query ) ) { // append necessary WHERE and JOIN options.
				$pieces['where'] = str_replace( "((({$wpdb->posts}.post_title LIKE '{$escaped_percent}", "(({$query} ({$wpdb->posts}.post_title LIKE '{$escaped_percent}", $pieces['where'] );

				$pieces['orderby'] = "{$wpdb->posts}.post_name DESC,".$pieces['orderby'];
			}

			$pieces['distinct'] = "DISTINCT";
			//debug_log($pieces);
		}

		return $pieces;
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}
Query::instance();