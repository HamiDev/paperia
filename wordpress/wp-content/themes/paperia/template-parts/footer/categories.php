<?php
/**
 * Footer product category links.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'paperia_get_shop_categories' ) ) {
	return;
}

$paperia_categories = array_slice( paperia_get_shop_categories(), 0, 6 );

if ( empty( $paperia_categories ) ) {
	return;
}
?>
<section class="site-footer__col site-footer__col--cats" aria-labelledby="site-footer-cats-title">
	<h2 id="site-footer-cats-title" class="site-footer__heading"><?php esc_html_e( 'دسته‌بندی محصولات', 'paperia' ); ?></h2>
	<ul class="site-footer__menu">
		<?php foreach ( $paperia_categories as $paperia_term ) : ?>
			<?php
			$paperia_term_link = get_term_link( $paperia_term );
			if ( is_wp_error( $paperia_term_link ) ) {
				continue;
			}
			?>
			<li>
				<a href="<?php echo esc_url( $paperia_term_link ); ?>">
					<?php echo esc_html( $paperia_term->name ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
