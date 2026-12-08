<?php
/**
 * Template Name: Katalog pelatihan
 * Template Post Type: page
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$catalog_url = get_permalink();
	?>
	<main id="primary-content" tabindex="-1">
		<section class="catalog-hero" aria-labelledby="catalog-title">
			<?php if ( has_post_thumbnail() && ! post_password_required() ) { the_post_thumbnail( 'full', array( 'class' => 'catalog-hero-image', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) ); } ?>
			<div class="site-container catalog-hero-content">
				<?php if ( has_excerpt() && ! post_password_required() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
				<h1 id="catalog-title"><?php the_title(); ?></h1>
			</div>
		</section>
		<?php if ( post_password_required() ) : ?>
			<div class="site-container reading-page"><?php the_content(); ?></div>
		<?php else : ?>
			<?php $filters = fresh_consultant_catalog_filters(); ?>
			<div class="site-container catalog-controls">
				<?php if ( trim( get_the_content() ) ) : ?><div class="entry-content"><?php the_content(); ?></div><?php endif; ?>
				<?php get_template_part( 'template-parts/sections/catalog-filters', null, array( 'url' => $catalog_url, 'filters' => $filters, 'page_id' => get_the_ID() ) ); ?>
			</div>
			<?php foreach ( fresh_consultant_groups() as $group => $label ) : ?>
				<?php if ( ! $filters['training_group'] || $group === $filters['training_group'] ) : ?>
					<?php get_template_part( 'template-parts/sections/catalog-group', null, compact( 'group', 'label', 'catalog_url', 'filters' ) ); ?>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endif; ?>
	</main>
	<?php
endwhile;
get_footer();
