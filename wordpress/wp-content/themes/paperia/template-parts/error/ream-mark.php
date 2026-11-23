<?php
/**
 * Tricolor N from the Namdar carton wordmark.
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

$paperia_clip_id = 'ream-mark-' . $paperia_mark_id;
?>
<svg class="ream-mark" viewBox="0 0 40 48" aria-hidden="true" focusable="false">
	<defs>
		<clipPath id="<?php echo esc_attr( $paperia_clip_id ); ?>">
			<path d="M3.2 46.8V4.8h8.6L27.2 31.4V4.8h9.6v42H28.2L12.8 20.2v26.6H3.2z" />
		</clipPath>
	</defs>
	<g clip-path="url(#<?php echo esc_attr( $paperia_clip_id ); ?>)">
		<rect width="15.5" height="48" fill="#0f5c2c" />
		<rect x="15.5" width="10.5" height="48" fill="#f4efe4" />
		<rect x="26" width="14" height="48" fill="#d6453d" />
	</g>
</svg>
