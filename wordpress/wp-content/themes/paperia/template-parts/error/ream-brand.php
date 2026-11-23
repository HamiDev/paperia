<?php
/**
 * Namdar wordmark lockup used on the carton faces.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$paperia_mark_id = 'front';

if ( isset( $args['id'] ) && is_string( $args['id'] ) ) {
	$paperia_mark_id = sanitize_html_class( $args['id'] );
}
?>
<span class="ream-brand">
	<?php
	get_template_part(
		'template-parts/error/ream',
		'mark',
		array(
			'id' => $paperia_mark_id,
		)
	);
	?>
	<span class="ream-brand__name">AMDAR</span>
	<sup class="ream-brand__tm">TM</sup>
</span>
