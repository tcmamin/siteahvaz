<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact    = ahvazsite_get_contact_info();
$categories = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 6,
		'hide_empty' => true,
	)
);

if ( is_category() ) {
	$archive_title = single_cat_title( '', false );
	$archive_desc  = category_description() ?: 'مجموعه مقالات و راهنماهای تخصصی در موضوع ' . $archive_title . ' توسط تیم اهواز سایت.';
} elseif ( is_tag() ) {
	$archive_title = single_tag_title( '', false );
	$archive_desc  = 'مطالب مرتبط با برچسب ' . $archive_title . ' در وبلاگ تخصصی اهواز سایت.';
} elseif ( is_search() ) {
	$archive_title = 'نتایج جستجو: ' . get_search_query();
	$archive_desc  = 'مقالات و راهنماهای یافت‌شده متناسب با جستجوی شما.';
} else {
	$archive_title = 'مقالات و راهنمای تخصصی طراحی سایت و سئو';
	$archive_desc  = 'تجربه‌های واقعی تیم اهواز سایت در طراحی وب‌سایت اختصاصی، افزایش سرعت، سئو محلی و رشد فروش آنلاین کسب‌وکارها.';
}
?>

<section class="relative overflow-hidden bg-transparent pb-10 pt-28 text-[#071933] sm:pb-12 sm:pt-32 lg:pt-36">
	<div aria-hidden="true" class="ahv-orb pointer-events-none absolute -left-24 -top-16 h-80 w-80 rounded-full bg-[#0071E3]/14 blur-3xl"></div>
	<div aria-hidden="true" class="ahv-orb ahv-orb-delay pointer-events-none absolute -right-20 top-20 h-72 w-72 rounded-full bg-[#60A5FA]/16 blur-3xl"></div>

	<div class="relative mx-auto max-w-[1240px] px-4 sm:px-6">
		<nav aria-label="مسیر صفحه" class="inline-flex max-w-full items-center gap-1.5 overflow-x-auto whitespace-nowrap rounded-full border border-[#071933]/10 bg-white/90 px-3 py-1 text-[11px] text-[#42526E] shadow-xs [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:gap-2 sm:px-4 sm:py-1.5 sm:text-[12px]">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex shrink-0 items-center gap-1 font-medium transition-colors hover:text-[#0071E3]">
				<svg class="h-3 w-3 sm:h-3.5 sm:w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
				<span>صفحه اصلی</span>
			</a>
			<span aria-hidden="true" class="shrink-0 text-[#071933]/35">‹</span>
			<?php if ( is_category() || is_tag() ) : ?>
				<a href="<?php echo esc_url( ahvazsite_posts_url() ); ?>" class="shrink-0 font-medium transition-colors hover:text-[#0071E3]">مقالات</a>
				<span aria-hidden="true" class="shrink-0 text-[#071933]/35">‹</span>
				<span class="truncate font-bold text-[#0071E3]" aria-current="page"><?php echo esc_html( $archive_title ); ?></span>
			<?php else : ?>
				<span class="truncate font-bold text-[#0071E3]" aria-current="page">مقالات و راهنما</span>
			<?php endif; ?>
		</nav>

		<div class="mt-5 w-full">
			<h1 class="w-full text-[16.5px] font-bold leading-[1.65] tracking-tight text-[#071933] sm:text-[28px] sm:leading-[1.45] lg:text-[34px]">
				<?php echo esc_html( $archive_title ); ?>
			</h1>
			<p class="mt-3 w-full text-[13px] leading-[1.85] text-[#42526E] sm:text-[15.5px]">
				<?php echo esc_html( wp_strip_all_tags( $archive_desc ) ); ?>
			</p>
		</div>

		<?php if ( ! empty( $categories ) ) : ?>
			<div class="mt-7 flex flex-wrap items-center gap-2">
				<a
					href="<?php echo esc_url( ahvazsite_posts_url() ); ?>"
					class="inline-flex min-h-[36px] items-center rounded-full px-4 text-[12px] font-bold transition-colors <?php echo ! is_category() ? 'bg-[#0066CC] text-white shadow-xs' : 'border border-[#071933]/10 bg-white/90 text-[#42526E] hover:border-[#0071E3]/40 hover:text-[#071933]'; ?>"
				>
					همه مقالات
				</a>
				<?php foreach ( $categories as $cat ) : ?>
					<?php $is_current_cat = is_category( $cat->term_id ); ?>
					<a
						href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
						class="inline-flex min-h-[36px] items-center rounded-full px-4 text-[12px] font-medium transition-colors <?php echo $is_current_cat ? 'bg-[#0066CC] font-bold text-white shadow-xs' : 'border border-[#071933]/10 bg-white/90 text-[#42526E] hover:border-[#0071E3]/40 hover:text-[#071933]'; ?>"
					>
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="bg-transparent pb-16 pt-2">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				?>
			</div>

			<?php
			$pagination = paginate_links(
				array(
					'type'      => 'array',
					'prev_text' => '‹ قبلی',
					'next_text' => 'بعدی ›',
				)
			);
			$current_pg = max( 1, (int) get_query_var( 'paged' ) );
			$total_pgs  = max( 1, (int) $GLOBALS['wp_query']->max_num_pages );
			?>
			<nav aria-label="صفحه‌بندی مقالات" class="mt-12 flex flex-wrap items-center justify-center gap-2">
				<?php if ( ! empty( $pagination ) ) : ?>
					<?php foreach ( $pagination as $link ) : ?>
						<?php
						$is_current = strpos( $link, 'current' ) !== false;
						$styled     = str_replace(
							'page-numbers',
							'page-numbers inline-flex min-h-[40px] min-w-[40px] items-center justify-center rounded-full px-3.5 text-[13px] font-bold transition-colors ' . ( $is_current ? 'bg-[#0066CC] text-white shadow-sm' : 'border border-[#071933]/10 bg-white/90 text-[#071933] hover:border-[#0071E3]/40 hover:text-[#0066CC]' ),
							$link
						);
						echo $styled;
						?>
					<?php endforeach; ?>
				<?php else : ?>
					<span aria-current="page" class="tabular-persian inline-flex min-h-[40px] min-w-[40px] items-center justify-center rounded-full bg-[#0066CC] px-4 text-[13px] font-bold text-white shadow-sm">
						۱
					</span>
					<span class="tabular-persian px-2 text-[12px] font-medium text-[#42526E]">
						صفحه <?php echo esc_html( (string) $current_pg ); ?> از <?php echo esc_html( (string) $total_pgs ); ?>
					</span>
				<?php endif; ?>
			</nav>
		<?php else : ?>
			<div class="rounded-[26px] border border-[#071933]/[0.07] bg-white/95 p-8 text-center shadow-[0_18px_48px_rgba(7,25,51,0.05)] sm:p-12">
				<h2 class="text-[18px] font-bold text-[#071933] sm:text-[22px]">هنوز مقاله‌ای در این بخش منتشر نشده است</h2>
				<p class="mt-2.5 text-[14px] text-[#42526E]">به‌زودی راهنماهای تخصصی تیم اهواز سایت در این صفحه قرار می‌گیرند.</p>
				<div class="mt-6 flex flex-wrap items-center justify-center gap-3">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex min-h-[44px] items-center rounded-full bg-[#0066CC] px-6 text-[13px] font-bold text-white hover:bg-[#005BB5]">بازگشت به صفحه اصلی</a>
					<button type="button" data-open-consult class="inline-flex min-h-[44px] cursor-pointer items-center rounded-full border border-[#071933]/15 bg-white px-6 text-[13px] font-bold text-[#071933] hover:bg-[#F4F8FF]">درخواست مشاوره</button>
				</div>
			</div>
		<?php endif; ?>

		<div class="mt-14 overflow-hidden rounded-[24px] bg-gradient-to-l from-[#071933] via-[#0B2D5C] to-[#0071E3] px-5 py-7 text-white shadow-[0_24px_60px_rgba(0,113,227,0.22)] sm:rounded-[26px] sm:px-10 sm:py-10">
			<div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
				<div>
					<span class="inline-block rounded-full bg-white px-3.5 py-1 text-[11px] font-bold text-[#0071E3]">شروع همکاری سریع</span>
					<h2 class="mt-3 text-[18px] font-bold text-white sm:text-[24px]">برای رشد سایت و کسب‌وکار خود آماده مشاوره هستید؟</h2>
					<p class="mt-1.5 text-[13px] text-white/85">تیم اهواز سایت آماده بررسی پروژه و ارائه برآورد شفاف هزینه و زمان است.</p>
				</div>
				<div class="grid w-full shrink-0 grid-cols-2 gap-2 sm:flex sm:w-auto sm:items-center sm:gap-3">
					<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" class="inline-flex min-h-[46px] items-center justify-center whitespace-nowrap rounded-2xl bg-white px-3 text-[12px] font-bold text-[#071933] sm:px-5 sm:text-[13px]">
						تماس: <span dir="ltr" class="mr-1"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
					</a>
					<button type="button" data-open-consult class="inline-flex min-h-[46px] cursor-pointer items-center justify-center whitespace-nowrap rounded-2xl border border-white/30 bg-white/15 px-3 text-[12px] font-bold text-white hover:bg-white/25 sm:px-5 sm:text-[13px]">
						درخواست مشاوره
					</button>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
