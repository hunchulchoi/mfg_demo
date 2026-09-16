<?php
/**
 * Fallback template — renders front sections on front page, basic loop otherwise.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'max-w-3xl mx-auto px-4 py-16' ); ?>>
				<h1 class="text-3xl font-extrabold text-slate-900 mb-6"><?php the_title(); ?></h1>
				<div class="prose text-sm text-slate-700"><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
	else :
		?>
		<div class="max-w-3xl mx-auto px-4 py-24 text-center text-slate-500">콘텐츠가 없습니다.</div>
	<?php endif; ?>
</main>
<?php
get_footer();
