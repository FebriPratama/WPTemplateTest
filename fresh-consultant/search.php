<?php
/**
 * Site search results.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
/* translators: %s: search query. */
get_template_part( 'template-parts/content/results', null, array( 'title' => sprintf( __( 'Hasil pencarian untuk “%s”', 'fresh-consultant' ), get_search_query( false ) ), 'search' => true ) );
get_footer();
