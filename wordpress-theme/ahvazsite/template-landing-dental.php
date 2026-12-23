<?php
/**
 * Template Name: طراحی سایت دندانپزشکی در اهواز
 * Template Post Type: page
 *
 * Dedicated niche service landing page for dental clinics & dentists in Ahvaz.
 * Targets Row #13 of the Master Keyword Sheet (`/dental-website-design-ahvaz/`)
 * with zero cannibalization against the broader medical article (`/medical-clinic-website-design-ahvaz/`).
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact = ahvazsite_get_contact_info();
$faqs    = function_exists( 'ahvazsite_get_dental_faqs' ) ? ahvazsite_get_dental_faqs() : array();

// Pull real live Dental portfolio item (Dr. Nader Kazemzadeh, ID 3007).
$dental_pf_post  = get_post( 3007 );
$dental_pf_valid = ( $dental_pf_post && 'publish' === $dental_pf_post->post_status );
$dental_case     = array(
	'title' => $dental_pf_valid ? get_the_title( 3007 ) : 'طراحی سایت دندانپزشکی و نوبت‌دهی آنلاین دکتر نادر کاظم‌زاده',
	'url'   => $dental_pf_valid ? get_permalink( 3007 ) : home_url( '/portfolio/' ),
	'img'   => ( $dental_pf_valid ? get_the_post_thumbnail_url( 3007, 'large' ) : '' ) ?: ahvazsite_img( 'contact_studio.jpg' ),
);

$dental_features = array(
	array(
		'tag'   => 'نوبت‌دهی و کاهش شلوغی منشی',
		'title' => 'رزرو آنلاین نوبت و یادآور پیامکی',
		'desc'  => 'بیمار از موبایل خدمت موردنظر (ایمپلنت، لمینت، عصب‌کشی یا جرم‌گیری) و بازه خالی مطب را انتخاب می‌کند و پیامک تایید و یادآوری خودکار دریافت می‌کند.',
	),
	array(
		'tag'   => 'اعتمادسازی در درمان‌های زیبایی',
		'title' => 'گالری قبل و بعد ایمپلنت و لمینت',
		'desc'  => 'نمایش مرتب و سریع نمونه‌درمان‌های طراحی لبخند، لمینت سرامیکی، کامپوزیت و ایمپلنت با دسته‌بندی شفاف و بارگذاری سبک در موبایل.',
	),
	array(
		'tag'   => 'جذب بیمار واقعی از گوگل',
		'title' => 'سئو محلی اسم پزشک و خدمات کیانپارس و اهواز',
		'desc'  => 'ساختار فنی استاندارد برای دیده‌شدن روی جستجوهایی مثل ایمپلنت در اهواز، لمینت دندان کیانپارس و نام پزشک همراه با اتصال دقیق به گوگل مپ.',
	),
	array(
		'tag'   => 'شفافیت و پرستیژ مطب',
		'title' => 'پروفایل پزشکان، بیمه‌ها و پرونده معرفی خدمات',
		'desc'  => 'معرفی کد نظام پزشکی، تخصص‌ها، بیمه‌های تکمیلی طرف قرارداد، تعرفه شفاف یا برآورد مشاوره و مسیریابی یک‌کلیکه با نشان، بلد و گوگل مپ.',
	),
);

$dental_plans = array(
	array(
		'badge'    => 'مناسب مطب تک‌پزشکه',
		'name'     => 'پکیج مطب تخصصی',
		'summary'  => 'معرفی حرفه‌ای پزشک، خدمات درمانی و دریافت مستقیم نوبت و تماس',
		'price'    => '۲۵ میلیون تومان',
		'duration' => '۷ تا ۱۰ روز کاری',
		'featured' => false,
		'features' => array(
			'طراحی اختصاصی و آرامش‌بخش متناسب با هویت مطب',
			'صفحات خدمات (ایمپلنت، لمینت، ارتودنسی و ترمیمی)',
			'فرم دریافت نوبت آنلاین + اتصال مستقیم واتساپ و نقشه',
			'سئو فنی پایه، دامنه .ir یک‌ساله و اتصال سرچ کنسول',
			'آموزش ساده پنل مدیریت + پشتیبانی فنی پس از تحویل',
		),
	),
	array(
		'badge'    => 'پیشنهاد اهواز سایت · ویژه کلینیک‌ها',
		'name'     => 'پکیج کلینیک دندانپزشکی و زیبایی',
		'summary'  => 'نوبت‌دهی آنلاین پیشرفته، گالری قبل/بعد و زیرساخت جذب بیمار از گوگل',
		'price'    => '۴۵ میلیون تومان',
		'duration' => '۱۰ تا ۲۰ روز کاری',
		'featured' => true,
		'features' => array(
			'طراحی UI/UX اختصاصی با سرعت لود زیر ۱ ثانیه در موبایل',
			'سیستم نوبت‌دهی آنلاین با تایید و یادآور پیامکی (OTP)',
			'گالری تخصصی قبل و بعد درمان + پروفایل چند دندانپزشک',
			'هاست پرسرعت NVMe + بهینه‌سازی سئو محلی و گوگل مپ',
			'اسکیما استاندارد پزشکی/سوالات متداول + ۲ ماه پشتیبانی',
		),
	),
	array(
		'badge'    => 'کلینیک‌های چندشعبه‌ای و بزرگ',
		'name'     => 'پکیج سامانه اختصاصی کلینیک',
		'summary'  => 'پنل اختصاصی بیمار، اتصال به نرم‌افزار مطب و پرداخت بیعانه نوبت',
		'price'    => '۹۹ میلیون تومان',
		'duration' => '۴ تا ۸ هفته کاری',
		'featured' => false,
		'features' => array(
			'معماری و کدنویسی اختصاصی برای ترافیک و مراجعه‌کننده بالا',
			'پرداخت آنلاین بیعانه نوبت و اتصال به درگاه بانکی',
			'اتصال API به نرم‌افزار مدیریت مطب، CRM و پرونده دیجیتال',
			'زیرساخت چندزبانه (فارسی/عربی برای بیماران گردشگری سلامت)',
			'فایروال WAF، سرور ابری، تحویل سورس‌کد و قرارداد SLA',
		),
	),
);

$dental_steps = array(
	array(
		'num'       => '۰۱',
		'milestone' => 'جلسه شناخت مطب',
		'title'     => 'تحلیل خدمات کلیدی و بیماران هدف',
		'desc'      => 'مشخص می‌کنیم تمرکز اصلی مطب روی ایمپلنت، لمینت، ارتودنسی یا درمان عمومی است تا چیدمان صفحات دقیقاً برای تبدیل همان مراجعین طراحی شود.',
	),
	array(
		'num'       => '۰۲',
		'milestone' => 'طراحی و تایید بصری',
		'title'     => 'طراحی رابط کاربری آرام و قابل اعتماد',
		'desc'      => 'برخلاف قالب‌های شلوغ، طراحی با تایپوگرافی استاندارد فارسی، رنگ‌بندی بهداشتی و مسیر یک‌کلیکه رزرو نوبت در موبایل آماده و تایید می‌شود.',
	),
	array(
		'num'       => '۰۳',
		'milestone' => 'پیاده‌سازی فنی',
		'title'     => 'نوبت‌دهی، پیامک و سئوی محلی اهواز',
		'desc'      => 'پیاده‌سازی سریع، اتصال سامانه پیامکی یادآور نوبت، گالری سبک تصاویر قبل/بعد، اسکیما JSON-LD و اتصال کامل به سرچ کنسول.',
	),
	array(
		'num'       => '۰۴',
		'milestone' => 'تحویل و آموزش منشی',
		'title'     => 'انتشار، آموزش مدیریت نوبت و پشتیبانی',
		'desc'      => 'تحویل کامل دامنه و هاست به نام کلینیک، آموزش ساده مدیریت نوبت‌ها و مقالات به منشی یا ادمین مطب و شروع دوره پشتیبانی فنی.',
	),
);
?>

<!-- 1. EDITORIAL HERO + REAL DENTAL PORTFOLIO FRAME -->
<section id="dental-hero" class="ahv-hero-pattern relative bg-transparent pb-10 pt-28 text-[#071933] sm:pb-12 sm:pt-32 lg:pt-36">
	<div class="relative z-10 mx-auto max-w-[1240px] px-4 sm:px-6">
		<nav aria-label="مسیر صفحه" class="inline-flex max-w-full items-center gap-1.5 overflow-x-auto whitespace-nowrap rounded-full border border-[#071933]/10 bg-white/90 px-3.5 py-1 text-[12px] text-[#42526E] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0066CC]">صفحه اصلی</a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>" class="transition-colors hover:text-[#0066CC]">تعرفه و خدمات</a>
			<span aria-hidden="true">/</span>
			<span class="font-bold text-[#0066CC]" aria-current="page">طراحی سایت دندانپزشکی در اهواز</span>
		</nav>

		<div class="mt-6 grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
			<div class="lg:col-span-6">
				<span class="inline-flex items-center gap-2 rounded-full border border-[#0066CC]/20 bg-white/95 px-3.5 py-1 text-[12px] font-bold text-[#0066CC] shadow-xs">
					ویژه مطب‌ها و کلینیک‌های دندانپزشکی اهواز
				</span>

				<h1 class="mt-4 text-[25px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[34px] lg:text-[40px]">
					طراحی سایت دندانپزشکی در اهواز
				</h1>

				<p class="mt-4 text-[14.5px] leading-[1.9] text-[#42526E] sm:text-[15.5px]">
					وقتی بیمار در اهواز به دنبال ایمپلنت، لمینت یا دندانپزشک معتمد در کیانپارس می‌گردد، اولین قضاوتش از ظاهر و نظم وب‌سایت شما شروع می‌شود. در اهواز سایت وب‌سایتی می‌سازیم که نمونه‌درمان‌های شما را باوقار نمایش دهد، نوبت‌دهی آنلاین را برای منشی ساده کند و از گوگل بیمار واقعی بیاورد.
				</p>

				<div class="mt-7 flex flex-wrap items-center gap-3">
					<a
						href="#dental-inquiry"
						class="ahv-btn-shimmer ahv-magnetic inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#0066CC] px-6 text-[13.5px] font-bold text-white shadow-[0_12px_28px_rgba(0,102,204,0.28)] transition-colors hover:bg-[#071933]"
					>
						دریافت مشاوره و پیش‌فاکتور ←
					</a>
					<a
						href="<?php echo esc_url( $dental_case['url'] ); ?>"
						class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-[#071933]/14 bg-white/95 px-5 text-[13.5px] font-bold text-[#071933] transition-colors hover:border-[#0066CC] hover:text-[#0066CC]"
					>
						مشاهده نمونه‌کار دکتر کاظم‌زاده ↖
					</a>
				</div>

				<div class="mt-7 grid grid-cols-3 gap-2.5 sm:max-w-lg">
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="tabular-persian text-[16px] font-extrabold text-[#0066CC]">۷ تا ۲۰ روز</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">زمان تحویل پروژه</div>
					</div>
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="tabular-persian text-[16px] font-extrabold text-[#071933]">&lt; ۱ ثانیه</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">سرعت لود موبایل</div>
					</div>
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="text-[16px] font-extrabold text-[#0066CC]">۳ قسط</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">قرارداد مکتوب</div>
					</div>
				</div>
			</div>

			<div class="lg:col-span-6">
				<div class="relative mx-auto w-full max-w-[580px]">
					<div class="overflow-hidden rounded-[26px] border border-[#071933]/10 bg-white/95 p-3 shadow-[0_26px_65px_rgba(7,25,51,0.11)] sm:p-4">
						<a href="<?php echo esc_url( $dental_case['url'] ); ?>" aria-label="<?php echo esc_attr( $dental_case['title'] ); ?>" class="group block overflow-hidden rounded-[18px] bg-[#F4F8FF]">
							<img
								src="<?php echo esc_url( $dental_case['img'] ); ?>"
								alt="<?php echo esc_attr( $dental_case['title'] ); ?>"
								width="800"
								height="520"
								fetchpriority="high"
								decoding="async"
								class="aspect-[16/10] h-auto w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
							/>
						</a>
						<div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-2xl bg-[#F4F8FF] px-4 py-3 text-[12px]">
							<div>
								<span class="block text-[11px] font-bold text-[#0066CC]">نمونه‌کار اجراشده در اهواز</span>
								<span class="font-bold text-[#071933]"><?php echo esc_html( $dental_case['title'] ); ?></span>
							</div>
							<a href="<?php echo esc_url( $dental_case['url'] ); ?>" class="inline-flex min-h-[36px] shrink-0 items-center rounded-full bg-[#0066CC] px-3.5 text-[11.5px] font-bold text-white transition-colors hover:bg-[#071933]">
								بررسی پروژه ←
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 2. CORE DENTAL CLINIC FEATURES (4 CARDS) -->
<section id="dental-features" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal flex flex-col items-start justify-between gap-3 md:flex-row md:items-end">
			<div>
				<p class="text-[12px] font-bold text-[#0066CC]">امکانات اختصاصی مطب و کلینیک</p>
				<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[28px]">
					یک وب‌سایت دندانپزشکی استاندارد در اهواز چه امکاناتی باید داشته باشد؟
				</h2>
			</div>
			<p class="max-w-md text-[13px] leading-[1.8] text-[#42526E]">
				تمام بخش‌ها بر اساس رفتار واقعی مراجعه‌کنندگان مطب‌های اهواز طراحی می‌شود، نه یک قالب عمومی و شلوغ.
			</p>
		</div>

		<div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $dental_features as $idx => $feat ) : ?>
				<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $idx * 70 ) ); ?>" class="ahv-reveal ahv-pr-card-lift flex flex-col justify-between rounded-[22px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_12px_34px_rgba(7,25,51,0.04)] hover:border-[#0066CC]/35">
					<div>
						<span class="inline-block rounded-full bg-[#EBF3FE] px-3 py-1 text-[11px] font-bold text-[#0066CC]">
							<?php echo esc_html( $feat['tag'] ); ?>
						</span>
						<h3 class="mt-4 text-[16px] font-bold leading-snug text-[#071933]">
							<?php echo esc_html( $feat['title'] ); ?>
						</h3>
						<p class="mt-2.5 text-[13px] leading-[1.85] text-[#42526E]">
							<?php echo esc_html( $feat['desc'] ); ?>
						</p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 3. REAL CASE STUDY SPOTLIGHT: DR. NADER KAZEMZADEH -->
<section id="dental-case-study" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal ahv-cta-pattern relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#071933] via-[#0B2650] to-[#0E3A7A] p-6 text-white shadow-[0_26px_70px_rgba(7,25,51,0.22)] sm:p-10 lg:p-12">
			<div class="relative z-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
				<div class="lg:col-span-7">
					<span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-[11.5px] font-bold text-white">
						کیس‌استادی واقعی اهواز سایت
					</span>
					<h2 class="mt-4 text-[21px] font-bold leading-[1.4] text-white sm:text-[29px]">
						تجربه واقعی اجرای وب‌سایت و نوبت‌دهی آنلاین مطب دکتر نادر کاظم‌زاده
					</h2>
					<p class="mt-3 text-[13.5px] leading-[1.9] text-white/90 sm:text-[14.5px]">
						در پروژه دندانپزشکی دکتر کاظم‌زاده، تمرکز اصلی روی دو نیاز واقعی بود: ایجاد اعتماد سریع برای بیماران جدید در موبایل و حذف رفت‌وآمدهای تلفنی مکرر برای هماهنگی نوبت معاینه.
					</p>

					<div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
						<div class="rounded-2xl border border-white/15 bg-white/[0.08] p-4">
							<div class="text-[11.5px] font-bold text-[#93C5FD]">۱. چالش مطب</div>
							<p class="mt-1.5 text-[12.5px] leading-[1.75] text-white/95">
								پاسخگویی مداوم منشی به تماس‌های تکراری درباره ساعت حضور، آدرس و گرفتن وقت مشاوره اولیه.
							</p>
						</div>
						<div class="rounded-2xl border border-white/15 bg-white/[0.08] p-4">
							<div class="text-[11.5px] font-bold text-[#93C5FD]">۲. راهکار فنی</div>
							<p class="mt-1.5 text-[12.5px] leading-[1.75] text-white/95">
								طراحی صفحات شفاف خدمات، مسیر نوبت‌دهی موبایل‌محور و چیدمان سبک با بارگذاری فوری.
							</p>
						</div>
						<div class="rounded-2xl border border-white/20 bg-[#0066CC]/35 p-4">
							<div class="text-[11.5px] font-bold text-[#BAE6FD]">۳. دستاورد</div>
							<p class="mt-1.5 text-[12.5px] leading-[1.75] text-white">
								نظم‌بخشی به درخواست‌های نوبت آنلاین، اعتبار بصری بالا برای برند پزشک و آماده برای سئو محلی.
							</p>
						</div>
					</div>

					<div class="mt-6 flex flex-wrap items-center gap-3">
						<a href="<?php echo esc_url( $dental_case['url'] ); ?>" class="ahv-btn-shimmer inline-flex min-h-[44px] items-center justify-center rounded-full bg-white px-5 text-[13px] font-bold text-[#071933] transition-colors hover:bg-[#EBF3FE]">
							مشاهده جزئیات کامل نمونه‌کار ↖
						</a>
						<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-full border border-white/30 px-5 text-[13px] font-bold text-white transition-colors hover:bg-white/15">
							<span>مشاوره مستقیم:</span>
							<span dir="ltr" class="tabular-persian"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
						</a>
					</div>
				</div>

				<div class="lg:col-span-5">
					<div class="overflow-hidden rounded-[22px] border border-white/20 bg-white/10 p-2.5 shadow-[0_22px_55px_rgba(0,0,0,0.3)]">
						<img
							src="<?php echo esc_url( $dental_case['img'] ); ?>"
							alt="پیش‌نمایش طراحی سایت دندانپزشکی دکتر نادر کاظم‌زاده"
							width="768"
							height="480"
							loading="lazy"
							decoding="async"
							class="aspect-[16/10] w-full rounded-[16px] object-cover"
						/>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 4. DENTAL PACKAGES & PRICING -->
<section id="dental-plans" class="scroll-mt-24 bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">تعرفه شفاف و قرارداد ۳ مرحله‌ای</p>
			<h2 class="mt-1 text-[21px] font-bold text-[#071933] sm:text-[30px]">
				پکیج‌های طراحی سایت دندانپزشکی در اهواز ۱۴۰۵
			</h2>
		</div>

		<div class="ahv-lp-grid-3 mt-8">
			<?php foreach ( $dental_plans as $p_idx => $plan ) : ?>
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
							<span class="ahv-lp-pkg-from">سرمایه‌گذاری</span>
							<strong class="tabular-persian"><?php echo esc_html( $plan['price'] ); ?></strong>
						</div>

						<ul class="ahv-lp-pkg-list <?php echo $featured ? 'ahv-lp-pkg-list-dark' : ''; ?>">
							<?php foreach ( $plan['features'] as $f_item ) : ?>
								<li><?php echo esc_html( $f_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>

					<a
						href="#dental-inquiry"
						data-lp-select-package="<?php echo esc_attr( $plan['name'] . ' (' . $plan['price'] . ')' ); ?>"
						class="<?php echo $featured ? 'ahv-lp-pkg-btn-featured' : 'ahv-lp-pkg-btn'; ?>"
					>
						انتخاب و دریافت مشاوره ←
					</a>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="mt-6 flex flex-col items-center justify-between gap-3 rounded-2xl border border-[#071933]/[0.08] bg-white/95 px-5 py-4 text-center sm:flex-row sm:text-right">
			<span class="text-[13.5px] font-medium text-[#42526E]">
				برای مقایسه امکانات عمومی یا برآورد آنلاین امکانات سفارشی می‌توانید جدول کامل تعرفه‌ها را ببینید.
			</span>
			<div class="flex flex-wrap items-center justify-center gap-2">
				<a href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>" class="inline-flex min-h-[40px] items-center rounded-full bg-[#EBF3FE] px-4 text-[12.5px] font-bold text-[#0066CC] transition-colors hover:bg-[#0066CC] hover:text-white">
					جدول کامل تعرفه‌ها ←
				</a>
				<a href="<?php echo esc_url( home_url( '/#calculator' ) ); ?>" class="inline-flex min-h-[40px] items-center rounded-full border border-[#071933]/14 bg-white px-4 text-[12.5px] font-bold text-[#071933] transition-colors hover:border-[#0066CC] hover:text-[#0066CC]">
					محاسبه‌گر آنلاین هزینه
				</a>
			</div>
		</div>
	</div>
</section>

<!-- 5. 4-STEP DENTAL EXECUTION PROCESS -->
<section id="dental-process" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">فرآیند شفاف بدون اتلاف وقت پزشک</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[28px]">
				مراحل طراحی تا تحویل سایت مطب یا کلینیک شما
			</h2>
		</div>

		<div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $dental_steps as $s_idx => $step ) : ?>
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

<!-- 6. DENTAL FAQ ACCORDION (SYNCED WITH FAQPage JSON-LD) -->
<?php if ( ! empty( $faqs ) ) : ?>
<section id="dental-faq" class="bg-transparent py-8 md:py-10">
	<div class="mx-auto max-w-[820px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">پاسخ به پرتکرارترین پرسش‌های دندانپزشکان</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
				سوالات متداول طراحی سایت دندانپزشکی در اهواز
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
<section id="dental-inquiry" class="scroll-mt-24 bg-transparent py-6">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="mb-5 text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">شروع سریع همکاری</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
				درخواست مشاوره اختصاصی برای مطب یا کلینیک دندانپزشکی
			</h2>
		</div>
		<?php
		get_template_part(
			'template-parts/inquiry-wizard',
			null,
			array(
				'card_class'  => 'rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_14px_38px_rgba(7,25,51,0.04)] sm:p-8',
				'success_msg' => 'درخواست مشاوره سایت دندانپزشکی شما ثبت شد؛ کارشناسان اهواز سایت به‌زودی برای بررسی نیاز مطب و ارائه دمو تماس می‌گیرند.',
			)
		);
		?>
	</div>
</section>

<!-- 8. RELATED CLUSTER LINKS (MEDICAL + GOOGLE MAPS + PRICING) -->
<section id="dental-guides" class="bg-transparent pb-14 pt-6">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_12px_34px_rgba(7,25,51,0.04)] sm:p-8">
			<h2 class="text-[17px] font-bold text-[#071933] sm:text-[20px]">
				منابع تکمیلی برای رشد آنلاین مطب و کلینیک در اهواز
			</h2>
			<p class="mt-2 text-[13.5px] leading-[1.9] text-[#42526E]">
				اگر قصد دارید علاوه بر ساخت وب‌سایت دندانپزشکی، تصویر کامل‌تری از جذب بیمار از نقشه گوگل و استانداردهای سئو حوزه درمان داشته باشید، این سه راهنمای تخصصی اهواز سایت را ببینید:
			</p>
			<div class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-3">
				<a href="<?php echo esc_url( home_url( '/medical-clinic-website-design-ahvaz/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">راهنمای حوزه درمان</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">طراحی سایت پزشکی و کلینیک در اهواز ←</div>
				</a>
				<a href="<?php echo esc_url( home_url( '/google-maps-local-seo-ahvaz/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">جذب بیمار از نقشه</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">ثبت مطب و کلینیک در گوگل مپ اهواز ←</div>
				</a>
				<a href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">شفافیت قیمت</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">جدول کامل تعرفه طراحی سایت در اهواز ←</div>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
