<?php
/**
 * Temporary visual placeholders for themed pages.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="fresh-page-skeleton" class="page-skeleton" hidden>
	<p class="visually-hidden" role="status"><?php esc_html_e( 'Memuat halaman…', 'fresh-consultant' ); ?></p>
	<div aria-hidden="true">
		<?php if ( fresh_consultant_is_catalog() ) : ?>
			<div class="skeleton-hero">
				<div class="site-container skeleton-hero-inner">
					<div class="skeleton-stack">
						<span class="skeleton-shape skeleton-kicker"></span>
						<span class="skeleton-shape skeleton-heading"></span>
						<span class="skeleton-shape skeleton-heading skeleton-heading-short"></span>
					</div>
					<span class="skeleton-shape skeleton-hero-art"></span>
				</div>
			</div>
			<div class="site-container skeleton-catalog">
				<span class="skeleton-shape skeleton-search"></span>
				<div class="skeleton-grid">
					<?php for ( $index = 0; $index < 3; ++$index ) : ?>
						<span class="skeleton-shape skeleton-card"></span>
					<?php endfor; ?>
				</div>
			</div>
		<?php elseif ( is_page_template( 'page-templates/registration.php' ) ) : ?>
			<div class="site-container skeleton-reading">
				<div class="skeleton-registration">
					<span class="skeleton-shape skeleton-registration-aside"></span>
					<div class="skeleton-stack skeleton-registration-fields">
						<span class="skeleton-shape skeleton-heading"></span>
						<span class="skeleton-shape skeleton-progress"></span>
						<span class="skeleton-shape skeleton-search"></span>
						<span class="skeleton-shape skeleton-search"></span>
						<span class="skeleton-shape skeleton-button"></span>
					</div>
				</div>
			</div>
		<?php elseif ( fresh_consultant_is_training() ) : ?>
			<div class="site-container skeleton-reading">
				<div class="skeleton-detail">
					<div class="skeleton-stack">
						<span class="skeleton-shape skeleton-heading"></span>
						<span class="skeleton-shape skeleton-heading skeleton-heading-short"></span>
						<span class="skeleton-shape skeleton-text"></span>
						<span class="skeleton-shape skeleton-button"></span>
					</div>
					<span class="skeleton-shape skeleton-detail-art"></span>
				</div>
				<span class="skeleton-shape skeleton-training-band"></span>
			</div>
		<?php else : ?>
			<div class="site-container skeleton-reading skeleton-stack">
				<span class="skeleton-shape skeleton-heading"></span>
				<span class="skeleton-shape skeleton-text"></span>
				<span class="skeleton-shape skeleton-text skeleton-heading-short"></span>
				<div class="skeleton-grid">
					<?php for ( $index = 0; $index < 3; ++$index ) : ?>
						<span class="skeleton-shape skeleton-reading-card"></span>
					<?php endfor; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
