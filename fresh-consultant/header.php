<?php
/**
 * Site header.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$dark           = fresh_consultant_is_catalog();
$contact        = fresh_consultant_page_link( 'contact' );
$skeleton_delay = fresh_consultant_skeleton_delay();
?>
<!doctype html>
<html <?php language_attributes(); ?><?php if ( $skeleton_delay ) : ?> data-fresh-skeleton-delay="<?php echo esc_attr( $skeleton_delay ); ?>"<?php endif; ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( $dark ? 'fresh-catalog' : '' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link visually-hidden-focusable" href="#primary-content"><?php esc_html_e( 'Lewati ke konten', 'fresh-consultant' ); ?></a>
<header class="site-header<?php echo $dark ? ' site-header-overlay' : ''; ?>"<?php echo $dark ? ' data-bs-theme="dark"' : ''; ?>>
	<nav class="navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Navigasi utama', 'fresh-consultant' ); ?>">
		<div class="site-container navbar-inner">
			<?php fresh_consultant_brand( $dark ); ?>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#fresh-primary-nav" aria-controls="fresh-primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Buka navigasi', 'fresh-consultant' ); ?>">
				<span aria-hidden="true"><?php fresh_consultant_icon( 'list' ); ?></span>
			</button>
			<div class="collapse navbar-collapse" id="fresh-primary-nav">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar-nav',
						'fallback_cb'    => false,
						'depth'          => 2,
						'walker'         => new Fresh_Consultant_Nav(),
					)
				);
				?>
				<div class="header-actions ms-lg-auto">
					<button class="search-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#fresh-header-search" aria-expanded="false" aria-controls="fresh-header-search" aria-label="<?php esc_attr_e( 'Buka pencarian', 'fresh-consultant' ); ?>">
						<span aria-hidden="true"><?php fresh_consultant_icon( 'search' ); ?></span>
					</button>
					<?php if ( $contact ) : ?>
						<a class="btn btn-primary header-cta" href="<?php echo esc_url( $contact ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</nav>
	<div id="fresh-header-search" class="collapse header-search" data-bs-theme="light">
		<div class="header-search-surface"><?php get_search_form( array( 'aria_label' => __( 'Pencarian situs', 'fresh-consultant' ) ) ); ?></div>
	</div>
</header>
<?php if ( $skeleton_delay ) { get_template_part( 'template-parts/components/page-skeleton' ); } ?>
