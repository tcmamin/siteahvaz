<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact = ahvazsite_get_contact_info();

while ( have_posts() ) :
	the_post();
	$post_id    = get_the_ID();
	$cats       = get_the_category( $post_id );
	$primary_cat = ! empty( $cats ) ? $cats[0] : null;
	$read_mins  = ahvazsite_reading_time( $post_id );
	$tags       = get_the_tags( $post_id );
	$prev_post  = get_previous_post();
	$next_post  = get_next_post();

	$related_args = array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ),
		'ignore_sticky_posts' => true,
	);
	if ( $primary_cat ) {
		$related_args['cat'] = $primary_cat->term_id;
	}
	$related_q = new WP_Query( $related_args );
	?>

	<section class="relative overflow-hidden bg-transparent pb-8 pt-28 text-[#071933] sm:pb-10 sm:pt-32 lg:pt-36">
		<div aria-hidden="true" class="ahv-orb pointer-events-none absolute -left-24 -top-16 h-80 w-80 rounded-full bg-[#0071E3]/14 blur-3xl"></div>
		<div aria-hidden="true" class="ahv-orb ahv-orb-delay pointer-events-none absolute -right-20 top-20 h-72 w-72 rounded-full bg-[#60A5FA]/16 blur-3xl"></div>

		<div class="relative mx-auto max-w-[1240px] px-4 sm:px-6">
			<nav aria-label="مسیر صفحه" class="inline-flex max-w-full items-center gap-1.5 overflow-x-auto whitespace-nowrap rounded-full border border-[#071933]/10 bg-white/90 px-3 py-1 text-[11px] text-[#42526E] shadow-xs [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:gap-2 sm:px-4 sm:py-1.5 sm:text-[12px]">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex shrink-0 items-center gap-1 font-medium transition-colors hover:text-[#0071E3]">
					<svg class="h-3 w-3 sm:h-3.5 sm:w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
					<span>صفحه اصلی</span>
				</a>
				<span aria-hidden="true" class="shrink-0 text-[#071933]/35">‹</span>
				<a href="<?php echo esc_url( ahvazsite_posts_url() ); ?>" class="shrink-0 font-medium transition-colors hover:text-[#0071E3]">مقالات</a>
				<?php if ( $primary_cat ) : ?>
					<span aria-hidden="true" class="shrink-0 text-[#071933]/35">‹</span>
					<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>" class="shrink-0 font-medium transition-colors hover:text-[#0071E3]"><?php echo esc_html( $primary_cat->name ); ?></a>
				<?php endif; ?>
				<span aria-hidden="true" class="shrink-0 text-[#071933]/35">‹</span>
				<span class="max-w-[130px] truncate font-bold text-[#0071E3] sm:max-w-none" aria-current="page"><?php echo esc_html( get_the_title() ); ?></span>
			</nav>

			<div class="mt-5 grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
				<header class="<?php echo has_post_thumbnail() ? 'lg:col-span-6' : 'lg:col-span-12'; ?>">
					<div class="flex flex-wrap items-center gap-2 text-[11px] sm:gap-2.5 sm:text-[12px]">
						<?php if ( $primary_cat ) : ?>
							<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>" class="rounded-full bg-[#0066CC] px-3 py-1 font-bold text-white sm:px-3.5">
								<?php echo esc_html( $primary_cat->name ); ?>
							</a>
						<?php endif; ?>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" class="tabular-persian rounded-full border border-[#071933]/10 bg-white/90 px-3 py-1 text-[#42526E] sm:px-3.5">
							<?php echo esc_html( ahvazsite_jalali_date() ); ?>
						</time>
						<span class="tabular-persian rounded-full border border-[#071933]/10 bg-white/90 px-3 py-1 text-[#42526E] sm:px-3.5">
							زمان مطالعه: <?php echo esc_html( (string) $read_mins ); ?> دقیقه
						</span>
					</div>

					<h1 class="mt-4 w-full text-[18px] font-bold leading-[1.7] tracking-tight text-[#071933] sm:text-[22px] sm:leading-[1.55] lg:text-[28px]">
						<?php the_title(); ?>
					</h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="lg:col-span-6">
						<div class="overflow-hidden rounded-[22px] border border-[#071933]/10 bg-[#F4F8FF] shadow-[0_24px_65px_rgba(7,25,51,0.1)] sm:rounded-[28px]">
							<?php the_post_thumbnail( 'large', array( 'class' => 'block h-auto w-full object-cover', 'fetchpriority' => 'high', 'decoding' => 'sync' ) ); ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="bg-transparent pb-16 pt-2">
		<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
			<div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
				<article <?php post_class( 'lg:col-span-8' ); ?>>
					<div class="rounded-[22px] border border-[#071933]/[0.07] bg-white/95 px-5 py-6 shadow-[0_18px_48px_rgba(7,25,51,0.05)] backdrop-blur-sm sm:rounded-[28px] sm:p-9 lg:p-10">
						<div class="ahv-article-prose">
							<?php the_content(); ?>
						</div>

						<div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-[#071933]/[0.08] pt-6">
							<div class="flex flex-wrap items-center gap-2">
								<?php if ( ! empty( $tags ) ) : ?>
									<?php foreach ( $tags as $tag ) : ?>
										<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="rounded-full bg-[#F4F8FF] px-3 py-1 text-[12px] font-medium text-[#071933] hover:bg-[#E5EFFD] hover:text-[#0066CC]">
											#<?php echo esc_html( $tag->name ); ?>
										</a>
									<?php endforeach; ?>
								<?php else : ?>
									<span class="text-[12px] text-[#42526E]">منتشر شده توسط تیم تحریریه اهواز سایت</span>
								<?php endif; ?>
							</div>

							<button
								type="button"
								data-copy-text="<?php echo esc_url( get_permalink() ); ?>"
								class="inline-flex min-h-[38px] cursor-pointer items-center gap-1.5 rounded-full border border-[#071933]/10 bg-[#F7FAFF] px-4 text-[12px] font-bold text-[#071933] transition-colors hover:border-[#0071E3]/40 hover:text-[#0066CC]"
							>
								<span>کپی لینک مقاله</span>
							</button>
						</div>
					</div>

					<?php if ( $prev_post || $next_post ) : ?>
						<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
							<?php if ( $prev_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="group rounded-[22px] border border-[#071933]/[0.07] bg-white/90 p-5 shadow-xs transition-all hover:-translate-y-0.5 hover:border-[#0071E3]/30">
									<div class="text-[11px] font-bold text-[#0066CC]">مقاله قبلی →</div>
									<div class="mt-1.5 text-[14px] font-bold leading-snug text-[#071933] group-hover:text-[#0066CC]"><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></div>
								</a>
							<?php endif; ?>
							<?php if ( $next_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="group rounded-[22px] border border-[#071933]/[0.07] bg-white/90 p-5 text-left shadow-xs transition-all hover:-translate-y-0.5 hover:border-[#0071E3]/30">
									<div class="text-[11px] font-bold text-[#0066CC]">← مقاله بعدی</div>
									<div class="mt-1.5 text-[14px] font-bold leading-snug text-[#071933] group-hover:text-[#0066CC]"><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></div>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</article>

				<aside class="space-y-6 lg:col-span-4">
					<div class="ahv-sticky-sidebar lg:sticky space-y-6">
						<div class="rounded-[24px] bg-gradient-to-br from-[#071933] via-[#0B2D5C] to-[#0071E3] p-6 text-white shadow-[0_20px_50px_rgba(0,113,227,0.2)] sm:p-7">
							<span class="inline-block rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#0071E3]">مشاوره تخصصی</span>
							<h2 class="mt-4 text-[16px] font-bold leading-snug text-white sm:text-[17px]">نیاز به طراحی سایت یا سئو برای برندتان دارید؟</h2>
							<p class="mt-2 text-[13px] leading-[1.85] text-white/85">
								با بیش از ۱۰ سال تجربه در اهواز و سراسر ایران، بهترین راهکار فنی و قیمتی را به شما پیشنهاد می‌دهیم.
							</p>
							<div class="mt-5 space-y-2.5">
								<button type="button" data-open-consult class="ahv-btn-shimmer min-h-[46px] w-full cursor-pointer rounded-full bg-white px-5 text-[13px] font-bold text-[#071933] hover:bg-[#F0F6FF]">
									درخواست مشاوره رایگان ←
								</button>
								<a href="<?php echo esc_url( home_url( '/#calculator' ) ); ?>" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-full border border-white/30 bg-white/10 px-5 text-[12px] font-bold text-white hover:bg-white/20">
									محاسبه آنلاین هزینه پروژه
								</a>
							</div>
						</div>

						<div class="rounded-[24px] border border-[#071933]/[0.07] bg-white/95 p-6 shadow-[0_14px_38px_rgba(7,25,51,0.05)]">
							<div class="text-[14px] font-bold text-[#071933]">ارتباط مستقیم با اهواز سایت</div>
							<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" dir="ltr" class="mt-3 block text-right text-[20px] font-bold text-[#0066CC] hover:underline">
								<?php echo esc_html( $contact['phoneDisplay'] ); ?>
							</a>
							<p class="mt-1 text-[12px] text-[#42526E]"><?php echo esc_html( $contact['workingHours'] ); ?></p>
						</div>
					</div>
				</aside>
			</div>

			<?php if ( $related_q->have_posts() ) : ?>
				<div class="mt-16">
					<div class="flex items-center justify-between gap-4">
						<div>
							<p class="text-[12px] font-bold text-[#0071E3]">مطالب پیشنهادی</p>
							<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">مقالات مرتبط</h2>
						</div>
						<a href="<?php echo esc_url( ahvazsite_posts_url() ); ?>" class="text-[13px] font-bold text-[#0066CC] hover:underline">مشاهده همه مقالات ←</a>
					</div>

					<div class="mt-7 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
						<?php
						while ( $related_q->have_posts() ) :
							$related_q->the_post();
							get_template_part( 'template-parts/post-card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php
endwhile;

get_footer();
