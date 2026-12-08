<?php
/**
 * Shared posts, archive, and search listing.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;
?>
<main class="site-container reading-page" id="primary-content" tabindex="-1">
	<h1><?php echo esc_html( wp_strip_all_tags( $args['title'] ) ); ?></h1>
	<?php if ( ! empty( $args['description'] ) ) { echo wp_kses_post( $args['description'] ); } ?>
	<?php if ( ! empty( $args['search'] ) ) { get_search_form(); } ?>
	<?php if ( have_posts() ) : ?>
		<div class="entry-results row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
			<?php while ( have_posts() ) : the_post(); ?>
				<div class="col">
					<article <?php post_class( 'result-card' ); ?>>
						<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large', array( 'alt' => '', 'class' => 'result-image' ) ); } ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				</div>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Belum ada hasil yang sesuai.', 'fresh-consultant' ); ?></p>
	<?php endif; ?>
</main>
