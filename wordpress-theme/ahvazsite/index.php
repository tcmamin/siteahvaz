<?php
/**
 * Main index template for Ahvaz Site theme.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_front_page() ) {
	get_template_part( 'front-page' );
	return;
}

get_header();
?>
<section class="mx-auto max-w-4xl px-6 pb-20 pt-36 text-right">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'mb-12' ); ?>>
				<h1 class="text-3xl font-bold text-[#1D1D1F]"><?php the_title(); ?></h1>
				<div class="mt-6 leading-8 text-[#424245]">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
	endif;
	?>
</section>
<?php
get_footer();
