<?php
/**
 * Template Name: لندینگ اختصاصی (قابل ویرایش با متاباکس)
 * Template Post Type: page
 *
 * Editorial studio-grade modular landing page template driven by WordPress meta boxes
 * with clean fallback defaults for every section.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact  = ahvazsite_get_contact_info();
$services = ahvazsite_get_services();
$lp       = ahvazsite_get_landing_data( get_the_ID() );

$client_logos = array(
	array( 'file' => 'khalilavi.webp', 'name' => 'خلیلاوی گلد' ),
	array( 'file' => 'raad-academy.webp', 'name' => 'آکادمی عمران راد' ),
	array( 'file' => 'ahvaz-sms.webp', 'name' => 'اهواز پیامک' ),
	array( 'file' => 'aigenix.webp', 'name' => 'Aigenix' ),
	array( 'file' => 'pishboard.svg', 'name' => 'پیشبرد' ),
	array( 'file' => 'abc-club.webp', 'name' => 'ABC Club' ),
	array( 'file' => 'lilian-park.webp', 'name' => 'لیلیان پارک' ),
	array( 'file' => 'sedaghat.webp', 'name' => 'صداقت' ),
);
?>

<section id="lp-hero" class="relative bg-transparent pb-10 pt-28 text-[#071933] sm:pb-16 sm:pt-32 lg:pt-36">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="max-w-4xl">
			<nav aria-label="مسیر صفحه" class="inline-flex items-center gap-2 text-[12px] text-[#6E6E73]">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0071E3]">صفحه اصلی</a>
				<span aria-hidden="true">/</span>
				<span class="font-semibold text-[#071933]" aria-current="page"><?php echo esc_html( $lp['hero_breadcrumb'] ); ?></span>
			</nav>

			<h1 class="mt-5 text-[26px] font-bold leading-[1.3] tracking-tight text-[#071933] sm:text-[38px] lg:text-[46px]">
				<?php echo esc_html( $lp['hero_h1'] ); ?>
			</h1>

			<div class="mt-6 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
				<p class="max-w-2xl text-[15px] leading-[1.9] text-[#42526E] md:text-[16.5px]">
					<?php echo esc_html( $lp['hero_lead'] ); ?>
				</p>

				<div class="flex shrink-0 flex-wrap items-center gap-3">
					<a
						href="<?php echo esc_url( $lp['hero_cta_url'] ); ?>"
						class="ahv-magnetic inline-flex min-h-[48px] items-center gap-2.5 rounded-full bg-[#071933] px-6 text-[13.5px] font-bold text-white transition-colors hover:bg-[#0071E3]"
					>
						<span><?php echo esc_html( $lp['hero_cta_text'] ); ?></span>
						<span aria-hidden="true">←</span>
					</a>
					<a
						href="<?php echo esc_url( $lp['hero_sec_url'] ); ?>"
						class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-[#071933]/15 bg-white px-5 text-[13.5px] font-medium text-[#071933] transition-colors hover:border-[#071933]/40"
					>
						<?php echo esc_html( $lp['hero_sec_text'] ); ?>
					</a>
				</div>
			</div>
		</div>

		<div class="mt-10 grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
			<div class="lg:col-span-8">
				<div class="ahv-lp-hero-frame">
					<img
						src="<?php echo esc_url( $lp['hero_image'] ); ?>"
						alt="<?php echo esc_attr( $lp['hero_image_alt'] ); ?>"
						width="960"
						height="720"
						fetchpriority="high"
						decoding="async"
						class="ahv-lp-hero-img"
					/>
				</div>
			</div>

			<div class="flex flex-col justify-between gap-6 border-t border-[#071933]/10 pt-6 lg:col-span-4 lg:border-r lg:border-t-0 lg:pr-8 lg:pt-2">
				<div class="space-y-6">
					<?php foreach ( $lp['hero_metrics'] as $m_idx => $m ) : ?>
						<div class="<?php echo $m_idx > 0 ? 'border-t border-[#071933]/10 pt-5' : ''; ?>">
							<div class="text-[28px] font-bold tracking-tight text-[#071933] tabular-persian sm:text-[34px]"><?php echo esc_html( $m['val'] ); ?></div>
							<div class="mt-1 text-[13px] text-[#42526E]"><?php echo esc_html( $m['label'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="border-t border-[#071933]/10 pt-5 text-[12.5px] leading-[1.85] text-[#6E6E73]">
					<?php echo esc_html( $lp['hero_bar_1'] ); ?> · <?php echo esc_html( $lp['hero_bar_2'] ); ?>
				</div>
			</div>
		</div>

		<div class="mt-12 border-t border-[#071933]/10 pt-8">
			<div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-center">
				<p class="shrink-0 text-[12px] font-semibold text-[#6E6E73]"><?php echo esc_html( $lp['trust_title'] ); ?></p>
				<div class="flex w-full flex-wrap items-center justify-start gap-x-7 gap-y-4 md:justify-end">
					<?php foreach ( $client_logos as $logo ) : ?>
						<img
							src="<?php echo ahvazsite_img( 'clients/' . $logo['file'] ) . '?v=2'; ?>"
							alt="<?php echo esc_attr( $logo['name'] ); ?>"
							title="<?php echo esc_attr( $logo['name'] ); ?>"
							width="110"
							height="36"
							loading="lazy"
							decoding="async"
							class="h-7 w-auto max-w-[100px] object-contain opacity-65 grayscale transition-all duration-200 hover:opacity-100 hover:grayscale-0"
						/>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="lp-outcomes" class="border-t border-[#071933]/[0.08] bg-transparent py-14 md:py-20">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
			<div data-reveal class="ahv-reveal lg:col-span-5">
				<p class="text-[12px] font-bold text-[#0071E3]"><?php echo esc_html( $lp['outcomes_eyebrow'] ); ?></p>
				<h2 class="mt-2 text-[22px] font-bold leading-[1.35] text-[#071933] sm:text-[30px]">
					<?php echo esc_html( $lp['outcomes_title'] ); ?>
				</h2>
				<p class="mt-4 text-[14px] leading-[1.9] text-[#42526E]">
					<?php echo esc_html( $lp['outcomes_desc'] ); ?>
				</p>
			</div>

			<div class="lg:col-span-7">
				<?php foreach ( $lp['outcomes'] as $o_idx => $item ) : ?>
					<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $o_idx * 60 ) ); ?>" class="ahv-reveal border-t border-[#071933]/10 py-6 <?php echo 0 === $o_idx ? 'lg:border-t-0 lg:pt-0' : ''; ?>">
						<div class="flex items-start gap-5">
							<span class="mt-0.5 text-[13px] font-bold text-[#0071E3] tabular-persian">۰<?php echo (int) ( $o_idx + 1 ); ?></span>
							<div>
								<h3 class="text-[17px] font-bold text-[#071933]"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="mt-2 text-[13.5px] leading-[1.9] text-[#42526E]"><?php echo esc_html( $item['desc'] ); ?></p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section id="lp-types" class="border-t border-[#071933]/[0.08] bg-transparent py-14 md:py-20">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
			<div>
				<p class="text-[12px] font-bold text-[#0071E3]"><?php echo esc_html( $lp['types_eyebrow'] ); ?></p>
				<h2 class="mt-1.5 text-[22px] font-bold leading-snug text-[#071933] sm:text-[30px]">
					<?php echo esc_html( $lp['types_title'] ); ?>
				</h2>
			</div>
			<p class="text-[13px] text-[#6E6E73]"><?php echo esc_html( $lp['types_subtitle'] ); ?></p>
		</div>

		<div data-lp-matcher class="ahv-lp-matcher mt-8">
			<div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
				<div class="flex flex-wrap items-center gap-2">
					<span class="text-[12px] font-semibold text-[#42526E]">هدف اصلی:</span>
					<div class="ahv-lp-matcher-pills">
						<button type="button" class="ahv-lp-matcher-pill is-active" data-lp-match-goal="corporate">معرفی شرکت / برند</button>
						<button type="button" class="ahv-lp-matcher-pill" data-lp-match-goal="ecommerce">فروش آنلاین کالا</button>
						<button type="button" class="ahv-lp-matcher-pill" data-lp-match-goal="service-landing">نوبت‌دهی و خدمات</button>
						<button type="button" class="ahv-lp-matcher-pill" data-lp-match-goal="custom">سامانه و API اختصاصی</button>
					</div>
				</div>
				<div class="flex flex-wrap items-center gap-2">
					<span class="text-[12px] font-semibold text-[#42526E]">اولویت:</span>
					<div class="ahv-lp-matcher-pills">
						<button type="button" class="ahv-lp-matcher-pill" data-lp-match-tier="fast">شروع سریع</button>
						<button type="button" class="ahv-lp-matcher-pill is-active" data-lp-match-tier="pro">اختصاصی و سئو</button>
						<button type="button" class="ahv-lp-matcher-pill" data-lp-match-tier="custom">توسعه سفارشی</button>
					</div>
				</div>
			</div>
			<div class="ahv-lp-matcher-result">
				<div class="flex items-center gap-2 text-[13px] font-bold text-[#071933]">
					<span class="ahv-lp-dot-green"></span>
					<span data-lp-match-summary>سایت شرکتی و معرفی · ۷ تا ۱۰ روز کاری · پیشنهاد: پلن تجاری / پریمیوم</span>
				</div>
				<button type="button" data-lp-match-cta data-lp-select-package="سایت شرکتی و معرفی (طراحی اختصاصی و سئو)" class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-[#071933] px-4 py-2 text-[12px] font-bold text-white transition-colors hover:bg-[#0071E3]">
					<span>انتقال به فرم مشاوره</span>
					<span aria-hidden="true">←</span>
				</button>
			</div>
		</div>

		<div data-lp-explorer class="ahv-lp-explorer mt-6">
			<div class="ahv-lp-tabs" role="tablist" aria-label="<?php echo esc_attr( $lp['types_title'] ); ?>">
				<?php foreach ( $lp['types'] as $t_idx => $wt ) : ?>
					<button
						type="button"
						role="tab"
						data-lp-type-tab="<?php echo esc_attr( $wt['id'] ?? 'tab-' . $t_idx ); ?>"
						aria-selected="<?php echo 0 === $t_idx ? 'true' : 'false'; ?>"
						class="ahv-lp-tab<?php echo 0 === $t_idx ? ' is-active' : ''; ?>"
					>
						<?php echo esc_html( $wt['tab'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<?php foreach ( $lp['types'] as $t_idx => $wt ) : ?>
				<?php $feat_lines = array_filter( array_map( 'trim', explode( "\n", (string) $wt['features'] ) ) ); ?>
				<div
					data-lp-type-panel="<?php echo esc_attr( $wt['id'] ?? 'tab-' . $t_idx ); ?>"
					role="tabpanel"
					class="ahv-lp-panel<?php echo 0 === $t_idx ? ' is-active' : ' hidden'; ?>"
				>
					<div class="ahv-lp-panel-grid">
						<div class="ahv-lp-panel-content">
							<span class="ahv-lp-panel-badge"><?php echo esc_html( $wt['badge'] ); ?></span>
							<h3 class="ahv-lp-panel-title"><?php echo esc_html( $wt['title'] ); ?></h3>
							<p class="ahv-lp-panel-desc"><?php echo esc_html( $wt['desc'] ); ?></p>

							<ul class="ahv-lp-checklist">
								<?php foreach ( $feat_lines as $feat ) : ?>
									<li>
										<span class="ahv-lp-check-ico" aria-hidden="true">
											<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
										</span>
										<span><?php echo esc_html( $feat ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>

							<div class="ahv-lp-panel-foot">
								<div class="ahv-lp-duration">
									<span class="ahv-lp-duration-lbl">زمان تحویل تخمینی</span>
									<strong class="ahv-lp-duration-val"><?php echo esc_html( $wt['duration'] ); ?></strong>
								</div>
								<button
									type="button"
									data-lp-select-package="استعلام <?php echo esc_attr( $wt['tab'] ); ?>"
									class="ahv-lp-panel-cta"
								>
									<span>دریافت مشاوره این مدل</span>
									<span aria-hidden="true">←</span>
								</button>
							</div>
						</div>

						<div class="ahv-lp-panel-media">
							<img
								src="<?php echo esc_url( $wt['image'] ); ?>"
								alt="<?php echo esc_attr( $wt['title'] ); ?>"
								width="960"
								height="640"
								loading="lazy"
								decoding="async"
								class="ahv-lp-panel-img"
							/>
							<div class="ahv-lp-panel-caption">
								<span class="ahv-lp-dot-blue"></span>
								<span><?php echo esc_html( $wt['metric'] ); ?></span>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="lp-engineering" class="bg-transparent py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal rounded-[28px] bg-[#071933] p-6 text-white sm:p-10 lg:p-12">
			<div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start">
				<div class="lg:col-span-5">
					<p class="text-[12px] font-bold text-[#60A5FA]"><?php echo esc_html( $lp['eng_pill'] ); ?></p>
					<h2 class="mt-2 text-[22px] font-bold leading-[1.4] text-white sm:text-[30px]">
						<?php echo esc_html( $lp['eng_title'] ); ?>
					</h2>
					<p class="mt-4 text-[14px] leading-[1.9] text-white/75">
						<?php echo esc_html( $lp['eng_desc'] ); ?>
					</p>
					<div class="mt-7 flex flex-wrap gap-3 text-[12px] text-white/80">
						<?php foreach ( $lp['eng_foot'] as $ef ) : ?>
							<span class="rounded-full border border-white/15 px-3.5 py-1.5"><?php echo esc_html( $ef['val'] . ' ' . $ef['label'] ); ?></span>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="grid grid-cols-1 gap-4 lg:col-span-7">
					<?php foreach ( $lp['eng_pillars'] as $ep ) : ?>
						<div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5 transition-colors hover:border-white/25 hover:bg-white/[0.07]">
							<h3 class="text-[16px] font-bold text-white"><?php echo esc_html( $ep['title'] ); ?></h3>
							<p class="mt-2 text-[13px] leading-[1.85] text-white/75"><?php echo esc_html( $ep['desc'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="lp-process" class="bg-transparent py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
			<div>
				<p class="text-[12px] font-bold text-[#0071E3]"><?php echo esc_html( $lp['process_eyebrow'] ); ?></p>
				<h2 class="mt-1.5 text-[22px] font-bold leading-snug text-[#071933] sm:text-[30px]">
					<?php echo esc_html( $lp['process_title'] ); ?>
				</h2>
			</div>
			<span class="text-[12.5px] font-semibold text-[#6E6E73]"><?php echo esc_html( $lp['process_badge'] ); ?></span>
		</div>

		<div class="ahv-lp-steps mt-9">
			<?php foreach ( $lp['process_steps'] as $s_idx => $step ) : ?>
				<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $s_idx * 70 ) ); ?>" class="ahv-reveal ahv-lp-step">
					<div>
						<div class="ahv-lp-step-top">
							<span class="ahv-lp-step-num tabular-persian"><?php echo esc_html( $step['num'] ); ?></span>
							<span class="ahv-lp-step-time"><?php echo esc_html( $step['phase'] ); ?></span>
						</div>
						<h3 class="mt-4 text-[16px] font-bold text-[#071933]"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="mt-2 text-[13px] leading-[1.85] text-[#42526E]"><?php echo esc_html( $step['desc'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="lp-packages" class="border-t border-[#071933]/[0.08] bg-transparent py-14 md:py-20">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
			<div>
				<p class="text-[12px] font-bold text-[#0071E3]"><?php echo esc_html( $lp['pkg_eyebrow'] ); ?></p>
				<h2 class="mt-1.5 text-[22px] font-bold leading-snug text-[#071933] sm:text-[30px]">
					<?php echo esc_html( $lp['pkg_title'] ); ?>
				</h2>
			</div>
			<p class="max-w-md text-[13px] leading-[1.8] text-[#6E6E73]">
				<?php echo esc_html( $lp['pkg_desc'] ); ?>
			</p>
		</div>

		<div class="ahv-lp-grid-3 mt-9">
			<?php foreach ( $lp['packages'] as $pk_idx => $pk ) : ?>
				<?php
				$is_feat    = ( '1' === (string) ( $pk['featured'] ?? '0' ) );
				$pkg_feats  = array_filter( array_map( 'trim', explode( "\n", (string) $pk['features'] ) ) );
				$delay_attr = $pk_idx > 0 ? ' data-reveal-delay="' . esc_attr( (string) ( $pk_idx * 80 ) ) . '"' : '';
				?>
				<div data-reveal<?php echo $delay_attr; ?> class="ahv-reveal ahv-lp-pkg<?php echo $is_feat ? ' ahv-lp-pkg-featured' : ''; ?>">
					<div>
						<div class="flex items-center justify-between gap-2">
							<span class="text-[12px] font-bold <?php echo $is_feat ? 'text-[#60A5FA]' : 'text-[#0071E3]'; ?>"><?php echo esc_html( $pk['badge'] ); ?></span>
							<span class="text-[12px] <?php echo $is_feat ? 'text-white/75' : 'text-[#6E6E73]'; ?>"><?php echo esc_html( $pk['duration'] ); ?></span>
						</div>
						<h3 class="mt-3 text-[20px] font-bold <?php echo $is_feat ? 'text-white' : 'text-[#071933]'; ?>"><?php echo esc_html( $pk['title'] ); ?></h3>
						<p class="mt-1.5 text-[13px] <?php echo $is_feat ? 'text-white/80' : 'text-[#42526E]'; ?>"><?php echo esc_html( $pk['subtitle'] ); ?></p>

						<div class="ahv-lp-pkg-price<?php echo $is_feat ? ' ahv-lp-pkg-price-dark' : ''; ?>">
							<span class="ahv-lp-pkg-from"><?php echo esc_html( $pk['price_prefix'] ); ?></span>
							<strong class="tabular-persian"><?php echo esc_html( $pk['price_val'] ); ?></strong>
						</div>

						<ul class="ahv-lp-pkg-list<?php echo $is_feat ? ' ahv-lp-pkg-list-dark' : ''; ?>">
							<?php foreach ( $pkg_feats as $pf ) : ?>
								<li><?php echo esc_html( $pf ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>

					<button
						type="button"
						data-lp-select-package="<?php echo esc_attr( $pk['title'] . ' (' . $pk['price_val'] . ')' ); ?>"
						class="<?php echo $is_feat ? 'ahv-lp-pkg-btn-featured' : 'ahv-lp-pkg-btn'; ?>"
					>
						<?php echo esc_html( $pk['btn_text'] ); ?>
					</button>
				</div>
			<?php endforeach; ?>
		</div>

		<div data-reveal class="ahv-reveal mt-12 rounded-[24px] border border-[#071933]/10 bg-white/90 p-6 sm:p-8">
			<div>
				<p class="text-[12px] font-bold text-[#0071E3]"><?php echo esc_html( $lp['cmp_eyebrow'] ); ?></p>
				<h3 class="mt-1 text-[18px] font-bold text-[#071933] sm:text-[22px]">
					<?php echo esc_html( $lp['cmp_title'] ); ?>
				</h3>
			</div>

			<div class="mt-6 divide-y divide-[#071933]/10">
				<?php foreach ( $lp['compare_rows'] as $row ) : ?>
					<div class="grid grid-cols-1 gap-3 py-4 md:grid-cols-2 md:gap-8">
						<div class="flex items-start gap-2.5 text-[13.5px] font-medium text-[#071933]">
							<span class="mt-0.5 text-[#0071E3]" aria-hidden="true">✓</span>
							<span><?php echo esc_html( $row['good'] ); ?></span>
						</div>
						<div class="flex items-start gap-2.5 text-[13px] text-[#6E6E73]">
							<span class="mt-0.5 text-[#94A3B8]" aria-hidden="true">—</span>
							<span><?php echo esc_html( $row['bad'] ); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section id="lp-faq" class="border-t border-[#071933]/[0.08] bg-transparent py-14 md:py-20">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="ahv-lp-faq-grid">
			<div data-reveal class="ahv-reveal ahv-lp-faq-sticky">
				<p class="text-[12px] font-bold text-[#0071E3]"><?php echo esc_html( $lp['faq_eyebrow'] ); ?></p>
				<h2 class="mt-1.5 text-[22px] font-bold leading-snug text-[#071933] sm:text-[28px]">
					<?php echo esc_html( $lp['faq_title'] ); ?>
				</h2>
				<p class="mt-3 text-[13.5px] leading-[1.85] text-[#42526E]">
					<?php echo esc_html( $lp['faq_desc'] ); ?>
				</p>

				<div class="mt-6 border-t border-[#071933]/10 pt-5">
					<div class="text-[12px] font-semibold text-[#6E6E73]">مشاوره مستقیم با کارشناس</div>
					<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" dir="ltr" class="mt-1.5 block text-right text-[22px] font-bold text-[#071933] hover:text-[#0071E3]">
						<?php echo esc_html( $contact['phoneDisplay'] ); ?>
					</a>
					<p class="mt-1 text-[12px] text-[#6E6E73]"><?php echo esc_html( $contact['workingHours'] ); ?></p>
				</div>
			</div>

			<div class="divide-y divide-[#071933]/10 border-y border-[#071933]/10">
				<?php foreach ( $lp['faqs'] as $f_idx => $faq ) : ?>
					<div>
						<button
							type="button"
							data-faq-toggle
							aria-expanded="<?php echo 0 === $f_idx ? 'true' : 'false'; ?>"
							class="flex w-full cursor-pointer items-center justify-between gap-4 py-5 text-right text-[14.5px] font-bold text-[#071933] transition-colors hover:text-[#0071E3] sm:text-[15.5px]"
						>
							<span><?php echo esc_html( $faq['q'] ); ?></span>
							<span data-faq-icon class="shrink-0 text-[18px] text-[#0071E3]"><?php echo 0 === $f_idx ? '−' : '+'; ?></span>
						</button>
						<div data-faq-body class="ahv-faq-panel <?php echo 0 === $f_idx ? 'is-open' : ''; ?>">
							<div>
								<div class="pb-5 text-[13.5px] leading-[1.9] text-[#42526E]">
									<?php echo esc_html( $faq['a'] ); ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section id="lp-contact-form" class="bg-transparent pb-14 pt-4 md:pb-20">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="rounded-[28px] bg-[#071933] px-6 py-9 text-white sm:px-11 sm:py-12">
			<div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
				<div class="max-w-2xl">
					<span class="text-[12px] font-bold text-[#60A5FA]"><?php echo esc_html( $lp['cta_badge'] ); ?></span>
					<h2 class="mt-2 text-[20px] font-bold leading-[1.4] text-white sm:text-[28px] lg:text-[32px]">
						<?php echo esc_html( $lp['cta_title'] ); ?>
					</h2>
					<p class="mt-2.5 text-[14px] leading-[1.85] text-white/75">
						<?php echo esc_html( $lp['cta_desc'] ); ?>
					</p>
				</div>

				<div class="flex flex-wrap items-center gap-3">
					<a
						href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
						class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-white px-6 text-[13px] font-bold text-[#071933] transition-colors hover:bg-[#EBF3FE]"
					>
						تماس مستقیم: <span dir="ltr" class="mr-1"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
					</a>
					<a
						href="<?php echo esc_url( home_url( '/#calculator' ) ); ?>"
						class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-white/25 px-5 text-[13px] font-bold text-white transition-colors hover:bg-white/10"
					>
						محاسبه‌گر آنلاین هزینه
					</a>
				</div>
			</div>
		</div>

		<?php
		get_template_part(
			'template-parts/inquiry-wizard',
			null,
			array(
				'success_msg' => $lp['form_success_msg'],
			)
		);
		?>

		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				$raw_content = trim( get_the_content() );
				if ( ! empty( $raw_content ) ) :
					?>
					<div data-reveal class="ahv-reveal mt-12 rounded-[24px] border border-[#071933]/[0.07] bg-white/90 px-5 py-7 sm:p-9">
						<div class="relative">
							<div data-seo-body class="ahv-seo-body ahv-seo-prose overflow-hidden text-[13px] leading-[2] text-[#42526E]">
								<?php the_content(); ?>
							</div>
							<div data-seo-fade aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white via-white/85 to-transparent transition-opacity duration-300"></div>
						</div>
						<div class="mt-4 flex justify-center border-t border-[#071933]/[0.06] pt-4">
							<button
								type="button"
								data-seo-toggle
								aria-expanded="false"
								class="inline-flex min-h-[38px] cursor-pointer items-center gap-2 rounded-full bg-[#F4F8FF] px-5 text-[12px] font-bold text-[#0071E3] hover:bg-[#E5EFFD]"
							>
								<span data-seo-toggle-label>مطالعه ادامه مطلب</span>
								<span data-seo-toggle-icon>⌄</span>
							</button>
						</div>
					</div>
					<?php
				endif;
			endwhile;
		endif;
		?>
	</div>
</section>

<?php
get_footer();
