<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact = ahvazsite_get_contact_info();
$pillars = ahvazsite_get_hero_pillars();
$steps   = ahvazsite_get_process_steps();
$imgs    = ahvazsite_get_about_images();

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

<section class="relative overflow-hidden bg-transparent pb-14 pt-28 text-[#071933] sm:pb-16 sm:pt-32 lg:pb-20 lg:pt-36">
	<div aria-hidden="true" class="ahv-orb pointer-events-none absolute -left-24 -top-16 h-80 w-80 rounded-full bg-[#0071E3]/14 blur-3xl"></div>
	<div aria-hidden="true" class="ahv-orb ahv-orb-delay pointer-events-none absolute -right-20 top-20 h-72 w-72 rounded-full bg-[#60A5FA]/16 blur-3xl"></div>
	<div class="relative mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
			<div class="lg:col-span-7">
				<nav aria-label="مسیر صفحه" class="inline-flex items-center gap-2 rounded-full border border-[#071933]/10 bg-white/90 px-4 py-1.5 text-[12px] text-[#42526E] shadow-xs">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center gap-1.5 font-medium transition-colors hover:text-[#0071E3]">
						<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
						<span>صفحه اصلی</span>
					</a>
					<span aria-hidden="true" class="text-[#071933]/35">‹</span>
					<span class="font-bold text-[#0071E3]" aria-current="page">درباره ما</span>
				</nav>

				<h1 class="mt-5 text-[20px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[32px] lg:text-[38px]">
					استودیویی در قلب اهواز، برای ساخت محصولات دیجیتال در تراز جهانی
				</h1>

				<p class="mt-4 max-w-2xl text-[15px] leading-[1.9] text-[#42526E] md:text-[16px]">
					برند اهواز سایت بیش از ۱۰ سال است که فعالیت می‌کند و تا امروز بیش از ۱۲۰ وب‌سایت، فروشگاه
					اینترنتی و سامانه اختصاصی را با ترکیب ظرافت طراحی و مهندسی دقیق نرم‌افزار
					برای برندهای پیشرو در سراسر ایران طراحی و اجرا کرده است.
				</p>

				<div class="mt-7 flex flex-row gap-2 sm:flex-wrap sm:items-center sm:gap-3">
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="ahv-btn-shimmer ahv-magnetic group inline-flex min-h-[46px] flex-1 items-center justify-center gap-1.5 whitespace-nowrap rounded-full bg-gradient-to-l from-[#071933] to-[#0066CC] py-2 pl-2 pr-3 text-[11.5px] font-bold text-white shadow-sm sm:min-h-[48px] sm:flex-none sm:gap-2.5 sm:pr-6 sm:text-[14px]">
						<span>گفتگو درباره پروژه</span>
						<span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-[#071933] transition-transform duration-200 group-hover:-translate-x-0.5 sm:h-8 sm:w-8">
							<svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<line x1="19" y1="12" x2="5" y2="12" />
								<polyline points="12 19 5 12 12 5" />
							</svg>
						</span>
					</a>
					<a href="<?php echo esc_url( home_url( '/#calculator' ) ); ?>" class="inline-flex min-h-[46px] flex-1 items-center justify-center whitespace-nowrap rounded-full border border-[#071933]/15 bg-white px-2.5 text-[11.5px] font-medium text-[#071933] transition-colors hover:bg-[#F0F6FF] sm:min-h-[48px] sm:flex-none sm:px-6 sm:text-[14px]">
						محاسبه آنلاین هزینه
					</a>
				</div>

				<div class="mt-7 flex flex-wrap items-center gap-4 text-[12px] font-medium text-[#42526E]">
					<span class="inline-flex items-center gap-1.5">
						<span class="h-2 w-2 rounded-full bg-[#0071E3]"></span>
						کدنویسی اختصاصی و سئو تکنیکال
					</span>
					<span class="inline-flex items-center gap-1.5">
						<span class="h-2 w-2 rounded-full bg-[#146C3E]"></span>
						بیش از ۱۰ سال سابقه مستمر
					</span>
				</div>
			</div>

			<div class="lg:col-span-5">
				<div data-hero-tilt class="ahv-hero-tilt rounded-[28px] border border-[#071933]/10 bg-white/95 p-6 shadow-[0_24px_65px_rgba(7,25,51,0.1)] backdrop-blur-md">
					<div class="flex items-center justify-between border-b border-[#071933]/[0.07] pb-3.5">
						<div class="flex items-center gap-2">
							<span class="ahv-live-dot h-2.5 w-2.5 rounded-full bg-[#0071E3]"></span>
							<span class="text-[12px] font-bold text-[#071933]">مسیر رشد اهواز سایت</span>
						</div>
						<span class="tabular-persian rounded-full bg-[#EBF3FE] px-3 py-0.5 text-[11px] font-bold text-[#0071E3]">بیش از ۱۰ سال تجربه</span>
					</div>

					<div class="mt-4 grid grid-cols-4 gap-1.5 rounded-xl bg-[#F4F8FF] p-1" role="tablist" aria-label="تایم‌لاین استودیو">
						<button type="button" data-timeline-tab="step1" aria-selected="true" class="cursor-pointer rounded-lg bg-[#0071E3] py-1.5 text-[12px] font-bold text-white shadow-2xs">آغاز</button>
						<button type="button" data-timeline-tab="step2" aria-selected="false" class="cursor-pointer rounded-lg py-1.5 text-[12px] font-medium text-[#42526E] hover:text-[#071933]">توسعه</button>
						<button type="button" data-timeline-tab="step3" aria-selected="false" class="cursor-pointer rounded-lg py-1.5 text-[12px] font-medium text-[#42526E] hover:text-[#071933]">مقیاس</button>
						<button type="button" data-timeline-tab="step4" aria-selected="false" class="cursor-pointer rounded-lg py-1.5 text-[12px] font-medium text-[#42526E] hover:text-[#071933]">امروز</button>
					</div>

					<div class="mt-4 rounded-2xl bg-gradient-to-br from-[#071933] to-[#0071E3] p-5 text-white">
						<div data-timeline-badge class="text-[11px] text-[#93C5FD]">آغاز مسیر در اهواز</div>
						<h2 data-timeline-title class="mt-1.5 text-[17px] font-bold">تاسیس استودیو و اولین پروژه‌های اختصاصی</h2>
						<p data-timeline-desc class="mt-2 text-[12px] leading-[1.85] text-white/85">
							شروع فعالیت تخصصی در کیانپارس اهواز با تمرکز بر طراحی رابط کاربری تمیز و جایگزینی کدنویسی اختصاصی به‌جای قالب‌های آماده.
						</p>
						<div class="mt-4 h-1.5 w-full overflow-hidden rounded-full bg-white/20">
							<div data-timeline-bar class="h-full rounded-full bg-white transition-all duration-500" style="width: 28%;"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="bg-transparent pb-8 pt-2">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="grid grid-cols-1 gap-5 md:grid-cols-3">
			<?php
			$pillar_svgs = array(
				'<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
				'<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/></svg>',
				'<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>',
			);
			foreach ( $pillars as $p_idx => $pillar ) :
				?>
				<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $p_idx * 70 ) ); ?>" class="ahv-reveal ahv-sheen-card group rounded-[24px] border border-[#071933]/[0.07] bg-white/90 p-6 text-[#071933] shadow-[0_14px_34px_rgba(7,25,51,0.05)] backdrop-blur-sm hover:-translate-y-1.5 hover:border-[#0071E3]/35 hover:shadow-[0_20px_44px_rgba(0,113,227,0.12)] sm:p-7">
					<div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#EBF3FE] text-[#0071E3] group-hover:bg-[#0071E3] group-hover:text-white">
						<?php echo $pillar_svgs[ $p_idx ] ?? $pillar_svgs[0]; ?>
					</div>
					<h2 class="mt-4 text-[17px] font-bold leading-snug text-[#071933]"><?php echo esc_html( $pillar['title'] ); ?></h2>
					<p class="mt-2 text-[13px] leading-[1.85] text-[#42526E]"><?php echo esc_html( $pillar['description'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="bg-transparent py-14 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="rounded-[28px] border border-[#071933]/[0.07] bg-white/90 p-7 shadow-[0_20px_55px_rgba(7,25,51,0.05)] backdrop-blur-md sm:p-10">
			<div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
				<div class="lg:col-span-3">
					<p class="text-[12px] font-bold text-[#0071E3]">داستان اهواز سایت</p>
				</div>
				<div class="lg:col-span-9">
					<h2 class="text-[17px] font-bold leading-[1.35] text-[#071933] sm:text-[26px] lg:text-[32px]">
						طراحی و مهندسی محصول دیجیتال، با استاندارد جهانی و درک واقعی از بازار ایران
					</h2>
					<div class="mt-8 grid grid-cols-1 gap-8 border-t border-[#071933]/[0.08] pt-8 sm:grid-cols-2">
						<div>
							<h3 class="text-[15px] font-bold text-[#071933]">چشم‌انداز ما</h3>
							<p class="mt-2 text-[14px] leading-[1.85] text-[#42526E]">ساخت محصولات وب و موبایلی که از نظر ظرافت تایپوگرافی، سرعت اجرا و سادگی استفاده، هم‌تراز بهترین استودیوهای طراحی دنیا باشند.</p>
						</div>
						<div>
							<h3 class="text-[15px] font-bold text-[#071933]">ماموریت ما</h3>
							<p class="mt-2 text-[14px] leading-[1.85] text-[#42526E]">تبدیل ایده‌های کسب‌وکارهای بلندپرواز در اهواز و سراسر ایران به وب‌سایت‌ها و پلتفرم‌های قابل اتکا، بهینه برای گوگل و سودآور.</p>
						</div>
					</div>
				</div>
			</div>

			<div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-12">
				<div class="overflow-hidden rounded-[24px] bg-[#F4F8FF] lg:col-span-6">
					<img src="<?php echo esc_url( $imgs['main'] ); ?>" alt="فضای کاری مدرن استودیوی طراحی اهواز سایت" width="900" height="1205" fetchpriority="high" decoding="async" class="h-[420px] w-full object-cover transition-transform duration-500 hover:scale-[1.03] lg:h-full" />
				</div>
				<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-6">
					<div class="ahv-sheen-card flex flex-col justify-between rounded-[24px] border border-[#071933]/[0.06] bg-[#F7FAFF] p-7 hover:-translate-y-1 hover:shadow-md">
						<span class="text-[12px] font-medium text-[#42526E]">سابقه فعالیت</span>
						<div class="mt-8">
							<div data-count-target="10" data-count-suffix="+" class="tabular-persian text-[44px] font-bold leading-none text-[#071933]">۱۰+</div>
							<p class="mt-3 text-[13px] text-[#42526E]">سال فعالیت تخصصی و مستمر</p>
						</div>
					</div>
					<div class="ahv-sheen-card flex flex-col justify-between rounded-[24px] border border-[#071933]/[0.06] bg-[#F7FAFF] p-7 hover:-translate-y-1 hover:shadow-md">
						<span class="text-[12px] font-medium text-[#42526E]">پروژه‌های اجرا شده</span>
						<div class="mt-8">
							<div data-count-target="120" data-count-suffix="+" class="tabular-persian text-[44px] font-bold leading-none text-[#071933]">۱۲۰+</div>
							<p class="mt-3 text-[13px] text-[#42526E]">وب‌سایت، فروشگاه و سامانه اختصاصی</p>
						</div>
					</div>
					<div class="flex flex-col justify-between rounded-[24px] bg-gradient-to-br from-[#071933] to-[#0071E3] p-7 text-white shadow-sm">
						<span class="text-[12px] font-medium text-white/80">شاخص سرعت و پایداری</span>
						<div class="mt-8">
							<div data-count-target="99.9" data-count-suffix="٪" class="tabular-persian text-[44px] font-bold leading-none">۹۹.۹٪</div>
							<p class="mt-3 text-[13px] text-white/85">بهینه‌سازی عملکرد و دسترس‌پذیری</p>
						</div>
					</div>
					<div class="overflow-hidden rounded-[24px] bg-[#F4F8FF]">
						<img src="<?php echo esc_url( $imgs['detail'] ); ?>" alt="طراحی رابط کاربری و جزئیات مهندسی در اهواز سایت" width="700" height="523" loading="lazy" decoding="async" class="h-full min-h-[220px] w-full object-cover transition-transform duration-500 hover:scale-[1.03]" />
					</div>
				</div>
			</div>

			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					$raw_content = trim( get_the_content() );
					if ( ! empty( $raw_content ) ) :
						?>
						<div class="ahv-seo-prose mt-12 rounded-[24px] border border-[#071933]/[0.07] bg-[#F7FAFF] p-8 leading-[1.9] text-[#42526E]">
							<?php the_content(); ?>
						</div>
						<?php
					endif;
				endwhile;
			endif;
			?>
		</div>
	</div>
</section>

<section class="bg-transparent py-10">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="ahv-marquee py-2">
			<div class="ahv-marquee-track">
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<div class="ahv-marquee-group" <?php echo 1 === $loop ? 'aria-hidden="true"' : ''; ?>>
						<?php foreach ( $client_logos as $logo ) : ?>
							<div dir="rtl" style="display:flex;align-items:center;justify-content:center;" class="group relative flex h-20 w-36 shrink-0 items-center justify-center rounded-2xl border border-[#071933]/[0.07] bg-white/85 p-3 shadow-xs hover:-translate-y-0.5 hover:border-[#0071E3]/35 hover:bg-white">
								<img src="<?php echo ahvazsite_img( 'clients/' . $logo['file'] ) . '?v=2'; ?>" alt="<?php echo 0 === $loop ? esc_attr( $logo['name'] ) : ''; ?>" width="116" height="44" loading="lazy" decoding="async" class="block max-h-11 w-auto max-w-[116px] object-contain opacity-90 group-hover:opacity-100" />
							</div>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</section>

<section class="bg-transparent py-12 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<p class="text-[12px] font-bold text-[#0071E3]">فرایند همکاری</p>
		<h2 class="mt-2 text-[20px] font-bold text-[#071933] sm:text-[28px] lg:text-[34px]">از فکر تا اجرا، کنار هم.</h2>
		<div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $steps as $st_idx => $step ) : ?>
				<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $st_idx * 70 ) ); ?>" class="ahv-reveal ahv-sheen-card rounded-[22px] border border-[#071933]/[0.07] bg-white/90 p-6 shadow-[0_10px_30px_rgba(7,25,51,0.04)] backdrop-blur-sm hover:-translate-y-1.5 hover:border-[#0071E3]/30 hover:shadow-[0_18px_40px_rgba(0,113,227,0.1)]">
					<span class="tabular-persian inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#EBF3FE] text-[13px] font-bold text-[#0071E3]"><?php echo esc_html( $step['number'] ); ?></span>
					<h3 class="mt-4 text-[17px] font-bold text-[#071933]"><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="mt-2 text-[13px] leading-[1.85] text-[#42526E]"><?php echo esc_html( $step['description'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
