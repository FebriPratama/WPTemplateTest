<?php
/**
 * Static front page or latest posts.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

if ( is_home() ) {
	get_template_part( 'home' );
} elseif ( fresh_consultant_is_catalog() ) {
	get_template_part( 'page-templates/catalog' );
} elseif ( is_page_template( 'page-templates/registration.php' ) ) {
	get_template_part( 'page-templates/registration' );
} else {
	get_template_part( 'page' );
}
