<?php
/**
 * Training publication model and catalog queries.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

function fresh_consultant_is_catalog() {
	return is_page_template( 'page-templates/catalog.php' );
}

function fresh_consultant_is_training() {
	return is_singular( 'post' ) && is_page_template( 'page-templates/training.php' );
}

function fresh_consultant_groups() {
	return array(
		'fresh-certified'     => __( 'Sertifikasi', 'fresh-consultant' ),
		'fresh-non-certified' => __( 'Non Sertifikasi', 'fresh-consultant' ),
	);
}

function fresh_consultant_facets() {
	return array(
		'category' => array( 'slug' => 'fresh-training-category', 'label' => __( 'Kategori', 'fresh-consultant' ) ),
		'method'   => array( 'slug' => 'fresh-training-method', 'label' => __( 'Metode', 'fresh-consultant' ) ),
		'city'     => array( 'slug' => 'fresh-training-city', 'label' => __( 'Lokasi', 'fresh-consultant' ) ),
	);
}

function fresh_consultant_training_terms( $post_id ) {
	$terms  = get_the_category( $post_id );
	$facets = array();
	foreach ( fresh_consultant_facets() as $key => $facet ) {
		$parent = get_category_by_slug( $facet['slug'] );
		if ( ! $parent ) {
			continue;
		}
		foreach ( $terms as $term ) {
			if ( (int) $term->parent === (int) $parent->term_id ) {
				$facets[ $key ] = $term;
				break;
			}
		}
	}
	return $facets;
}

function fresh_consultant_facet_choices( $facet ) {
	$parent = get_category_by_slug( $facet['slug'] );
	if ( ! $parent ) {
		return array();
	}
	$terms = get_categories( array( 'parent' => $parent->term_id, 'hide_empty' => false ) );
	return wp_list_pluck( $terms, 'name', 'slug' );
}

function fresh_consultant_sort_choices() {
	return array(
		'newest' => __( 'Terbaru', 'fresh-consultant' ),
		'oldest' => __( 'Terlama', 'fresh-consultant' ),
		'title'  => __( 'Judul A–Z', 'fresh-consultant' ),
	);
}

function fresh_consultant_catalog_filters() {
	$sort    = fresh_consultant_request_text( 'training_sort' );
	$group   = fresh_consultant_request_text( 'training_group' );
	$filters = array(
		'training_search' => fresh_consultant_request_text( 'training_search' ),
		'training_group'  => isset( fresh_consultant_groups()[ $group ] ) ? $group : '',
		'training_sort'   => isset( fresh_consultant_sort_choices()[ $sort ] ) ? $sort : '',
	);
	foreach ( fresh_consultant_facets() as $key => $facet ) {
		$value                           = fresh_consultant_request_text( 'training_' . $key );
		$filters[ 'training_' . $key ] = isset( fresh_consultant_facet_choices( $facet )[ $value ] ) ? $value : '';
	}
	return $filters;
}

function fresh_consultant_catalog_page_key( $group ) {
	return 'fresh-certified' === $group ? 'cert_page' : 'non_cert_page';
}

function fresh_consultant_catalog_query( $group, $filters ) {
	$sort = $filters['training_sort'];
	$tax  = array(
		array( 'taxonomy' => 'category', 'field' => 'slug', 'terms' => $group, 'include_children' => false ),
	);
	foreach ( fresh_consultant_facets() as $key => $facet ) {
		if ( $filters[ 'training_' . $key ] ) {
			$tax[] = array( 'taxonomy' => 'category', 'field' => 'slug', 'terms' => $filters[ 'training_' . $key ], 'include_children' => false );
		}
	}

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'has_password'        => false,
			'posts_per_page'      => 12,
			'ignore_sticky_posts' => true,
			'paged'               => max( 1, min( 5000, absint( fresh_consultant_request_text( fresh_consultant_catalog_page_key( $group ) ) ) ) ),
			's'                   => $filters['training_search'],
			'tax_query'           => $tax, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			'meta_key'            => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'          => 'page-templates/training.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'orderby'             => array( 'title' === $sort ? 'title' : 'date' => 'newest' !== $sort && $sort ? 'ASC' : 'DESC', 'ID' => 'DESC' ),
		)
	);
}

function fresh_consultant_related_training( $post_id, $term = null ) {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'has_password'        => false,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'posts_per_page'      => 3,
		'post__not_in'        => array( $post_id ),
		'meta_key'            => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'meta_value'          => 'page-templates/training.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
	);
	if ( $term ) {
		$args['category__in'] = array( $term->term_id );
	}
	return new WP_Query( $args );
}

function fresh_consultant_training_fields() {
	return array(
		'fresh_training_date'   => __( 'Tanggal pelatihan (teks tampilan)', 'fresh-consultant' ),
		'fresh_training_notice' => __( 'Keterangan sertifikat', 'fresh-consultant' ),
	);
}

function fresh_consultant_add_meta_boxes() {
	add_meta_box( 'fresh-training-fields', __( 'Informasi pelatihan', 'fresh-consultant' ), 'fresh_consultant_render_meta_box', 'post', 'side' );
}
add_action( 'add_meta_boxes_post', 'fresh_consultant_add_meta_boxes' );

function fresh_consultant_render_meta_box( $post ) {
	wp_nonce_field( 'fresh_training_fields', '_fresh_training_nonce' );
	echo '<p>' . esc_html__( 'Tampil pada postingan yang menggunakan templat Detail pelatihan.', 'fresh-consultant' ) . '</p>';
	foreach ( fresh_consultant_training_fields() as $key => $label ) {
		printf(
			'<p><label for="%1$s">%2$s</label><input class="widefat" type="text" maxlength="180" id="%1$s" name="%1$s" value="%3$s"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( get_post_meta( $post->ID, '_' . $key, true ) )
		);
	}
}

function fresh_consultant_save_meta_box( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! wp_verify_nonce( fresh_consultant_request_text( '_fresh_training_nonce', $_POST ), 'fresh_training_fields' ) ) {
		return;
	}
	foreach ( fresh_consultant_training_fields() as $key => $label ) {
		if ( array_key_exists( $key, $_POST ) ) {
			update_post_meta( $post_id, '_' . $key, wp_html_excerpt( fresh_consultant_request_text( $key, $_POST ), 180 ) );
		}
	}
}
add_action( 'save_post_post', 'fresh_consultant_save_meta_box' );

function fresh_consultant_detail_sections( $content ) {
	$default = array(
		'overview'   => __( 'Overview', 'fresh-consultant' ),
		'kurikulum'  => __( 'Kurikulum', 'fresh-consultant' ),
		'persyaratan' => __( 'Persyaratan', 'fresh-consultant' ),
		'fasilitas'  => __( 'Fasilitas', 'fresh-consultant' ),
		'metode'     => __( 'Training Method', 'fresh-consultant' ),
		'jadwal'     => __( 'Jadwal', 'fresh-consultant' ),
	);
	$tags = new WP_HTML_Tag_Processor( $content );
	$found = array();
	while ( $tags->next_tag( 'H2' ) ) {
		$id = $tags->get_attribute( 'id' );
		if ( is_string( $id ) && isset( $default[ $id ] ) ) {
			$found[ $id ] = $default[ $id ];
		}
	}
	return $found;
}


/**
 * Keep the editorial posts index independent of the course catalog.
 *
 * @param WP_Query $query Main WordPress query.
 */
function fresh_consultant_editorial_index( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return;
	}

	$meta_query = array( 'relation' => 'AND' );
	if ( $query->get( 'meta_query' ) ) {
		$meta_query[] = (array) $query->get( 'meta_query' );
	}
	$meta_query[] = array(
		'relation' => 'OR',
		array( 'key' => '_wp_page_template', 'compare' => 'NOT EXISTS' ),
		array( 'key' => '_wp_page_template', 'value' => 'page-templates/training.php', 'compare' => '!=' ),
	);
	$query->set( 'meta_query', $meta_query );
}
add_action( 'pre_get_posts', 'fresh_consultant_editorial_index' );
