<?php
/**
 * Posts index.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$posts_page = (int) get_option( 'page_for_posts' );
get_header();
get_template_part( 'template-parts/content/results', null, array( 'title' => $posts_page ? get_the_title( $posts_page ) : __( 'Artikel', 'fresh-consultant' ) ) );
get_footer();
