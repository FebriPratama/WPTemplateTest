<?php
/**
 * Course preview for catalog and related content.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$facets   = fresh_consultant_training_terms( get_the_ID() );
$date     = get_post_meta( get_the_ID(), '_fresh_training_date', true );
$category = $facets['category']->name ?? '';
$city     = $facets['city']->name ?? '';
$method   = $facets['method'] ?? null;
$badge    = $method && 'fresh-offline' === $method->slug ? __( 'Offline', 'fresh-consultant' ) : ( $method->name ?? '' );
$featured = get_post_thumbnail_id();
$card_id  = $featured ? (int) get_post_meta( $featured, '_fresh_training_card_image', true ) : 0;
$image_attributes = array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '100px' );
$card_image = $card_id ? wp_get_attachment_image( $card_id, 'fresh-training-card', false, $image_attributes ) : '';
?>
<article <?php post_class( 'card training-card' ); ?>>
	<div class="training-thumb">
		<?php if ( $card_image ) : ?>
			<?php echo $card_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by wp_get_attachment_image(). ?>
		<?php elseif ( $featured ) : ?>
			<?php the_post_thumbnail( 'fresh-training-card', $image_attributes ); ?>
		<?php endif; ?>
		<?php if ( $badge ) : ?>
			<span class="badge rounded-pill training-badge"><?php echo esc_html( $badge ); ?></span>
		<?php endif; ?>
	</div>
	<div class="training-card-info">
		<h3><a class="stretched-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $category || $city ) : ?>
			<p><?php echo esc_html( implode( ' | ', array_filter( array( $category, $city ) ) ) ); ?></p>
		<?php endif; ?>
		<?php if ( $date ) : ?>
			<p class="training-date"><span aria-hidden="true"><?php fresh_consultant_icon( 'calendar4-week' ); ?></span><?php echo esc_html( $date ); ?></p>
		<?php endif; ?>
	</div>
</article>
