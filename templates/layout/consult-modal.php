<?php
/**
 * @var array{projects: list<Nha88\Model\Project>} $args
 */

declare(strict_types=1);

use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;
?>
<div class="modal" id="consult-modal" role="dialog" aria-modal="true" aria-labelledby="consult-title" hidden>
	<div class="modal-box">
		<button class="modal-close" type="button" aria-label="Đóng">×</button>
		<h3 id="consult-title">Nhận tư vấn &amp; báo giá</h3>
		<p class="muted" style="font-size:15px">Để lại số điện thoại, kiến trúc sư sẽ gọi lại trong 30 phút (giờ hành chính).</p>
		<div class="modal-context" hidden></div>
		<?php Template::partial( 'form/consult', [ 'variant' => 'modal', 'projects' => $args['projects'] ] ); ?>
	</div>
</div>
