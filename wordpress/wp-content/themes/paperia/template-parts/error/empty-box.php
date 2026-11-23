<?php
/**
 * Open, empty Namdar A4 carton.
 *
 * Decorative. The readable 404 message lives beside this illustration.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="error-404__scene">
	<div class="ream" aria-hidden="true">
		<div class="ream__box">
			<div class="ream__wall ream__wall--front">
				<div class="ream__skin ream__skin--out">
					<?php
					get_template_part(
						'template-parts/error/ream',
						'brand',
						array(
							'id' => 'front',
						)
					);
					?>
					<p class="ream-face__title">Multi purpose A4 paper</p>
					<p class="ream-face__note"><?php echo esc_html( 'bio-degradable, wood-free & safe for the environment.' ); ?></p>
					<div class="ream-seal">
						<span class="ream-seal__edge"></span>
						<span class="ream-seal__text">
							<?php echo esc_html( 'Specially' ); ?><br>
							<?php echo esc_html( 'suitable for' ); ?><br>
							<?php echo esc_html( 'color copy' ); ?>
						</span>
					</div>
				</div>
				<div class="ream__skin ream__skin--in"></div>
			</div>

			<div class="ream__wall ream__wall--back">
				<div class="ream__skin ream__skin--out"></div>
				<div class="ream__skin ream__skin--in"></div>
				<div class="ream__hinge">
					<div class="ream__lid">
						<div class="ream__lid-outer">
							<?php
							get_template_part(
								'template-parts/error/ream',
								'brand',
								array(
									'id' => 'lid',
								)
							);
							?>
						</div>
						<div class="ream__lid-inner"></div>
					</div>
				</div>
			</div>

			<div class="ream__wall ream__wall--left">
				<div class="ream__skin ream__skin--out">
					<?php
					get_template_part(
						'template-parts/error/ream',
						'brand',
						array(
							'id' => 'side',
						)
					);
					?>
					<p class="ream-side__meta">80 g &middot; A4</p>
				</div>
				<div class="ream__skin ream__skin--in"></div>
			</div>

			<div class="ream__wall ream__wall--right">
				<div class="ream__skin ream__skin--out"></div>
				<div class="ream__skin ream__skin--in"></div>
			</div>

			<div class="ream__floor">
				<div class="ream__floor-face">
					<span class="ream__ghost"></span>
					<p class="ream__code">404</p>
				</div>
			</div>
		</div>
	</div>
	<div class="ream-shadow" aria-hidden="true"></div>
</div>
