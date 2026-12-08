<?php
/**
 * Load the Fresh Consultant theme.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/theme-setup.php' );
require_once get_theme_file_path( 'inc/enqueue.php' );
require_once get_theme_file_path( 'inc/template-tags.php' );
require_once get_theme_file_path( 'inc/customizer.php' );
require_once get_theme_file_path( 'inc/class-fresh-consultant-nav.php' );
require_once get_theme_file_path( 'inc/training.php' );
require_once get_theme_file_path( 'inc/registration.php' );

if ( is_admin() ) {
	require_once get_theme_file_path( 'inc/starter.php' );
}
