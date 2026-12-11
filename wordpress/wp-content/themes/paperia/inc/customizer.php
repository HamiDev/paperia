<?php
/**
 * Theme Customizer settings.
 *
 * Contact details are stored as theme mods. The free ACF plugin has no
 * options pages, so Appearance → Customize is the place to edit them.
 *
 * @package Paperia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register contact settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function paperia_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'paperia_contact',
		array(
			'title'    => __( 'Contact', 'paperia' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'paperia_contact_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'paperia_contact_email',
		array(
			'label'       => __( 'Email', 'paperia' ),
			'description' => __( 'Shown on the contact page and in the footer.', 'paperia' ),
			'section'     => 'paperia_contact',
			'type'        => 'email',
		)
	);

	$wp_customize->add_setting(
		'paperia_contact_phone',
		array(
			'default'           => '021-88521241',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'paperia_contact_phone',
		array(
			'label'   => __( 'Sales phone', 'paperia' ),
			'section' => 'paperia_contact',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'paperia_contact_address',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'paperia_contact_address',
		array(
			'label'       => __( 'Address', 'paperia' ),
			'description' => __( 'Shown in the site footer.', 'paperia' ),
			'section'     => 'paperia_contact',
			'type'        => 'text',
		)
	);

	$wp_customize->add_section(
		'paperia_social',
		array(
			'title'    => __( 'Social Links', 'paperia' ),
			'priority' => 35,
		)
	);

	$social_fields = array(
		'paperia_social_instagram' => __( 'Instagram URL', 'paperia' ),
		'paperia_social_telegram'  => __( 'Telegram URL', 'paperia' ),
		'paperia_social_linkedin'  => __( 'LinkedIn URL', 'paperia' ),
		'paperia_social_whatsapp'  => __( 'WhatsApp URL', 'paperia' ),
	);

	foreach ( $social_fields as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'paperia_social',
				'type'    => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'paperia_customize_register' );
