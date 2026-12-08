<?php
/**
 * Singular article content.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;
?>
<article <?php post_class( 'entry' ); ?>>
	<header>
		<h1><?php the_title(); ?></h1>
		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="entry-date"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<?php endif; ?>
	</header>
	<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'class' => 'entry-cover' ) ); } ?>
	<div class="entry-content"><?php the_content(); ?><?php wp_link_pages(); ?></div>
</article>
