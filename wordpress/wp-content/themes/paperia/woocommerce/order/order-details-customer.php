<?php
/**
 * Order customer details — billing and shipping cards.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 8.7.0
 */

defined( 'ABSPATH' ) || exit;

$show_shipping = ! wc_ship_to_billing_address_only() && $order->needs_shipping_address();
?>
<section class="woocommerce-customer-details paperia-order-addresses<?php echo $show_shipping ? ' paperia-order-addresses--split' : ''; ?>">

	<section class="woocommerce-column woocommerce-column--1 woocommerce-column--billing-address paperia-order-address paperia-order-panel">
		<h2 class="woocommerce-column__title paperia-order-address__title"><?php esc_html_e( 'Billing address', 'woocommerce' ); ?></h2>

		<address class="paperia-order-address__body">
			<?php echo wp_kses_post( $order->get_formatted_billing_address( esc_html__( 'N/A', 'woocommerce' ) ) ); ?>
		</address>

		<?php if ( $order->get_billing_phone() ) : ?>
			<p class="woocommerce-customer-details--phone paperia-order-address__line">
				<span class="icon-Phone" aria-hidden="true"></span>
				<span class="paperia-order-address__value"><?php echo esc_html( $order->get_billing_phone() ); ?></span>
			</p>
		<?php endif; ?>

		<?php if ( $order->get_billing_email() ) : ?>
			<p class="woocommerce-customer-details--email paperia-order-address__line">
				<span class="icon-EnvelopeSimple" aria-hidden="true"></span>
				<a class="paperia-order-address__value" href="<?php echo esc_url( 'mailto:' . sanitize_email( $order->get_billing_email() ) ); ?>"><?php echo esc_html( $order->get_billing_email() ); ?></a>
			</p>
		<?php endif; ?>

		<?php
		/**
		 * Action hook fired after an address in the order customer details.
		 *
		 * @since 8.7.0
		 * @param string   $address_type Type of address (billing or shipping).
		 * @param WC_Order $order        Order object.
		 */
		do_action( 'woocommerce_order_details_after_customer_address', 'billing', $order );
		?>
	</section>

	<?php if ( $show_shipping ) : ?>
		<section class="woocommerce-column woocommerce-column--2 woocommerce-column--shipping-address paperia-order-address paperia-order-panel">
			<h2 class="woocommerce-column__title paperia-order-address__title"><?php esc_html_e( 'Shipping address', 'woocommerce' ); ?></h2>

			<address class="paperia-order-address__body">
				<?php echo wp_kses_post( $order->get_formatted_shipping_address( esc_html__( 'N/A', 'woocommerce' ) ) ); ?>
			</address>

			<?php if ( $order->get_shipping_phone() ) : ?>
				<p class="woocommerce-customer-details--phone paperia-order-address__line">
					<span class="icon-Phone" aria-hidden="true"></span>
					<span class="paperia-order-address__value"><?php echo esc_html( $order->get_shipping_phone() ); ?></span>
				</p>
			<?php endif; ?>

			<?php
			/**
			 * Action hook fired after an address in the order customer details.
			 *
			 * @since 8.7.0
			 * @param string   $address_type Type of address (billing or shipping).
			 * @param WC_Order $order        Order object.
			 */
			do_action( 'woocommerce_order_details_after_customer_address', 'shipping', $order );
			?>
		</section>
	<?php endif; ?>

	<?php do_action( 'woocommerce_order_details_after_customer_details', $order ); ?>

</section>
