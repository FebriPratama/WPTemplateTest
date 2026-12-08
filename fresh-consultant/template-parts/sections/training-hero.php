<?php
/**
 * Course title, featured image, and facts.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$method = $args['facets']['method']->name ?? '';
$city   = $args['facets']['city']->name ?? '';
$facts  = array_filter( array( 'calendar4-week' => $args['date'], 'journal' => $method, 'geo-alt' => $city ) );
?>
<section class="site-container training-hero" aria-labelledby="training-title">
	<div class="row align-items-center training-hero-row">
		<div class="<?php echo has_post_thumbnail() ? 'col-lg-7' : 'col-lg-10'; ?>">
			<h1 id="training-title"><?php the_title(); ?></h1>
			<?php if ( $args['notice'] ) : ?>
				<p class="training-notice"><span aria-hidden="true"><?php fresh_consultant_icon( 'check2-circle' ); ?></span><?php echo esc_html( $args['notice'] ); ?></p>
			<?php endif; ?>
			<a class="btn btn-primary" href="<?php echo esc_url( $args['registration'] ); ?>"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></a>
		</div>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="col-lg-5">
				<?php the_post_thumbnail( 'fresh-training-cover', array( 'class' => 'training-hero-image', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 992px) 40vw, 92vw' ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php if ( $facts ) : ?>
	<div class="training-facts">
		<ul class="site-container">
			<?php foreach ( $facts as $icon => $label ) : ?>
				<li><span aria-hidden="true"><?php fresh_consultant_icon( $icon ); ?></span><?php echo esc_html( $label ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>
