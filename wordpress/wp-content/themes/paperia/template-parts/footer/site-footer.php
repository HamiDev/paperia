<?php
/**
 * Site footer chrome.
 *
 * Brand + phone, product categories, useful links, and Enamad.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer" role="contentinfo">
	<div class="site-footer__inner">
		<div class="site-footer__grid">
			<?php get_template_part( 'template-parts/footer/brand' ); ?>
			<?php get_template_part( 'template-parts/footer/categories' ); ?>
			<?php get_template_part( 'template-parts/footer/links' ); ?>
			<?php get_template_part( 'template-parts/footer/enamad' ); ?>
		</div>

		<?php get_template_part( 'template-parts/footer/bottom' ); ?>
	</div>
</footer>
