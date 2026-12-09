<?php
/**
 * Template Name: لندینگ طراحی سایت حرفه‌ای
 * Template Post Type: page
 *
 * Website Design Services landing page following the proven section flow
 * and content pattern of ahvazsite.ir/website-design-services/.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$opts     = ahvazsite_get_options();
$contact  = ahvazsite_get_contact_info();
$services = ahvazsite_get_services();

$web_base = max( 18, floatval( $opts['calcWebBase'] ?? 18 ) );
$web_pro  = round( $web_base * 1.5, 1 );

$fa_num = function ( $val ) {
	$en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '.' );
	$fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٫' );
	$s  = is_numeric( $val ) && floor( $val ) == $val ? (string) intval( $val ) : (string) $val;
	return str_replace( $en, $fa, $s );
};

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

$portfolio_items = array(
	array(
		'cat'   => 'کلینیک و نوبت‌دهی',
		'title' => 'طراحی سایت دندانپزشکی و نوبت‌دهی آنلاین دکتر نادر کاظم‌زاده',
		'desc'  => 'معرفی تخصصی خدمات درمانی، نمونه‌کارها و سیستم رزرو وقت آنلاین با سرعت بالا در موبایل.',
		'image' => ahvazsite_img( 'contact_studio.jpg' ),
	),
	array(
		'cat'   => 'آموزشی و فروش دوره',
		'title' => 'طراحی سایت آموزشی و فروش دوره آکادمی فنی مهندسی راد',
		'desc'  => 'پلتفرم آموزش آنلاین با دسته‌بندی دوره‌های مهندسی، پنل دانشجو و پرداخت اینترنتی.',
		'image' => ahvazsite_img( 'lp_web_showcase.jpg' ),
	),
	array(
		'cat'   => 'اپلیکیشن موبایل',
		'title' => 'طراحی اپلیکیشن خلیلاوی گلد',
		'desc'  => 'اپلیکیشن اختصاصی متصل به فروشگاه برای بررسی لحظه‌ای قیمت‌ها و ثبت سفارش سریع.',
		'image' => ahvazsite_img( 'hero_showcase.jpg' ),
	),
	array(
		'cat'   => 'فروشگاه آنلاین طلا',
		'title' => 'طراحی سایت و پلتفرم خرید آنلاین طلا | خلیلاوی گلد',
		'desc'  => 'فروشگاه آنلاین طلا و جواهر با محاسبه خودکار نرخ ۱۸ عیار، احراز هویت و درگاه بانکی.',
		'image' => ahvazsite_img( 'lp_web_engineering.jpg' ),
	),
	array(
		'cat'   => 'سامانه خدماتی',
		'title' => 'طراحی وب‌سایت سامانه اهواز پیامک',
		'desc'  => 'معرفی تعرفه‌ها، پنل‌های ارسال پیامک و زیرساخت وب‌سرویس برای کسب‌وکارها و توسعه‌دهندگان.',
		'image' => ahvazsite_img( 'lp_web_showcase.jpg' ),
	),
	array(
		'cat'   => 'فروشگاه صنعتی و سئو',
		'title' => 'طراحی و سئو سایت فروشگاهی پیچ و مهره صداقت',
		'desc'  => 'کاتالوگ و فروشگاه تخصصی قطعات صنعتی با فیلترهای فنی و سئو کلمات کلیدی B2B.',
		'image' => ahvazsite_img( 'lp_web_engineering.jpg' ),
	),
);

$site_types = array(
	array(
		'id'       => 'corporate',
		'tab'      => 'سایت شرکتی و معرفی',
		'badge'    => 'ویترین رسمی و آبرومند',
		'title'    => 'معرفی حرفه‌ای خدمات، نمونه‌کارها و دریافت استعلام',
		'desc'     => 'اگر فقط می‌خواهید معرفی شوید و مشتریان یا شرکت‌ها با شما تماس بگیرند، سایت شرکتی یا معرفی استاندارد بهترین انتخاب است.',
		'duration' => '۷ تا ۱۰ روز کاری',
		'metric'   => 'معرفی خدمات + فرم تماس و سئو محلی',
		'image'    => ahvazsite_img( 'lp_web_showcase.jpg' ),
		'features' => array(
			'طراحی مدرن و واکنش‌گرا متناسب با هویت برند شما',
			'صفحات خدمات، نمونه‌کارها، درباره ما و تماس با ما',
			'فرم دریافت سفارش، اتصال به واتساپ و نقشه',
			'پنل مدیریت ساده برای تغییر متن و عکس توسط خودتان',
		),
	),
	array(
		'id'       => 'ecommerce',
		'tab'      => 'فروشگاه اینترنتی',
		'badge'    => 'فروش ۲۴ ساعته با درگاه پرداخت',
		'title'    => 'فروشگاه آنلاین متصل به زرین‌پال، پیامک OTP و ترب',
		'desc'     => 'اگر می‌خواهید کالا بفروشید و سفارش آنلاین بگیرید، فروشگاه اینترنتی با درگاه پرداخت بانکی، پیامک وضعیت سفارش و اینماد نیاز دارید.',
		'duration' => '۱۰ تا ۳۰ روز کاری',
		'metric'   => 'درگاه بانکی + پیامک OTP + اینماد و ترب/ایمالز',
		'image'    => ahvazsite_img( 'lp_web_engineering.jpg' ),
		'features' => array(
			'طراحی صفحه محصول، فیلترها و سبد خرید سریع در موبایل',
			'اتصال مستقیم به درگاه پرداخت بانکی (زرین‌پال، زیبال و...)',
			'ورود پیامکی OTP و اطلاع‌رسانی خودکار وضعیت سفارش',
			'آماده‌سازی فنی برای اینماد و یکپارچه‌سازی با ترب و ایمالز',
		),
	),
	array(
		'id'       => 'service-landing',
		'tab'      => 'خدماتی و نوبت‌دهی',
		'badge'    => 'رزرو آنلاین و لندینگ کمپین',
		'title'    => 'سایت خدماتی با سیستم نوبت‌دهی یا لندینگ فروش',
		'desc'     => 'اگر نوبت یا رزرو می‌گیرید (کلینیک، آموزشگاه، خدمات تخصصی) یا برای یک کمپین مشخص تبلیغ می‌کنید، این ساختار بیشترین تبدیل را می‌سازد.',
		'duration' => '۱۰ تا ۱۴ روز کاری',
		'metric'   => 'سیستم نوبت‌دهی/رزرو آنلاین + فرم‌های سریع',
		'image'    => ahvazsite_img( 'contact_studio.jpg' ),
		'features' => array(
			'طراحی متمرکز بر اعتمادسازی و دعوت به اقدام شفاف',
			'امکان پیاده‌سازی نوبت‌دهی آنلاین یا ثبت‌نام دوره',
			'فرم‌های کوتاه و بهینه برای لیدگرفتن از تبلیغات موبایلی',
			'نصب ابزارهای سرچ کنسول و آنالیتیکس برای سنجش بازده',
		),
	),
	array(
		'id'       => 'custom',
		'tab'      => 'سامانه و API اختصاصی',
		'badge'    => 'توسعه سفارشی و پروژه‌های بزرگ',
		'title'    => 'اتصال به حسابداری، API نرخ لحظه‌ای و کدنویسی اختصاصی',
		'desc'     => 'اگر قیمت لحظه‌ای برایتان مهم است (طلا، ارز و...) یا نیازهای پیچیده‌ای مثل پنل مشتری و اتصال به نرم‌افزار حسابداری دارید.',
		'duration' => '۳ تا ۸ هفته کاری',
		'metric'   => 'کدنویسی اختصاصی + اتصال API و قرارداد SLA',
		'image'    => ahvazsite_img( 'hero_showcase.jpg' ),
		'features' => array(
			'برنامه‌نویسی و معماری اختصاصی بر اساس فرآیند کسب‌وکار',
			'اتصال به وب‌سرویس‌ها، APIهای سازمانی و نرخ لحظه‌ای',
			'دیتابیس بهینه برای ترافیک سنگین و زیرساخت چندزبانه',
			'فایروال WAF، امنیت چندلایه و تحویل سورس‌کد با قرارداد SLA',
		),
	),
);

$testimonials = array(
	array(
		'quote'  => 'ما قبلاً فقط فروش حضوری داشتیم، اما از وقتی سایت فروشگاهی‌مون رو تحویل گرفتیم، سفارشات آنلاینمون به شدت رشد کرده. سرعت کار و پیگیری تیمشون واقعاً بی‌نظیره و اصلاً ما رو درگیر مسائل پیچیده فنی نکردن.',
		'author' => 'مدیر فروشگاه آنلاین',
		'role'   => 'پروژه فروشگاهی',
	),
	array(
		'quote'  => 'برای شرکت نیاز به یک ویترین آنلاین آبرومند و رسمی داشتیم. دقیقاً همون چیزی که می‌خواستیم رو با بالاترین کیفیت طراحی کردن. مهم‌تر از همه، پشتیبانی و پاسخگوییشون بعد از تحویل پروژه‌ست که خیال آدم رو کاملاً راحت می‌کنه.',
		'author' => 'مدیرعامل شرکت مهندسی',
		'role'   => 'پروژه شرکتی',
	),
	array(
		'quote'  => 'قبلاً تجربه‌های بدی با طراح‌های دیگه داشتم که پروژه‌ها رو ماه‌ها طول می‌دادن، اما تیم اهواز سایت تو کمتر از ۱۰ روز سایت کلینیک ما رو با یک ظاهر فوق‌العاده مدرن تحویل داد. کار کردن با این تیم یعنی آرامش اعصاب.',
		'author' => 'مدیریت کلینیک تخصصی',
		'role'   => 'پروژه کلینیک و نوبت‌دهی',
	),
);

$lp_faqs = array(
	array(
		'cat' => 'time-cost',
		'q'   => 'طراحی سایت چقدر زمان می‌برد؟',
		'a'   => 'سایت شرکتی و معرفی معمولاً ۷ تا ۱۰ روز کاری و فروشگاه اینترنتی ۱۰ تا ۳۰ روز کاری زمان می‌برد. زمان‌بندی دقیق پیش از شروع در قرارداد مکتوب می‌شود.',
	),
	array(
		'cat' => 'shop',
		'q'   => 'برای فروشگاه اینترنتی چه چیزهایی لازم است؟',
		'a'   => 'درگاه پرداخت، پنل پیامک، تعریف محصولات و روش‌های ارسال و نماد اعتماد الکترونیک (اینماد). گرفتن درگاه پرداخت و نماد زمان‌بر است، پس بهتر است زودتر از تکمیل ساخت سایت آن را شروع کنید.',
	),
	array(
		'cat' => 'tech',
		'q'   => 'آیا سایت روی موبایل خوب نمایش داده می‌شود؟',
		'a'   => 'بله. همه‌ی سایت‌ها واکنش‌گرا طراحی و پیش از تحویل روی اندازه‌های مختلف گوشی و دسکتاپ تست می‌شوند.',
	),
	array(
		'cat' => 'tech',
		'q'   => 'آیا بعد از تحویل می‌توانم خودم محتوا را تغییر دهم؟',
		'a'   => 'بله، پنل مدیریت سایت به‌گونه‌ای طراحی می‌شود که متن، عکس و محصولات را خودتان عوض کنید و در زمان تحویل آموزش کامل پنل داده می‌شود.',
	),
	array(
		'cat' => 'tech',
		'q'   => 'درباره‌ی ترافیک گوگل چه انتظاری داشته باشم؟',
		'a'   => 'ساختار سئوی فنی از ابتدا در سایت پیاده می‌شود، اما سایت جدید فوراً ترافیک نمی‌گیرد. سئو و تبلیغات برنامه‌ی جداگانه می‌خواهد و نتیجه‌اش زمان‌بر است.',
	),
	array(
		'cat' => 'tech',
		'q'   => 'سایت را روی هاست ایرانی بگذارم یا خارجی؟',
		'a'   => 'بسته به مخاطب‌تان. اگر بیشتر بازدیدکننده‌ها ایرانی‌اند، هاست ایرانی سرعت بهتری می‌دهد؛ تصمیم نهایی را در جلسه‌ی مشاوره بر اساس نوع سایت می‌گیریم.',
	),
	array(
		'cat' => 'time-cost',
		'q'   => 'می‌شود بعداً امکانات جدید اضافه کرد؟',
		'a'   => 'بله. ساختار را طوری می‌چینیم که بشود مرحله‌ای رشد کرد؛ برای همین پیشنهاد ما معمولاً شروع از هسته‌ی ضروری و توسعه تدریجی است.',
	),
);
?>

<section id="lp-hero" class="relative bg-transparent pb-10 pt-28 text-[#071933] sm:pb-14 sm:pt-32 lg:pt-36">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
			<div class="lg:col-span-6">
				<nav aria-label="مسیر صفحه" class="inline-flex items-center gap-2 rounded-full border border-[#071933]/10 bg-white/90 px-4 py-1.5 text-[12px] text-[#42526E]">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0071E3]">صفحه اصلی</a>
					<span aria-hidden="true">/</span>
					<span class="font-bold text-[#0071E3]" aria-current="page">خدمات طراحی سایت حرفه‌ای</span>
				</nav>

				<h1 class="mt-5 text-[24px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[34px] lg:text-[40px]">
					طراحی سایت حرفه‌ای برای شرکت‌ها، فروشگاه‌ها و کسب‌وکارهای خدماتی
				</h1>

				<p class="mt-4 text-[15px] leading-[1.9] text-[#42526E]">
					ما فقط یک قالب ساده نصب نمی‌کنیم. تیم اهواز سایت، یک پلتفرم پرسرعت، امن و کاملاً سئو شده را دقیقاً بر اساس نیاز صنف شما طراحی می‌کند تا کسب‌وکارتان به یک ماشین فروش ۲۴ ساعته تبدیل شود که هیچ‌وقت تعطیل نمی‌شود.
				</p>

				<div class="mt-7 flex flex-wrap items-center gap-3">
					<a
						href="#lp-packages"
						class="ahv-magnetic inline-flex min-h-[48px] items-center gap-2.5 rounded-full bg-[#0071E3] px-6 text-[13.5px] font-bold text-white shadow-[0_12px_28px_rgba(0,113,227,0.25)] transition-colors hover:bg-[#071933]"
					>
						<span>مشاهده پکیج‌های اهواز سایت</span>
						<span aria-hidden="true">←</span>
					</a>
					<a
						href="#lp-contact-form"
						class="inline-flex min-h-[48px] items-center justify-center rounded-full border border-[#071933]/15 bg-white px-5 text-[13.5px] font-semibold text-[#071933] transition-colors hover:border-[#071933]/40"
					>
						درخواست مشاوره رایگان
					</a>
				</div>
			</div>

			<div class="lg:col-span-6">
				<div class="ahv-lp-hero-frame">
					<img
						src="<?php echo ahvazsite_img( 'lp_web_showcase.jpg' ); ?>"
						alt="طراحی سایت حرفه‌ای شرکتی و فروشگاهی در اهواز سایت"
						width="960"
						height="720"
						fetchpriority="high"
						decoding="async"
						class="ahv-lp-hero-img"
					/>
				</div>
			</div>
		</div>

		<div class="mt-10 border-t border-[#071933]/10 pt-6">
			<div class="flex flex-wrap items-center justify-between gap-4">
				<span class="text-[12px] font-semibold text-[#6E6E73]">۱۰ سال تجربه در اهواز · بیش از ۲۵۰ پروژه تحویل‌داده‌شده</span>
				<div class="flex flex-wrap items-center gap-6">
					<?php foreach ( $client_logos as $logo ) : ?>
						<img
							src="<?php echo ahvazsite_img( 'clients/' . $logo['file'] ) . '?v=2'; ?>"
							alt="<?php echo esc_attr( $logo['name'] ); ?>"
							title="<?php echo esc_attr( $logo['name'] ); ?>"
							width="100"
							height="32"
							loading="lazy"
							decoding="async"
							class="h-6 w-auto max-w-[92px] object-contain opacity-65 grayscale transition-all duration-200 hover:opacity-100 hover:grayscale-0"
						/>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="lp-packages" class="bg-transparent py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold uppercase tracking-wider text-[#0071E3]">Ahvaz Site Package</p>
			<h2 class="mt-1.5 text-[22px] font-bold leading-snug text-[#071933] sm:text-[32px]">
				پکیج های اهواز سایت
			</h2>
			<p class="mx-auto mt-2 max-w-2xl text-[13.5px] text-[#42526E]">
				تعرفه‌های شفاف متناسب با نیاز واقعی کسب‌وکار شما؛ بدون هزینه پنهان و همراه با آموزش کامل پنل مدیریت.
			</p>
		</div>

		<div class="ahv-lp-grid-3 mt-9">
			<div data-reveal class="ahv-reveal ahv-lp-pkg">
				<div>
					<div class="flex items-center justify-between gap-2">
						<span class="rounded-full bg-[#EBF3FE] px-3 py-1 text-[11px] font-bold text-[#0071E3]">استاندارد</span>
						<span class="text-[12px] text-[#6E6E73]">۷ تا ۱۰ روز کاری</span>
					</div>
					<h3 class="mt-4 text-[20px] font-bold text-[#071933]">پلن تجاری (استاندارد)</h3>
					<p class="mt-1 text-[13px] text-[#42526E]">مناسب شروع کسب‌وکارهای نوپا و سایت‌های شرکتی</p>

					<div class="ahv-lp-pkg-price">
						<span class="ahv-lp-pkg-from">تعرفه</span>
						<strong class="tabular-persian">۲۵ میلیون تومان</strong>
					</div>

					<ul class="ahv-lp-pkg-list">
						<li>طراحی با قالب استاندارد و مدرن</li>
						<li>ثبت دامنه .ir یک‌ساله رایگان</li>
						<li>۱۰۰٪ ریسپانسیو در تمام موبایل‌ها</li>
						<li>زیرساخت استاندارد و سئو پایه</li>
						<li>فرم تماس و دریافت سفارش آنلاین</li>
						<li>گواهینامه امنیتی SSL رایگان</li>
						<li>اتصال به شبکه‌های اجتماعی و تماس</li>
						<li>آموزش کامل مدیریت وب‌سایت</li>
						<li>۱ ماه پشتیبانی فنی و رفع باگ</li>
					</ul>
				</div>

				<button
					type="button"
					data-lp-select-package="پلن تجاری (استاندارد)"
					class="ahv-lp-pkg-btn"
				>
					انتخاب پلن تجاری
				</button>
			</div>

			<div data-reveal data-reveal-delay="80" class="ahv-reveal ahv-lp-pkg ahv-lp-pkg-featured">
				<div>
					<div class="flex items-center justify-between gap-2">
						<span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#0071E3]">پرفروش‌ترین</span>
						<span class="text-[12px] text-white/80">۱۰ تا ۳۰ روز کاری</span>
					</div>
					<h3 class="mt-4 text-[20px] font-bold text-white">پلن پریمیوم (حرفه‌ای)</h3>
					<p class="mt-1 text-[13px] text-white/80">طراحی متمایز برای فروشگاه‌ها و برندهای در حال رشد</p>

					<div class="ahv-lp-pkg-price ahv-lp-pkg-price-dark">
						<span class="ahv-lp-pkg-from">تعرفه</span>
						<strong class="tabular-persian">۴۵ میلیون تومان</strong>
					</div>

					<ul class="ahv-lp-pkg-list ahv-lp-pkg-list-dark">
						<li>طراحی رابط کاربری (UI) اختصاصی</li>
						<li>هاست پرسرعت NVMe + دامنه .ir</li>
						<li>تنظیمات پیشرفته سئو و سرعت لود</li>
						<li>اتصال مستقیم به درگاه پرداخت بانکی</li>
						<li>ورود پیامکی OTP و اتصال به SMS</li>
						<li>آماده‌سازی فنی برای اخذ اینماد</li>
						<li>یکپارچه‌سازی با ترب و ایمالز</li>
						<li>نصب ابزارهای تخصصی سرچ کنسول</li>
						<li>۲ ماه پشتیبانی فنی و مانیتورینگ</li>
					</ul>
				</div>

				<button
					type="button"
					data-lp-select-package="پلن پریمیوم (حرفه‌ای)"
					class="ahv-lp-pkg-btn-featured"
				>
					شروع با پلن پریمیوم ←
				</button>
			</div>

			<div data-reveal data-reveal-delay="160" class="ahv-reveal ahv-lp-pkg">
				<div>
					<div class="flex items-center justify-between gap-2">
						<span class="rounded-full bg-[#EBF3FE] px-3 py-1 text-[11px] font-bold text-[#0071E3]">سازمانی</span>
						<span class="text-[12px] text-[#6E6E73]">۴ تا ۸ هفته کاری</span>
					</div>
					<h3 class="mt-4 text-[20px] font-bold text-[#071933]">پلن اینترپرایز (سازمانی)</h3>
					<p class="mt-1 text-[13px] text-[#42526E]">توسعه اختصاصی برای پروژه‌های بزرگ و سامانه‌ها</p>

					<div class="ahv-lp-pkg-price">
						<span class="ahv-lp-pkg-from">تعرفه</span>
						<strong class="tabular-persian">۹۹ میلیون تومان</strong>
					</div>

					<ul class="ahv-lp-pkg-list">
						<li>برنامه‌نویسی و معماری کاملاً اختصاصی</li>
						<li>طراحی UI/UX خلاقانه و هویت لوکس</li>
						<li>سرور ابری اختصاصی + دامنه .com و .ir</li>
						<li>دیتابیس بهینه برای ترافیک سنگین</li>
						<li>اتصال به وب‌سرویس‌ها و APIهای سازمانی</li>
						<li>زیرساخت چندزبانه و سئوی بین‌المللی</li>
						<li>فایروال WAF و امنیت چندلایه ضد نفوذ</li>
						<li>تحویل سورس‌کد کامل و قرارداد SLA</li>
						<li>۶ ماه پشتیبانی فنی و نظارت VIP</li>
					</ul>
				</div>

				<button
					type="button"
					data-lp-select-package="پلن اینترپرایز (سازمانی)"
					class="ahv-lp-pkg-btn"
				>
					درخواست جلسه فنی
				</button>
			</div>
		</div>
	</div>
</section>

<section id="lp-testimonials" class="bg-transparent py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="rounded-[28px] bg-[#071933] p-6 text-white sm:p-10 lg:p-12">
			<div class="grid grid-cols-1 gap-8 border-b border-white/10 pb-8 lg:grid-cols-12 lg:items-end">
				<div class="lg:col-span-7">
					<p class="text-[12px] font-bold uppercase tracking-wider text-[#60A5FA]">About Ahvaz Site</p>
					<h2 class="mt-2 text-[22px] font-bold leading-snug text-white sm:text-[30px]">
						درباره اهواز سایت و نظرات ارزشمند مشتریان
					</h2>
				</div>
				<p class="text-[13.5px] leading-[1.85] text-white/75 lg:col-span-5">
					تیم ما ۱۰ سال است در اهواز کار می‌کند، بیش از ۲۵۰ پروژه تحویل داده و دفترش در کیانپارس است. هدف ما طراحی سایتی است که امکاناتش دقیقاً با نیاز واقعی کسب‌وکار هماهنگ باشد.
				</p>
			</div>

			<div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
				<?php foreach ( $testimonials as $t ) : ?>
					<blockquote class="flex flex-col justify-between rounded-2xl border border-white/10 bg-white/[0.04] p-5">
						<p class="text-[13px] leading-[1.9] text-white/85">«<?php echo esc_html( $t['quote'] ); ?>»</p>
						<footer class="mt-5 border-t border-white/10 pt-3">
							<div class="text-[13px] font-bold text-white"><?php echo esc_html( $t['author'] ); ?></div>
							<div class="text-[11.5px] text-[#60A5FA]"><?php echo esc_html( $t['role'] ); ?></div>
						</footer>
					</blockquote>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section id="lp-guide" class="bg-transparent py-12 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
			<aside class="lg:col-span-4">
				<div class="rounded-[22px] border border-[#071933]/10 bg-white/95 p-6 lg:sticky lg:top-28">
					<p class="text-[12px] font-bold text-[#0071E3]">فهرست راهنما</p>
					<h3 class="mt-1 text-[17px] font-bold text-[#071933]">همه چیز پیش از سفارش طراحی سایت</h3>
					<nav aria-label="فهرست محتوای راهنما" class="mt-4 flex flex-col divide-y divide-[#071933]/10 text-[13px]">
						<a href="#guide-what" class="py-2.5 text-[#42526E] transition-colors hover:text-[#0071E3]">۱. طراحی سایت دقیقاً شامل چه کارهایی است؟</a>
						<a href="#guide-pro" class="py-2.5 text-[#42526E] transition-colors hover:text-[#0071E3]">۲. طراحی سایت حرفه‌ای یعنی چه؟</a>
						<a href="#guide-uiux" class="py-2.5 text-[#42526E] transition-colors hover:text-[#0071E3]">۳. فرق رابط کاربری و تجربه کاربری</a>
						<a href="#guide-insta" class="py-2.5 text-[#42526E] transition-colors hover:text-[#0071E3]">۴. سایت یا فقط صفحه اینستاگرام؟</a>
						<a href="#guide-contract" class="py-2.5 text-[#42526E] transition-colors hover:text-[#0071E3]">۵. قرارداد و تحویل؛ چه چیزهایی مکتوب شود؟</a>
						<a href="#guide-local" class="py-2.5 text-[#42526E] transition-colors hover:text-[#0071E3]">۶. چرا با یک تیم محلی کار کنیم؟</a>
					</nav>
				</div>
			</aside>

			<div class="space-y-8 lg:col-span-8">
				<article id="guide-what" class="rounded-[22px] border border-[#071933]/10 bg-white/95 p-6 sm:p-8">
					<h2 class="text-[19px] font-bold text-[#071933] sm:text-[23px]">طراحی سایت دقیقاً شامل چه کارهایی است؟</h2>
					<p class="mt-3 text-[14px] leading-[1.9] text-[#42526E]">
						بیشتر مشتری‌ها طراحی سایت را با «ظاهر سایت» یکی می‌گیرند. ظاهر مهم است، ولی فقط یکی از شش بخشی است که یک پروژه را می‌سازد:
					</p>
					<ul class="mt-4 space-y-2.5 text-[13.5px] leading-[1.85] text-[#42526E]">
						<li><strong class="text-[#071933]">تحلیل و ساختار:</strong> مشخص می‌کنیم سایت چه صفحه‌هایی می‌خواهد و مشتری از کجا به کجا باید برود.</li>
						<li><strong class="text-[#071933]">طراحی رابط و تجربه کاربری:</strong> چیدمان، رنگ، فونت و مسیر کاربر برای رسیدن به خرید یا تماس.</li>
						<li><strong class="text-[#071933]">برنامه‌نویسی:</strong> پیاده‌سازی با وردپرس و PHP یا کدنویسی اختصاصی، بسته به نیاز.</li>
						<li><strong class="text-[#071933]">اتصال سرویس‌ها:</strong> درگاه پرداخت (زرین‌پال و زیبال)، پنل پیامک (ملی‌پیامک و sms.ir) و APIهای نرخ لحظه‌ای.</li>
						<li><strong class="text-[#071933]">سئوی فنی و سرعت:</strong> ساختار تیترها، آدرس‌ها، بهینه‌سازی تصاویر و کش.</li>
						<li><strong class="text-[#071933]">تست و آموزش:</strong> بررسی موبایل، فرم‌ها و پرداخت، بعد هم آموزش کار با پنل.</li>
					</ul>
				</article>

				<article id="guide-pro" class="rounded-[22px] border border-[#071933]/10 bg-white/95 p-6 sm:p-8">
					<h2 class="text-[19px] font-bold text-[#071933] sm:text-[23px]">طراحی سایت حرفه‌ای یعنی چه؟</h2>
					<p class="mt-3 text-[14px] leading-[1.9] text-[#42526E]">
						این عبارت آن‌قدر تکرار شده که معنایش فرسوده شده. برای ما طراحی سایت حرفه‌ای یعنی سایتی که این پنج شرط را با هم داشته باشد:
					</p>
					<div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
						<div class="rounded-xl bg-[#F7FAFF] p-4 text-[13px] leading-[1.8] text-[#42526E]"><strong class="block text-[#071933]">۱. سریع باشد</strong>سایتی که دیر باز شود، مشتری را از دست می‌دهد؛ سرعت را از اول در معماری لحاظ می‌کنیم.</div>
						<div class="rounded-xl bg-[#F7FAFF] p-4 text-[13px] leading-[1.8] text-[#42526E]"><strong class="block text-[#071933]">۲. روی موبایل درست کار کند</strong>بخش بزرگی از بازدیدها از گوشی است و تجربه موبایل اولویت اول است.</div>
						<div class="rounded-xl bg-[#F7FAFF] p-4 text-[13px] leading-[1.8] text-[#42526E]"><strong class="block text-[#071933]">۳. ساختار سئو داشته باشد</strong>ساختار فنی درست از روز اول؛ نه صرفاً یک افزونه‌ی سئو که آخر کار نصب شود.</div>
						<div class="rounded-xl bg-[#F7FAFF] p-4 text-[13px] leading-[1.8] text-[#42526E]"><strong class="block text-[#071933]">۴. امن و قابل مدیریت باشد</strong>SSL، بکاپ منظم و پنلی که خودتان بتوانید قیمت یا متن را بدون طراح تغییر دهید.</div>
					</div>
				</article>

				<article id="guide-uiux" class="rounded-[22px] border border-[#071933]/10 bg-white/95 p-6 sm:p-8">
					<h2 class="text-[19px] font-bold text-[#071933] sm:text-[23px]">رابط کاربری و تجربه کاربری؛ فرق در یک جمله</h2>
					<p class="mt-3 text-[14px] leading-[1.9] text-[#42526E]">
						رابط کاربری (UI) یعنی سایت چه شکلی است؛ تجربه کاربری (UX) یعنی کار کردن با آن چه حسی دارد. یک سایت می‌تواند خیلی زیبا باشد و مشتری را گیج کند؛ مثلاً دکمه‌ی خرید قشنگ ولی پنهان. برای همین در هر پروژه اول مسیر کاربر را می‌کشیم و بعد سراغ رنگ و فونت می‌رویم.
					</p>
				</article>

				<article id="guide-insta" class="rounded-[22px] border border-[#071933]/10 bg-white/95 p-6 sm:p-8">
					<h2 class="text-[19px] font-bold text-[#071933] sm:text-[23px]">سایت یا فقط صفحه‌ی اینستاگرام؟</h2>
					<p class="mt-3 text-[14px] leading-[1.9] text-[#42526E]">
						این دو رقیب هم نیستند. اینستاگرام برای دیده‌شدن و ارتباط روزمره عالی است؛ اما سایت مالکیت دائمی محتوا، جستجوی دقیق در گوگل، درگاه پرداخت و نماد اعتماد و مقایسه راحت محصولات را در اختیار شما می‌گذارد بدون آنکه درگیر تغییر الگوریتم‌ها شوید.
					</p>
				</article>

				<article id="guide-contract" class="rounded-[22px] border border-[#071933]/10 bg-white/95 p-6 sm:p-8">
					<h2 class="text-[19px] font-bold text-[#071933] sm:text-[23px]">قرارداد و تحویل؛ چه چیزهایی را مکتوب بگیرید؟</h2>
					<p class="mt-3 text-[14px] leading-[1.9] text-[#42526E]">
						بسیاری از اختلاف‌های بعد از پروژه از مواردی می‌آید که ابتدا روی کاغذ نیامده است. پیش از شروع هر پروژه‌ای (از جمله با ما) این موارد را مکتوب بخواهید:
					</p>
					<ul class="mt-4 space-y-2 text-[13.5px] leading-[1.85] text-[#42526E]">
						<li>✓ دقیقاً کدام صفحه‌ها و امکانات در قیمت هست و چه چیزی خارج از آن است.</li>
						<li>✓ زمان‌بندی تحویل و شرط تأخیر (مثلاً در صورت دیر رسیدن متن و عکس).</li>
						<li>✓ مالکیت کامل دامنه، هاست و پنل مدیریت به نام خود شما.</li>
						<li>✓ شرایط تحویل سورس‌کد در صورت کدنویسی اختصاصی.</li>
						<li>✓ شرایط پشتیبانی بعد از تحویل، مدت زمان و هزینه‌ی تمدید آن.</li>
						<li>✓ روش پرداخت و مراحل تایید کارفرما در هر فاز.</li>
					</ul>
				</article>

				<article id="guide-local" class="rounded-[22px] border border-[#071933]/10 bg-white/95 p-6 sm:p-8">
					<h2 class="text-[19px] font-bold text-[#071933] sm:text-[23px]">چرا با یک تیم محلی کار کنیم؟</h2>
					<p class="mt-3 text-[14px] leading-[1.9] text-[#42526E]">
						تیم محلی بازار و رفتار مشتری اهوازی و خوزستانی را می‌شناسد، دفترش در دسترس است (دفتر ما در کیانپارس است) و زبان کسب‌وکار منطقه را می‌داند—از شرکت‌های صنعتی و پیمانکاری گرفته تا مطب‌ها و فروشگاه‌ها. امکان جلسه حضوری یا تلفنی سریع باعث می‌شود پروژه در رفت‌وبرگشت ایمیل گیر نکند.
					</p>
				</article>
			</div>
		</div>
	</div>
</section>

<section id="lp-faq" class="border-t border-[#071933]/[0.08] bg-transparent py-12 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="ahv-lp-faq-grid">
			<div data-reveal class="ahv-reveal ahv-lp-faq-sticky">
				<p class="text-[12px] font-bold text-[#0071E3]">پاسخ شفاف به سوالات رایج</p>
				<h2 class="mt-1.5 text-[22px] font-bold leading-snug text-[#071933] sm:text-[28px]">
					سوالات متداول طراحی سایت
				</h2>
				<p class="mt-3 text-[13.5px] leading-[1.85] text-[#42526E]">
					سوال دیگری دارید یا می‌خواهید برآورد دقیق پروژه خودتان را بشنوید؟ مستقیم تماس بگیرید.
				</p>

				<div class="mt-6 border-t border-[#071933]/10 pt-5">
					<div class="text-[12px] font-semibold text-[#6E6E73]">مشاوره مستقیم با کارشناس</div>
					<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" dir="ltr" class="mt-1.5 block text-right text-[22px] font-bold text-[#071933] hover:text-[#0071E3]">
						<?php echo esc_html( $contact['phoneDisplay'] ); ?>
					</a>
					<p class="mt-1 text-[12px] text-[#6E6E73]"><?php echo esc_html( $contact['workingHours'] ); ?></p>
				</div>
			</div>

			<div data-lp-faq-wrap>
				<div class="mb-5 flex flex-wrap items-center gap-2" role="group" aria-label="فیلتر سوالات متداول">
					<button type="button" data-faq-cat="all" class="ahv-lp-matcher-pill is-active">همه سوالات (۷)</button>
					<button type="button" data-faq-cat="time-cost" class="ahv-lp-matcher-pill">زمان و توسعه</button>
					<button type="button" data-faq-cat="shop" class="ahv-lp-matcher-pill">فروشگاه و اینماد</button>
					<button type="button" data-faq-cat="tech" class="ahv-lp-matcher-pill">فنی، سئو و هاست</button>
				</div>

				<div class="space-y-3">
					<?php foreach ( $lp_faqs as $f_idx => $faq ) : ?>
						<div data-faq-item data-faq-item-cat="<?php echo esc_attr( $faq['cat'] ); ?>" class="rounded-2xl border border-[#071933]/[0.08] bg-white/95 shadow-xs transition-colors hover:border-[#0071E3]/25">
							<button
								type="button"
								data-faq-toggle
								aria-expanded="<?php echo 0 === $f_idx ? 'true' : 'false'; ?>"
								class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-right text-[14.5px] font-bold text-[#071933] transition-colors hover:text-[#0071E3] sm:px-6 sm:text-[15px]"
							>
								<span><?php echo esc_html( $faq['q'] ); ?></span>
								<span data-faq-icon class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F4F8FF] text-[16px] font-bold text-[#0071E3]"><?php echo 0 === $f_idx ? '−' : '+'; ?></span>
							</button>
							<div data-faq-body class="ahv-faq-panel <?php echo 0 === $f_idx ? 'is-open' : ''; ?>">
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
		</div>
	</div>
</section>

<section id="lp-contact-form" class="bg-transparent pb-14 pt-4 md:pb-20">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="rounded-[28px] bg-[#071933] px-6 py-9 text-white sm:px-11 sm:py-12">
			<div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
				<div class="max-w-2xl">
					<span class="text-[12px] font-bold text-[#60A5FA]">قدم اول چیست؟</span>
					<h2 class="mt-2 text-[20px] font-bold leading-[1.4] text-white sm:text-[28px] lg:text-[32px]">
						بگویید چه کسب‌وکاری دارید تا برآورد شفاف بدهیم
					</h2>
					<p class="mt-2.5 text-[14px] leading-[1.85] text-white/75">
						نمی‌دانید از کجا شروع کنید؟ بگویید چه بودجه‌ای در نظر گرفته‌اید و چه مشکلی را می‌خواهید با سایت حل کنید؛ ما چیز اضافه نمی‌فروشیم.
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

		<?php get_template_part( 'template-parts/inquiry-wizard' ); ?>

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
