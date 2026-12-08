<?php
/**
 * Paginated catalog section.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$group = $args['group'];
$query = fresh_consultant_catalog_query( $group, $args['filters'] );
$key   = fresh_consultant_catalog_page_key( $group );
$other = fresh_consultant_catalog_page_key( 'fresh-certified' === $group ? 'fresh-non-certified' : 'fresh-certified' );
$params = array_filter( $args['filters'] );
$other_page = absint( fresh_consultant_request_text( $other ) );
if ( $other_page > 1 ) {
	$params[ $other ] = $other_page;
}
$base = str_replace( '999999999', '%#%', add_query_arg( array_merge( $params, array( $key => 999999999 ) ), $args['catalog_url'] ) );
?>
<section class="catalog-section <?php echo 'fresh-non-certified' === $group ? 'catalog-section-alt' : ''; ?>" id="<?php echo esc_attr( $group ); ?>" aria-labelledby="<?php echo esc_attr( $group . '-heading' ); ?>">
	<div class="site-container">
		<h2 id="<?php echo esc_attr( $group . '-heading' ); ?>"><?php echo esc_html( $args['label'] ); ?></h2>
		<?php if ( $query->have_posts() ) : ?>
			<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 catalog-grid">
				<?php while ( $query->have_posts() ) : $query->the_post(); ?>
					<div class="col"><?php get_template_part( 'template-parts/content/training-card' ); ?></div>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<p class="catalog-empty"><?php esc_html_e( 'Tidak ada pelatihan yang sesuai.', 'fresh-consultant' ); ?></p>
		<?php endif; ?>
		<?php
		wp_reset_postdata();
		if ( $query->max_num_pages > 1 ) :
			$links = paginate_links(
				array(
					'base'         => $base,
					'format'       => '',
					'total'        => $query->max_num_pages,
					'current'      => max( 1, (int) $query->get( 'paged' ) ),
					'type'         => 'array',
					'add_fragment' => '#' . $group,
					'prev_text'    => '<span aria-hidden="true">‹</span><span class="visually-hidden">' . esc_html__( 'Halaman sebelumnya', 'fresh-consultant' ) . '</span>',
					'next_text'    => '<span aria-hidden="true">›</span><span class="visually-hidden">' . esc_html__( 'Halaman berikutnya', 'fresh-consultant' ) . '</span>',
				)
			);
			?>
			<nav aria-label="<?php echo esc_attr( $args['label'] ); ?>" class="catalog-pagination">
				<ul class="pagination"><?php foreach ( (array) $links as $link ) { echo '<li class="page-item">' . wp_kses_post( $link ) . '</li>'; } ?></ul>
			</nav>
		<?php endif; ?>
	</div>
</section>
