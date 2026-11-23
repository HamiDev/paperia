<?php
/**
 * Single product card (WooCommerce-aware).
 *
 * Expects $args['product'] as a WC_Product when WooCommerce is active.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$paperia_product = isset( $args['product'] ) ? $args['product'] : null;

if ( ! $paperia_product || ! is_a( $paperia_product, 'WC_Product' ) ) {
	return;
}

$paperia_permalink = $paperia_product->get_permalink();
$paperia_name      = $paperia_product->get_name();
$paperia_image_id  = $paperia_product->get_image_id();
$paperia_regular   = $paperia_product->get_regular_price();
$paperia_sale      = $paperia_product->get_sale_price();
$paperia_on_sale   = $paperia_product->is_on_sale() && '' !== $paperia_sale && '' !== $paperia_regular;
$paperia_discount  = paperia_get_sale_percent( $paperia_product );

/*
 * A plain add-to-cart URL reloads the catalog and the browser returns to the top.
 * WooCommerce's archive script adds the product in place when these classes are present.
 */
$paperia_ajax_cart = $paperia_product->supports( 'ajax_add_to_cart' )
	&& 'yes' === get_option( 'woocommerce_enable_ajax_add_to_cart' );

$paperia_cart_classes = array( 'button', 'product-card__cart' );

if ( $paperia_ajax_cart ) {
	$paperia_cart_classes[] = 'add_to_cart_button';
	$paperia_cart_classes[] = 'ajax_add_to_cart';
	$paperia_cart_classes[] = 'product_type_' . $paperia_product->get_type();
}
?>
<article class="product-card">
	<a class="product-card__media" href="<?php echo esc_url( $paperia_permalink ); ?>">
		<?php if ( $paperia_image_id ) : ?>
			<?php
			echo wp_get_attachment_image(
				$paperia_image_id,
				'woocommerce_thumbnail',
				false,
				array(
					'class'   => 'product-card__image',
					'loading' => 'lazy',
					'alt'     => esc_attr( $paperia_name ),
				)
			);
			?>
		<?php else : ?>
			<span class="product-card__placeholder" aria-hidden="true"></span>
		<?php endif; ?>
	</a>

	<div class="product-card__body">
		<h3 class="product-card__title">
			<a href="<?php echo esc_url( $paperia_permalink ); ?>"><?php echo esc_html( $paperia_name ); ?></a>
		</h3>

		<div class="product-card__pricing">
			<?php if ( $paperia_on_sale ) : ?>
				<span class="product-card__price product-card__price--sale">
					<?php echo wp_kses_post( wc_price( $paperia_sale ) ); ?>
				</span>
				<div class="product-card__offer">
					<span class="product-card__price product-card__price--regular">
						<?php echo wp_kses_post( wc_price( $paperia_regular ) ); ?>
					</span>
					<?php if ( $paperia_discount > 0 ) : ?>
						<span class="product-card__badge"><?php echo esc_html( $paperia_discount . '%' ); ?></span>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<span class="product-card__price product-card__price--sale">
					<?php echo wp_kses_post( $paperia_product->get_price_html() ); ?>
				</span>
			<?php endif; ?>
		</div>

		<?php if ( $paperia_product->is_purchasable() && $paperia_product->is_in_stock() ) : ?>
			<?php
			$paperia_cart_attrs = array(
				'data-quantity'    => '1',
				'data-product_id'  => (string) $paperia_product->get_id(),
				'data-product_sku' => $paperia_product->get_sku(),
			);

			if ( $paperia_ajax_cart ) {
				if ( is_callable( array( $paperia_product, 'add_to_cart_success_message' ) ) ) {
					$paperia_cart_attrs['data-success_message'] = wp_strip_all_tags( $paperia_product->add_to_cart_success_message() );
				}

				$paperia_cart_attrs['rel']  = 'nofollow';
				$paperia_cart_attrs['role'] = 'button';
			}
			?>
			<a
				class="<?php echo esc_attr( implode( ' ', $paperia_cart_classes ) ); ?>"
				href="<?php echo esc_url( $paperia_product->add_to_cart_url() ); ?>"
				<?php echo wc_implode_html_attributes( $paperia_cart_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wc_implode_html_attributes() escapes each value. ?>
			>
				<span class="icon-ShoppingCartSimple" aria-hidden="true"></span>
				<?php esc_html_e( 'افزودن به سبد', 'paperia' ); ?>
			</a>
		<?php else : ?>
			<a class="button product-card__cart" href="<?php echo esc_url( $paperia_permalink ); ?>">
				<?php esc_html_e( 'مشاهده محصول', 'paperia' ); ?>
			</a>
		<?php endif; ?>
	</div>
</article>
