<?php
/**
 * Template Name: Pendaftaran pelatihan
 * Template Post Type: page
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main class="registration-page" id="primary-content" tabindex="-1">
		<div class="site-container">
			<?php if ( post_password_required() ) : ?>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			<?php else : ?>
				<div class="registration-panel row g-0" id="daftar">
					<div class="registration-aside col-lg-4">
						<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'full', array( 'class' => 'registration-art', 'alt' => '', 'loading' => 'eager', 'sizes' => '(min-width: 992px) 30vw, 92vw' ) ); } ?>
						<div class="registration-aside-copy">
							<h1><?php the_title(); ?></h1>
							<?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
						</div>
					</div>
					<div class="registration-main col-lg-8">
						<?php fresh_consultant_registration_status(); ?>
						<?php if ( trim( get_the_content() ) ) : ?>
							<div class="registration-intro entry-content"><?php the_content(); ?></div>
						<?php else : ?>
							<h2><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>
						<?php endif; ?>
						<?php get_template_part( 'template-parts/components/registration-wizard' ); ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</main>
	<?php
endwhile;
get_footer();
