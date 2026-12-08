<?php
/**
 * WordPress comments and reply form.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<section class="entry-comments" id="comments" aria-labelledby="comments-heading">
	<h2 id="comments-heading"><?php esc_html_e( 'Komentar', 'fresh-consultant' ); ?></h2>
	<?php if ( have_comments() ) : ?>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 48 ) ); ?></ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
