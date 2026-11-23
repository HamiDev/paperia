<?php
/**
 * Checkout form — billing details beside the order summary.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo '<p class="paperia-checkout-gate paperia-checkout-panel">' . esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) ) . '</p>';
	return;
}

$paperia_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout paperia-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">

	<div class="paperia-checkout__toolbar">
		<p class="paperia-checkout__count">
			<span class="paperia-checkout__count-value"><?php echo esc_html( number_format_i18n( $paperia_count ) ); ?></span>
			<?php esc_html_e( 'کالا', 'paperia' ); ?>
		</p>

		<a class="paperia-checkout__back" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
			<span class="icon-ArrowRight" aria-hidden="true"></span>
			<?php esc_html_e( 'بازگشت به سبد خرید', 'paperia' ); ?>
		</a>
	</div>

	<div class="paperia-checkout__layout">
		<div class="paperia-checkout__main">
			<?php if ( $checkout->get_checkout_fields() ) : ?>

				<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

				<div class="col2-set paperia-checkout-panel" id="customer_details">
					<div class="col-1">
						<?php do_action( 'woocommerce_checkout_billing' ); ?>
					</div>

					<div class="col-2">
						<?php do_action( 'woocommerce_checkout_shipping' ); ?>
					</div>
				</div>

				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

			<?php endif; ?>
		</div>

		<aside class="paperia-checkout__aside">
			<div class="paperia-checkout-summary">
				<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

				<h2 id="order_review_heading" class="paperia-checkout-summary__title"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h2>

				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action( 'woocommerce_checkout_order_review' ); ?>
				</div>

				<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
			</div>
		</aside>
	</div>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
