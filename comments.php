<?php
/**
 * Comments template for Lynxhub Theme.
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="lh-card lh-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="lh-section__title" style="color:var(--lh-text-primary); font-size:1.35rem;">
			<?php
			$comment_count = (int) get_comments_number();
			printf(
				/* translators: %d: number of comments */
				esc_html( _n( '%d commentaire', '%d commentaires', $comment_count, 'lynxhub-theme' ) ),
				$comment_count
			);
			?>
		</h2>

		<ol class="lh-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 42,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit' => 'lh-btn lh-btn--primary',
		)
	);
	?>
</section>
