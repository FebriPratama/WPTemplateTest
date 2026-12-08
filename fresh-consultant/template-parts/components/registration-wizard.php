<?php
/**
 * Full registration form with progressive enhancement.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;
$course_id = absint( fresh_consultant_request_text( 'pelatihan' ) );
$course    = $course_id ? get_post( $course_id ) : null;
$title     = is_object( $course ) && 'post' === $course->post_type && 'publish' === $course->post_status
	&& ! $course->post_password && 'page-templates/training.php' === get_page_template_slug( $course_id ) ? get_the_title( $course ) : '';
?>
<form class="registration-form registration-wizard" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-registration-wizard>
	<?php fresh_consultant_registration_hidden( get_the_ID() ); ?>
	<div class="wizard-progress" data-wizard-progress hidden>
		<div class="wizard-bars" aria-hidden="true"><span></span><span></span><span></span></div>
		<div class="wizard-progress-label">
			<span data-wizard-count data-format="<?php esc_attr_e( 'Langkah %1$s dari %2$s', 'fresh-consultant' ); ?>"></span>
			<span data-wizard-name></span>
		</div>
	</div>
	<section data-wizard-step="<?php esc_attr_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?>" aria-labelledby="wizard-training">
		<h3 id="wizard-training" tabindex="-1"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></h3>
		<div class="wizard-fields">
			<?php fresh_consultant_registration_field( 'course', false, $title ); ?>
			<?php fresh_consultant_registration_field( 'participants', false ); ?>
			<div class="wizard-field-wide"><?php fresh_consultant_registration_field( 'company', true ); ?></div>
		</div>
	</section>
	<section data-wizard-step="<?php esc_attr_e( 'Detail Kontak', 'fresh-consultant' ); ?>" aria-labelledby="wizard-contact">
		<h3 id="wizard-contact" tabindex="-1"><?php esc_html_e( 'Informasi Kontak', 'fresh-consultant' ); ?></h3>
		<div class="wizard-fields">
			<?php fresh_consultant_registration_field( 'name', true ); ?>
			<?php fresh_consultant_registration_field( 'email', true ); ?>
			<?php fresh_consultant_registration_field( 'phone', true ); ?>
			<div class="wizard-field-wide"><?php fresh_consultant_registration_field( 'message', false ); ?></div>
		</div>
	</section>
	<section data-wizard-step="<?php esc_attr_e( 'Konfirmasi', 'fresh-consultant' ); ?>" aria-labelledby="wizard-review" hidden>
		<h3 id="wizard-review" tabindex="-1"><?php esc_html_e( 'Periksa Pendaftaran', 'fresh-consultant' ); ?></h3>
		<dl class="wizard-summary" data-wizard-summary></dl>
	</section>
	<div class="wizard-actions">
		<button type="button" class="btn btn-outline-primary" data-wizard-back hidden><span aria-hidden="true"><?php fresh_consultant_icon( 'chevron-left' ); ?></span><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
		<button type="button" class="btn btn-primary" data-wizard-next hidden><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?><span aria-hidden="true"><?php fresh_consultant_icon( 'chevron-right' ); ?></span></button>
		<button type="submit" class="btn btn-primary" data-wizard-submit><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></button>
	</div>
</form>
