<?php
/**
 * Template Name: خدمات و تعرفه طراحی سایت در اهواز
 * Template Post Type: page
 *
 * Flagship animated pricing & web-design showcase landing page:
 * 1) Hero + Animated Studio KPI Strip
 * 2) 3 Live Portfolio Cards (pulled from `portfolio` CPT)
 * 3) Dedicated Dark Navy Case Study Spotlight (Khalilavi Gold live portfolio)
 * 4) Interactive 4-Tab Site Types Explorer (with real portfolio previews)
 * 5) Official 3 Pricing Plans (25M / 45M / 99M) + Calculator CTA
 * 6) AhvazSite vs Market Comparison ("Why Us")
 * 7) 4-Step Animated Execution & 3-Stage Payment Timeline
 * 8) Smooth 6-Item FAQ Accordion (synced with FAQPage JSON-LD)
 * 9) 3-Step Inquiry Wizard
 * 10) Collapsible Human-Written SEO Guide
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact      = ahvazsite_get_contact_info();
$pricing_data = ahvazsite_get_pricing_plans_data();
$plans        = $pricing_data['plans'];
$faqs         = ahvazsite_get_pricing_faqs();

$portfolio_query = new WP_Query(
	array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	)
);

// Helper to fetch a live portfolio item's title, permalink, and thumbnail safely.
$get_portfolio_preview = static function ( $post_id, $fallback_img, $fallback_title ) {
	$p = get_post( $post_id );
	if ( $p && 'publish' === $p->post_status ) {
		$thumb = get_the_post_thumbnail_url( $p->ID, 'large' );
		return array(
			'title' => get_the_title( $p->ID ),
			'url'   => get_permalink( $p->ID ),
			'img'   => $thumb ?: $fallback_img,
		);
	}
	return array(
		'title' => $fallback_title,
		'url'   => home_url( '/portfolio/' ),
		'img'   => $fallback_img,
	);
};

$spotlight_case = $get_portfolio_preview(
	2974,
	ahvazsite_img( 'lp_web_engineering.jpg' ),
	'پلتفرم خرید آنلاین طلا | خلیلاوی گلد'
);

$pf_corporate = $get_portfolio_preview( 2600, ahvazsite_img( 'lp_web_showcase.jpg' ), 'وب‌سایت معماری و مجتمع لیلیان پارک' );
$pf_shop      = $get_portfolio_preview( 2605, ahvazsite_img( 'lp_web_engineering.jpg' ), 'فروشگاه صنعتی پیچ و مهره صداقت' );
$pf_clinic    = $get_portfolio_preview( 3007, ahvazsite_img( 'contact_studio.jpg' ), 'سایت دندانپزشکی و نوبت‌دهی دکتر نادر کاظم‌زاده' );
$pf_custom    = $get_portfolio_preview( 1318, ahvazsite_img( 'hero_showcase.jpg' ), 'پلتفرم آموزشی و اشتراکی پیشبرد (Pishboard)' );

$site_types = array(
	array(
		'id'         => 'corporate',
		'tab'        => 'سایت شرکتی و معرفی',
		'plan_badge' => 'پیشنهاد: پلن تجاری (۲۵ میلیون)',
		'duration'   => 'تحویل ۷ تا ۱۰ روز کاری',
		'title'      => 'ویترین رسمی و آبرومند برای شرکت‌ها، دفاتر مهندسی و برندها',
		'desc'       => 'وقتی مشتری اسم برند شما را در گوگل جستجو می‌کند، وب‌سایت اولین معیار قضاوت درباره اعتبار شماست. این مدل روی معرفی شفاف خدمات، نمایش نمونه‌کارها و دریافت مستقیم تماس و استعلام تمرکز دارد.',
		'features'   => array(
			'طراحی مدرن و اختصاصی هماهنگ با رنگ و هویت برند',
			'صفحات خدمات، نمونه‌کارها، درباره ما، تماس و بلاگ سئو‌شده',
			'سرعت بارگذاری زیر ۱ ثانیه در موبایل + اتصال سرچ کنسول',
			'پنل مدیریت ساده برای تغییر متن و عکس توسط خودتان',
		),
		'sample'     => $pf_corporate,
	),
	array(
		'id'         => 'ecommerce',
		'tab'        => 'فروشگاه اینترنتی',
		'plan_badge' => 'پیشنهاد: پلن پریمیوم (۴۵ میلیون)',
		'duration'   => 'تحویل ۱۰ تا ۳۰ روز کاری',
		'title'      => 'فروش ۲۴ ساعته متصل به درگاه بانکی، OTP و ترب',
		'desc'       => 'برخلاف پیج اینستاگرام که با هر تغییر الگوریتم فروش افت می‌کند، فروشگاه اینترنتی استاندارد یک شعبه دائمی در اختیار شما می‌گذارد؛ با سبد خرید سریع در موبایل، پیامک خودکار سفارش و ورودی گوگل.',
		'features'   => array(
			'صفحه محصول حرفه‌ای، فیلتر هوشمند و تسویه سریع موبایلی',
			'اتصال مستقیم به زرین‌پال، زیبال یا درگاه بانکی اختصاصی',
			'ورود پیامکی (OTP) و اطلاع‌رسانی خودکار وضعیت سفارش',
			'آماده‌سازی فنی اینماد و خروجی استاندارد برای ترب و ایمالز',
		),
		'sample'     => $pf_shop,
	),
	array(
		'id'         => 'clinic-edu',
		'tab'        => 'پزشکی، کلینیک و آموزشی',
		'plan_badge' => 'پیشنهاد: پلن تجاری یا پریمیوم',
		'duration'   => 'تحویل ۱۰ تا ۲۰ روز کاری',
		'title'      => 'نوبت‌دهی آنلاین، فروش دوره و سئو تخصصی اسم پزشک یا آکادمی',
		'desc'       => 'برای پزشکان، کلینیک‌های زیبایی و آموزشگاه‌های اهواز، نظم در رزرو وقت و اعتمادسازی بصری همه چیز است. بیمار یا هنرجو بدون معطلی پشت خط تلفن، نوبت یا دوره خود را آنلاین ثبت می‌کند.',
		'features'   => array(
			'سیستم نوبت‌دهی آنلاین یا پنل دانشجو و فروش دوره ویدیویی',
			'معرفی تخصصی خدمات درمانی، نمونه‌کارهای قبل و بعد و مقالات',
			'یادآور پیامکی نوبت و اتصال سریع به نقشه و مسیریاب',
			'سئو محلی هدفمند برای جستجوهای تخصصی در اهواز و خوزستان',
		),
		'sample'     => $pf_clinic,
	),
	array(
		'id'         => 'custom-platform',
		'tab'        => 'سامانه و پلتفرم اختصاصی',
		'plan_badge' => 'پیشنهاد: پلن اینترپرایز (۹۹ میلیون)',
		'duration'   => 'تحویل ۴ تا ۸ هفته کاری',
		'title'      => 'معماری سفارشی، اتصال API، حسابداری و سرویس نرخ لحظه‌ای',
		'desc'       => 'اگر کسب‌وکار شما منطق خاص دارد (مثل محاسبه لحظه‌ای نرخ طلا و ارز، اتصال مستقیم به انبارداری و حسابداری، پنل اشتراکی یا ترافیک بالا)، قالب‌های عادی جواب نمی‌دهند و معماری مهندسی اختصاصی می‌خواهد.',
		'features'   => array(
			'برنامه‌نویسی و معماری دیتابیس بهینه برای ترافیک سنگین',
			'اتصال به وب‌سرویس‌های سازمانی، حسابداری، CRM و API لحظه‌ای',
			'زیرساخت چندزبانه (فارسی/انگلیسی/عربی) و سرور ابری NVMe',
			'فایروال WAF، امنیت چندلایه، تحویل سورس‌کد و قرارداد SLA',
		),
		'sample'     => $pf_custom,
	),
);

$versus_rows = array(
	array(
		'topic' => 'سرعت لود در موبایل',
		'us'    => 'کدنویسی تمیز و سبک با لود زیر ۱ ثانیه و امتیاز Core Web Vitals بالا',
		'them'  => 'قالب‌های سنگین آماده با ۲۰ افزونه اضافی و لود ۴ تا ۶ ثانیه‌ای',
	),
	array(
		'topic' => 'ظاهر و رابط کاربری',
		'us'    => 'طراحی اختصاصی متناسب با شخصیت برند شما با تایپوگرافی استاندارد فارسی',
		'them'  => 'قالب‌های کپی و تکراری که روی ده‌ها سایت دیگر عیناً دیده می‌شود',
	),
	array(
		'topic' => 'سئو و آمادگی برای گوگل',
		'us'    => 'ساختار تیتربندی، اسکیما JSON-LD، سایت‌مپ تمیز و اتصال سرچ کنسول از روز اول',
		'them'  => 'صفحات بی‌ساختار، لینک‌های شکسته و بدون زیرساخت سئوی فنی',
	),
	array(
		'topic' => 'مالکیت دامنه و هاست',
		'us'    => 'ثبت ۱۰۰٪ دامنه و هاست به نام خودتان با تحویل کامل دسترسی‌ها',
		'them'  => 'ثبت روی پنل طراح و وابستگی کامل برای ساده‌ترین تغییرات',
	),
	array(
		'topic' => 'قرارداد و شفافیت قیمت',
		'us'    => 'تعرفه مکتوب، پرداخت ۳ مرحله‌ای و بدون هزینه‌های ناگهانی وسط پروژه',
		'them'  => 'اعلام قیمت پایین اولیه و اضافه کردن هزینه‌های پنهان در حین کار',
	),
	array(
		'topic' => 'پشتیبانی پس از تحویل',
		'us'    => 'تیم مستقر در کیانپارس اهواز، آموزش کامل پنل و پاسخگویی واقعی و قابل پیگیری',
		'them'  => 'رها کردن سایت پس از تسویه حساب و نبودن پاسخگو هنگام بروز مشکل',
	),
);

$process_steps = array(
	array(
		'num'       => '۰۱',
		'milestone' => 'شروع · قسط اول',
		'title'     => 'تحلیل نیاز و قرارداد شفاف',
		'desc'      => 'بررسی دقیق هدف کسب‌وکار، رقبا و امکانات موردنیاز + تحویل زمان‌بندی و پیش‌فاکتور مکتوب.',
	),
	array(
		'num'       => '۰۲',
		'milestone' => 'تایید بصری',
		'title'     => 'طراحی UI/UX موبایل‌محور',
		'desc'      => 'چیدمان صفحات و طراحی گرافیکی اختصاصی با تمرکز بر تجربه کاربری تمیز و نرخ تبدیل بالا.',
	),
	array(
		'num'       => '۰۳',
		'milestone' => 'پیشرفت میانی · قسط دوم',
		'title'     => 'توسعه، درگاه و سئو فنی',
		'desc'      => 'پیاده‌سازی پرسرعت، اتصال درگاه پرداخت/پیامک یا API، تنظیم اسکیماها و تست کامل عملکرد.',
	),
	array(
		'num'       => '۰۴',
		'milestone' => 'تحویل نهایی · قسط سوم',
		'title'     => 'انتشار، آموزش و پشتیبانی',
		'desc'      => 'انتقال روی دامنه اصلی، آموزش کامل مدیریت سایت، تحویل مالکیت و شروع دوره پشتیبانی فنی.',
	),
);
?>

<!-- 1. HERO + KPI STRIP -->
<section id="pricing-hero" class="ahv-hero-pattern relative bg-transparent pb-8 pt-28 text-[#071933] sm:pb-10 sm:pt-32 lg:pt-36">
	<div class="relative z-10 mx-auto max-w-[1180px] px-4 text-center sm:px-6">
		<div data-reveal class="ahv-reveal">
			<nav aria-label="مسیر صفحه" class="inline-flex items-center gap-2 rounded-full border border-[#071933]/10 bg-white/85 px-3.5 py-1 text-[12px] text-[#42526E]">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0071E3]">صفحه اصلی</a>
				<span aria-hidden="true">/</span>
				<span class="font-bold text-[#0071E3]" aria-current="page">تعرفه طراحی سایت</span>
			</nav>

			<h1 class="mt-4 text-[26px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[40px]">
				تعرفه طراحی سایت در اهواز
			</h1>

			<p class="mx-auto mt-3.5 max-w-2xl text-[14.5px] leading-[1.9] text-[#42526E] sm:text-[16px]">
				بیش از ۱۰ سال است در اهواز وب‌سایت‌هایی می‌سازیم که سریع باز می‌شوند، در گوگل رتبه می‌گیرند و تماس واقعی می‌سازند. ابتدا کیفیت پروژه‌های اجراشده و تفاوت کار ما را ببینید و بعد پلن مناسب کسب‌وکارتان را انتخاب کنید.
			</p>

			<div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
				<a
					href="#pricing-plans"
					class="ahv-btn-shimmer ahv-magnetic inline-flex min-h-[46px] items-center justify-center rounded-full bg-[#0071E3] px-7 text-[13.5px] font-bold text-white shadow-[0_12px_28px_rgba(0,113,227,0.28)] transition-colors hover:bg-[#071933]"
				>
					مشاهده تعرفه‌ها ↓
				</a>
				<a
					href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
					class="inline-flex min-h-[46px] items-center gap-2 rounded-full border border-[#071933]/14 bg-white/95 px-5 text-[13.5px] font-bold text-[#071933] transition-colors hover:border-[#0071E3] hover:text-[#0071E3]"
				>
					<span>مشاوره مستقیم:</span>
					<span dir="ltr" class="tabular-persian"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
				</a>
			</div>
		</div>

		<div data-reveal data-reveal-delay="120" class="ahv-reveal mx-auto mt-8 grid max-w-4xl grid-cols-2 gap-3 sm:grid-cols-4">
			<div class="rounded-2xl border border-[#071933]/[0.07] bg-white/85 px-4 py-3.5 shadow-xs backdrop-blur-sm">
				<div class="tabular-persian text-[20px] font-extrabold text-[#0071E3]">+۲۵۰</div>
				<div class="mt-0.5 text-[12px] font-medium text-[#42526E]">پروژه تحویل‌شده</div>
			</div>
			<div class="rounded-2xl border border-[#071933]/[0.07] bg-white/85 px-4 py-3.5 shadow-xs backdrop-blur-sm">
				<div class="tabular-persian text-[20px] font-extrabold text-[#071933]">۱۰+ سال</div>
				<div class="mt-0.5 text-[12px] font-medium text-[#42526E]">سابقه مستقر در اهواز</div>
			</div>
			<div class="rounded-2xl border border-[#071933]/[0.07] bg-white/85 px-4 py-3.5 shadow-xs backdrop-blur-sm">
				<div class="tabular-persian text-[20px] font-extrabold text-[#0071E3]">&lt; ۱ ثانیه</div>
				<div class="mt-0.5 text-[12px] font-medium text-[#42526E]">سرعت لود استاندارد</div>
			</div>
			<div class="rounded-2xl border border-[#071933]/[0.07] bg-white/85 px-4 py-3.5 shadow-xs backdrop-blur-sm">
				<div class="text-[20px] font-extrabold text-[#071933]">۳ قسط</div>
				<div class="mt-0.5 text-[12px] font-medium text-[#42526E]">پرداخت شفاف مرحله‌ای</div>
			</div>
		</div>
	</div>
</section>

<!-- 2. LIVE PORTFOLIO PROOF (3 REAL ITEMS) -->
<?php if ( $portfolio_query->have_posts() ) : ?>
<section id="pricing-portfolio" class="bg-transparent py-6 md:py-10">
	<div class="mx-auto max-w-[1180px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal flex flex-wrap items-end justify-between gap-3">
			<div>
				<p class="text-[12px] font-bold text-[#0071E3]">کیفیت اجرا قبل از قیمت</p>
				<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
					بخشی از نمونه‌کارهای واقعی اهواز سایت
				</h2>
			</div>
			<a
				href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ?: home_url( '/portfolio/' ) ); ?>"
				class="inline-flex items-center gap-1.5 rounded-full bg-[#EBF3FE] px-4 py-2 text-[12.5px] font-bold text-[#0071E3] transition-colors hover:bg-[#0071E3] hover:text-white"
			>
				<span>مشاهده همه نمونه‌کارها</span>
				<span aria-hidden="true">←</span>
			</a>
		</div>

		<div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
			<?php $pf_idx = 0; ?>
			<?php while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post(); ?>
				<?php
				$p_cats   = get_the_terms( get_the_ID(), 'portfolio_cat' );
				$cat_name = ( ! empty( $p_cats ) && ! is_wp_error( $p_cats ) ) ? $p_cats[0]->name : '';
				?>
				<article data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $pf_idx * 90 ) ); ?>" class="ahv-reveal ahv-pr-card-lift group flex flex-col overflow-hidden rounded-[22px] border border-[#071933]/[0.08] bg-white/95 shadow-[0_12px_34px_rgba(7,25,51,0.04)] hover:border-[#0071E3]/35 hover:shadow-[0_20px_48px_rgba(0,113,227,0.10)]">
					<a href="<?php the_permalink(); ?>" class="relative block aspect-[16/10] overflow-hidden bg-[#F4F8FF]">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large', array( 'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
						<?php else : ?>
							<div class="flex h-full w-full items-center justify-center text-[12.5px] text-[#6E6E73]">نمونه‌کار اهواز سایت</div>
						<?php endif; ?>
						<?php if ( $cat_name ) : ?>
							<span class="pointer-events-none absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-bold text-[#0071E3] backdrop-blur-sm">
								<?php echo esc_html( $cat_name ); ?>
							</span>
						<?php endif; ?>
					</a>
					<div class="flex flex-1 items-center justify-between gap-3 px-4 py-3.5">
						<h3 class="line-clamp-1 text-[14px] font-bold text-[#071933] transition-colors group-hover:text-[#0071E3]">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>
						<a href="<?php the_permalink(); ?>" aria-label="مشاهده <?php the_title_attribute(); ?>" class="shrink-0 text-[12.5px] font-bold text-[#0071E3]">
							مشاهده ←
						</a>
					</div>
				</article>
				<?php $pf_idx++; ?>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 3. DEDICATED CASE STUDY SPOTLIGHT (DEEP DIVE ON ONE REAL PROJECT) -->
<section id="pricing-spotlight" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1180px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal ahv-cta-pattern relative overflow-hidden rounded-[30px] bg-gradient-to-br from-[#071933] via-[#0B2650] to-[#0E3A7A] p-6 text-white shadow-[0_26px_70px_rgba(7,25,51,0.22)] sm:p-10 lg:p-12">
			<div aria-hidden="true" class="ahv-pr-glow pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-[#0071E3]/35 blur-3xl"></div>
			<div aria-hidden="true" class="ahv-pr-glow pointer-events-none absolute -bottom-24 right-10 h-64 w-64 rounded-full bg-[#38BDF8]/20 blur-3xl"></div>

			<div class="relative z-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
				<div class="lg:col-span-6">
					<span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1 text-[11.5px] font-bold text-[#93C5FD] backdrop-blur-sm">
						<span class="h-2 w-2 rounded-full bg-[#38BDF8]"></span>
						<span>بررسی یک پروژه واقعی</span>
					</span>

					<h2 class="mt-4 text-[22px] font-bold leading-[1.4] text-white sm:text-[30px]">
						چطور «خلیلاوی گلد» از فروش حضوری به پلتفرم فروش ۲۴ ساعته طلا تبدیل شد؟
					</h2>

					<p class="mt-3 text-[13.5px] leading-[1.9] text-white/80 sm:text-[14.5px]">
						یک نمونه واقعی از تفاوت طراحی مهندسی با نصب قالب آماده؛ جایی که سرعت، اعتمادسازی و محاسبه دقیق قیمت مستقیم روی فروش اثر می‌گذارد.
					</p>

					<div class="mt-6 space-y-3">
						<div class="rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
							<div class="text-[11.5px] font-bold text-[#60A5FA]">۱. چالش پروژه</div>
							<p class="mt-1 text-[13px] leading-[1.8] text-white/90">
								فروش طلا با نوسان لحظه‌ای نرخ ۱۸ عیار، نیاز به احراز هویت خریدار و ایجاد حس اطمینان بالا برای پرداخت‌های مبالغ بالا در موبایل.
							</p>
						</div>
						<div class="rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
							<div class="text-[11.5px] font-bold text-[#60A5FA]">۲. راهکار فنی اهواز سایت</div>
							<p class="mt-1 text-[13px] leading-[1.8] text-white/90">
								طراحی رابط کاربری لوکس و اختصاصی، سیستم محاسبه لحظه‌ای قیمت، اتصال امن به درگاه بانکی و ورود پیامکی OTP در کنار اپلیکیشن اختصاصی.
							</p>
						</div>
						<div class="rounded-2xl border border-[#38BDF8]/25 bg-[#0071E3]/20 p-4 backdrop-blur-sm">
							<div class="text-[11.5px] font-bold text-[#93C5FD]">۳. دستاورد نهایی</div>
							<p class="mt-1 text-[13px] leading-[1.8] text-white">
								فروش آنلاین شبانه‌روزی بدون محدودیت جغرافیایی، افزایش اعتماد مشتریان سراسری و سرعت بارگذاری روان روی گوشی‌های موبایل.
							</p>
						</div>
					</div>

					<div class="mt-6 flex flex-wrap items-center gap-3">
						<a
							href="<?php echo esc_url( $spotlight_case['url'] ); ?>"
							class="ahv-btn-shimmer inline-flex min-h-[44px] items-center justify-center rounded-full bg-white px-5 text-[13px] font-bold text-[#071933] transition-colors hover:bg-[#EBF3FE]"
						>
							مشاهده جزئیات کامل پروژه ↗
						</a>
						<a
							href="#pricing-inquiry"
							class="inline-flex min-h-[44px] items-center justify-center rounded-full border border-white/25 px-5 text-[13px] font-semibold text-white transition-colors hover:bg-white/10"
						>
							سفارش پروژه مشابه ←
						</a>
					</div>
				</div>

				<div class="lg:col-span-6">
					<div class="relative mx-auto max-w-lg">
						<div class="animate-hero-float overflow-hidden rounded-[24px] border border-white/15 bg-white/10 p-2.5 shadow-[0_24px_60px_rgba(0,0,0,0.35)] backdrop-blur-md">
							<img
								src="<?php echo esc_url( $spotlight_case['img'] ); ?>"
								alt="<?php echo esc_attr( $spotlight_case['title'] ); ?>"
								loading="lazy"
								decoding="async"
								class="aspect-[16/10] w-full rounded-[18px] object-cover"
							/>
						</div>

						<div class="animate-hero-float-alt mt-4 grid grid-cols-3 gap-2.5">
							<div class="rounded-2xl border border-white/15 bg-white/10 px-3 py-3 text-center backdrop-blur-md">
								<div class="text-[14px] font-extrabold text-white">لحظه‌ای</div>
								<div class="mt-0.5 text-[11px] text-white/75">محاسبه نرخ طلا</div>
							</div>
							<div class="rounded-2xl border border-white/15 bg-white/10 px-3 py-3 text-center backdrop-blur-md">
								<div class="tabular-persian text-[14px] font-extrabold text-[#60A5FA]">۲۴/۷</div>
								<div class="mt-0.5 text-[11px] text-white/75">ثبت سفارش آنلاین</div>
							</div>
							<div class="rounded-2xl border border-white/15 bg-white/10 px-3 py-3 text-center backdrop-blur-md">
								<div class="text-[14px] font-extrabold text-white">وب + اپ</div>
								<div class="mt-0.5 text-[11px] text-white/75">یکپارچه و سریع</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 4. INTERACTIVE SITE TYPES EXPLORER (4 TABS + REAL PORTFOLIO PREVIEWS) -->
<section id="pricing-site-types" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1180px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0071E3]">انتخاب هوشمند بر اساس مدل کسب‌وکار</p>
			<h2 class="mt-1 text-[22px] font-bold text-[#071933] sm:text-[28px]">
				کدام نوع وب‌سایت برای شما سودآورتر است؟
			</h2>
			<p class="mx-auto mt-2 max-w-2xl text-[13.5px] leading-[1.85] text-[#42526E]">
				روی هر نوع سایت کلیک کنید تا امکانات کلیدی، زمان تحویل و نمونه‌کار واقعی اجراشده در آن حوزه را ببینید.
			</p>
		</div>

		<div data-lp-explorer data-reveal data-reveal-delay="80" class="ahv-reveal mt-7 rounded-[28px] border border-[#071933]/[0.08] bg-white/95 p-5 shadow-[0_18px_48px_rgba(7,25,51,0.05)] sm:p-8">
			<div role="tablist" aria-label="انواع طراحی سایت" class="flex flex-wrap items-center justify-center gap-2">
				<?php foreach ( $site_types as $t_idx => $stype ) : ?>
					<button
						type="button"
						role="tab"
						data-lp-type-tab="<?php echo esc_attr( $stype['id'] ); ?>"
						aria-selected="<?php echo 0 === $t_idx ? 'true' : 'false'; ?>"
						class="ahv-pr-tab cursor-pointer rounded-full border border-[#071933]/10 bg-[#F4F8FF] px-4 py-2.5 text-[13px] font-bold text-[#071933] hover:border-[#0071E3]/40 <?php echo 0 === $t_idx ? 'is-active' : ''; ?>"
					>
						<?php echo esc_html( $stype['tab'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="mt-7">
				<?php foreach ( $site_types as $t_idx => $stype ) : ?>
					<div
						role="tabpanel"
						data-lp-type-panel="<?php echo esc_attr( $stype['id'] ); ?>"
						class="ahv-pr-panel <?php echo 0 === $t_idx ? 'is-active' : 'hidden'; ?>"
					>
						<div class="grid grid-cols-1 items-center gap-7 lg:grid-cols-12">
							<div class="lg:col-span-6">
								<div class="flex flex-wrap items-center gap-2">
									<span class="rounded-full bg-[#EBF3FE] px-3 py-1 text-[11.5px] font-bold text-[#0071E3]">
										<?php echo esc_html( $stype['plan_badge'] ); ?>
									</span>
									<span class="rounded-full bg-[#F4F8FF] px-3 py-1 text-[11.5px] font-medium text-[#42526E]">
										<?php echo esc_html( $stype['duration'] ); ?>
									</span>
								</div>

								<h3 class="mt-4 text-[20px] font-bold leading-snug text-[#071933] sm:text-[23px]">
									<?php echo esc_html( $stype['title'] ); ?>
								</h3>

								<p class="mt-2.5 text-[13.5px] leading-[1.9] text-[#42526E]">
									<?php echo esc_html( $stype['desc'] ); ?>
								</p>

								<ul class="mt-5 space-y-2.5 text-[13px] text-[#1D1D1F]">
									<?php foreach ( $stype['features'] as $f ) : ?>
										<li class="flex items-start gap-2.5">
											<span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[11px] font-bold text-[#0071E3]">✓</span>
											<span><?php echo esc_html( $f ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>

								<div class="mt-6 flex flex-wrap items-center gap-2.5">
									<a href="#pricing-plans" class="inline-flex min-h-[42px] items-center rounded-full bg-[#0071E3] px-5 text-[13px] font-bold text-white transition-colors hover:bg-[#071933]">
										مشاهده تعرفه این مدل ↓
									</a>
									<a href="<?php echo esc_url( $stype['sample']['url'] ); ?>" class="inline-flex min-h-[42px] items-center rounded-full border border-[#071933]/12 bg-white px-4 text-[12.5px] font-bold text-[#071933] transition-colors hover:border-[#0071E3] hover:text-[#0071E3]">
										مشاهده نمونه‌کار مشابه ↗
									</a>
								</div>
							</div>

							<div class="lg:col-span-6">
								<a href="<?php echo esc_url( $stype['sample']['url'] ); ?>" class="group block overflow-hidden rounded-[22px] border border-[#071933]/[0.08] bg-[#F4F8FF] shadow-sm">
									<div class="aspect-[16/10] overflow-hidden">
										<img
											src="<?php echo esc_url( $stype['sample']['img'] ); ?>"
											alt="<?php echo esc_attr( $stype['sample']['title'] ); ?>"
											loading="lazy"
											decoding="async"
											class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
										/>
									</div>
									<div class="flex items-center justify-between gap-3 bg-white px-4 py-3 text-[12.5px]">
										<span class="font-bold text-[#071933]">نمونه‌کار واقعی: <?php echo esc_html( $stype['sample']['title'] ); ?></span>
										<span class="shrink-0 font-bold text-[#0071E3]">مشاهده ←</span>
									</div>
								</a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- 5. OFFICIAL 3 PRICING PLANS (25M / 45M / 99M) -->
<section id="pricing-plans" class="scroll-mt-24 bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1180px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0071E3]">پرداخت ۳ مرحله‌ای · قرارداد مکتوب</p>
			<h2 class="mt-1 text-[22px] font-bold text-[#071933] sm:text-[30px]">
				پکیج‌ها و تعرفه طراحی سایت اهواز سایت
			</h2>
		</div>

		<div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">
			<?php foreach ( $plans as $p_idx => $plan ) : ?>
				<?php $featured = ! empty( $plan['featured'] ); ?>
				<article data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $p_idx * 90 ) ); ?>" class="ahv-reveal ahv-pr-card-lift flex flex-col justify-between rounded-[24px] p-6 sm:p-7 <?php echo $featured ? 'bg-gradient-to-br from-[#071933] via-[#0B2D5C] to-[#0071E3] text-white shadow-[0_24px_60px_rgba(0,113,227,0.24)] ring-2 ring-[#0071E3]/25' : 'border border-[#071933]/[0.08] bg-white/95 text-[#071933] shadow-[0_14px_38px_rgba(7,25,51,0.04)] hover:border-[#0071E3]/30'; ?>">
					<div>
						<div class="flex items-center justify-between gap-2">
							<span class="rounded-full px-3 py-1 text-[11px] font-bold <?php echo $featured ? 'bg-white text-[#0071E3]' : 'bg-[#EBF3FE] text-[#0071E3]'; ?>">
								<?php echo esc_html( $plan['badge'] ); ?>
							</span>
							<span class="text-[11.5px] <?php echo $featured ? 'text-white/75' : 'text-[#6E6E73]'; ?>">
								<?php echo esc_html( $plan['duration'] ); ?>
							</span>
						</div>

						<h3 class="mt-4 text-[20px] font-bold <?php echo $featured ? 'text-white' : 'text-[#071933]'; ?>">
							<?php echo esc_html( $plan['name'] ); ?>
						</h3>
						<p class="mt-1 text-[13px] <?php echo $featured ? 'text-white/80' : 'text-[#42526E]'; ?>">
							<?php echo esc_html( $plan['summary'] ); ?>
						</p>

						<div class="mt-5 border-y py-4 <?php echo $featured ? 'border-white/15' : 'border-[#071933]/[0.07]'; ?>">
							<div class="tabular-persian text-[27px] font-extrabold <?php echo $featured ? 'text-white' : 'text-[#071933]'; ?>">
								<?php echo esc_html( $plan['price_label'] ); ?>
							</div>
						</div>

						<ul class="mt-5 space-y-2.5 text-[13px] leading-[1.7]">
							<?php foreach ( $plan['features'] as $feat ) : ?>
								<li class="flex items-center gap-2.5">
									<span class="inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full text-[10px] font-bold <?php echo $featured ? 'bg-white/20 text-white' : 'bg-[#EBF3FE] text-[#0071E3]'; ?>">✓</span>
									<span class="<?php echo $featured ? 'text-white/95' : 'text-[#1D1D1F]'; ?>"><?php echo esc_html( $feat ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<a
						href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
						class="<?php echo $featured ? 'ahv-btn-shimmer bg-white text-[#071933] hover:bg-[#F0F6FF]' : 'bg-[#0071E3] text-white hover:bg-[#071933]'; ?> mt-7 flex min-h-[46px] w-full items-center justify-center gap-2 rounded-full px-5 text-[13px] font-bold transition-colors"
					>
						<span>مشاوره و سفارش</span>
						<span dir="ltr" class="tabular-persian"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
					</a>
				</article>
			<?php endforeach; ?>
		</div>

		<div data-reveal class="ahv-reveal mt-6 flex flex-col items-center justify-between gap-3 rounded-2xl border border-[#071933]/[0.07] bg-white/90 px-5 py-4 text-center sm:flex-row sm:text-right">
			<span class="text-[13.5px] font-medium text-[#42526E]">
				امکانات خاصی مد نظرتان است؟ هزینه و زمان دقیق پروژه را آنلاین محاسبه کنید.
			</span>
			<a href="<?php echo esc_url( home_url( '/#calculator' ) ); ?>" class="inline-flex min-h-[40px] shrink-0 items-center rounded-full bg-[#EBF3FE] px-5 text-[13px] font-bold text-[#0071E3] transition-colors hover:bg-[#0071E3] hover:text-white">
				محاسبه‌گر آنلاین هزینه ←
			</a>
		</div>
	</div>
</section>

<!-- 6. AHVAZSITE VS MARKET COMPARISON ("WHY WE ARE DIFFERENT") -->
<section id="pricing-versus" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1180px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal rounded-[28px] border border-[#071933]/[0.08] bg-white/95 p-5 shadow-[0_18px_50px_rgba(7,25,51,0.05)] sm:p-9">
			<div class="flex flex-col justify-between gap-3 md:flex-row md:items-end">
				<div>
					<p class="text-[12px] font-bold text-[#0071E3]">چرا اهواز سایت؟</p>
					<h2 class="mt-1 text-[21px] font-bold text-[#071933] sm:text-[28px]">
						مقایسه طراحی مهندسی اهواز سایت با سفارش‌های ارزان بازار
					</h2>
				</div>
				<p class="max-w-md text-[13px] leading-[1.8] text-[#42526E]">
					سایت ارزان معمولاً در ظاهر صرفه‌جویی است، اما در عمل باعث از دست رفتن مشتری و دوباره هزینه‌کردن بعد از چند ماه می‌شود.
				</p>
			</div>

			<div class="mt-7 overflow-hidden rounded-2xl border border-[#071933]/[0.08]">
				<div class="hidden grid-cols-12 border-b border-[#071933]/[0.08] bg-[#F4F8FF] text-[13px] font-bold md:grid">
					<div class="col-span-3 px-5 py-3.5 text-[#42526E]">معیار بررسی</div>
					<div class="col-span-5 flex items-center gap-2 bg-[#0071E3]/[0.08] px-5 py-3.5 text-[#0071E3]">
						<span class="h-2.5 w-2.5 rounded-full bg-[#0071E3]"></span>
						<span>استاندارد اهواز سایت (۱۰+ سال تجربه)</span>
					</div>
					<div class="col-span-4 flex items-center gap-2 px-5 py-3.5 text-[#6E6E73]">
						<span class="h-2.5 w-2.5 rounded-full bg-[#9CA3AF]"></span>
						<span>قالب‌های آماده و سفارش‌های غیرتخصصی</span>
					</div>
				</div>

				<div class="divide-y divide-[#071933]/[0.07]">
					<?php foreach ( $versus_rows as $vrow ) : ?>
						<div class="ahv-pr-vs-row grid grid-cols-1 gap-3 p-4 md:grid-cols-12 md:gap-0 md:p-0">
							<div class="flex items-center text-[13.5px] font-bold text-[#071933] md:col-span-3 md:px-5 md:py-4">
								<?php echo esc_html( $vrow['topic'] ); ?>
							</div>
							<div class="flex items-start gap-2.5 rounded-xl bg-[#F4F8FF] p-3 text-[13px] leading-[1.75] font-medium text-[#071933] md:col-span-5 md:rounded-none md:bg-[#0071E3]/[0.03] md:px-5 md:py-4">
								<span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#16A34A]/15 text-[11px] font-bold text-[#15803D]">✓</span>
								<span><?php echo esc_html( $vrow['us'] ); ?></span>
							</div>
							<div class="flex items-start gap-2.5 rounded-xl bg-[#F9FAFB] p-3 text-[13px] leading-[1.75] text-[#6E6E73] md:col-span-4 md:rounded-none md:bg-transparent md:px-5 md:py-4">
								<span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#DC2626]/10 text-[11px] font-bold text-[#DC2626]">✕</span>
								<span><?php echo esc_html( $vrow['them'] ); ?></span>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 7. 4-STEP ANIMATED EXECUTION & PAYMENT TIMELINE -->
<section id="pricing-process" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1180px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0071E3]">روند شفاف از روز اول تا تحویل</p>
			<h2 class="mt-1 text-[21px] font-bold text-[#071933] sm:text-[28px]">
				مسیر اجرای پروژه و پرداخت مرحله‌ای
			</h2>
		</div>

		<div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $process_steps as $s_idx => $step ) : ?>
				<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $s_idx * 90 ) ); ?>" class="ahv-reveal ahv-pr-card-lift flex flex-col justify-between rounded-[22px] border border-[#071933]/[0.08] bg-white/95 p-5 shadow-xs hover:border-[#0071E3]/35">
					<div>
						<div class="flex items-center justify-between gap-2">
							<span class="tabular-persian inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#0071E3] text-[14px] font-extrabold text-white shadow-sm">
								<?php echo esc_html( $step['num'] ); ?>
							</span>
							<span class="rounded-full bg-[#EBF3FE] px-2.5 py-1 text-[11px] font-bold text-[#0071E3]">
								<?php echo esc_html( $step['milestone'] ); ?>
							</span>
						</div>
						<h3 class="mt-4 text-[15.5px] font-bold text-[#071933]">
							<?php echo esc_html( $step['title'] ); ?>
						</h3>
						<p class="mt-2 text-[13px] leading-[1.85] text-[#42526E]">
							<?php echo esc_html( $step['desc'] ); ?>
						</p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 8. SMOOTH FAQ ACCORDION -->
<section id="pricing-faq" class="bg-transparent py-8 md:py-10">
	<div class="mx-auto max-w-[820px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0071E3]">پاسخ شفاف پیش از شروع قرارداد</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
				سوالات متداول هزینه طراحی سایت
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
						<span data-faq-icon class="shrink-0 text-[18px] text-[#0071E3]"><?php echo 0 === $idx ? '−' : '+'; ?></span>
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

<!-- 9. INQUIRY WIZARD -->
<section id="pricing-inquiry" class="scroll-mt-24 bg-transparent py-6">
	<div class="mx-auto max-w-[1180px] px-4 sm:px-6">
		<?php
		get_template_part(
			'template-parts/inquiry-wizard',
			null,
			array(
				'id_prefix'   => 'pricing-wiz',
				'source'      => 'صفحه تعرفه طراحی سایت',
				'card_class'  => 'rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_14px_38px_rgba(7,25,51,0.04)] sm:p-8',
				'success_msg' => 'درخواست شما ثبت شد؛ کارشناسان اهواز سایت برای ارائه برآورد دقیق به‌زودی تماس می‌گیرند.',
			)
		);
		?>
	</div>
</section>

<!-- 10. COLLAPSIBLE SEO GUIDE -->
<section id="pricing-seo-guide" class="bg-transparent pb-14 pt-4">
	<div class="mx-auto max-w-[1180px] px-4 sm:px-6">
		<div id="seo-content" class="rounded-[24px] border border-[#071933]/[0.07] bg-white/95 px-5 py-6 shadow-[0_14px_38px_rgba(7,25,51,0.04)] sm:p-9">
			<h2 class="text-[17px] font-bold leading-snug text-[#071933] sm:text-[21px]">
				راهنمای واقعی هزینه و تعرفه طراحی سایت در اهواز
			</h2>

			<div class="relative mt-4">
				<div data-seo-body class="ahv-seo-body ahv-seo-prose overflow-hidden text-[13.5px] leading-[2] text-[#42526E]">
					<p>
						اگر برای سفارش <strong>طراحی سایت در اهواز</strong> از چند شرکت یا فریلنسر قیمت گرفته باشید، احتمالاً با اعداد بسیار متفاوتی روبه‌رو شده‌اید. دلیل این اختلاف ساده است: یک سایت می‌تواند صرفاً نصب یک قالب آماده و سنگین بدون بهینه‌سازی باشد، یا به‌صورت مهندسی با سرعت بارگذاری بالا، تجربه کاربری تمیز در موبایل و ساختار آماده برای رتبه گرفتن در گوگل پیاده‌سازی شود.
					</p>

					<h3>کدام پکیج برای کسب‌وکار شما منطقی‌تر است؟</h3>
					<p>
						در <strong>اهواز سایت</strong> سعی نمی‌کنیم پلن گران‌تری که به آن نیاز ندارید بفروشیم. اگر شرکت، مطب، کلینیک یا کسب‌وکار خدماتی دارید و هدف اصلی شما معرفی حرفه‌ای، نمایش <a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">نمونه‌کارها</a> و گرفتن تماس مستقیم از مشتریان است، <strong>پلن تجاری (۲۵ میلیون تومان)</strong> با تحویل ۷ تا ۱۰ روز کاری تمام نیازهای استاندارد شما را پوشش می‌دهد.
					</p>
					<p>
						اگر قصد فروش مستقیم آنلاین دارید، <strong>پلن پریمیوم (۴۵ میلیون تومان)</strong> برای فروشگاه‌های جدی طراحی شده است؛ شامل طراحی رابط کاربری اختصاصی، هاست NVMe، اتصال به درگاه پرداخت بانکی، ورود پیامکی OTP، آماده‌سازی فنی اینماد و خروجی استاندارد ترب و ایمالز. جزئیات فنی این مسیر را در راهنمای <a href="<?php echo esc_url( home_url( '/ecommerce-website-design-ahvaz/' ) ); ?>">طراحی سایت فروشگاهی در اهواز</a> کامل توضیح داده‌ایم.
					</p>
					<p>
						<strong>پلن اینترپرایز (۹۹ میلیون تومان)</strong> مخصوص کسب‌وکارهایی است که فرآیند اختصاصی دارند؛ مثل اتصال مستقیم به نرم‌افزار حسابداری یا CRM، وب‌سرویس قیمت لحظه‌ای (طلا و ارز)، سایت چندزبانه یا ترافیک سنگین که نیازمند سرور ابری، امنیت WAF و قرارداد SLA است.
					</p>

					<h3>هزینه‌های جانبی که از روز اول باید شفاف باشند</h3>
					<p>
						هیچ هزینه پنهانی در وسط پروژه وجود ندارد. دامنه و هاست مستقیماً به نام خود کارفرما ثبت می‌شود تا مالکیت کامل سایت همیشه در اختیار شما باشد. ساختار فنی سئو (سرعت موبایل، تیتربندی استاندارد، اسکیما و اتصال سرچ کنسول) روی تمام پلن‌ها پیاده‌سازی می‌شود؛ اما اگر هدف شما رقابت در کلمات کلیدی پرجستجو و جذب مداوم مشتری از گوگل است، می‌توانید پس از راه‌اندازی سایت از برنامه <a href="<?php echo esc_url( home_url( '/local-seo-ahvaz-business-growth/' ) ); ?>">سئو سایت در اهواز</a> استفاده کنید.
					</p>

					<h3>نحوه برآورد دقیق و شروع همکاری</h3>
					<p>
						برای برآورد سریع‌تر با امکانات سفارشی می‌توانید از <a href="<?php echo esc_url( home_url( '/#calculator' ) ); ?>">محاسبه‌گر آنلاین هزینه پروژه</a> استفاده کنید یا از طریق <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">صفحه تماس با ما</a> یک جلسه کوتاه تلفنی یا حضوری در کیانپارس اهواز هماهنگ کنید تا پیش‌فاکتور دقیق و زمان‌بندی مکتوب همان روز برایتان ارسال شود.
					</p>
				</div>
				<div data-seo-fade aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white via-white/85 to-transparent transition-opacity duration-300"></div>
			</div>

			<div class="mt-4 flex justify-center border-t border-[#071933]/[0.06] pt-4">
				<button
					type="button"
					data-seo-toggle
					aria-expanded="false"
					class="inline-flex min-h-[38px] cursor-pointer items-center gap-2 rounded-full bg-[#F4F8FF] px-5 text-[12px] font-bold text-[#0071E3] transition-colors hover:bg-[#E5EFFD]"
				>
					<span data-seo-toggle-label>مطالعه راهنمای کامل تعرفه‌ها</span>
					<span data-seo-toggle-icon>⌄</span>
				</button>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
