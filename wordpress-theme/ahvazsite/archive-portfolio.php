<?php
/**
 * Archive & Category Template for Portfolio CPT
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact    = ahvazsite_get_contact_info();
$terms      = get_terms( array( 'taxonomy' => 'portfolio_cat', 'hide_empty' => true ) );
$active_cat = is_tax( 'portfolio_cat' ) ? get_queried_object() : null;
?>

<section class="ahv-hero-pattern relative bg-transparent pb-10 pt-28 text-[#071933] sm:pb-14 sm:pt-36">
	<div class="relative z-10 mx-auto max-w-[1240px] px-4 sm:px-6">
		<nav aria-label="مسیر صفحه" class="inline-flex items-center gap-2 rounded-full border border-[#071933]/10 bg-white/90 px-4 py-1.5 text-[12px] text-[#42526E]">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0071E3]">صفحه اصلی</a>
			<span aria-hidden="true">/</span>
			<?php if ( $active_cat ) : ?>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>" class="transition-colors hover:text-[#0071E3]">نمونه‌کارها</a>
				<span aria-hidden="true">/</span>
				<span class="font-bold text-[#0071E3]" aria-current="page"><?php echo esc_html( $active_cat->name ); ?></span>
			<?php else : ?>
				<span class="font-bold text-[#0071E3]" aria-current="page">نمونه‌کارها</span>
			<?php endif; ?>
		</nav>

		<div class="mt-5 max-w-3xl">
			<h1 class="text-[28px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[36px]">
				<?php echo $active_cat ? esc_html( 'نمونه‌کارهای ' . $active_cat->name ) : 'نمونه‌کارهای اهواز سایت'; ?>
			</h1>
			<p class="mt-3 text-[15px] leading-[1.9] text-[#42526E]">
				<?php echo $active_cat && $active_cat->description ? esc_html( $active_cat->description ) : 'گزیده‌ای از پروژه‌های طراحی سایت، فروشگاه اینترنتی، سامانه اختصاصی و سئو اجراشده برای کسب‌وکارهای پیشرو.'; ?>
			</p>
		</div>

		<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
			<div class="mt-7 flex flex-wrap items-center gap-2">
				<a
					href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>"
					class="inline-flex min-h-[38px] items-center rounded-full px-4 text-[13px] font-semibold transition-colors <?php echo ! $active_cat ? 'bg-[#0071E3] text-white' : 'border border-[#071933]/12 bg-white text-[#42526E] hover:border-[#0071E3] hover:text-[#0071E3]'; ?>"
				>
					همه نمونه‌کارها
				</a>
				<?php foreach ( $terms as $term ) : ?>
					<?php $is_cur = $active_cat && (int) $active_cat->term_id === (int) $term->term_id; ?>
					<a
						href="<?php echo esc_url( get_term_link( $term ) ); ?>"
						class="inline-flex min-h-[38px] items-center rounded-full px-4 text-[13px] font-semibold transition-colors <?php echo $is_cur ? 'bg-[#0071E3] text-white' : 'border border-[#071933]/12 bg-white text-[#42526E] hover:border-[#0071E3] hover:text-[#0071E3]'; ?>"
					>
						<?php echo esc_html( $term->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="bg-transparent pb-16 pt-2 md:pb-24">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php
					$cats = get_the_terms( get_the_ID(), 'portfolio_cat' );
					$cat_name = ( ! empty( $cats ) && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
					?>
					<article class="group flex flex-col overflow-hidden rounded-[24px] border border-[#071933]/[0.08] bg-white/95 shadow-[0_14px_40px_rgba(7,25,51,0.04)] transition-all duration-300 hover:-translate-y-1 hover:border-[#0071E3]/30">
						<div class="relative aspect-[16/10] overflow-hidden bg-[#F4F8FF]">
							<a href="<?php the_permalink(); ?>" class="block h-full w-full">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', array( 'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
								<?php else : ?>
									<div class="flex h-full w-full items-center justify-center text-[13px] text-[#6E6E73]">بدون تصویر</div>
								<?php endif; ?>
							</a>
							<?php if ( $cat_name ) : ?>
								<span class="pointer-events-none absolute right-3 top-3 z-10 rounded-full bg-[#EBF3FE] px-3 py-1 text-[11px] font-bold text-[#0071E3] shadow-xs">
									<?php echo esc_html( $cat_name ); ?>
								</span>
							<?php endif; ?>
						</div>

						<div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
							<h2 class="line-clamp-2 min-h-[2.75em] text-[15.5px] font-bold leading-[1.45] text-[#071933] transition-colors group-hover:text-[#0071E3]">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>

							<div class="mt-4 border-t border-[#071933]/[0.06] pt-3.5">
								<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1.5 text-[13px] font-bold text-[#0071E3] hover:text-[#071933]">
									<span>مشاهده جزئیات پروژه</span>
									<span aria-hidden="true">←</span>
								</a>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="mt-10 flex justify-center">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => '→ قبلی',
						'next_text' => 'بعدی ←',
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-12 text-center text-[14px] text-[#42526E]">
				هنوز نمونه‌کاری در این بخش ثبت نشده است.
			</div>
		<?php endif; ?>

		<div class="mt-12 rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_14px_40px_rgba(7,25,51,0.04)] sm:p-8">
			<div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
				<div class="max-w-2xl">
					<p class="text-[12px] font-bold text-[#0071E3]">آماده شروع پروژه بعدی هستید؟</p>
					<h2 class="mt-1.5 text-[19px] font-bold leading-[1.45] text-[#071933] sm:text-[23px]">
						برآورد شفاف هزینه و زمان اجرا برای کسب‌وکار شما
					</h2>
					<p class="mt-2 text-[13.5px] leading-[1.8] text-[#42526E]">
						با بیش از ۱۰ سال سابقه در اهواز، قرارداد مکتوب و پشتیبانی فنی واقعی، وب‌سایت یا فروشگاه آنلاین برندتان را با استاندارد سرعت و سئو پیاده‌سازی می‌کنیم.
					</p>
				</div>
				<div class="flex w-full shrink-0 flex-col gap-3 sm:flex-row sm:items-center lg:w-auto">
					<button
						type="button"
						data-open-consult
						class="inline-flex min-h-[46px] w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-full bg-[#0071E3] px-6 text-[13.5px] font-bold text-white transition-colors hover:bg-[#005BB5] sm:w-auto"
					>
						<span>درخواست مشاوره رایگان</span>
						<span aria-hidden="true">←</span>
					</button>
					<a
						href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>"
						class="inline-flex min-h-[46px] w-full items-center justify-center whitespace-nowrap rounded-full border border-[#071933]/15 bg-[#F7FAFF] px-5 text-[13px] font-bold text-[#071933] transition-colors hover:border-[#0071E3]/40 hover:text-[#0071E3] sm:w-auto"
					>
						مشاهده تعرفه‌ها
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
