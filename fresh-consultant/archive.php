<?php
/**
 * Taxonomy, author, and date archives.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/content/results', null, array( 'title' => get_the_archive_title(), 'description' => get_the_archive_description() ) );
get_footer();
