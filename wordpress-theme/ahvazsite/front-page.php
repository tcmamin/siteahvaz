<?php
/**
 * Pure PHP/HTML Front Page template for Ahvaz Site theme.
 * Light, airy Apple + Spaciaz aesthetic using the Navy-to-Azure (#071933 -> #0071E3) & Crisp White/Ice-Blue palette.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$opts       = ahvazsite_get_options();
$contact    = ahvazsite_get_contact_info();
$hero_modes = ahvazsite_get_hero_modes();
$pillars    = ahvazsite_get_hero_pillars();
$services   = ahvazsite_get_services();
$why_us     = ahvazsite_get_why_us();
$faqs       = ahvazsite_get_faqs();

$first_mode = $hero_modes[0];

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

<section class="relative bg-transparent">
	<div
		data-hero-stage-wrap
		class="relative overflow-hidden bg-transparent pb-14 pt-28 text-[#071933] sm:pb-16 sm:pt-32 lg:pb-20 lg:pt-36"
	>
				<div aria-hidden="true" class="ahv-orb pointer-events-none absolute -left-32 -top-24 h-[460px] w-[460px] rounded-full bg-[#0071E3]/14 blur-3xl"></div>
		<div aria-hidden="true" class="ahv-orb ahv-orb-delay pointer-events-none absolute -right-24 top-20 h-[380px] w-[380px] rounded-full bg-[#60A5FA]/18 blur-3xl"></div>

		<div class="relative mx-auto max-w-[1240px] px-4 sm:px-6">
			<div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
				<div class="lg:col-span-6">
					<span class="inline-flex items-center gap-2 rounded-full border border-[#0066CC]/20 bg-white/95 px-4 py-1.5 text-[12px] font-bold text-[#0066CC] shadow-sm">
						<?php echo esc_html( $opts['heroBadge'] ); ?>
					</span>

					<h1 class="mt-5 text-[23px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[32px] lg:text-[38px]">
						<?php echo esc_html( $opts['heroTitle'] ); ?>
					</h1>

					<p class="mt-4 max-w-xl text-[15px] leading-[1.9] text-[#42526E] md:text-[16px]">
						<?php echo esc_html( $opts['heroSubtitle'] ); ?>
					</p>

					<div class="mt-7 flex flex-wrap items-center gap-3.5">
						<a
							href="#calculator"
							class="ahv-btn-shimmer ahv-magnetic group inline-flex min-h-[50px] items-center gap-3 rounded-full bg-gradient-to-l from-[#071933] to-[#0071E3] py-2 pl-2 pr-6 text-[14px] font-bold text-white shadow-[0_14px_34px_rgba(0,113,227,0.28)] transition-all duration-200 hover:shadow-[0_18px_42px_rgba(0,113,227,0.38)] active:scale-[0.98]"
						>
							<span>محاسبه آنلاین هزینه</span>
							<span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-[#071933] transition-transform duration-200 group-hover:-translate-x-0.5 group-hover:-translate-y-0.5">
								<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<line x1="17" y1="17" x2="7" y2="7" />
									<polyline points="7 17 7 7 17 7" />
								</svg>
							</span>
						</a>

						<a
							href="#services"
							class="inline-flex min-h-[50px] items-center justify-center rounded-full border border-[#071933]/15 bg-white px-6 text-[14px] font-medium text-[#071933] shadow-sm transition-all duration-200 hover:border-[#0071E3]/40 hover:bg-[#F5F9FF] active:scale-[0.98]"
						>
							خدمات ما
						</a>
					</div>

					<div class="mt-7 flex flex-wrap items-center gap-4 text-[12px] font-medium text-[#42526E]">
						<span class="inline-flex items-center gap-1.5">
							<span class="h-2 w-2 rounded-full bg-[#0071E3]"></span>
							کدنویسی اختصاصی و سئو تکنیکال
						</span>
						<span class="inline-flex items-center gap-1.5">
							<span class="h-2 w-2 rounded-full bg-[#146C3E]"></span>
							سرعت بارگذاری زیر ۱ ثانیه
						</span>
					</div>
				</div>

				<div class="lg:col-span-6">
					<div class="relative mx-auto w-full max-w-[580px]">
						<div class="relative overflow-hidden rounded-[28px] border border-[#071933]/10 bg-white/95 p-3 shadow-[0_28px_70px_rgba(7,25,51,0.12)] sm:p-4">
							<img
								src="<?php echo ahvazsite_img( 'hero_showcase.jpg' ) . '?v=2'; ?>"
								alt="طراحی رابط کاربری دسکتاپ و موبایل در استودیوی اهواز سایت"
								width="800"
								height="598"
								fetchpriority="high"
								decoding="async"
								class="h-auto w-full rounded-[20px] object-cover"
							/>
							<div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-2xl bg-[#F4F8FF] px-4 py-2.5 text-[12px]">
								<span class="font-bold text-[#071933]">طراحی اختصاصی وب‌سایت، فروشگاه و اپلیکیشن</span>
								<span class="tabular-persian rounded-full bg-[#0066CC] px-3 py-0.5 text-[11px] font-bold text-white">۱۲۰+ پروژه موفق</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="services" class="bg-transparent py-12 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
			<div>
				<p class="text-[12px] font-bold text-[#0066CC]">خدمات اصلی اهواز سایت</p>
				<h2 class="mt-1.5 text-[18px] font-bold leading-snug text-[#071933] sm:text-[26px] lg:text-[32px]">
					خدمت مورد نظرتان را انتخاب کنید
				</h2>
			</div>
			<p class="text-[13px] text-[#42526E]">با کلیک روی هر خدمت، مستقیم به برآورد هزینه و زمان همان بخش هدایت می‌شوید</p>
		</div>

		<div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php
			$svc_svgs = array(
				'web'     => '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>',
				'seo'     => '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>',
				'mobile'  => '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>',
				'support' => '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>',
			);
			foreach ( $services as $s_idx => $svc ) :
				?>
				<button
					type="button"
					data-compact-service="<?php echo esc_attr( $svc['id'] ); ?>"
					data-reveal
					data-reveal-delay="<?php echo esc_attr( (string) ( $s_idx * 70 ) ); ?>"
					class="ahv-reveal ahv-sheen-card group flex cursor-pointer flex-col justify-between rounded-[24px] border border-[#071933]/[0.07] bg-white/90 p-6 text-right shadow-[0_14px_34px_rgba(7,25,51,0.05)] backdrop-blur-sm hover:-translate-y-1.5 hover:border-[#0071E3]/40 hover:bg-white hover:shadow-[0_22px_48px_rgba(0,113,227,0.14)]"
				>
					<div>
						<div class="flex items-center justify-between">
							<span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#EBF3FE] text-[#0071E3] transition-colors group-hover:bg-[#0071E3] group-hover:text-white">
								<?php echo $svc_svgs[ $svc['id'] ] ?? $svc_svgs['web']; ?>
							</span>
							<span class="flex h-9 w-9 items-center justify-center rounded-full border border-[#071933]/[0.08] bg-white text-[#071933] transition-all duration-200 group-hover:border-[#0071E3] group-hover:bg-[#0071E3] group-hover:text-white">
								<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="17" y1="17" x2="7" y2="7"/><polyline points="7 17 7 7 17 7"/></svg>
							</span>
						</div>
						<h3 class="mt-5 text-[18px] font-bold text-[#071933]"><?php echo esc_html( $svc['shortTitle'] ); ?></h3>
						<p class="mt-2 text-[13px] leading-[1.8] text-[#42526E]"><?php echo esc_html( $svc['description'] ); ?></p>
					</div>
					<span class="mt-5 inline-flex items-center gap-1.5 text-[12px] font-bold text-[#0066CC]">
						<span>محاسبه هزینه</span>
						<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
					</span>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="calculator" class="bg-transparent py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-2 sm:px-6">
		<div data-calc-card class="rounded-[22px] border border-[#071933]/[0.07] bg-white/92 px-3.5 py-5 shadow-[0_24px_60px_rgba(7,25,51,0.06)] backdrop-blur-md transition-shadow sm:rounded-[28px] sm:p-8 lg:p-10">
			<div class="grid grid-cols-1 gap-7 lg:grid-cols-12 lg:gap-10">
				<div class="lg:col-span-7">
					<p class="text-[12px] font-bold text-[#0066CC]">برآورد شفاف و فوری</p>
					<h2 class="mt-1.5 text-[17px] font-bold leading-snug text-[#071933] sm:text-[26px] lg:text-[32px]">
						محاسبه هزینه و زمان تحویل پروژه
					</h2>

					<div class="mt-7">
						<div class="mb-2.5 text-[13px] font-bold text-[#071933]">۱. چه خدمتی نیاز دارید؟</div>
						<div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
							<?php foreach ( $services as $idx => $svc ) : ?>
								<button
									type="button"
									data-calc-service="<?php echo esc_attr( $svc['id'] ); ?>"
									aria-pressed="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
									class="cursor-pointer rounded-xl px-3 py-2.5 text-[13px] font-medium transition-all <?php echo 0 === $idx ? 'bg-[#0066CC] text-white shadow-sm' : 'bg-[#F4F8FF] text-[#071933] hover:bg-[#E5EFFD]'; ?>"
								>
									<?php echo esc_html( $svc['shortTitle'] ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="mt-6">
						<div class="mb-2.5 text-[13px] font-bold text-[#071933]">۲. سطح و مقیاس پروژه</div>
						<div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
							<button type="button" data-calc-tier="basic" aria-pressed="false" class="cursor-pointer rounded-xl bg-[#F4F8FF] px-4 py-3 text-right text-[13px] font-medium text-[#071933] hover:bg-[#E5EFFD]">
								<div data-tier-title class="font-bold">پایه / شرکتی</div>
								<div data-tier-desc class="mt-0.5 text-[11px] text-[#42526E]">معرفی برند و خدمات</div>
							</button>
							<button type="button" data-calc-tier="pro" aria-pressed="true" class="cursor-pointer rounded-xl bg-[#0066CC] px-4 py-3 text-right text-[13px] font-medium text-white shadow-sm">
								<div data-tier-title class="font-bold">حرفه‌ای / فروشگاهی</div>
								<div data-tier-desc class="mt-0.5 text-[11px] text-white/95">فروش آنلاین و امکانات کامل</div>
							</button>
							<button type="button" data-calc-tier="enterprise" aria-pressed="false" class="cursor-pointer rounded-xl bg-[#F4F8FF] px-4 py-3 text-right text-[13px] font-medium text-[#071933] hover:bg-[#E5EFFD]">
								<div data-tier-title class="font-bold">اختصاصی / سازمانی</div>
								<div data-tier-desc class="mt-0.5 text-[11px] text-[#42526E]">معماری ویژه و یکپارچه‌سازی</div>
							</button>
						</div>
					</div>

					<div class="mt-6">
						<div class="mb-2.5 text-[13px] font-bold text-[#071933]">۳. امکانات تکمیلی</div>
						<div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
							<label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#071933]/[0.08] bg-[#F7FAFF] px-3.5 py-2.5 text-[13px] text-[#071933]">
								<input type="checkbox" data-calc-addon="4.5" class="h-4 w-4 accent-[#0071E3]" checked />
								<span>طراحی UI/UX اختصاصی</span>
							</label>
							<label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#071933]/[0.08] bg-[#F7FAFF] px-3.5 py-2.5 text-[13px] text-[#071933]">
								<input type="checkbox" data-calc-addon="2.5" class="h-4 w-4 accent-[#0071E3]" />
								<span>اتصال درگاه پرداخت و پیامک</span>
							</label>
							<label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#071933]/[0.08] bg-[#F7FAFF] px-3.5 py-2.5 text-[13px] text-[#071933]">
								<input type="checkbox" data-calc-addon="3" class="h-4 w-4 accent-[#0071E3]" />
								<span>سئو تکنیکال و اسکیما</span>
							</label>
							<label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#071933]/[0.08] bg-[#F7FAFF] px-3.5 py-2.5 text-[13px] text-[#071933]">
								<input type="checkbox" data-calc-addon="4" class="h-4 w-4 accent-[#0071E3]" />
								<span>پشتیبانی و امنیت ۱۲ ماهه</span>
							</label>
						</div>
					</div>
				</div>

								<div class="lg:col-span-5">
					<div class="flex h-full flex-col justify-between rounded-[20px] bg-gradient-to-br from-[#071933] via-[#0B2D5C] to-[#0071E3] p-5 text-white shadow-[0_20px_50px_rgba(0,113,227,0.22)] sm:rounded-[24px] sm:p-8">
						<div>
							<span class="inline-block rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#0066CC]">
								برآورد لحظه‌ای
							</span>
							<div data-calc-summary-title class="mt-4 text-[18px] font-bold text-white">
								طراحی سایت · حرفه‌ای / فروشگاهی
							</div>
							<div class="mt-6 border-t border-white/15 pt-5">
								<div class="text-[12px] text-white/90">بازه سرمایه‌گذاری تخمینی</div>
								<div data-calc-price class="tabular-persian mt-2 text-[28px] font-bold text-white sm:text-[31px]">
									۳۱.۵ تا ۳۸ میلیون تومان
								</div>
							</div>
							<div class="mt-4 flex items-center justify-between rounded-xl bg-white/10 px-4 py-3 text-[13px] backdrop-blur-sm">
								<span class="text-white/85">زمان تحویل تخمینی</span>
								<span data-calc-duration class="font-bold text-white">۳ تا ۵ هفته کاری</span>
							</div>
						</div>

						<div class="mt-8 space-y-2.5">
							<button
								type="button"
								data-calc-submit
								class="ahv-btn-shimmer min-h-[50px] w-full cursor-pointer rounded-full bg-white px-6 text-[14px] font-bold text-[#071933] shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#F0F6FF]"
							>
								ثبت سفارش با این برآورد ←
							</button>
							<a
								href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>"
								class="flex min-h-[42px] w-full items-center justify-center rounded-full border border-white/25 px-4 text-[12.5px] font-semibold text-white transition-colors hover:bg-white/15"
							>
								مشاهده جدول کامل تعرفه‌ها و پکیج‌ها ←
							</a>
							<p class="pt-1 text-center text-[11px] text-white/85">
								قیمت نهایی پس از جلسه بررسی نیازها و بدون هزینه پنهان تایید می‌شود.
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="clients" class="bg-transparent py-12 md:py-16">
	<div class="mx-auto max-w-[1240px] px-2 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">اعتماد برندها</p>
			<h2 class="mt-1.5 text-[15px] font-bold leading-snug text-[#071933] sm:text-[24px]">
				مفتخریم همراه دیجیتال این کسب‌وکارها بوده‌ایم
			</h2>
		</div>

		<div class="ahv-marquee mt-9 py-2">
			<div class="ahv-marquee-track">
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<div class="ahv-marquee-group" <?php echo 1 === $loop ? 'aria-hidden="true"' : ''; ?>>
						<?php foreach ( $client_logos as $logo ) : ?>
							<div dir="rtl" style="display:flex;align-items:center;justify-content:center;" class="group relative flex h-24 w-40 shrink-0 items-center justify-center rounded-2xl border border-[#071933]/[0.07] bg-white/85 px-4 py-3 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-[#0071E3]/35 hover:bg-white hover:shadow-md">
								<img
									src="<?php echo ahvazsite_img( 'clients/' . $logo['file'] ) . '?v=2'; ?>"
									alt="<?php echo 0 === $loop ? esc_attr( $logo['name'] ) : ''; ?>"
									title="<?php echo esc_attr( $logo['name'] ); ?>"
									width="120"
									height="48"
									loading="lazy"
									decoding="async"
									class="block max-h-12 w-auto max-w-[120px] object-contain opacity-90 transition-all duration-200 group-hover:scale-105 group-hover:opacity-100"
								/>
								<span class="pointer-events-none absolute inset-x-2 bottom-1.5 text-center text-[10px] font-medium text-[#0071E3] opacity-0 transition-opacity duration-200 group-hover:opacity-100">
									<?php echo esc_html( $logo['name'] ); ?>
								</span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</section>

<?php
$latest_articles = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 9,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $latest_articles->have_posts() ) :
	$blog_page_id = (int) get_option( 'page_for_posts' );
	$blog_url     = $blog_page_id ? get_permalink( $blog_page_id ) : home_url( '/blog/' );
	?>
	<section id="latest-articles" data-blog-carousel class="bg-transparent py-10 md:py-16">
		<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
			<div data-reveal class="ahv-reveal flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
				<div>
					<p class="text-[12px] font-bold text-[#0066CC]">مقالات و راهنمای تخصصی</p>
					<h2 class="mt-1.5 text-[18px] font-bold leading-snug text-[#071933] sm:text-[26px] lg:text-[32px]">
						جدیدترین مقالات طراحی سایت و سئو
					</h2>
				</div>

				<div class="flex items-center gap-2">
					<button
						type="button"
						data-blog-carousel-prev
						aria-label="مقاله قبلی"
						class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#071933]/12 bg-white/90 text-[#071933] shadow-xs transition-all hover:border-[#0071E3] hover:text-[#0071E3]"
					>
						<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
					</button>
					<button
						type="button"
						data-blog-carousel-next
						aria-label="مقاله بعدی"
						class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#071933]/12 bg-white/90 text-[#071933] shadow-xs transition-all hover:border-[#0071E3] hover:text-[#0071E3]"
					>
						<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
					</button>
					<a
						href="<?php echo esc_url( $blog_url ); ?>"
						class="mr-1 inline-flex h-10 items-center gap-1.5 rounded-full bg-[#EBF3FE] px-4 text-[12.5px] font-bold text-[#0066CC] transition-colors hover:bg-[#0071E3] hover:text-white"
					>
						<span>همه مقالات</span>
						<span aria-hidden="true">←</span>
					</a>
				</div>
			</div>

			<div data-blog-carousel-track class="ahv-blog-carousel-track mt-7">
				<?php
				while ( $latest_articles->have_posts() ) :
					$latest_articles->the_post();
					$post_cats = get_the_category();
					$cat_name  = ! empty( $post_cats ) ? $post_cats[0]->name : 'مقالات تخصصی';
					$read_mins = ahvazsite_reading_time();
					?>
					<article class="ahv-blog-carousel-item ahv-sheen-card group flex flex-col overflow-hidden rounded-[24px] border border-[#071933]/[0.07] bg-white/95 shadow-[0_14px_38px_rgba(7,25,51,0.05)] backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#0071E3]/30 hover:shadow-[0_22px_48px_rgba(0,113,227,0.1)]">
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

								<h3 class="mt-3.5 text-[15.5px] font-bold leading-[1.6] text-[#071933] transition-colors group-hover:text-[#0066CC] sm:text-[16.5px]">
									<a href="<?php the_permalink(); ?>" class="block">
										<?php the_title(); ?>
									</a>
								</h3>

								<p class="mt-2.5 line-clamp-2 text-[13px] leading-[1.85] text-[#42526E]">
									<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?>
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
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section id="contact" class="bg-transparent py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-2 sm:px-6">
		<div class="relative overflow-hidden rounded-[22px] bg-gradient-to-l from-[#071933] via-[#0B2D5C] to-[#0071E3] px-4 py-7 text-white shadow-[0_24px_60px_rgba(0,113,227,0.22)] sm:rounded-[26px] sm:px-11 sm:py-11">
			<div aria-hidden="true" class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-[#60A5FA]/25 blur-3xl"></div>

			<div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center lg:gap-7">
				<div class="w-full lg:max-w-2xl">
					<span class="inline-block rounded-full bg-white px-3.5 py-1 text-[11px] font-bold text-[#0066CC]">
						شروع همکاری سریع
					</span>
					<h2 class="mt-4 text-[17px] font-bold leading-[1.4] text-white sm:text-[26px] lg:text-[32px]">
						<?php echo esc_html( $opts['ctaBannerTitle'] ); ?>
					</h2>
					<p class="mt-2.5 text-[13px] leading-[1.85] text-white/85 sm:text-[14px]">
						<?php echo esc_html( $opts['ctaBannerDesc'] ); ?>
					</p>
				</div>

				<div class="grid w-full shrink-0 grid-cols-2 gap-2 sm:flex sm:w-auto sm:flex-wrap sm:items-center sm:gap-3">
					<a
						href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
						class="inline-flex min-h-[46px] items-center justify-center whitespace-nowrap rounded-2xl bg-white px-2.5 text-[11.5px] font-bold text-[#071933] shadow-sm transition-transform hover:-translate-y-0.5 sm:min-h-[48px] sm:px-5 sm:text-[13px]"
					>
						تماس: <span dir="ltr" class="mr-1"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
					</a>
					<button
						type="button"
						data-toggle-inline-form
						class="inline-flex min-h-[46px] cursor-pointer items-center justify-center whitespace-nowrap rounded-2xl border border-white/30 bg-white/15 px-2.5 text-[11.5px] font-bold text-white backdrop-blur-md transition-colors hover:bg-white/25 sm:min-h-[48px] sm:px-5 sm:text-[13px]"
					>
						ثبت درخواست آنلاین
					</button>
				</div>
			</div>
		</div>

		<div role="region" aria-label="تضمین‌های همکاری با اهواز سایت" class="mt-5 grid grid-cols-1 divide-y divide-[#071933]/[0.07] rounded-[20px] border border-[#071933]/[0.08] bg-white/95 shadow-[0_10px_30px_rgba(7,25,51,0.03)] sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x lg:divide-x-reverse">
			<div class="flex items-start gap-3 px-5 py-4">
				<span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[12px] font-bold text-[#0071E3]" aria-hidden="true">✓</span>
				<div>
					<div class="text-[13px] font-bold text-[#071933]">۱۰+ سال سابقه در اهواز</div>
					<p class="mt-0.5 text-[12px] leading-[1.65] text-[#42526E]">تجربه اجرای پروژه‌های شرکتی، فروشگاهی و کلینیکی</p>
				</div>
			</div>
			<div class="flex items-start gap-3 px-5 py-4">
				<span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[12px] font-bold text-[#0071E3]" aria-hidden="true">✓</span>
				<div>
					<div class="text-[13px] font-bold text-[#071933]">قرارداد مکتوب و شفاف</div>
					<p class="mt-0.5 text-[12px] leading-[1.65] text-[#42526E]">زمان‌بندی مرحله‌به‌مرحله بدون هزینه‌های پنهان</p>
				</div>
			</div>
			<div class="flex items-start gap-3 px-5 py-4">
				<span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[12px] font-bold text-[#0071E3]" aria-hidden="true">✓</span>
				<div>
					<div class="text-[13px] font-bold text-[#071933]">پشتیبانی واقعی پس از تحویل</div>
					<p class="mt-0.5 text-[12px] leading-[1.65] text-[#42526E]">آموزش کامل مدیریت سایت و همراهی فنی مستمر</p>
				</div>
			</div>
			<div class="flex items-start gap-3 px-5 py-4">
				<span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[12px] font-bold text-[#0071E3]" aria-hidden="true">✓</span>
				<div>
					<div class="text-[13px] font-bold text-[#071933]">مشاوره حضوری در کیانپارس</div>
					<p class="mt-0.5 text-[12px] leading-[1.65] text-[#42526E]">امکان جلسه حضوری یا تماس مستقیم با تیم فنی</p>
				</div>
			</div>
		</div>

		<?php
		get_template_part(
			'template-parts/inquiry-wizard',
			null,
			array(
				'card_class'  => 'mt-6 rounded-[24px] border border-[#071933]/[0.08] bg-[#F7FAFF] p-6 sm:p-8',
				'success_msg' => 'درخواست شما با موفقیت ثبت شد؛ کارشناسان ما به‌زودی با شما تماس می‌گیرند.',
			)
		);
		?>

				<div id="faq" class="mt-16">
			<div class="text-center">
				<p class="text-[12px] font-bold text-[#0066CC]">پاسخ به پرسش‌های رایج</p>
				<h2 class="mt-1.5 text-[18px] font-bold text-[#071933] sm:text-[26px] lg:text-[32px]">سوالات متداول</h2>
			</div>

			<div class="mx-auto mt-9 max-w-3xl space-y-3">
				<?php foreach ( $faqs as $idx => $faq ) : ?>
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] transition-colors">
						<button
							type="button"
							data-faq-toggle
							aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
							class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-right text-[14px] font-bold text-[#071933] sm:text-[15px]"
						>
							<span><?php echo esc_html( $faq['q'] ); ?></span>
							<span data-faq-icon class="shrink-0 text-[18px] text-[#0066CC]" aria-hidden="true"><?php echo 0 === $idx ? '−' : '+'; ?></span>
						</button>
						<div data-faq-body class="ahv-faq-panel <?php echo 0 === $idx ? 'is-open' : ''; ?>">
							<div>
								<div class="px-6 pb-5 text-[13px] leading-[1.85] text-[#42526E]">
									<?php echo esc_html( $faq['a'] ); ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( ( $opts['seoBoxEnabled'] ?? '1' ) === '1' && ! empty( $opts['seoBoxContent'] ) ) : ?>
			<?php
			$seo_tag = in_array( ( $opts['seoBoxHeadingTag'] ?? 'h2' ), array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $opts['seoBoxHeadingTag'] : 'h2';
			?>
			<div id="seo-content" data-reveal class="ahv-reveal mt-14 rounded-[22px] border border-[#071933]/[0.07] bg-white/90 px-4 py-6 shadow-[0_18px_48px_rgba(7,25,51,0.05)] backdrop-blur-sm sm:rounded-[26px] sm:p-9">
				<?php if ( ! empty( $opts['seoBoxTitle'] ) ) : ?>
					<<?php echo esc_html( $seo_tag ); ?> class="text-[15.5px] font-bold leading-snug text-[#071933] sm:text-[21px]">
						<?php echo esc_html( $opts['seoBoxTitle'] ); ?>
					</<?php echo esc_html( $seo_tag ); ?>>
				<?php endif; ?>

				<div class="relative mt-4">
					<div data-seo-body class="ahv-seo-body ahv-seo-prose overflow-hidden text-[13px] leading-[2] text-[#42526E]">
						<?php echo wp_kses_post( wpautop( $opts['seoBoxContent'] ) ); ?>
					</div>
					<div data-seo-fade aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white via-white/85 to-transparent transition-opacity duration-300"></div>
				</div>

				<div class="mt-4 flex justify-center border-t border-[#071933]/[0.06] pt-4">
					<button
						type="button"
						data-seo-toggle
						aria-expanded="false"
						class="inline-flex min-h-[38px] cursor-pointer items-center gap-2 rounded-full bg-[#F4F8FF] px-5 text-[12px] font-bold text-[#0066CC] hover:bg-[#E5EFFD]"
					>
						<span data-seo-toggle-label>مطالعه ادامه مطلب</span>
						<span data-seo-toggle-icon>⌄</span>
					</button>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
