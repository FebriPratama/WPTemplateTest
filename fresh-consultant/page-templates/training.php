<?php
/**
 * Template Name: Detail pelatihan
 * Template Post Type: post
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	if ( post_password_required() ) :
		?>
		<main class="site-container reading-page" id="primary-content" tabindex="-1">
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</main>
		<?php
		continue;
	endif;
	$post_id = get_the_ID();
	$facets  = fresh_consultant_training_terms( $post_id );
	$date    = get_post_meta( $post_id, '_fresh_training_date', true );
	$notice  = get_post_meta( $post_id, '_fresh_training_notice', true );
	$registration = fresh_consultant_page_link( 'registration' );
	$registration = $registration ? add_query_arg( 'pelatihan', $post_id, $registration ) : '#daftar';
	ob_start();
	the_content();
	$content  = ob_get_clean();
	$sections = fresh_consultant_detail_sections( $content );
	?>
	<main id="primary-content" tabindex="-1">
		<?php get_template_part( 'template-parts/sections/training-hero', null, compact( 'registration', 'date', 'notice', 'facets' ) ); ?>
		<?php if ( $sections ) : ?>
			<nav class="training-section-nav" aria-label="<?php esc_attr_e( 'Bagian pelatihan', 'fresh-consultant' ); ?>">
				<div class="site-container">
					<ul class="nav">
						<?php foreach ( $sections as $anchor => $label ) : ?>
							<li class="nav-item"><a class="nav-link" href="#<?php echo esc_attr( $anchor ); ?>"><?php echo esc_html( $label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</nav>
		<?php endif; ?>
		<div class="site-container training-body">
			<div class="row training-layout">
				<article class="col-lg-8">
					<div class="entry-content training-copy"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Native the_content() output. ?></div>
					<?php wp_link_pages(); ?>
				</article>
				<aside class="col-lg-4" id="daftar" aria-label="<?php esc_attr_e( 'Formulir pendaftaran pelatihan', 'fresh-consultant' ); ?>">
					<div class="training-enquiry">
						<?php get_template_part( 'template-parts/components/registration-form', null, array( 'course' => get_the_title(), 'return' => $post_id ) ); ?>
					</div>
				</aside>
			</div>
		</div>
		<?php $related = fresh_consultant_related_training( $post_id, $facets['category'] ?? null ); ?>
		<?php if ( $related->have_posts() ) : ?>
			<section class="related-training" aria-labelledby="related-title">
				<div class="site-container">
					<h2 id="related-title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
					<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 catalog-grid">
						<?php while ( $related->have_posts() ) : $related->the_post(); ?>
							<div class="col"><?php get_template_part( 'template-parts/content/training-card' ); ?></div>
						<?php endwhile; ?>
					</div>
				</div>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</main>
	<?php
endwhile;
get_footer();
