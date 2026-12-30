<?php
/**
 * Template Name: پشتیبانی، افزایش سرعت و امنیت سایت وردپرس در اهواز
 * Template Post Type: page
 *
 * Dedicated retainer & technical service landing page targeting Row #17 of the
 * Master Keyword Sheet (`/wordpress-support-security-ahvaz/`): WordPress
 * maintenance, Core Web Vitals speed optimization, malware cleanup, and security
 * hardening for Ahvaz & Iranian businesses with zero cannibalization.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact = ahvazsite_get_contact_info();
$faqs    = function_exists( 'ahvazsite_get_support_faqs' ) ? ahvazsite_get_support_faqs() : array();

$support_pillars = array(
	array(
		'tag'   => 'افزایش سرعت واقعی (CWV)',
		'title' => 'بهینه‌سازی سرعت موبایل و Core Web Vitals',
		'desc'  => 'حذف اسکریپت‌های مزاحم قالب و افزونه‌ها، بهینه‌سازی LCP و TTFB، تبدیل هوشمند تصاویر به WebP و تنظیم دقیق کش بدون بهم‌ریختگی ظاهر سایت.',
	),
	array(
		'tag'   => 'امنیت چندلایه و WAF',
		'title' => 'ایمن‌سازی وردپرس و پاکسازی کامل بدافزار',
		'desc'  => 'بستن حفره‌های امنیتی قالب و افزونه‌ها، راه‌اندازی فایروال و محدودیت ورود، پاکسازی کدهای مخرب (هک و ریدایرکت تبلیغاتی) و فعال‌سازی کپچای استاندارد.',
	),
	array(
		'tag'   => 'نگهداری و بکاپ منظم',
		'title' => 'آپدیت ایمن هسته، افزونه‌ها و بکاپ خارج از سرور',
		'desc'  => 'قبل از هر به‌روزرسانی نسخه پشتیبان کامل می‌گیریم تا پس از آپدیت وردپرس، ووکامرس یا PHP هیچ خطایی در صفحه اصلی، سبد خرید یا درگاه پرداخت ایجاد نشود.',
	),
	array(
		'tag'   => 'پایش و رفع باگ فوری',
		'title' => 'رفع خطای ۵۰۰، کندی ووکامرس و اختلال درگاه',
		'desc'  => 'عیب‌یابی خطاهای بحرانی وردپرس، بهینه‌سازی دیتابیس و جداول سنگین ووکامرس، بررسی اتصال درگاه بانکی/پیامک و پایش ۲۴ ساعته در دسترس بودن سایت.',
	),
);

$support_plans = array(
	array(
		'badge'    => 'نگهداری و پایش استاندارد',
		'name'     => 'پکیج نگهداری پایه (فصلی)',
		'summary'  => 'مناسب سایت‌های شرکتی، کلینیکی و معرفی که نیاز به ثبات، بکاپ و آپدیت ایمن دارند',
		'price'    => '۷ میلیون تومان',
		'duration' => 'پوشش ۳ ماهه (فصلی)',
		'featured' => false,
		'features' => array(
			'بکاپ‌گیری منظم هفتگی و نگهداری نسخه ایمن',
			'آپدیت کنترل‌شده هسته وردپرس و افزونه‌ها بدون تداخل',
			'پایش مداوم آپتایم، گواهی SSL و سلامت فرم‌های تماس',
			'رفع خطاهای جزئی نمایشی و گزارش ماهانه وضعیت سایت',
			'پشتیبانی مستقیم تلفنی و تیکتی در ساعات کاری',
		),
	),
	array(
		'badge'    => 'پیشنهاد اهواز سایت · پرطرفدارترین',
		'name'     => 'پکیج افزایش سرعت و امنیت پیشرفته',
		'summary'  => 'برای سایت‌های کند، فروشگاه‌های ووکامرسی یا سایت‌هایی که افت رتبه و مشکل سرعت دارند',
		'price'    => '۱۲ میلیون تومان',
		'duration' => 'اجرای کامل + ۳ ماه پایش',
		'featured' => true,
		'features' => array(
			'بهینه‌سازی کامل سرعت موبایل و دسکتاپ (LCP، CLS و TBT)',
			'پاکسازی کدهای اضافی، بهینه‌سازی دیتابیس و فشرده‌سازی تصاویر',
			'پیکربندی فایروال امنیتی، کپچای فرم‌ها و بستن نفوذپذیری‌ها',
			'تست سلامت درگاه پرداخت، سبد خرید و خطاهای سرچ کنسول',
			'ارائه گزارش مستند قبل و بعد با اعداد واقعی PageSpeed',
		),
	),
	array(
		'badge'    => 'ویژه فروشگاه‌های پرترافیک و سازمان‌ها',
		'name'     => 'پشتیبانی اختصاصی SLA (ماهانه)',
		'summary'  => 'همراهی مستمر تیم فنی برای فروشگاه‌های فعال، سامانه‌های حساس و توسعه ماهانه',
		'price'    => '۱۶ میلیون تومان',
		'duration' => 'قرارداد ماهانه با SLA',
		'featured' => false,
		'features' => array(
			'پاسخگویی اولویت‌دار در موارد اضطراری و اختلال سرور',
			'بکاپ روزانه، مانیتورینگ امنیتی و بررسی لحظه‌ای خطاها',
			'بهینه‌سازی مستمر سرعت ووکامرس و کوئری‌های سنگین',
			'انجام تغییرات فنی ماهانه، افزودن سکشن و لندینگ‌های کمپین',
			'جلسه بررسی فنی و گزارش شفاف عملکرد در دفتر کیانپارس یا آنلاین',
		),
	),
);

$support_steps = array(
	array(
		'num'       => '۰۱',
		'milestone' => 'بررسی اولیه رایگان',
		'title'     => 'آنالیز سرعت، خطاها و حفره‌های امنیتی',
		'desc'      => 'آدرس سایت شما را بررسی می‌کنیم و دقیقاً مشخص می‌کنیم علت کندی، افت امتیاز پیج‌اسپید یا خطای فنی از هاست است، قالب یا افزونه‌ها.',
	),
	array(
		'num'       => '۰۲',
		'milestone' => 'ایمنی ۱۰۰٪ قبل از تغییر',
		'title'     => 'تهیه نسخه پشتیبان کامل از فایل و دیتابیس',
		'desc'      => 'پیش از هر تغییر یا به‌روزرسانی، بکاپ کامل از کل سایت و دیتابیس ذخیره می‌شود تا هیچ ریسکی متوجه اطلاعات و سفارش‌های شما نباشد.',
	),
	array(
		'num'       => '۰۳',
		'milestone' => 'اجرای مهندسی',
		'title'     => 'بهینه‌سازی سرعت، امنیت و رفع خطاها',
		'desc'      => 'سبک‌سازی فایل‌های CSS/JS، بهینه‌سازی تصاویر و دیتابیس، تنظیمات کش، سخت‌سازی امنیتی و رفع ارورهای PHP و کنسول انجام می‌شود.',
	),
	array(
		'num'       => '۰۴',
		'milestone' => 'تایید با عدد واقعی',
		'title'     => 'تحویل گزارش قبل و بعد + پایش مستمر',
		'desc'      => 'نتیجه واقعی در PageSpeed Insights، تست فرم‌ها و سبد خرید تحویل داده می‌شود و پایش دوره‌ای برای پایداری دائمی ادامه می‌یابد.',
	),
);

$psi_gauges = array(
	array( 'label' => 'Performance', 'fa' => 'سرعت و عملکرد' ),
	array( 'label' => 'Accessibility', 'fa' => 'دسترس‌پذیری' ),
	array( 'label' => 'Best Practices', 'fa' => 'استاندارد فنی' ),
	array( 'label' => 'SEO', 'fa' => 'سئو تکنیکال' ),
);
?>

<!-- 1. HERO + LIVE 4x100 ENGINEERING PROOF CARD -->
<section id="support-hero" class="ahv-hero-pattern relative bg-transparent pb-10 pt-28 text-[#071933] sm:pb-12 sm:pt-32 lg:pt-36">
	<div class="relative z-10 mx-auto max-w-[1240px] px-4 sm:px-6">
		<nav aria-label="مسیر صفحه" class="inline-flex max-w-full items-center gap-1.5 overflow-x-auto whitespace-nowrap rounded-full border border-[#071933]/10 bg-white/90 px-3.5 py-1 text-[12px] text-[#42526E] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0066CC]">صفحه اصلی</a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>" class="transition-colors hover:text-[#0066CC]">خدمات و تعرفه</a>
			<span aria-hidden="true">/</span>
			<span class="font-bold text-[#0066CC]" aria-current="page">پشتیبانی و امنیت سایت وردپرس در اهواز</span>
		</nav>

		<div class="mt-6 grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
			<div class="lg:col-span-6">
				<span class="inline-flex items-center gap-2 rounded-full border border-[#0066CC]/20 bg-white/95 px-3.5 py-1 text-[12px] font-bold text-[#0066CC] shadow-xs">
					پشتیبانی فنی، بهینه‌سازی سرعت و امنیت وردپرس و ووکامرس
				</span>

				<h1 class="mt-4 text-[25px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[34px] lg:text-[40px]">
					پشتیبانی، افزایش سرعت و امنیت سایت وردپرس در اهواز
				</h1>

				<p class="mt-4 text-[14.5px] leading-[1.9] text-[#42526E] sm:text-[15.5px]">
					اگر وب‌سایت وردپرسی یا فروشگاه اینترنتی شما در موبایل کند باز می‌شود، بعد از آپدیت افزونه‌ها خطا می‌دهد یا نگران امنیت و از دست رفتن اطلاعات آن هستید، تیم فنی اهواز سایت با بیش از ۱۰ سال تجربه، نگهداری، افزایش سرعت و ایمن‌سازی سایت شما را به‌صورت شفاف و قابل پیگیری بر عهده می‌گیرد.
				</p>

				<div class="mt-7 flex flex-wrap items-center gap-3">
					<a
						href="#support-inquiry"
						class="ahv-btn-shimmer ahv-magnetic inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#0066CC] px-6 text-[13.5px] font-bold text-white shadow-[0_12px_28px_rgba(0,102,204,0.28)] transition-colors hover:bg-[#071933]"
					>
						درخواست عیب‌یابی رایگان سایت ←
					</a>
					<a
						href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
						class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-full border border-[#071933]/14 bg-white/95 px-5 text-[13.5px] font-bold text-[#071933] transition-colors hover:border-[#0066CC] hover:text-[#0066CC]"
					>
						<span>تماس اضطراری:</span>
						<span dir="ltr" class="tabular-persian"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
					</a>
				</div>

				<div class="mt-7 grid grid-cols-3 gap-2.5 sm:max-w-lg">
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="tabular-persian text-[16px] font-extrabold text-[#0066CC]">۱۰۰/۱۰۰</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">استاندارد پیج‌اسپید</div>
					</div>
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="tabular-persian text-[16px] font-extrabold text-[#071933]">زیر ۲ ساعت</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">پاسخگویی فنی</div>
					</div>
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="text-[16px] font-extrabold text-[#146C3E]">بکاپ ایمن</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">پیش از هر تغییر</div>
					</div>
				</div>
			</div>

			<div class="lg:col-span-6">
				<div class="relative mx-auto w-full max-w-[560px]">
					<div class="overflow-hidden rounded-[26px] border border-[#071933]/10 bg-white/95 p-5 shadow-[0_26px_65px_rgba(7,25,51,0.11)] sm:p-7">
						<div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#071933]/[0.07] pb-4">
							<div>
								<span class="block text-[11px] font-bold text-[#0066CC]">شاخص واقعی مهندسی اهواز سایت</span>
								<div class="mt-0.5 text-[15px] font-bold text-[#071933]">نتیجه زنده PageSpeed Insights روی سایت ما</div>
							</div>
							<span class="inline-flex items-center gap-1.5 rounded-full bg-[#ECFDF5] px-3 py-1 text-[11.5px] font-bold text-[#146C3E]">
								<span class="h-2 w-2 rounded-full bg-[#146C3E]" aria-hidden="true"></span>
								تاییدشده در موبایل و دسکتاپ
							</span>
						</div>

						<div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
							<?php foreach ( $psi_gauges as $g ) : ?>
								<div class="flex flex-col items-center rounded-2xl border border-[#071933]/[0.06] bg-[#F7FAFF] px-3 py-4 text-center">
									<div class="relative flex h-16 w-16 items-center justify-center rounded-full border-4 border-[#146C3E] bg-[#ECFDF5]">
										<span class="tabular-persian text-[18px] font-extrabold text-[#146C3E]">۱۰۰</span>
									</div>
									<div dir="ltr" class="mt-2.5 text-[11.5px] font-bold text-[#071933]"><?php echo esc_html( $g['label'] ); ?></div>
									<div class="mt-0.5 text-[11px] text-[#42526E]"><?php echo esc_html( $g['fa'] ); ?></div>
								</div>
							<?php endforeach; ?>
						</div>

						<div class="mt-5 grid grid-cols-3 gap-2.5 rounded-2xl bg-[#071933] px-4 py-3.5 text-center text-white">
							<div>
								<div dir="ltr" class="tabular-persian text-[14px] font-extrabold text-[#93C5FD]">0.3s – 1.2s</div>
								<div class="mt-0.5 text-[11px] text-white/90">سرعت LCP واقعی</div>
							</div>
							<div class="border-x border-white/15">
								<div dir="ltr" class="tabular-persian text-[14px] font-extrabold text-[#86EFAC]">0 ms</div>
								<div class="mt-0.5 text-[11px] text-white/90">تاخیر تعامل TBT</div>
							</div>
							<div>
								<div dir="ltr" class="tabular-persian text-[14px] font-extrabold text-white">0.000</div>
								<div class="mt-0.5 text-[11px] text-white/90">پرش چیدمان CLS</div>
							</div>
						</div>

						<p class="mt-3.5 text-center text-[12px] leading-[1.7] text-[#42526E]">
							به جای شعار، همین استاندارد فنی را روی سایت وردپرسی یا فروشگاه ووکامرس شما پیاده‌سازی می‌کنیم.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 2. FOUR CORE SUPPORT & SECURITY PILLARS -->
<section id="support-pillars" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal flex flex-col items-start justify-between gap-3 md:flex-row md:items-end">
			<div>
				<p class="text-[12px] font-bold text-[#0066CC]">خدمات تخصصی نگهداری و بهینه‌سازی</p>
				<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[28px]">
					دقیقاً چه کارهایی در پشتیبانی وردپرس اهواز سایت انجام می‌شود؟
				</h2>
			</div>
			<p class="max-w-md text-[13px] leading-[1.8] text-[#42526E]">
				تمام اقدامات با دسترسی کنترل‌شده، بدون نصب افزونه‌های سنگین و همراه با گزارش شفاف انجام می‌شود.
			</p>
		</div>

		<div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $support_pillars as $idx => $item ) : ?>
				<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $idx * 70 ) ); ?>" class="ahv-reveal ahv-pr-card-lift flex flex-col justify-between rounded-[22px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_12px_34px_rgba(7,25,51,0.04)] hover:border-[#0066CC]/35">
					<div>
						<span class="inline-block rounded-full bg-[#EBF3FE] px-3 py-1 text-[11px] font-bold text-[#0066CC]">
							<?php echo esc_html( $item['tag'] ); ?>
						</span>
						<h3 class="mt-4 text-[16px] font-bold leading-snug text-[#071933]">
							<?php echo esc_html( $item['title'] ); ?>
						</h3>
						<p class="mt-2.5 text-[13px] leading-[1.85] text-[#42526E]">
							<?php echo esc_html( $item['desc'] ); ?>
						</p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 3. DARK NAVY DIAGNOSTIC & EMERGENCY RESCUE SECTION -->
<section id="support-diagnostic" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal ahv-cta-pattern relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#071933] via-[#0B2650] to-[#0E3A7A] p-6 text-white shadow-[0_26px_70px_rgba(7,25,51,0.22)] sm:p-10 lg:p-12">
			<div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
				<div class="lg:col-span-7">
					<span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-[11.5px] font-bold text-white">
						رفع اضطراری خطا و افت سرعت
					</span>
					<h2 class="mt-4 text-[21px] font-bold leading-[1.4] text-white sm:text-[29px]">
						سایتتان خطای بحرانی می‌دهد، هک شده یا درگاه پرداخت از کار افتاده؟
					</h2>
					<p class="mt-3 text-[13.5px] leading-[1.9] text-white/90 sm:text-[14.5px]">
						هر ساعت قطعی سایت یا کندی بیش از ۴ ثانیه، هم مشتری آماده خرید را می‌پراند و هم سیگنال منفی به ربات گوگل می‌فرستد. حتی اگر سایت شما را شرکت یا فریلنسر دیگری ساخته باشد، مشکلش را ریشه‌ای پیدا و برطرف می‌کنیم.
					</p>
					<div class="mt-6 flex flex-wrap items-center gap-3">
						<a href="#support-inquiry" class="ahv-btn-shimmer inline-flex min-h-[46px] items-center justify-center rounded-full bg-white px-5 text-[13px] font-bold text-[#071933] transition-colors hover:bg-[#EBF3FE]">
							ارسال آدرس سایت برای بررسی رایگان ←
						</a>
						<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" class="inline-flex min-h-[46px] items-center justify-center gap-1.5 rounded-full border border-white/30 px-5 text-[13px] font-bold text-white transition-colors hover:bg-white/15">
							<span>تماس مستقیم:</span>
							<span dir="ltr" class="tabular-persian"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
						</a>
					</div>
				</div>

				<div class="lg:col-span-5">
					<div class="space-y-3">
						<div class="rounded-2xl border border-white/15 bg-white/[0.08] p-4">
							<div class="text-[11.5px] font-bold text-[#93C5FD]">۱. مشکل رایج سایت‌های کند</div>
							<p class="mt-1 text-[12.5px] leading-[1.75] text-white/95">
								قالب‌های آماده سنگین، صفحه‌سازهای بدون بهینه‌سازی، تصاویر ۲ مگابایتی و ۱۵+ افزونه متداخل که سرعت موبایل را به زیر ۴۰ می‌رسانند.
							</p>
						</div>
						<div class="rounded-2xl border border-white/15 bg-white/[0.08] p-4">
							<div class="text-[11.5px] font-bold text-[#93C5FD]">۲. رویکرد مهندسی ما</div>
							<p class="mt-1 text-[12.5px] leading-[1.75] text-white/95">
								پاکسازی فایل‌های اضافی، بهینه‌سازی کوئری دیتابیس و کش سرور، preload فونت و LCP بدون تخریب طراحی فعلی سایت شما.
							</p>
						</div>
						<div class="rounded-2xl border border-white/20 bg-[#0066CC]/35 p-4">
							<div class="text-[11.5px] font-bold text-[#BAE6FD]">۳. نتیجه قابل اندازه‌گیری</div>
							<p class="mt-1 text-[12.5px] leading-[1.75] text-white">
								کاهش محسوس زمان بازشدن در اینترنت موبایل ایران، توقف خطاهای ۵xx و بهبود پایدار وضعیت Core Web Vitals در سرچ کنسول.
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 4. TRANSPARENT SUPPORT & OPTIMIZATION PLANS -->
<section id="support-plans" class="scroll-mt-24 bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">تعرفه شفاف بدون هزینه‌های پنهان</p>
			<h2 class="mt-1 text-[21px] font-bold text-[#071933] sm:text-[30px]">
				پکیج‌های پشتیبانی، سرعت و امنیت سایت وردپرس ۱۴۰۵
			</h2>
		</div>

		<div class="ahv-lp-grid-3 mt-8">
			<?php foreach ( $support_plans as $p_idx => $plan ) : ?>
				<?php $featured = ! empty( $plan['featured'] ); ?>
				<article data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $p_idx * 80 ) ); ?>" class="ahv-reveal ahv-lp-pkg <?php echo $featured ? 'ahv-lp-pkg-featured' : ''; ?>">
					<div>
						<div class="flex flex-wrap items-center justify-between gap-2">
							<span class="rounded-full px-3 py-1 text-[11px] font-bold <?php echo $featured ? 'bg-white text-[#0066CC]' : 'bg-[#EBF3FE] text-[#0066CC]'; ?>">
								<?php echo esc_html( $plan['badge'] ); ?>
							</span>
							<span class="tabular-persian text-[11.5px] font-medium <?php echo $featured ? 'text-white/90' : 'text-[#42526E]'; ?>">
								<?php echo esc_html( $plan['duration'] ); ?>
							</span>
						</div>

						<h3 class="mt-4 text-[19px] font-bold <?php echo $featured ? 'text-white' : 'text-[#071933]'; ?>">
							<?php echo esc_html( $plan['name'] ); ?>
						</h3>
						<p class="mt-1 text-[13px] <?php echo $featured ? 'text-white/90' : 'text-[#42526E]'; ?>">
							<?php echo esc_html( $plan['summary'] ); ?>
						</p>

						<div class="ahv-lp-pkg-price <?php echo $featured ? 'ahv-lp-pkg-price-dark' : ''; ?>">
							<span class="ahv-lp-pkg-from">تعرفه شفاف</span>
							<strong class="tabular-persian"><?php echo esc_html( $plan['price'] ); ?></strong>
						</div>

						<ul class="ahv-lp-pkg-list <?php echo $featured ? 'ahv-lp-pkg-list-dark' : ''; ?>">
							<?php foreach ( $plan['features'] as $f_item ) : ?>
								<li><?php echo esc_html( $f_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>

					<a
						href="#support-inquiry"
						data-lp-select-package="<?php echo esc_attr( $plan['name'] . ' (' . $plan['price'] . ')' ); ?>"
						class="<?php echo $featured ? 'ahv-lp-pkg-btn-featured' : 'ahv-lp-pkg-btn'; ?>"
					>
						انتخاب و بررسی رایگان سایت ←
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 5. 4-STEP SUPPORT PROCESS -->
<section id="support-process" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">روند امن و بدون قطعی سایت</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[28px]">
				مراحل تحویل‌گیری، بهینه‌سازی و پشتیبانی سایت شما
			</h2>
		</div>

		<div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $support_steps as $s_idx => $step ) : ?>
				<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $s_idx * 70 ) ); ?>" class="ahv-reveal ahv-pr-card-lift rounded-[22px] border border-[#071933]/[0.08] bg-white/95 p-5 shadow-xs hover:border-[#0066CC]/35">
					<div class="flex items-center justify-between gap-2">
						<span class="tabular-persian inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#0066CC] text-[14px] font-extrabold text-white shadow-sm">
							<?php echo esc_html( $step['num'] ); ?>
						</span>
						<span class="rounded-full bg-[#EBF3FE] px-2.5 py-1 text-[11px] font-bold text-[#0066CC]">
							<?php echo esc_html( $step['milestone'] ); ?>
						</span>
					</div>
					<h3 class="mt-4 text-[15.5px] font-bold text-[#071933]"><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="mt-2 text-[13px] leading-[1.85] text-[#42526E]"><?php echo esc_html( $step['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 6. FAQ ACCORDION (SYNCED WITH FAQPage JSON-LD) -->
<?php if ( ! empty( $faqs ) ) : ?>
<section id="support-faq" class="bg-transparent py-8 md:py-10">
	<div class="mx-auto max-w-[820px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">شفافیت کامل پیش از شروع همکاری</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
				سوالات متداول پشتیبانی و افزایش سرعت وردپرس
			</h2>
		</div>

		<div class="mt-6 space-y-3">
			<?php foreach ( $faqs as $idx => $faq ) : ?>
				<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/95 transition-colors">
					<button
						type="button"
						data-faq-toggle
						aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
						class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-right text-[14px] font-bold text-[#071933] sm:px-6 sm:text-[14.5px]"
					>
						<span><?php echo esc_html( $faq['q'] ); ?></span>
						<span data-faq-icon class="shrink-0 text-[18px] text-[#0066CC]" aria-hidden="true"><?php echo 0 === $idx ? '−' : '+'; ?></span>
					</button>
					<div data-faq-body class="ahv-faq-panel <?php echo 0 === $idx ? 'is-open' : ''; ?>">
						<div>
							<div class="px-5 pb-5 text-[13.5px] leading-[1.9] text-[#42526E] sm:px-6">
								<?php echo esc_html( $faq['a'] ); ?>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 7. INQUIRY WIZARD -->
<section id="support-inquiry" class="scroll-mt-24 bg-transparent py-6">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="mb-5 text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">عیب‌یابی اولیه رایگان</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
				درخواست بررسی سرعت، امنیت یا پشتیبانی سایت
			</h2>
		</div>
		<?php
		get_template_part(
			'template-parts/inquiry-wizard',
			null,
			array(
				'card_class'  => 'rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_14px_38px_rgba(7,25,51,0.04)] sm:p-8',
				'success_msg' => 'درخواست بررسی فنی سایت شما ثبت شد؛ کارشناسان اهواز سایت به‌زودی برای آنالیز اولیه و اعلام راهکار تماس می‌گیرند.',
			)
		);
		?>
	</div>
</section>

<!-- 8. RELATED CLUSTER LINKS -->
<section id="support-links" class="bg-transparent pb-14 pt-6">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_12px_34px_rgba(7,25,51,0.04)] sm:p-8">
			<h2 class="text-[17px] font-bold text-[#071933] sm:text-[20px]">
				سایر خدمات تخصصی اهواز سایت
			</h2>
			<p class="mt-2 text-[13.5px] leading-[1.9] text-[#42526E]">
				اگر قصد بازطراحی کامل وب‌سایت، ارتقای رتبه در گوگل یا مشاوره حضوری در دفتر کیانپارس را دارید، این صفحات راهنمای دقیق‌تری در اختیارتان می‌گذارند:
			</p>
			<div class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-3">
				<a href="<?php echo esc_url( home_url( '/local-seo-ahvaz-business-growth/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">رشد ورودی ارگانیک</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">سئو سایت در اهواز و جذب مشتری ←</div>
				</a>
				<a href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">بازطراحی یا ساخت سایت</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">تعرفه طراحی سایت در اهواز ۱۴۰۵ ←</div>
				</a>
				<a href="<?php echo esc_url( home_url( '/web-design-kianpars-ahvaz/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">جلسه حضوری در دفتر</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">مشاوره حضوری در کیانپارس اهواز ←</div>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
