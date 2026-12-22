<?php
/**
 * @var array{title: string, estimate: Nha88\Model\Estimate} $args
 */

declare(strict_types=1);

use Nha88\Support\Money;

defined( 'ABSPATH' ) || exit;
?>
<div class="estimate">
	<h3><?php echo esc_html( $args['title'] ); ?></h3>
	<?php if ( $args['estimate']->price ) : ?>
		<p class="price"><?php echo esc_html( Money::vnd( $args['estimate']->price ) ); ?></p>
	<?php endif; ?>
	<?php if ( $args['estimate']->lines ) : ?>
		<ul>
			<?php foreach ( $args['estimate']->lines as $nha88_line ) : ?>
				<li><?php echo esc_html( $nha88_line ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
