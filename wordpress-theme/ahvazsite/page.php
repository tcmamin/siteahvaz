<?php
/**
 * Generic Page template for Ahvaz Site theme.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_page( array( 'about', 'درباره-ما' ) ) ) {
	get_template_part( 'page', 'about' );
	return;
}

if ( is_page( array( 'contact', 'تماس-با-ما' ) ) ) {
	get_template_part( 'page', 'contact' );
	return;
}

if ( is_page( array( 'website-design-pricing', 'pricing', 'تعرفه-طراحی-سایت' ) ) ) {
	get_template_part( 'template-pricing-services' );
	return;
}

if ( is_page( array( 'web-design', 'tarahi-site', 'website-design', 'gold-website', 'tarahi-site-tala', 'طراحی-سایت', 'طراحی-سایت-اهواز', 'طراحی-سایت-طلا-فروشی' ) ) ) {
	get_template_part( 'template-landing-web-design' );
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
			<article <?php post_class(); ?>>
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
