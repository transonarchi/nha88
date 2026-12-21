<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

?>
<div class="fw-shortcode-links">
	<?php
	if($atts['links']) {
		?>
		<div class="links d-flex flex-wrap justify-content-center align-items-center parallax-content" data-parallax="parallax">
		<?php
		foreach($atts['links'] as $key => $value) {
			if($key>0) {
			?>
			<span class="sep d-none d-sm-block mx-3"><?=esc_html($atts['sep'])?></span>
			<?php
			}
			?>
			<a class="link d-block<?php echo ($value['popup']==='yes')?' popup':''; ?>" style="<?php echo ($value['url']) ? '' : 'cursor: default;'; ?>" href="<?php echo ($value['url']) ? $value['url'] : 'javascript:;'; ?>">
				<?php echo esc_html($value['title']); ?>
			</a>
			<?php
		}
		?>
		</div>
		<?php
	}
	?>
</div>
<?php
