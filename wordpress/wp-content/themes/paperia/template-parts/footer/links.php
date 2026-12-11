<?php
/**
 * Footer useful links from the Footer Menu location.
 *
 * Falls back to key site pages when no menu is assigned.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$paperia_has_menu = has_nav_menu( 'footer' );
$paperia_fallback = array();

if ( ! $paperia_has_menu ) {
	$paperia_candidates = array(
		array(
			'path'  => 'shop',
			'label' => __( 'فروشگاه', 'paperia' ),
			'url'   => paperia_get_shop_url(),
		),
		array(
			'path'  => 'about-us',
			'label' => __( 'درباره ما', 'paperia' ),
			'url'   => '',
		),
		array(
			'path'  => 'about-us-3',
			'label' => __( 'درباره ما', 'paperia' ),
			'url'   => '',
		),
		array(
			'path'  => 'contact-us',
			'label' => __( 'تماس با ما', 'paperia' ),
			'url'   => paperia_get_contact_page_url(),
		),
		array(
			'path'  => 'blog',
			'label' => __( 'وبلاگ', 'paperia' ),
			'url'   => '',
		),
		array(
			'path'  => 'namdar-paper-franchise',
			'label' => __( 'اعطای نمایندگی', 'paperia' ),
			'url'   => '',
		),
	);

	$paperia_seen_labels = array();

	foreach ( $paperia_candidates as $paperia_item ) {
		$url = $paperia_item['url'];

		if ( '' === $url && '' !== $paperia_item['path'] ) {
			$page = get_page_by_path( $paperia_item['path'] );
			if ( $page instanceof WP_Post ) {
				$url = get_permalink( $page );
			}
		}

		if ( ! is_string( $url ) || '' === $url ) {
			continue;
		}

		if ( isset( $paperia_seen_labels[ $paperia_item['label'] ] ) ) {
			continue;
		}

		$paperia_seen_labels[ $paperia_item['label'] ] = true;
		$paperia_fallback[]                            = array(
			'label' => $paperia_item['label'],
			'url'   => $url,
		);
	}

	if ( empty( $paperia_fallback ) ) {
		return;
	}
}
?>
<section class="site-footer__col site-footer__col--links" aria-labelledby="site-footer-links-title">
	<h2 id="site-footer-links-title" class="site-footer__heading"><?php esc_html_e( 'لینک‌های مفید', 'paperia' ); ?></h2>
	<?php if ( $paperia_has_menu ) : ?>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'site-footer__menu',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		?>
	<?php else : ?>
		<ul class="site-footer__menu">
			<?php foreach ( $paperia_fallback as $paperia_link ) : ?>
				<li>
					<a href="<?php echo esc_url( $paperia_link['url'] ); ?>">
						<?php echo esc_html( $paperia_link['label'] ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
