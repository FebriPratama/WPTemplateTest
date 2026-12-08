<?php
/**
 * Compact registration form for course pages.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

fresh_consultant_registration_status();
?>
<form class="registration-form registration-compact" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<?php fresh_consultant_registration_hidden( $args['return'] ); ?>
	<?php foreach ( array( 'name', 'company', 'email', 'phone', 'course', 'message' ) as $key ) : ?>
		<?php fresh_consultant_registration_field( $key, true, 'course' === $key ? $args['course'] : '', 1 ); ?>
	<?php endforeach; ?>
	<button class="btn btn-primary w-100" type="submit"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></button>
</form>
