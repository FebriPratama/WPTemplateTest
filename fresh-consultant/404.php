<?php
/**
 * Not found.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main class="site-container reading-page" id="primary-content" tabindex="-1">
	<h1><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant' ); ?></h1>
	<p><?php esc_html_e( 'Cari halaman atau pelatihan yang Anda butuhkan.', 'fresh-consultant' ); ?></p>
	<?php get_search_form(); ?>
</main>
<?php get_footer(); ?>
