<?php
/**
 * Cart page — item list and coupon row.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

$paperia_button_class = wc_wp_theme_get_element_class_name( 'button' );
$paperia_button_class = $paperia_button_class ? ' ' . $paperia_button_class : '';
$paperia_count        = WC()->cart->get_cart_contents_count();

do_action( 'woocommerce_before_cart' );
?>

<div class="paperia-cart">
	<div class="paperia-cart__layout">
		<form class="woocommerce-cart-form paperia-cart__form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
			<?php do_action( 'woocommerce_before_cart_table' ); ?>

			<div class="paperia-cart__toolbar">
				<p class="paperia-cart__count">
					<span class="paperia-cart__count-value"><?php echo esc_html( number_format_i18n( $paperia_count ) ); ?></span>
					<?php esc_html_e( 'کالا', 'paperia' ); ?>
				</p>

				<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
					<a class="paperia-cart__continue" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
						<span class="icon-ArrowRight" aria-hidden="true"></span>
						<?php esc_html_e( 'ادامه خرید', 'paperia' ); ?>
					</a>
				<?php endif; ?>
			</div>

			<div class="paperia-cart__panel">
				<?php do_action( 'woocommerce_before_cart_contents' ); ?>

				<ul class="paperia-cart__items woocommerce-cart-form__contents">
					<?php
					foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
						$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
						$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
						$visible    = apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key );

						if ( ! $_product instanceof WC_Product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! $visible ) {
							continue;
						}

						$cart_item_name = WC()->cart->get_item_product_name( $cart_item, $_product );
						$product_name   = apply_filters( 'woocommerce_cart_item_name', $cart_item_name, $cart_item, $cart_item_key );
						$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
						$item_class        = apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key );

						if ( $_product->is_sold_individually() ) {
							$min_quantity = 1;
							$max_quantity = 1;
						} else {
							$min_quantity = 1;
							$max_quantity = $_product->get_max_purchase_quantity();
						}

						$product_quantity = woocommerce_quantity_input(
							array(
								'input_name'   => "cart[{$cart_item_key}][qty]",
								'input_value'  => $cart_item['quantity'],
								'max_value'    => $max_quantity,
								'min_value'    => $min_quantity,
								'product_name' => $product_name,
							),
							$_product,
							false
						);
						?>
						<li class="paperia-cart-item woocommerce-cart-form__cart-item <?php echo esc_attr( $item_class ); ?>">
							<div class="product-thumbnail paperia-cart-item__media">
								<?php
								$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );

								if ( ! $product_permalink ) {
									echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								} else {
									printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								}
								?>
							</div>

							<div class="paperia-cart-item__main">
								<div class="paperia-cart-item__head">
									<div class="product-name paperia-cart-item__title">
										<?php
										if ( ! $product_permalink ) {
											echo wp_kses_post( $product_name );
										} else {
											echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $cart_item_name ), $cart_item, $cart_item_key ) );
										}

										do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );

										echo wc_get_formatted_cart_item_data( $cart_item, false, $cart_item_name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

										if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
											echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id ) );
										}
										?>
									</div>

									<div class="product-remove">
										<?php
										echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
											'woocommerce_cart_item_remove_link',
											sprintf(
												'<a role="button" href="%1$s" class="remove" aria-label="%2$s" data-product_id="%3$s" data-product_sku="%4$s"><span class="icon-TrashSimple" aria-hidden="true"></span></a>',
												esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
												esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $product_name ) ) ),
												esc_attr( $product_id ),
												esc_attr( $_product->get_sku() )
											),
											$cart_item_key
										);
										?>
									</div>
								</div>

								<p class="product-price paperia-cart-item__unit">
									<?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>

								<div class="paperia-cart-item__foot">
									<div class="product-quantity">
										<?php echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>

									<div class="product-subtotal paperia-cart-item__total">
										<?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
								</div>
							</div>
						</li>
						<?php
					}
					?>

				</ul>

				<?php do_action( 'woocommerce_cart_contents' ); ?>

				<div class="actions paperia-cart__actions">
					<?php if ( wc_coupons_enabled() ) : ?>
						<div class="coupon paperia-cart__coupon">
							<div class="paperia-cart__coupon-field">
								<label class="screen-reader-text" for="coupon_code"><?php esc_html_e( 'Coupon:', 'woocommerce' ); ?></label>
								<span class="paperia-cart__coupon-icon icon-Ticket" aria-hidden="true"></span>
								<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Coupon code', 'woocommerce' ); ?>" />
								<button type="submit" class="button<?php echo esc_attr( $paperia_button_class ); ?>" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>"><?php esc_html_e( 'Apply coupon', 'woocommerce' ); ?></button>
							</div>
							<?php do_action( 'woocommerce_cart_coupon' ); ?>
						</div>
					<?php endif; ?>

					<button type="submit" class="button paperia-cart__update<?php echo esc_attr( $paperia_button_class ); ?>" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>"><?php esc_html_e( 'Update cart', 'woocommerce' ); ?></button>

					<?php do_action( 'woocommerce_cart_actions' ); ?>
					<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
				</div>

				<?php do_action( 'woocommerce_after_cart_contents' ); ?>
			</div>

			<?php do_action( 'woocommerce_after_cart_table' ); ?>
		</form>

		<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

		<div class="cart-collaterals paperia-cart__aside">
			<?php do_action( 'woocommerce_cart_collaterals' ); ?>
		</div>
	</div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
