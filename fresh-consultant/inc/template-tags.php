<?php
/**
 * Presentation helpers.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print a fixed, bundled Bootstrap icon. Never pass editor-provided markup here.
 *
 * @param string $icon Vendored icon filename without its extension.
 */
function fresh_consultant_icon( $icon ) {
	static $icons = array();
	$name = sanitize_key( $icon );
	if ( ! array_key_exists( $name, $icons ) ) {
		$file           = get_theme_file_path( 'assets/vendor/bootstrap-icons/' . $name . '.svg' );
		$icons[ $name ] = is_readable( $file ) ? file_get_contents( $file ) : '';
	}
	echo wp_kses( $icons[ $name ], array( 'svg' => array( 'xmlns' => true, 'width' => true, 'height' => true, 'fill' => true, 'viewbox' => true, 'class' => true, 'aria-hidden' => true ), 'path' => array( 'd' => true, 'fill-rule' => true, 'clip-rule' => true ) ) );
}

function fresh_consultant_brand( $light = false, $footer = false ) {
	$alternate = $footer || $light ? (int) get_theme_mod( 'fresh_light_logo' ) : 0;
	$logo_id   = $alternate ?: (int) get_theme_mod( 'custom_logo' );
	$image     = $logo_id ? wp_get_attachment_image( $logo_id, 'full', false, array( 'alt' => get_bloginfo( 'name' ), 'class' => $light && ! $alternate ? 'brand-image brand-invert' : 'brand-image', 'loading' => 'eager' ) ) : '';
	?>
	<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php if ( $image ) : ?>
			<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by wp_get_attachment_image(). ?>
		<?php else : ?>
			<span class="site-brand-name"><?php bloginfo( 'name' ); ?></span>
		<?php endif; ?>
	</a>
	<?php
}

function fresh_consultant_page_link( $key ) {
	$page_id = (int) get_theme_mod( 'fresh_' . $key . '_page' );
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return get_permalink( $page_id );
	}
	return '';
}

function fresh_consultant_socials() {
	return array(
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
	);
}

function fresh_consultant_request_text( $key, $source = null ) {
	$source = $source ?? $_GET;
	return isset( $source[ $key ] ) && is_string( $source[ $key ] )
		? sanitize_text_field( wp_unslash( $source[ $key ] ) )
		: '';
}
