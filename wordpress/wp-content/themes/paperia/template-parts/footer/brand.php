<?php
/**
 * Footer brand column: logo, title, slogan, and sales phone.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$paperia_tagline    = get_bloginfo( 'description', 'display' );
$paperia_phone      = paperia_get_contact_phone();
$paperia_phone_href = paperia_get_contact_phone_href( $paperia_phone );
?>
<section class="site-footer__brand" aria-labelledby="site-footer-brand-title">
	<a class="site-footer__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<?php echo paperia_get_brand_logo_html( 'site-footer__logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
	</a>

	<h2 id="site-footer-brand-title" class="site-footer__brand-name"><?php bloginfo( 'name' ); ?></h2>

	<?php if ( is_string( $paperia_tagline ) && '' !== $paperia_tagline ) : ?>
		<p class="site-footer__tagline"><?php echo esc_html( $paperia_tagline ); ?></p>
	<?php else : ?>
		<p class="site-footer__tagline">
			<?php esc_html_e( 'تولید و عرضه کاغذ، تحریر و ملزومات چاپ با کیفیت رقابتی.', 'paperia' ); ?>
		</p>
	<?php endif; ?>

	<?php if ( $paperia_phone && $paperia_phone_href ) : ?>
		<ul class="site-footer__contact">
			<li>
				<span class="icon-Phone" aria-hidden="true"></span>
				<div class="site-footer__contact-text">
					<span class="site-footer__contact-label"><?php esc_html_e( 'واحد فروش', 'paperia' ); ?></span>
					<a href="<?php echo esc_url( $paperia_phone_href ); ?>"><?php echo esc_html( $paperia_phone ); ?></a>
				</div>
			</li>
		</ul>
	<?php endif; ?>
</section>
