<?php
/**
 * GET-based, keyboard-operable catalog search and filters.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$filters = $args['filters'];
$choices = array();
foreach ( fresh_consultant_facets() as $key => $facet ) {
	$choices[ 'training_' . $key ] = array( $facet['label'], fresh_consultant_facet_choices( $facet ) );
}
$choices = array(
	'training_category' => $choices['training_category'],
	'training_method'   => $choices['training_method'],
	'training_group'    => array( __( 'Sertifikasi', 'fresh-consultant' ), fresh_consultant_groups() ),
	'training_city'     => $choices['training_city'],
	'training_sort'     => array( __( 'Urutkan', 'fresh-consultant' ), fresh_consultant_sort_choices() ),
);
?>
<form action="<?php echo esc_url( $args['url'] ); ?>" method="get" role="search" aria-label="<?php esc_attr_e( 'Pencarian pelatihan', 'fresh-consultant' ); ?>" class="catalog-filter-form">
	<?php if ( wp_parse_url( $args['url'], PHP_URL_QUERY ) ) : ?>
		<input type="hidden" name="page_id" value="<?php echo esc_attr( $args['page_id'] ); ?>">
	<?php endif; ?>
	<div class="catalog-search">
		<label class="catalog-search-field">
			<span class="visually-hidden"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?></span>
			<span class="input-icon" aria-hidden="true"><?php fresh_consultant_icon( 'search' ); ?></span>
			<input type="search" class="form-control" name="training_search" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi…', 'fresh-consultant' ); ?>" value="<?php echo esc_attr( $filters['training_search'] ); ?>">
		</label>
		<button class="btn btn-primary catalog-search-button" type="submit"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
	</div>
	<div class="catalog-facets">
		<?php foreach ( $choices as $field => list( $label, $options ) ) : ?>
			<label>
				<span class="visually-hidden"><?php echo esc_html( $label ); ?></span>
				<select name="<?php echo esc_attr( $field ); ?>" class="form-select">
					<option value=""><?php echo esc_html( $label ); ?></option>
					<?php foreach ( $options as $value => $option ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $filters[ $field ], $value ); ?>><?php echo esc_html( $option ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		<?php endforeach; ?>
		<?php if ( array_filter( $filters ) ) : ?>
			<a href="<?php echo esc_url( $args['url'] ); ?>"><?php esc_html_e( 'Hapus filter', 'fresh-consultant' ); ?></a>
		<?php endif; ?>
	</div>
</form>
