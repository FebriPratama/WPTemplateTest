<?php
/**
 * Theme capabilities and editor integration.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

function fresh_consultant_setup() {
	load_theme_textdomain( 'fresh-consultant', get_template_directory() . '/languages' );
	foreach ( array( 'title-tag', 'post-thumbnails', 'automatic-feed-links', 'responsive-embeds', 'align-wide', 'editor-styles' ) as $feature ) {
		add_theme_support( $feature );
	}
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true, 'width' => 260, 'height' => 136 ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_post_type_support( 'page', 'excerpt' );
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor-style.css' ) );
	add_image_size( 'fresh-training-card', 220, 220, true );
	add_image_size( 'fresh-training-cover', 984, 720, true );
	register_nav_menus(
		array(
			'primary' => __( 'Navigasi utama', 'fresh-consultant' ),
			'footer'  => __( 'Navigasi footer', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fresh_consultant_setup' );

function fresh_consultant_patterns() {
	register_block_pattern_category( 'fresh-consultant', array( 'label' => __( 'Fresh Consultant', 'fresh-consultant' ) ) );
}
add_action( 'init', 'fresh_consultant_patterns' );
