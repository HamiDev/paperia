<?php
/**
 * Cross-sells, rendered with the theme product cards.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package Paperia
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! $cross_sells ) {
	return;
}

$paperia_heading = apply_filters( 'woocommerce_product_cross_sells_products_heading', __( 'You may be interested in&hellip;', 'woocommerce' ) );
?>

<div class="cross-sells">
	<?php
	get_template_part(
		'template-parts/components/product',
		'grid',
		array(
			'products' => $cross_sells,
			'heading'  => is_string( $paperia_heading ) ? $paperia_heading : '',
			'label_id' => 'cart-cross-sells-title',
		)
	);
	?>
</div>

<?php
wp_reset_postdata();
