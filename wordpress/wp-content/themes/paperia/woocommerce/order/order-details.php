<?php
/**
 * Order details — item list and summary, laid out like the cart.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 10.9.0
 *
 * @var bool $show_downloads Controls whether the downloads table should be rendered.
 */

defined( 'ABSPATH' ) || exit;

$order = wc_get_order( $order_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

if ( ! $order ) {
	return;
}

$order_items        = $order->get_items( apply_filters( 'woocommerce_purchase_order_item_types', 'line_item' ) );
$show_purchase_note = $order->has_status( apply_filters( 'woocommerce_purchase_note_order_statuses', array( 'completed', 'processing' ) ) );
$downloads          = $order->get_downloadable_items();
$actions            = array_filter(
	wc_get_account_orders_actions( $order ),
	function ( $key ) {
		return 'view' !== $key;
	},
	ARRAY_FILTER_USE_KEY
);

// True for the order owner, including a guest order viewed by a guest (user ID 0).
$show_customer_details = $order->get_user_id() === get_current_user_id();

if ( $show_downloads ) {
	wc_get_template(
		'order/order-downloads.php',
		array(
			'downloads'  => $downloads,
			'show_title' => true,
		)
	);
}
?>
<section class="woocommerce-order-details paperia-order">
	<?php do_action( 'woocommerce_order_details_before_order_table', $order ); ?>

	<div class="paperia-order-detail paperia-order-panel">
		<h2 class="woocommerce-order-details__title paperia-order__title"><?php esc_html_e( 'Order details', 'woocommerce' ); ?></h2>

				<table class="woocommerce-table woocommerce-table--order-details shop_table order_details paperia-order__items">
					<tbody>
						<?php
						do_action( 'woocommerce_order_details_before_order_table_items', $order );

						foreach ( $order_items as $item_id => $item ) {
							$product = $item->get_product();

							wc_get_template(
								'order/order-details-item.php',
								array(
									'order'              => $order,
									'item_id'            => $item_id,
									'item'               => $item,
									'show_purchase_note' => $show_purchase_note,
									'purchase_note'      => $product ? $product->get_purchase_note() : '',
									'product'            => $product,
								)
							);
						}

						do_action( 'woocommerce_order_details_after_order_table_items', $order );
						?>
					</tbody>
				</table>

				<?php if ( $order->get_customer_note() ) : ?>
					<div class="paperia-order__note">
						<h3 class="paperia-order__note-title"><?php esc_html_e( 'Note:', 'woocommerce' ); ?></h3>
						<div class="paperia-order__note-text">
							<?php
							$customer_note = wc_wptexturize_order_note( $order->get_customer_note() );
							echo wp_kses( nl2br( $customer_note ), array( 'br' => array() ) );
							?>
						</div>
					</div>
				<?php endif; ?>
	</div>

	<div class="paperia-order__split">
		<aside class="paperia-order-summary paperia-order-panel">
			<h2 class="paperia-order-summary__title"><?php esc_html_e( 'خلاصه سفارش', 'paperia' ); ?></h2>

			<table cellspacing="0" class="shop_table shop_table_responsive paperia-order-summary__table">
				<tbody>
					<?php foreach ( $order->get_order_item_totals() as $key => $total ) : ?>
						<tr class="paperia-order-summary__row paperia-order-summary__row--<?php echo esc_attr( sanitize_html_class( $key ) ); ?><?php echo 'order_total' === $key ? ' order-total' : ''; ?>">
							<th scope="row"><?php echo esc_html( $total['label'] ); ?></th>
							<td><?php echo wp_kses_post( $total['value'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<?php if ( ! empty( $actions ) ) : ?>
				<div class="paperia-order-summary__actions">
					<?php
					$wp_button_class = wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '';
					foreach ( $actions as $key => $action ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						if ( empty( $action['aria-label'] ) ) {
							/* translators: %1$s Action name, %2$s Order number. */
							$action_aria_label = sprintf( __( '%1$s order number %2$s', 'woocommerce' ), $action['name'], $order->get_order_number() );
						} else {
							$action_aria_label = $action['aria-label'];
						}

						echo '<a href="' . esc_url( $action['url'] ) . '" class="woocommerce-button' . esc_attr( $wp_button_class ) . ' button ' . sanitize_html_class( $key ) . ' order-actions-button" aria-label="' . esc_attr( $action_aria_label ) . '">' . esc_html( $action['name'] ) . '</a>';
						unset( $action_aria_label );
					}
					?>
				</div>
			<?php endif; ?>
		</aside>

			<?php
			if ( $show_customer_details ) {
				wc_get_template( 'order/order-details-customer.php', array( 'order' => $order ) );
			}
			?>
	</div>

	<div class="paperia-order__extra">
		<?php do_action( 'woocommerce_order_details_after_order_table', $order ); ?>
	</div>
</section>

<?php
/**
 * Action hook fired after the order details.
 *
 * @since 4.4.0
 * @param WC_Order $order Order data.
 */
do_action( 'woocommerce_after_order_details', $order );
