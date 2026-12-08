<?php
/**
 * Local styles and scripts.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

function fresh_consultant_enqueue() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'fresh-bootstrap', get_theme_file_uri( 'assets/vendor/bootstrap/bootstrap.min.css' ), array(), '5.3.9' );
	wp_enqueue_style( 'fresh-fonts', get_theme_file_uri( 'assets/css/fonts.css' ), array(), $version );
	wp_enqueue_style( 'fresh-theme', get_theme_file_uri( 'assets/css/main.css' ), array( 'fresh-bootstrap', 'fresh-fonts' ), $version );
	wp_enqueue_script( 'fresh-bootstrap', get_theme_file_uri( 'assets/vendor/bootstrap/bootstrap.bundle.min.js' ), array(), '5.3.9', array( 'in_footer' => true, 'strategy' => 'defer' ) );

	wp_enqueue_script( 'fresh-theme', get_theme_file_uri( 'assets/js/main.js' ), array( 'fresh-bootstrap' ), $version, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	if ( fresh_consultant_skeleton_delay() ) {
		wp_enqueue_style( 'fresh-page-loading', get_theme_file_uri( 'assets/css/page-loading.css' ), array( 'fresh-theme' ), $version );
		// Set the loading state before the browser paints any page content.
		wp_enqueue_script( 'fresh-page-loading', get_theme_file_uri( 'assets/js/page-loading.js' ), array(), $version, false );
	}

	if ( fresh_consultant_is_catalog() ) {
		wp_enqueue_script( 'fresh-anime', get_theme_file_uri( 'assets/vendor/animejs/animate.min.js' ), array(), '4.5.0', array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_enqueue_script( 'fresh-catalog-motion', get_theme_file_uri( 'assets/js/catalog-motion.js' ), array( 'fresh-anime' ), $version, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
	if ( fresh_consultant_is_catalog() || fresh_consultant_is_training() ) {
		wp_enqueue_style( 'fresh-training', get_theme_file_uri( 'assets/css/training.css' ), array( 'fresh-theme' ), $version );
	}
	if ( fresh_consultant_is_training() ) {
		wp_enqueue_style( 'fresh-detail-blocks', get_theme_file_uri( 'assets/css/block-details.css' ), array( 'fresh-training' ), $version );
	}
	if ( fresh_consultant_is_training() || is_page_template( 'page-templates/registration.php' ) ) {
		wp_enqueue_style( 'fresh-registration', get_theme_file_uri( 'assets/css/registration.css' ), array( 'fresh-theme' ), $version );
		wp_enqueue_script( 'fresh-registration', get_theme_file_uri( 'assets/js/registration.js' ), array(), $version, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'fresh_consultant_enqueue', 20 );
