<?php
/**
 * Single Template for Portfolio CPT
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact = ahvazsite_get_contact_info();

while ( have_posts() ) :
	the_post();
	$post_id     = get_the_ID();
	$cats        = get_the_terms( $post_id, 'portfolio_cat' );
	$cat_obj     = ( ! empty( $cats ) && ! is_wp_error( $cats ) ) ? $cats[0] : null;
	$details     = get_post_meta( $post_id, '_ahv_portfolio_details', true );
	if ( ! is_array( $details ) || empty( $details ) ) {
		$details = get_post_meta( $post_id, '_aigenix_portfolio_details', true );
	}
	$gallery_ids = get_post_meta( $post_id, '_ahv_portfolio_gallery', true );
	if ( empty( $gallery_ids ) ) {
		$gallery_ids = get_post_meta( $post_id, '_aigenix_portfolio_gallery', true );
	}
	$details     = is_array( $details ) ? $details : array();
	$gallery_ids = is_array( $gallery_ids ) ? array_filter( array_map( 'absint', $gallery_ids ) ) : array();
	?>

	<section class="ahv-hero-pattern relative bg-transparent pb-10 pt-28 text-[#071933] sm:pb-14 sm:pt-36">
		<div class="relative z-10 mx-auto max-w-[1240px] px-4 sm:px-6">
			<nav aria-label="مسیر صفحه" class="inline-flex flex-wrap items-center gap-2 rounded-full border border-[#071933]/10 bg-white/90 px-4 py-1.5 text-[12px] text-[#42526E]">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0071E3]">صفحه اصلی</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>" class="transition-colors hover:text-[#0071E3]">نمونه‌کارها</a>
				<?php if ( $cat_obj ) : ?>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( get_term_link( $cat_obj ) ); ?>" class="transition-colors hover:text-[#0071E3]"><?php echo esc_html( $cat_obj->name ); ?></a>
				<?php endif; ?>
				<span aria-hidden="true">/</span>
				<span class="font-bold text-[#0071E3]" aria-current="page"><?php the_title(); ?></span>
			</nav>

			<div class="mt-6 max-w-4xl">
				<?php if ( $cat_obj ) : ?>
					<span class="inline-block rounded-full bg-[#EBF3FE] px-3.5 py-1 text-[12px] font-bold text-[#0071E3]">
						<?php echo esc_html( $cat_obj->name ); ?>
					</span>
				<?php endif; ?>
				<h1 class="mt-3 text-[26px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[36px]">
					<?php the_title(); ?>
				</h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="mt-3 text-[15.5px] leading-[1.9] text-[#42526E]">
						<?php echo esc_html( get_the_excerpt() ); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="bg-transparent pb-16 md:pb-24">
		<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
			<div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
				<div class="space-y-8 lg:col-span-8">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="overflow-hidden rounded-[24px] border border-[#071933]/[0.08] bg-white shadow-[0_18px_48px_rgba(7,25,51,0.06)]">
							<?php
							the_post_thumbnail(
								'large',
								array(
									'class'         => 'block h-auto w-full object-cover',
									'sizes'         => '(max-width: 1024px) 100vw, 820px',
									'fetchpriority' => 'high',
									'decoding'      => 'async',
								)
							);
							?>
						</div>
					<?php endif; ?>

					<?php
					$case_study = function_exists( 'ahvazsite_get_portfolio_case_study' ) ? ahvazsite_get_portfolio_case_study( $post_id ) : null;
					if ( is_array( $case_study ) && ( ! empty( $case_study['challenge'] ) || ! empty( $case_study['solution'] ) || ! empty( $case_study['outcome'] ) ) ) :
						?>
						<section aria-label="بررسی فنی و کیس‌استادی پروژه" class="rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_14px_40px_rgba(7,25,51,0.04)] sm:p-8">
							<div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#071933]/[0.07] pb-4">
								<div>
									<span class="text-[11.5px] font-bold text-[#0066CC]">گزارش مهندسی اجرا</span>
									<h2 class="mt-0.5 text-[18px] font-bold text-[#071933] sm:text-[20px]">چالش، راهکار فنی و دستاورد پروژه</h2>
								</div>
								<span class="rounded-full bg-[#F4F8FF] px-3 py-1 text-[11.5px] font-bold text-[#0B2D5C]">اجراشده در اهواز سایت</span>
							</div>

							<div class="mt-5 grid grid-cols-1 divide-y divide-[#071933]/[0.07] md:grid-cols-3 md:divide-x md:divide-x-reverse md:divide-y-0">
								<?php if ( ! empty( $case_study['challenge'] ) ) : ?>
									<div class="py-4 md:py-1 md:pl-5">
										<div class="tabular-persian text-[11.5px] font-bold text-[#0066CC]">۰۱ · چالش پروژه</div>
										<p class="mt-2 text-[13.5px] leading-[1.85] text-[#42526E]"><?php echo esc_html( $case_study['challenge'] ); ?></p>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $case_study['solution'] ) ) : ?>
									<div class="py-4 md:px-5 md:py-1">
										<div class="tabular-persian text-[11.5px] font-bold text-[#0066CC]">۰۲ · راهکار فنی</div>
										<p class="mt-2 text-[13.5px] leading-[1.85] text-[#42526E]"><?php echo esc_html( $case_study['solution'] ); ?></p>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $case_study['outcome'] ) ) : ?>
									<div class="py-4 md:py-1 md:pr-5">
										<div class="tabular-persian text-[11.5px] font-bold text-[#146C3E]">۰۳ · دستاورد اجرایی</div>
										<p class="mt-2 text-[13.5px] leading-[1.85] text-[#42526E]"><?php echo esc_html( $case_study['outcome'] ); ?></p>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( ! empty( $case_study['guide_label'] ) && ! empty( $case_study['guide_url'] ) ) : ?>
								<div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#071933]/[0.07] pt-4 text-[13px]">
									<span class="text-[#42526E]">پروژه مشابهی در این حوزه دارید؟</span>
									<a href="<?php echo esc_url( $case_study['guide_url'] ); ?>" class="inline-flex items-center gap-1.5 font-bold text-[#0066CC] hover:text-[#071933]">
										<span><?php echo esc_html( $case_study['guide_label'] ); ?></span>
										<span aria-hidden="true">←</span>
									</a>
								</div>
							<?php endif; ?>
						</section>
					<?php endif; ?>

					<?php if ( ! empty( $gallery_ids ) ) : ?>
						<div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
							<?php foreach ( $gallery_ids as $img_id ) : ?>
								<?php
								$full_url  = wp_get_attachment_image_url( $img_id, 'full' );
								$thumb_url = wp_get_attachment_image_url( $img_id, 'medium_large' ) ?: $full_url;
								$alt       = get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: get_the_title();
								?>
								<?php if ( $thumb_url ) : ?>
									<a href="<?php echo esc_url( $full_url ); ?>" target="_blank" rel="noopener" class="group block aspect-[16/10] overflow-hidden rounded-2xl border border-[#071933]/[0.08] bg-white">
										<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="640" height="400" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" />
									</a>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( trim( get_the_content() ) !== '' ) : ?>
						<div class="rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_14px_40px_rgba(7,25,51,0.04)] sm:p-9">
							<div class="ahv-article-prose">
								<?php the_content(); ?>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<aside class="space-y-6 lg:col-span-4">
					<?php if ( ! empty( $details ) ) : ?>
						<div class="rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_14px_40px_rgba(7,25,51,0.04)]">
							<h2 class="text-[17px] font-bold text-[#071933]">مشخصات پروژه</h2>
							<div class="mt-4 divide-y divide-[#071933]/[0.07]">
								<?php foreach ( $details as $row ) : ?>
									<?php
									$lbl = trim( (string) ( $row['label'] ?? '' ) );
									$val = trim( (string) ( $row['value'] ?? '' ) );
									if ( '' === $lbl && '' === $val ) {
										continue;
									}
									$is_url = ( 0 === strpos( $val, 'http://' ) || 0 === strpos( $val, 'https://' ) );
									?>
									<div class="flex items-start justify-between gap-3 py-3.5 text-[13px]">
										<span class="font-semibold text-[#6E6E73]"><?php echo esc_html( $lbl ); ?></span>
										<?php if ( $is_url ) : ?>
											<a href="<?php echo esc_url( $val ); ?>" target="_blank" rel="noopener nofollow" dir="ltr" class="font-bold text-[#0071E3] hover:underline">مشاهده سایت ↗</a>
										<?php else : ?>
											<span class="text-left font-bold text-[#071933]"><?php echo esc_html( $val ); ?></span>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<div class="ahv-cta-pattern rounded-[24px] bg-[#071933] p-6 text-white">
						<span class="text-[11.5px] font-bold text-[#60A5FA]">شروع پروژه مشابه</span>
						<h3 class="mt-2 text-[19px] font-bold leading-snug text-white">
							پروژه مشابهی در نظر دارید؟
						</h3>
						<p class="mt-2 text-[13px] leading-[1.85] text-white/75">
							با ما تماس بگیرید یا شماره خود را ثبت کنید تا برآورد دقیق هزینه و زمان دریافت کنید.
						</p>
						<div class="mt-5 flex flex-col gap-2.5">
							<a
								href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
								class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-full bg-[#0071E3] px-5 text-[13.5px] font-bold text-white transition-colors hover:bg-[#005BB5]"
							>
								<span dir="ltr"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
							</a>
							<button
								type="button"
								data-open-consult
								class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-full bg-white px-5 text-[13.5px] font-bold text-[#071933] transition-colors hover:bg-[#EBF3FE]"
							>
								درخواست مشاوره رایگان
							</button>
							<a
								href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>"
								class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full border border-white/25 bg-white/10 px-5 text-[12.5px] font-bold text-white transition-colors hover:bg-white/20"
							>
								<span>مشاهده تعرفه‌های طراحی سایت</span>
								<span aria-hidden="true">←</span>
							</a>
						</div>
					</div>
				</aside>
			</div>

			<?php
			$all_pf_ids = get_posts(
				array(
					'post_type'      => 'portfolio',
					'post_status'    => 'publish',
					'posts_per_page' => 50,
					'orderby'        => 'date',
					'order'          => 'DESC',
					'fields'         => 'ids',
				)
			);
			$picked_ids = array();
			$total_pf   = count( $all_pf_ids );
			if ( $total_pf > 1 ) {
				$cur_idx = array_search( $post_id, $all_pf_ids, true );
				$start   = ( false === $cur_idx ) ? 0 : ( $cur_idx + 1 );
				for ( $step = 0; $step < $total_pf && count( $picked_ids ) < 3; $step++ ) {
					$cand = $all_pf_ids[ ( $start + $step ) % $total_pf ];
					if ( (int) $cand !== (int) $post_id ) {
						$picked_ids[] = (int) $cand;
					}
				}
			}
			$related = ! empty( $picked_ids )
				? new WP_Query(
					array(
						'post_type'      => 'portfolio',
						'post__in'       => $picked_ids,
						'orderby'        => 'post__in',
						'posts_per_page' => 3,
					)
				)
				: null;
			if ( $related && $related->have_posts() ) :
				?>
				<div class="mt-16 border-t border-[#071933]/[0.08] pt-12">
					<div class="flex items-center justify-between gap-4">
						<h2 class="text-[20px] font-bold text-[#071933] sm:text-[24px]">سایر نمونه‌کارها</h2>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>" class="text-[13px] font-bold text-[#0071E3] hover:text-[#071933]">مشاهده همه ←</a>
					</div>
					<div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
						<?php while ( $related->have_posts() ) : $related->the_post(); ?>
							<article class="group overflow-hidden rounded-[22px] border border-[#071933]/[0.08] bg-white/95 transition-all duration-300 hover:-translate-y-1 hover:border-[#0071E3]/30">
								<a href="<?php the_permalink(); ?>" class="block aspect-[16/10] overflow-hidden bg-[#F4F8FF]">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'medium_large', array( 'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
									<?php endif; ?>
								</a>
								<div class="p-5">
									<h3 class="text-[16px] font-bold text-[#071933] group-hover:text-[#0071E3]">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
								</div>
							</article>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

<?php
endwhile;

get_footer();
