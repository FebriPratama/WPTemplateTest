<?php
/**
 * Native WordPress search form.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;
?>
<form class="site-search d-flex gap-2" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $args['aria_label'] ?? __( 'Pencarian', 'fresh-consultant' ) ); ?>">
	<label class="flex-grow-1">
		<span class="visually-hidden"><?php esc_html_e( 'Kata kunci pencarian', 'fresh-consultant' ); ?></span>
		<input type="search" class="form-control" name="s" placeholder="<?php esc_attr_e( 'Cari di situs…', 'fresh-consultant' ); ?>" value="<?php echo esc_attr( get_search_query( false ) ); ?>" required>
	</label>
	<button class="btn btn-primary" type="submit"><?php esc_html_e( 'Cari', 'fresh-consultant' ); ?></button>
</form>
