<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cats      = get_the_category();
$cat_name  = ! empty( $cats ) ? $cats[0]->name : 'مقالات تخصصی';
$read_mins = ahvazsite_reading_time();
?>
<article <?php post_class( 'ahv-reveal ahv-sheen-card group flex flex-col overflow-hidden rounded-[24px] border border-[#071933]/[0.07] bg-white/95 shadow-[0_14px_40px_rgba(7,25,51,0.05)] backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#0071E3]/30 hover:shadow-[0_22px_50px_rgba(0,113,227,0.1)]' ); ?> data-reveal>
	<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>" class="relative block aspect-[16/10] overflow-hidden bg-gradient-to-br from-[#071933] via-[#0B2D5C] to-[#0071E3]">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large', array( 'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<?php else : ?>
			<div class="flex h-full w-full flex-col items-center justify-center p-6 text-center text-white/90">
				<span class="rounded-full border border-white/25 bg-white/10 px-3 py-1 text-[11px] font-bold backdrop-blur-xs">AHVAZSITE</span>
				<span class="mt-2 text-[12px] text-white/75"><?php echo esc_html( $cat_name ); ?></span>
			</div>
		<?php endif; ?>
	</a>

	<div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
		<div>
			<div class="flex items-center justify-between gap-2 text-[11px]">
				<span class="rounded-full bg-[#EBF3FE] px-3 py-1 font-bold text-[#0066CC]">
					<?php echo esc_html( $cat_name ); ?>
				</span>
				<span class="tabular-persian text-[#42526E]">
					مطالعه <?php echo esc_html( (string) $read_mins ); ?> دقیقه
				</span>
			</div>

			<h2 class="mt-3.5 text-[16px] font-bold leading-[1.55] text-[#071933] transition-colors group-hover:text-[#0066CC] sm:text-[17px]">
				<a href="<?php the_permalink(); ?>" class="block">
					<?php the_title(); ?>
				</a>
			</h2>

			<p class="mt-2.5 line-clamp-2 text-[13px] leading-[1.85] text-[#42526E]">
				<?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?>
			</p>
		</div>

		<div class="mt-5 flex items-center justify-between border-t border-[#071933]/[0.06] pt-4 text-[12px]">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" class="tabular-persian text-[#42526E]">
				<?php echo esc_html( ahvazsite_jalali_date() ); ?>
			</time>
			<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( 'مطالعه مقاله: ' . get_the_title() ); ?>" class="inline-flex items-center gap-1.5 font-bold text-[#0066CC] transition-transform group-hover:-translate-x-0.5">
				<span>مطالعه مقاله</span>
				<span aria-hidden="true">←</span>
			</a>
		</div>
	</div>
</article>
