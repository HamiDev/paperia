<?php
/**
 * Order item — cart-style row with image, unit price, quantity, and line total.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 5.2.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
	return;
}

$is_visible        = $product && $product->is_visible();
$product_permalink = apply_filters( 'woocommerce_order_item_permalink', $is_visible ? $product->get_permalink( $item ) : '', $item, $order );
$qty               = $item->get_quantity();
$refunded_qty      = $order->get_qty_refunded_for_item( $item_id );

if ( $refunded_qty ) {
	$qty_display = '<del>' . esc_html( $qty ) . '</del> <ins>' . esc_html( $qty - ( $refunded_qty * -1 ) ) . '</ins>';
} else {
	$qty_display = esc_html( $qty );
}

$thumbnail = $product ? $product->get_image( 'woocommerce_thumbnail' ) : wc_placeholder_img( 'woocommerce_thumbnail' );
$inc_tax   = 'incl' === get_option( 'woocommerce_tax_display_cart' );
?>
<tr class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'paperia-order-item woocommerce-table__line-item order_item', $item, $order ) ); ?>">

	<td class="paperia-order-item__media product-thumbnail">
		<?php
		if ( ! $product_permalink ) {
			echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</td>

	<td class="paperia-order-item__main">
		<div class="paperia-order-item__head">
			<div class="paperia-order-item__title product-name">
				<?php
				echo wp_kses_post( apply_filters( 'woocommerce_order_item_name', $product_permalink ? sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $item->get_name() ) : $item->get_name(), $item, $is_visible ) );

				do_action( 'woocommerce_order_item_meta_start', $item_id, $item, $order, false );

				wc_display_item_meta( $item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

				do_action( 'woocommerce_order_item_meta_end', $item_id, $item, $order, false );
				?>
			</div>

			<span class="paperia-order-item__calc">
				<span class="paperia-order-item__unit">
					<?php
					echo wp_kses_post(
						wc_price(
							$order->get_item_subtotal( $item, $inc_tax ),
							array( 'currency' => $order->get_currency() )
						)
					);
					?>
				</span>
				<?php
				echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'woocommerce_order_item_quantity_html',
					'<strong class="product-quantity paperia-order-item__qty"><span class="screen-reader-text">' . esc_html__( 'Quantity', 'woocommerce' ) . '</span>&times;&nbsp;' . $qty_display . '</strong>',
					$item
				);
				?>
			</span>
		</div>

		<div class="paperia-order-item__foot">
			<div class="paperia-order-item__total product-total">
				<?php echo $order->get_formatted_line_subtotal( $item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>

		<?php if ( $show_purchase_note && $purchase_note ) : ?>
			<div class="paperia-order-item__note product-purchase-note">
				<?php echo wpautop( do_shortcode( wp_kses_post( $purchase_note ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</td>

</tr>
