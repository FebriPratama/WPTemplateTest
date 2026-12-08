<?php
/**
 * Settings for the shared header, footer, and registration.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Limit the adjustable demonstration delay to a small range in milliseconds.
 *
 * @param mixed $value Configured duration.
 */
function fresh_consultant_sanitize_skeleton_delay( $value ) {
	return is_numeric( $value ) ? max( 0, min( 3000, (int) $value ) ) : 850;
}

function fresh_consultant_skeleton_delay() {
	return fresh_consultant_sanitize_skeleton_delay( get_theme_mod( 'fresh_skeleton_delay', 850 ) );
}

function fresh_consultant_customize( $settings ) {
	$settings->add_section( 'fresh_company', array( 'title' => __( 'Fresh Consultant', 'fresh-consultant' ), 'priority' => 35 ) );

	$settings->add_setting(
		'fresh_skeleton_delay',
		array( 'default' => 850, 'sanitize_callback' => 'fresh_consultant_sanitize_skeleton_delay' )
	);
	$settings->add_control(
		'fresh_skeleton_delay',
		array(
			'label'       => __( 'Durasi skeleton (ms)', 'fresh-consultant' ),
			'description' => __( 'Jeda minimum untuk melihat skeleton. Atur ke 0 untuk menonaktifkannya.', 'fresh-consultant' ),
			'section'     => 'fresh_company',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 0, 'max' => 3000, 'step' => 1 ),
		)
	);

	$controls = array(
		'company'           => array( __( 'Nama perusahaan', 'fresh-consultant' ), 'text', 'sanitize_text_field' ),
		'address'           => array( __( 'Alamat footer', 'fresh-consultant' ), 'textarea', 'sanitize_textarea_field' ),
		'phone'             => array( __( 'Telepon', 'fresh-consultant' ), 'text', 'sanitize_text_field' ),
		'email'             => array( __( 'Email publik', 'fresh-consultant' ), 'email', 'sanitize_email' ),
		'registration_mail' => array( __( 'Email penerima pendaftaran', 'fresh-consultant' ), 'email', 'sanitize_email' ),
		'contact_page'      => array( __( 'Halaman tombol Hubungi Kami', 'fresh-consultant' ), 'dropdown-pages', 'absint' ),
		'registration_page' => array( __( 'Halaman pendaftaran pelatihan', 'fresh-consultant' ), 'dropdown-pages', 'absint' ),
	);

	foreach ( fresh_consultant_socials() as $key => $label ) {
		$controls[ $key ] = array( $label, 'url', 'esc_url_raw' );
	}
	foreach ( $controls as $key => $control ) {
		list( $label, $type, $sanitizer ) = $control;
		$id = 'fresh_' . $key;
		$settings->add_setting( $id, array( 'sanitize_callback' => $sanitizer ) );
		$settings->add_control( $id, array( 'label' => $label, 'section' => 'fresh_company', 'type' => $type ) );
	}
	$images = array(
		'light_logo'  => __( 'Logo terang untuk latar gelap', 'fresh-consultant' ),
		'association' => __( 'Logo asosiasi', 'fresh-consultant' ),
		'iso_9001'    => __( 'Logo sertifikasi pertama', 'fresh-consultant' ),
		'iso_45001'   => __( 'Logo sertifikasi kedua', 'fresh-consultant' ),
	);
	foreach ( $images as $key => $label ) {
		$id = 'fresh_' . $key;
		$settings->add_setting( $id, array( 'sanitize_callback' => 'absint' ) );
		$settings->add_control( new WP_Customize_Media_Control( $settings, $id, array( 'label' => $label, 'section' => 'fresh_company', 'mime_type' => 'image' ) ) );
	}
}
add_action( 'customize_register', 'fresh_consultant_customize' );
