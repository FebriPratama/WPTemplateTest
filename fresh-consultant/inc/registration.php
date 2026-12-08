<?php
/**
 * Handle native registration submissions.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

function fresh_consultant_registration_fields() {
	return array(
		'course'       => array( __( 'Judul Pelatihan', 'fresh-consultant' ), __( 'Masukkan judul pelatihan', 'fresh-consultant' ), 'text', 180 ),
		'participants' => array( __( 'Jumlah Peserta', 'fresh-consultant' ), __( 'Contoh: 10 Peserta', 'fresh-consultant' ), 'number', 5 ),
		'company'      => array( __( 'Nama Perusahaan', 'fresh-consultant' ), __( 'Masukkan nama perusahaan', 'fresh-consultant' ), 'text', 150 ),
		'name'         => array( __( 'Nama Lengkap', 'fresh-consultant' ), __( 'Masukkan nama lengkap Anda', 'fresh-consultant' ), 'text', 150 ),
		'email'        => array( __( 'Email', 'fresh-consultant' ), __( 'Masukkan email Anda', 'fresh-consultant' ), 'email', 254 ),
		'phone'        => array( __( 'No HP', 'fresh-consultant' ), __( 'Masukkan nomor HP Anda', 'fresh-consultant' ), 'tel', 35 ),
		'message'      => array( __( 'Pesan', 'fresh-consultant' ), __( 'Tulis pesan Anda', 'fresh-consultant' ), 'textarea', 1500 ),
	);
}

function fresh_consultant_registration_field( $key, $required, $value = '', $rows = 2 ) {
	list( $label, $placeholder, $type, $max ) = fresh_consultant_registration_fields()[ $key ];
	$id = 'fresh-reg-' . $key;
	$autocomplete = array( 'company' => 'organization', 'name' => 'name', 'email' => 'email', 'phone' => 'tel' );
	?>
	<div class="registration-field">
		<label for="<?php echo esc_attr( $id ); ?>">
			<?php echo esc_html( $label ); ?>
			<?php if ( $required ) : ?><span aria-hidden="true" class="required-mark">*</span><?php endif; ?>
		</label>
		<?php if ( 'textarea' === $type ) : ?>
			<textarea class="form-control" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" maxlength="<?php echo esc_attr( $max ); ?>" rows="<?php echo esc_attr( $rows ); ?>" <?php echo $required ? 'required' : ''; ?>><?php echo esc_textarea( $value ); ?></textarea>
		<?php else : ?>
			<input class="form-control" type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" value="<?php echo esc_attr( $value ); ?>"
				<?php if ( 'number' === $type ) : ?> min="1" max="99999" step="1"
				<?php else : ?> maxlength="<?php echo esc_attr( $max ); ?>"
				<?php endif; ?>
				<?php if ( isset( $autocomplete[ $key ] ) ) : ?> autocomplete="<?php echo esc_attr( $autocomplete[ $key ] ); ?>"<?php endif; ?>
				<?php echo $required ? 'required' : ''; ?>>
		<?php endif; ?>
		<p id="<?php echo esc_attr( $id . '-error' ); ?>" class="registration-field-error" hidden></p>
	</div>
	<?php
}

function fresh_consultant_registration_hidden( $id ) {
	?>
	<div hidden data-registration-validation
		data-required="<?php esc_attr_e( 'Isi kolom ini.', 'fresh-consultant' ); ?>"
		data-email="<?php esc_attr_e( 'Masukkan alamat email yang valid, misalnya nama@contoh.com.', 'fresh-consultant' ); ?>"
		data-participants="<?php esc_attr_e( 'Masukkan jumlah peserta dari 1 hingga 99.999.', 'fresh-consultant' ); ?>"></div>
	<input type="hidden" name="action" value="fresh_consultant_register">
	<input type="hidden" name="return_id" value="<?php echo esc_attr( $id ); ?>">
	<?php wp_nonce_field( 'fresh_registration_' . $id, '_fresh_reg_nonce', false ); ?>
	<div hidden><label><?php esc_html_e( 'Biarkan kosong', 'fresh-consultant' ); ?> <input type="text" name="website_hint" value="" tabindex="-1" autocomplete="off"></label></div>
	<?php
}

function fresh_consultant_registration_status() {
	$status = fresh_consultant_request_text( 'pendaftaran' );
	$messages = array(
		'sent'    => __( 'Pendaftaran berhasil dikirim. Tim kami akan menghubungi Anda.', 'fresh-consultant' ),
		'invalid' => __( 'Periksa kembali isian wajib, alamat email, dan jumlah peserta.', 'fresh-consultant' ),
		'expired' => __( 'Formulir kedaluwarsa. Muat ulang halaman dan coba lagi.', 'fresh-consultant' ),
		'failed'  => __( 'Pendaftaran belum terkirim. Silakan coba lagi atau hubungi kami melalui informasi di footer.', 'fresh-consultant' ),
	);
	if ( ! isset( $messages[ $status ] ) ) {
		return;
	}
	$sent = 'sent' === $status;
	?>
	<div id="fresh-registration-status" class="registration-status alert alert-<?php echo $sent ? 'success' : 'danger'; ?>" role="<?php echo $sent ? 'status' : 'alert'; ?>" data-registration-status tabindex="-1">
		<span aria-hidden="true"><?php fresh_consultant_icon( $sent ? 'check2-circle' : 'exclamation-circle' ); ?></span>
		<p><?php echo esc_html( $messages[ $status ] ); ?></p>
	</div>
	<?php
}

function fresh_consultant_registration_redirect( $post_id, $status ) {
	wp_safe_redirect( add_query_arg( 'pendaftaran', $status, get_permalink( $post_id ) ) . '#fresh-registration-status', 303 );
	exit;
}

function fresh_consultant_process_registration() {
	$id       = absint( fresh_consultant_request_text( 'return_id', $_POST ) );
	$post     = get_post( $id );
	$template = $id ? get_page_template_slug( $id ) : '';
	$compact  = 'page-templates/training.php' === $template;
	if ( ! $id || ! $post || 'publish' !== $post->post_status || $post->post_password
		|| ! ( $compact && 'post' === $post->post_type || 'page-templates/registration.php' === $template && 'page' === $post->post_type ) ) {
		wp_die( esc_html__( 'Formulir tidak tersedia.', 'fresh-consultant' ), '', array( 'response' => 400 ) );
	}
	if ( ! wp_verify_nonce( fresh_consultant_request_text( '_fresh_reg_nonce', $_POST ), 'fresh_registration_' . $id ) ) {
		fresh_consultant_registration_redirect( $id, 'expired' );
	}
	if ( ! empty( $_POST['website_hint'] ) ) {
		fresh_consultant_registration_redirect( $id, 'invalid' );
	}
	$values = array();
	$required = $compact ? array( 'course', 'name', 'email', 'company', 'phone', 'message' ) : array( 'name', 'email', 'company', 'phone' );
	foreach ( fresh_consultant_registration_fields() as $key => list( $label, $placeholder, $type, $max ) ) {
		$value = fresh_consultant_request_text( $key, $_POST );
		if ( 'textarea' === $type && isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ) {
			$value = sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) );
		}
		if ( ( in_array( $key, $required, true ) && '' === $value ) || mb_strlen( $value ) > $max ) {
			fresh_consultant_registration_redirect( $id, 'invalid' );
		}
		$values[ $key ] = $value;
	}
	if ( ! is_email( $values['email'] ) || ( '' !== $values['participants'] && ! preg_match( '/^[1-9][0-9]{0,4}$/D', $values['participants'] ) ) ) {
		fresh_consultant_registration_redirect( $id, 'invalid' );
	}
	$recipient = sanitize_email( get_theme_mod( 'fresh_registration_mail' ) ?: get_option( 'admin_email' ) );
	$lines     = array();
	foreach ( fresh_consultant_registration_fields() as $key => list( $label ) ) {
		if ( '' !== $values[ $key ] ) {
			$lines[] = $label . ': ' . $values[ $key ];
		}
	}
	$sent = $recipient && wp_mail(
		$recipient,
		__( 'Pendaftaran pelatihan baru', 'fresh-consultant' ),
		implode( "\n", $lines ),
		array( 'Reply-To: ' . $values['email'] )
	);
	fresh_consultant_registration_redirect( $id, $sent ? 'sent' : 'failed' );
}
add_action( 'admin_post_fresh_consultant_register', 'fresh_consultant_process_registration' );
add_action( 'admin_post_nopriv_fresh_consultant_register', 'fresh_consultant_process_registration' );
