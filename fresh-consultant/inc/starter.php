<?php
/**
 * Optional, administrator-initiated sample content setup.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

function fresh_consultant_starter_menu() {
	add_theme_page( __( 'Konten contoh Fresh Consultant', 'fresh-consultant' ), __( 'Konten contoh Fresh', 'fresh-consultant' ), 'manage_options', 'fresh-starter', 'fresh_consultant_starter_screen' );
}
add_action( 'admin_menu', 'fresh_consultant_starter_menu' );

function fresh_consultant_starter_screen() {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Konten contoh Fresh Consultant', 'fresh-consultant' ); ?></h1>
		<?php if ( get_option( 'fresh_starter_complete' ) ) : ?>
			<p><?php esc_html_e( 'Konten contoh sudah dipasang. Kelola halaman, pos, kategori, menu, dan media melalui dasbor.', 'fresh-consultant' ); ?></p>
		<?php else : ?>
			<?php if ( 'failed' === fresh_consultant_request_text( 'status' ) ) : ?>
				<div class="notice notice-error"><p><?php esc_html_e( 'Pemasangan belum selesai. Periksa ruang penyimpanan dan izin unggah, lalu coba kembali.', 'fresh-consultant' ); ?></p></div>
			<?php endif; ?>
			<p><?php esc_html_e( 'Tambahkan halaman, contoh pelatihan, menu, dan gambar dari referensi. Konten yang sudah ada tetap tersedia.', 'fresh-consultant' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fresh_consultant_starter">
				<?php wp_nonce_field( 'fresh_consultant_starter' ); ?>
				<?php submit_button( __( 'Pasang konten contoh', 'fresh-consultant' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Convert a failed WordPress API operation into a recoverable installer error.
 */
function fresh_consultant_starter_result( $result ) {
	if ( is_wp_error( $result ) || ! $result ) {
		throw new RuntimeException( is_wp_error( $result ) ? $result->get_error_message() : 'Operation did not return a result.' );
	}
	return $result;
}

function fresh_consultant_starter_entry( $key, $data ) {
	$posts = get_posts(
		array(
			'post_type'        => $data['post_type'],
			'post_status'      => 'any',
			'numberposts'      => 1,
			'fields'           => 'ids',
			'meta_key'         => '_fresh_starter_key', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'       => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'suppress_filters' => true,
		)
	);
	if ( $posts ) {
		return (int) $posts[0];
	}
	$data['post_status'] = 'publish';
	$data['meta_input']['_fresh_starter_key'] = $key;
	return fresh_consultant_starter_result( wp_insert_post( wp_slash( $data ), true ) );
}

function fresh_consultant_starter_media( $name, $alt ) {
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_fresh_starter_key', 'meta_value' => $name ) );
	if ( $existing ) {
		return (int) $existing[0];
	}

	$file = get_theme_file_path( 'assets/images/' . $name );
	if ( ! is_readable( $file ) ) {
		throw new RuntimeException( 'Sample image is unavailable.' );
	}
	$upload = wp_upload_bits( $name, null, file_get_contents( $file ) );
	if ( $upload['error'] ) {
		throw new RuntimeException( $upload['error'] );
	}
	$attachment = wp_insert_attachment( array( 'post_title' => $alt ?: pathinfo( $name, PATHINFO_FILENAME ), 'post_mime_type' => $upload['type'], 'post_status' => 'inherit' ), $upload['file'], 0, true );
	if ( is_wp_error( $attachment ) || ! $attachment ) {
		wp_delete_file( $upload['file'] );
	}
	$id = fresh_consultant_starter_result( $attachment );
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_fresh_starter_key', $name );
	return $id;
}

function fresh_consultant_starter_term( $name, $slug, $parent = 0 ) {
	$term = get_category_by_slug( $slug );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$term = fresh_consultant_starter_result( wp_insert_term( $name, 'category', array( 'slug' => $slug, 'parent' => $parent ) ) );
	return (int) $term['term_id'];
}

function fresh_consultant_starter_menu_items( $location, $active_locations, $items ) {
	if ( ! empty( $active_locations[ $location ] ) ) {
		return (int) $active_locations[ $location ];
	}
	$stored = (int) get_option( 'fresh_starter_menu_' . $location );
	$menu   = $stored ? wp_get_nav_menu_object( $stored ) : false;
	if ( $menu ) {
		$menu_id = (int) $menu->term_id;
	} else {
		/* translators: %s: navigation location. */
		$name = sprintf( __( 'Fresh Consultant — %s', 'fresh-consultant' ), $location );
		$menu_id = fresh_consultant_starter_result( wp_create_nav_menu( wp_unique_term_slug( $name, (object) array( 'taxonomy' => 'nav_menu', 'parent' => 0 ) ) ) );
		wp_update_nav_menu_object( $menu_id, array( 'menu-name' => $name . ' #' . $menu_id ) );
		update_option( 'fresh_starter_menu_' . $location, $menu_id, false );
	}
	$new_ids = array();
	$existing = wp_get_nav_menu_items( $menu_id );
	foreach ( $items as $key => list( $page_id, $label, $parent_key ) ) {
		$parent = $new_ids[ $parent_key ] ?? 0;
		foreach ( (array) $existing as $item ) {
			if ( (int) $item->object_id === $page_id && (int) $item->menu_item_parent === $parent && $label === $item->title ) {
				$new_ids[ $key ] = (int) $item->ID;
				continue 2;
			}
		}
		$new_ids[ $key ] = fresh_consultant_starter_result( wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $page_id, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent ) ) );
	}
	return $menu_id;
}

function fresh_consultant_install_starter() {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Akses ditolak.', 'fresh-consultant' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'fresh_consultant_starter' );

	$target = admin_url( 'themes.php?page=fresh-starter' );
	$lock   = (int) get_option( 'fresh_starter_lock' );
	if ( $lock && $lock < time() - 15 * MINUTE_IN_SECONDS ) {
		delete_option( 'fresh_starter_lock' );
	}
	if ( get_option( 'fresh_starter_complete' ) || ! add_option( 'fresh_starter_lock', time(), '', false ) ) {
		wp_safe_redirect( $target );
		exit;
	}

	try {
		fresh_consultant_populate_starter();
		update_option( 'fresh_starter_complete', true, false );
	} catch ( RuntimeException $error ) {
		$target = add_query_arg( 'status', 'failed', $target );
	} finally {
		delete_option( 'fresh_starter_lock' );
	}

	wp_safe_redirect( $target );
	exit;
}
add_action( 'admin_post_fresh_consultant_starter', 'fresh_consultant_install_starter' );

function fresh_consultant_populate_starter() {
	$catalog = fresh_consultant_starter_entry(
		'catalog',
		array(
			'post_type'    => 'page',
			'post_name'    => 'pelatihan',
			'post_title'   => __( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ),
			'post_excerpt' => __( 'Program Pelatihan', 'fresh-consultant' ),
			'page_template'=> 'page-templates/catalog.php',
		)
	);
	$registration = fresh_consultant_starter_entry(
		'registration',
		array(
			'post_type'    => 'page',
			'post_name'    => 'pendaftaran',
			'post_title'   => __( 'Pendaftaran Pelatihan', 'fresh-consultant' ),
			'post_excerpt' => __( 'Lengkapi data secara bertahap', 'fresh-consultant' ),
			'page_template'=> 'page-templates/registration.php',
			'post_content' => '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html__( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ) . '</h2><!-- /wp:heading -->',
		)
	);
	$about   = fresh_consultant_starter_entry( 'about', array( 'post_type' => 'page', 'post_name' => 'tentang-kami', 'post_title' => __( 'Tentang Kami', 'fresh-consultant' ), 'post_content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Fresh Consultant menyediakan program pelatihan dan pengembangan kompetensi profesional.', 'fresh-consultant' ) . '</p><!-- /wp:paragraph -->' ) );
	$blog    = fresh_consultant_starter_entry( 'blog', array( 'post_type' => 'page', 'post_name' => 'artikel', 'post_title' => __( 'Artikel', 'fresh-consultant' ) ) );
	$events  = fresh_consultant_starter_entry( 'activity', array( 'post_type' => 'page', 'post_name' => 'aktivitas', 'post_title' => __( 'Aktivitas', 'fresh-consultant' ) ) );
	$contact = fresh_consultant_starter_entry( 'contact', array( 'post_type' => 'page', 'post_name' => 'kontak', 'post_title' => __( 'Kontak', 'fresh-consultant' ), 'post_content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Hubungi tim Fresh Consultant melalui telepon atau email di bawah ini.', 'fresh-consultant' ) . '</p><!-- /wp:paragraph -->' ) );

	$catalog_image = fresh_consultant_starter_media( 'training-hero.webp', '' );
	$registration_image = fresh_consultant_starter_media( 'registration-worker.webp', '' );
	$course_image = fresh_consultant_starter_media( 'training-workers.webp', __( 'Dua pekerja konstruksi meninjau tablet di depan gedung bertingkat', 'fresh-consultant' ) );
	$card_image = fresh_consultant_starter_media( 'training-card-workers.webp', __( 'Dua pekerja konstruksi di depan gedung bertingkat', 'fresh-consultant' ) );
	update_post_meta( $course_image, '_fresh_training_card_image', $card_image );
	set_post_thumbnail( $catalog, $catalog_image );
	set_post_thumbnail( $registration, $registration_image );

	$settings = array(
		'custom_logo'             => fresh_consultant_starter_media( 'brand-blue.png', 'Fresh Consultant' ),
		'fresh_light_logo'         => fresh_consultant_starter_media( 'brand-white.png', 'Fresh Consultant' ),
		'fresh_association'        => fresh_consultant_starter_media( 'badge-association.webp', 'ALPK3 Indonesia' ),
		'fresh_iso_9001'           => fresh_consultant_starter_media( 'badge-iso-9001.webp', 'ISO 9001:2015' ),
		'fresh_iso_45001'          => fresh_consultant_starter_media( 'badge-iso-45001.webp', 'ISO 45001:2018' ),
		'fresh_company'            => 'PT FRESH GALANG MANDIRI',
		'fresh_address'            => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
		'fresh_phone'              => '(0274) 422-1986',
		'fresh_email'              => 'fresh_consultant@yahoo.com',
		'fresh_linkedin'           => 'https://www.linkedin.com/company/pt-fresh-galang-mandiri',
		'fresh_instagram'          => 'https://www.instagram.com/fresh_consultant/',
		'fresh_facebook'           => 'https://www.facebook.com/fresh.consultant.yogyakarta/',
		'fresh_youtube'            => 'https://www.youtube.com/channel/UCjCVF3_C3QPcxZ7WliLC3Zw',
		'fresh_tiktok'             => 'https://www.tiktok.com/@fresh_consultant',
		'fresh_registration_page'  => $registration,
		'fresh_contact_page'       => $contact,
	);
	foreach ( $settings as $key => $value ) {
		if ( ! get_theme_mod( $key ) ) {
			set_theme_mod( $key, $value );
		}
	}

	$facets   = fresh_consultant_facets();
	$category = fresh_consultant_starter_term( __( 'Kategori pelatihan', 'fresh-consultant' ), $facets['category']['slug'] );
	$method   = fresh_consultant_starter_term( __( 'Metode pelatihan', 'fresh-consultant' ), $facets['method']['slug'] );
	$city     = fresh_consultant_starter_term( __( 'Lokasi pelatihan', 'fresh-consultant' ), $facets['city']['slug'] );
	$safety   = fresh_consultant_starter_term( 'K3 & Safety', 'k3-safety', $category );
	$online   = fresh_consultant_starter_term( 'Online', 'fresh-online', $method );
	$offline  = fresh_consultant_starter_term( 'Tatap Muka (Offline)', 'fresh-offline', $method );
	$yogya    = fresh_consultant_starter_term( 'Yogyakarta', 'yogyakarta', $city );

	ob_start();
	require get_theme_file_path( 'patterns/training-detail.php' );
	$pattern = trim( ob_get_clean() );

	foreach ( fresh_consultant_groups() as $group => $label ) {
		$group_id = fresh_consultant_starter_term( $label, $group );
		for ( $index = 0; $index < 13; ++$index ) {
			$featured = 'fresh-certified' === $group && 0 === $index;
			$title = $featured ? __( 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI', 'fresh-consultant' ) : __( 'Pelatihan Ahli K3 Umum', 'fresh-consultant' );
			$id = fresh_consultant_starter_entry(
				$group . '-' . $index,
				array(
					'post_type'      => 'post',
					'post_title'     => $title,
					'post_category'  => array( $group_id, $safety, $featured ? $offline : $online, $yogya ),
					'page_template'  => 'page-templates/training.php',
					'post_date'      => wp_date( 'Y-m-d H:i:s', time() - $index * HOUR_IN_SECONDS ),
					'comment_status' => 'closed',
					'post_content'   => $featured ? $pattern : '<!-- wp:heading {"anchor":"overview"} --><h2 class="wp-block-heading" id="overview">' . esc_html__( 'Tentang Pelatihan', 'fresh-consultant' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Hubungi kami untuk informasi mengenai materi dan jadwal pelatihan ini.', 'fresh-consultant' ) . '</p><!-- /wp:paragraph -->',
					'meta_input'     => array(
						'_fresh_training_date'   => $featured ? '2 - 4 September 2026' : '12 September 2026',
						'_fresh_training_notice' => $featured ? __( 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)', 'fresh-consultant' ) : '',
					),
				)
			);
			set_post_thumbnail( $id, $course_image );
		}
	}

	$locations = get_nav_menu_locations();
	$locations['primary'] = fresh_consultant_starter_menu_items( 'primary', $locations, array(
		'home'  => array( $catalog, __( 'Beranda', 'fresh-consultant' ), '' ),
		'about' => array( $about, __( 'Tentang Kami', 'fresh-consultant' ), '' ),
		'train' => array( $catalog, __( 'Pelatihan', 'fresh-consultant' ), '' ),
		'list'  => array( $catalog, __( 'Katalog pelatihan', 'fresh-consultant' ), 'train' ),
		'apply' => array( $registration, __( 'Pendaftaran', 'fresh-consultant' ), 'train' ),
		'blog'  => array( $blog, __( 'Artikel', 'fresh-consultant' ), '' ),
		'event' => array( $events, __( 'Aktivitas', 'fresh-consultant' ), '' ),
		'help'  => array( $contact, __( 'Kontak', 'fresh-consultant' ), '' ),
	) );
	$locations['footer'] = fresh_consultant_starter_menu_items( 'footer', $locations, array(
		'home'  => array( $catalog, __( 'Beranda', 'fresh-consultant' ), '' ),
		'about' => array( $about, __( 'Tentang Kami', 'fresh-consultant' ), '' ),
		'help'  => array( $contact, __( 'Kontak', 'fresh-consultant' ), '' ),
		'blog'  => array( $blog, __( 'Artikel', 'fresh-consultant' ), '' ),
		'event' => array( $events, __( 'Aktivitas', 'fresh-consultant' ), '' ),
	) );
	set_theme_mod( 'nav_menu_locations', $locations );

	if ( ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $catalog );
	}
	if ( ! get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $blog );
	}
}
