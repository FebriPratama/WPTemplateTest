<?php
/**
 * Fallback for the template hierarchy.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/content/results', null, array( 'title' => get_bloginfo( 'name' ) ) );
get_footer();
