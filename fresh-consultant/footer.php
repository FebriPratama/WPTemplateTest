<?php
/**
 * Shared company footer.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$company     = get_theme_mod( 'fresh_company' ) ?: get_bloginfo( 'name' );
$address     = get_theme_mod( 'fresh_address' );
$phone       = get_theme_mod( 'fresh_phone' );
$email       = get_theme_mod( 'fresh_email' );
$association = (int) get_theme_mod( 'fresh_association' );
$iso_ids     = array_filter( array( (int) get_theme_mod( 'fresh_iso_9001' ), (int) get_theme_mod( 'fresh_iso_45001' ) ) );
?>
<footer class="site-footer">
	<div class="site-container">
		<?php fresh_consultant_brand( true, true ); ?>
		<div class="footer-grid">
			<div class="footer-company">
				<h2 class="footer-company-name"><?php echo esc_html( $company ); ?></h2>
				<?php if ( $address ) : ?>
					<address><?php echo esc_html( $address ); ?></address>
				<?php endif; ?>
				<?php if ( $association || $iso_ids ) : ?>
					<div class="footer-badges">
						<?php if ( $association ) : ?>
							<div><p><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></p><?php echo wp_get_attachment_image( $association, 'medium', false, array( 'loading' => 'lazy' ) ); ?></div>
						<?php endif; ?>
						<?php if ( $iso_ids ) : ?>
							<div><p><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></p><?php foreach ( $iso_ids as $id ) { echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'loading' => 'lazy' ) ); } ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Navigasi footer', 'fresh-consultant' ); ?>">
					<h2 class="footer-heading"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h2>
					<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-links', 'depth' => 1, 'fallback_cb' => false ) ); ?>
				</nav>
			<?php endif; ?>
			<?php if ( $phone || $email ) : ?>
				<div class="footer-help">
					<h2 class="footer-heading"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h2>
					<?php if ( $phone ) : ?>
						<a class="footer-contact" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ), array( 'tel' ) ); ?>">
							<span class="footer-icon" aria-hidden="true"><?php fresh_consultant_icon( 'telephone-outbound' ); ?></span>
							<span><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?><small><?php echo esc_html( $phone ); ?></small></span>
						</a>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<a class="footer-contact" href="<?php echo esc_url( 'mailto:' . $email ); ?>">
							<span class="footer-icon" aria-hidden="true"><?php fresh_consultant_icon( 'envelope-paper' ); ?></span>
							<span><?php esc_html_e( 'Email', 'fresh-consultant' ); ?><small><?php echo esc_html( $email ); ?></small></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<div class="footer-bottom">
			<small><?php
				/* translators: 1: current year, 2: company name. */
				printf( esc_html__( 'Copyright %1$s. %2$s', 'fresh-consultant' ), esc_html( wp_date( 'Y' ) ), esc_html( $company ) );
			?></small>
			<div class="footer-socials">
				<?php foreach ( fresh_consultant_socials() as $key => $name ) : ?>
					<?php $url = get_theme_mod( 'fresh_' . $key ); ?>
					<?php if ( $url ) : ?>
						<a class="footer-icon" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $name ); ?>"><span aria-hidden="true"><?php fresh_consultant_icon( $key ); ?></span></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
