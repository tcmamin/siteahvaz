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
$saved_lp = get_post_meta( get_the_ID(), '_ahv_landing_data', true );
$saved_lp = is_array( $saved_lp ) ? $saved_lp : array();
$lp_val   = static function ( $key, $fallback ) use ( $saved_lp ) {
	return isset( $saved_lp[ $key ] ) && '' !== trim( (string) $saved_lp[ $key ] )
		? $saved_lp[ $key ]
		: $fallback;
};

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

<section id="lp-hero" class="ahv-hero-pattern relative bg-transparent pb-10 pt-28 text-[#071933] sm:pb-14 sm:pt-32 lg:pt-36">
	<div class="relative z-10 mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
			<div class="lg:col-span-6">
				<nav aria-label="مسیر صفحه" class="inline-flex items-center gap-2 rounded-full border border-[#071933]/10 bg-white/90 px-4 py-1.5 text-[12px] text-[#42526E]">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0071E3]">صفحه اصلی</a>
					<span aria-hidden="true">/</span>
					<span class="font-bold text-[#0071E3]" aria-current="page"><?php echo esc_html( $lp_val( 'hero_breadcrumb', 'خدمات طراحی سایت حرفه‌ای' ) ); ?></span>
				</nav>

				<h1 class="mt-5 text-[25px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[32px]">
					<?php echo esc_html( $lp_val( 'hero_h1', 'طراحی سایت حرفه‌ای برای شرکت‌ها، فروشگاه‌ها و کسب‌وکارهای خدماتی' ) ); ?>
				</h1>

				<p class="mt-4 text-justify text-[16px] leading-[1.9] text-[#42526E] sm:text-[17px]">
					<?php echo esc_html( $lp_val( 'hero_lead', 'ما فقط یک قالب ساده نصب نمی‌کنیم. تیم اهواز سایت، یک پلتفرم پرسرعت، امن و کاملاً سئو شده را دقیقاً بر اساس نیاز صنف شما طراحی می‌کند تا کسب‌وکارتان به یک ماشین فروش ۲۴ ساعته تبدیل شود که هیچ‌وقت تعطیل نمی‌شود.' ) ); ?>
				</p>

				<?php
				$catalog_url  = trim( (string) $lp_val( 'catalog_url', '' ) );
				$catalog_text = $lp_val( 'catalog_text', 'دانلود کاتالوگ' );
				?>
				<div class="mt-7 flex flex-wrap items-center gap-3">
					<a
						href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
						aria-label="تماس مستقیم با اهواز سایت"
						class="ahv-magnetic inline-flex min-h-[48px] items-center gap-2.5 rounded-full bg-[#0071E3] px-6 text-[16px] font-bold tracking-wide text-white shadow-[0_12px_28px_rgba(0,113,227,0.25)] transition-colors hover:bg-[#071933]"
					>
						<svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
						</svg>
						<span dir="ltr"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
					</a>
					<button
						type="button"
						data-open-consult
						class="inline-flex min-h-[48px] cursor-pointer items-center justify-center rounded-full border border-[#071933]/15 bg-white px-5 text-[13.5px] font-semibold text-[#071933] transition-colors hover:border-[#071933]/40"
					>
						درخواست مشاوره
					</button>
				</div>
			</div>

			<div class="lg:col-span-6 lg:flex lg:justify-end">
				<img
					src="<?php echo esc_url( $lp_val( 'hero_image', ahvazsite_img( 'lp_web_showcase.jpg' ) ) ); ?>"
					alt="<?php echo esc_attr( $lp_val( 'hero_image_alt', 'طراحی سایت حرفه‌ای شرکتی و فروشگاهی در اهواز سایت' ) ); ?>"
					width="960"
					height="720"
					fetchpriority="high"
					decoding="async"
					class="h-auto w-full rounded-2xl object-cover lg:w-[80%]"
				/>
			</div>
		</div>

		<div class="mt-10 border-t border-[#071933]/10 pt-6">
			<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
				<span class="shrink-0 text-[12px] font-semibold text-[#6E6E73]"><?php echo esc_html( $lp_val( 'trust_title', '۱۰ سال تجربه در اهواز · بیش از ۲۵۰ پروژه تحویل‌داده‌شده' ) ); ?></span>
				<div class="ahv-logo-marquee min-w-0 flex-1" aria-label="برندها و مشتریان">
					<div class="ahv-logo-track">
						<div class="ahv-logo-group">
							<?php foreach ( $client_logos as $logo ) : ?>
								<img
									src="<?php echo ahvazsite_img( 'clients/' . $logo['file'] ) . '?v=2'; ?>"
									alt="<?php echo esc_attr( $logo['name'] ); ?>"
									title="<?php echo esc_attr( $logo['name'] ); ?>"
									width="100"
									height="32"
									loading="lazy"
									decoding="async"
									class="h-6 w-auto max-w-[92px] shrink-0 object-contain opacity-65 grayscale transition-all duration-200 hover:opacity-100 hover:grayscale-0"
								/>
							<?php endforeach; ?>
						</div>
						<div class="ahv-logo-group" aria-hidden="true">
							<?php foreach ( $client_logos as $logo ) : ?>
								<img
									src="<?php echo ahvazsite_img( 'clients/' . $logo['file'] ) . '?v=2'; ?>"
									alt=""
									width="100"
									height="32"
									loading="lazy"
									decoding="async"
									class="h-6 w-auto max-w-[92px] shrink-0 object-contain opacity-65 grayscale transition-all duration-200 hover:opacity-100 hover:grayscale-0"
								/>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="lp-packages" class="bg-transparent py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold uppercase tracking-wider text-[#0071E3]"><?php echo esc_html( $lp_val( 'pkg_eyebrow', 'Ahvaz Site Package' ) ); ?></p>
			<h2 class="mt-1.5 text-[22px] font-bold leading-snug text-[#071933] sm:text-[32px]">
				<?php echo esc_html( $lp_val( 'pkg_title', 'پکیج های اهواز سایت' ) ); ?>
			</h2>
			<p class="mx-auto mt-2 max-w-2xl text-[13.5px] text-[#42526E]">
				<?php echo esc_html( $lp_val( 'pkg_desc', 'تعرفه‌های شفاف متناسب با نیاز واقعی کسب‌وکار شما؛ بدون هزینه پنهان و همراه با آموزش کامل پنل مدیریت.' ) ); ?>
			</p>
		</div>

		<?php
		$default_packages = array(
			array(
				'badge'        => 'استاندارد',
				'duration'     => '',
				'title'        => 'پلن تجاری (استاندارد)',
				'subtitle'     => 'مناسب شروع کسب‌وکارهای نوپا',
				'price_prefix' => 'تعرفه',
				'price_val'    => '۲۵ میلیون تومان',
				'features'     => "طراحی با قالب استاندارد و مدرن\nثبت دامنه .ir یک‌ساله رایگان\n۱۰۰٪ ریسپانسیو در تمام موبایل‌ها\nزیرساخت استاندارد و سئو پایه\nفرم تماس و دریافت سفارش آنلاین\nگواهینامه امنیتی SSL رایگان\nاتصال به شبکه‌های اجتماعی و تماس\nآموزش کامل مدیریت وب‌سایت\n۱ ماه پشتیبانی فنی و رفع باگ",
				'btn_text'     => 'انتخاب پلن تجاری',
				'featured'     => '0',
			),
			array(
				'badge'        => 'پیشنهاد اهواز سایت',
				'duration'     => '',
				'title'        => 'پلن پریمیوم (حرفه‌ای)',
				'subtitle'     => 'طراحی متمایز برای برندهای در حال رشد',
				'price_prefix' => 'تعرفه',
				'price_val'    => '۴۵ میلیون تومان',
				'features'     => "طراحی رابط کاربری (UI) اختصاصی\nهاست پرسرعت NVMe\nثبت دامنه .ir یک‌ساله\nتنظیمات پیشرفته سئو و سرعت لود\nاتصال مستقیم به درگاه پرداخت بانکی\nورود پیامکی OTP و اتصال به SMS\nآماده‌سازی فنی برای اخذ اینماد\nیکپارچه‌سازی با ترب و ایمالز\nنصب ابزارهای تخصصی سرچ کنسول\n۲ ماه پشتیبانی فنی و مانیتورینگ",
				'btn_text'     => 'شروع با پلن پریمیوم ←',
				'featured'     => '1',
			),
			array(
				'badge'        => 'سازمانی',
				'duration'     => '',
				'title'        => 'پلن اینترپرایز (سازمانی)',
				'subtitle'     => 'توسعه اختصاصی برای پروژه‌های بزرگ',
				'price_prefix' => 'تعرفه',
				'price_val'    => '۹۹ میلیون تومان',
				'features'     => "برنامه‌نویسی و معماری کاملاً اختصاصی\nطراحی UI/UX خلاقانه و هویت لوکس\nسرور ابری اختصاصی\nثبت دامنه .com و .ir\nدیتابیس بهینه برای ترافیک سنگین\nاتصال به وب‌سرویس‌ها و APIهای سازمانی\nزیرساخت چندزبانه و سئوی بین‌المللی\nفایروال WAF و امنیت چندلایه ضد نفوذ\nتحویل سورس‌کد کامل و قرارداد SLA\n۶ ماه پشتیبانی فنی و نظارت VIP",
				'btn_text'     => 'درخواست جلسه فنی',
				'featured'     => '0',
			),
		);
		$saved_pkgs = isset( $saved_lp['packages'] ) && is_array( $saved_lp['packages'] ) ? $saved_lp['packages'] : array();
		$legacy_subtitles = array(
			'مناسب شروع کسب‌وکارهای نوپا و سایت‌های شرکتی',
			'مناسب شرکت‌ها و شروع کسب‌وکارهای خدماتی و نوپا.',
			'طراحی متمایز برای فروشگاه‌ها و برندهای در حال رشد',
			'طراحی متمایز برای فروشگاه‌ها و برندهای در حال رشد.',
			'توسعه اختصاصی برای پروژه‌های بزرگ و سامانه‌ها',
			'توسعه اختصاصی برای سامانه‌ها، API و پروژه‌های بزرگ.',
		);
		$render_pkgs = array();
		foreach ( $default_packages as $p_idx => $p_def ) {
			$row = $p_def;
			if ( isset( $saved_pkgs[ $p_idx ] ) && is_array( $saved_pkgs[ $p_idx ] ) ) {
				foreach ( $p_def as $pk => $pv ) {
					if ( isset( $saved_pkgs[ $p_idx ][ $pk ] ) && '' !== trim( (string) $saved_pkgs[ $p_idx ][ $pk ] ) ) {
						$val = $saved_pkgs[ $p_idx ][ $pk ];
						if ( 'subtitle' === $pk && in_array( trim( (string) $val ), $legacy_subtitles, true ) ) {
							continue;
						}
						$row[ $pk ] = $val;
					}
				}
			}
			$render_pkgs[] = $row;
		}
		?>

		<div class="ahv-lp-grid-3 mt-9">
			<?php foreach ( $render_pkgs as $p_idx => $pkg ) : ?>
				<?php
				$is_feat = ( '1' === (string) ( $pkg['featured'] ?? '0' ) );
				$feats   = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n|\s+\+\s+/', (string) ( $pkg['features'] ?? '' ) ) ) );
				?>
				<div data-reveal <?php echo $p_idx > 0 ? 'data-reveal-delay="' . ( $p_idx * 80 ) . '"' : ''; ?> class="ahv-reveal ahv-lp-pkg <?php echo $is_feat ? 'ahv-lp-pkg-featured' : ''; ?>">
					<div>
						<div class="flex items-center justify-between gap-2">
							<h3 class="text-[20px] font-bold <?php echo $is_feat ? 'text-white' : 'text-[#071933]'; ?>"><?php echo esc_html( $pkg['title'] ); ?></h3>
							<?php if ( $is_feat ) : ?>
								<span class="shrink-0 rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#0071E3]">پیشنهاد اهواز سایت</span>
							<?php endif; ?>
						</div>
						<p class="mt-1 text-[13px] <?php echo $is_feat ? 'text-white/80' : 'text-[#42526E]'; ?>"><?php echo esc_html( $pkg['subtitle'] ); ?></p>

						<div class="ahv-lp-pkg-price <?php echo $is_feat ? 'ahv-lp-pkg-price-dark' : ''; ?>">
							<span class="ahv-lp-pkg-from"><?php echo esc_html( $pkg['price_prefix'] ); ?></span>
							<strong class="tabular-persian"><?php echo esc_html( $pkg['price_val'] ); ?></strong>
						</div>

						<ul class="ahv-lp-pkg-list <?php echo $is_feat ? 'ahv-lp-pkg-list-dark' : ''; ?>">
							<?php foreach ( $feats as $feat_line ) : ?>
								<li><?php echo esc_html( $feat_line ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>

					<a
						href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
						class="<?php echo $is_feat ? 'ahv-lp-pkg-btn-featured' : 'ahv-lp-pkg-btn'; ?>"
					>
						<span>درخواست مشاوره</span>
						<span dir="ltr" class="mr-1">061-91012391</span>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="lp-testimonials" class="bg-transparent py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="ahv-cta-pattern rounded-[28px] bg-[#071933] p-6 text-white sm:p-10 lg:p-12">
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

<section id="lp-faq" class="border-t border-[#071933]/[0.08] bg-transparent py-12 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="ahv-lp-faq-grid">
			<div data-reveal class="ahv-reveal ahv-lp-faq-sticky">
				<p class="text-[12px] font-bold text-[#0071E3]"><?php echo esc_html( $lp_val( 'faq_eyebrow', 'پاسخ شفاف به سوالات رایج' ) ); ?></p>
				<h2 class="mt-1.5 text-[22px] font-bold leading-snug text-[#071933] sm:text-[28px]">
					<?php echo esc_html( $lp_val( 'faq_title', 'سوالات متداول طراحی سایت' ) ); ?>
				</h2>
				<p class="mt-3 text-[13.5px] leading-[1.85] text-[#42526E]">
					<?php echo esc_html( $lp_val( 'faq_desc', 'سوال دیگری دارید یا می‌خواهید برآورد دقیق پروژه خودتان را بشنوید؟ مستقیم تماس بگیرید.' ) ); ?>
				</p>

				<div class="mt-6 border-t border-[#071933]/10 pt-5">
					<div class="text-[12px] font-semibold text-[#6E6E73]">مشاوره مستقیم با کارشناس</div>
					<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" dir="ltr" class="mt-1.5 block text-right text-[22px] font-bold text-[#071933] hover:text-[#0071E3]">
						<?php echo esc_html( $contact['phoneDisplay'] ); ?>
					</a>
					<p class="mt-1 text-[12px] text-[#6E6E73]"><?php echo esc_html( $contact['workingHours'] ); ?></p>
				</div>
			</div>

			<?php
			$custom_faqs = array();
			if ( isset( $saved_lp['faqs'] ) && is_array( $saved_lp['faqs'] ) ) {
				foreach ( $saved_lp['faqs'] as $fq ) {
					$qq = trim( (string) ( $fq['q'] ?? '' ) );
					$aa = trim( (string) ( $fq['a'] ?? '' ) );
					if ( '' !== $qq && '' !== $aa ) {
						$custom_faqs[] = array( 'cat' => 'all', 'q' => $qq, 'a' => $aa );
					}
				}
			}
			$has_custom_faqs = ! empty( $custom_faqs );
			$render_faqs     = $has_custom_faqs ? $custom_faqs : $lp_faqs;
			?>

			<div data-lp-faq-wrap>
				<?php if ( ! $has_custom_faqs ) : ?>
					<div class="mb-5 flex flex-wrap items-center gap-2" role="group" aria-label="فیلتر سوالات متداول">
						<button type="button" data-faq-cat="all" class="ahv-lp-matcher-pill is-active">همه سوالات (۷)</button>
						<button type="button" data-faq-cat="time-cost" class="ahv-lp-matcher-pill">زمان و توسعه</button>
						<button type="button" data-faq-cat="shop" class="ahv-lp-matcher-pill">فروشگاه و اینماد</button>
						<button type="button" data-faq-cat="tech" class="ahv-lp-matcher-pill">فنی، سئو و هاست</button>
					</div>
				<?php endif; ?>

				<div class="space-y-3">
					<?php foreach ( $render_faqs as $f_idx => $faq ) : ?>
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
		<div class="ahv-cta-pattern relative overflow-hidden rounded-[28px] bg-[#071933] px-6 py-9 text-white sm:px-11 sm:py-12">
			<div class="relative z-10 flex flex-col items-center gap-6 text-center">
				<div class="mx-auto max-w-4xl">
					<?php
					$cta_title = $lp_val( 'cta_title', 'آماده راه‌اندازی سایت حرفه‌ای هستید؟' );
					if ( 'آماده‌اید سایت حرفه‌ای کسب‌وکار خود را اصولی راه‌اندازی کنید؟' === trim( (string) $cta_title ) ) {
						$cta_title = 'آماده راه‌اندازی سایت حرفه‌ای هستید؟';
					}
					?>
					<span class="text-[12px] font-bold text-[#60A5FA]"><?php echo esc_html( $lp_val( 'cta_badge', 'قدم اول چیست؟' ) ); ?></span>
					<h2 class="mt-2 text-[20px] font-bold leading-[1.4] text-white sm:text-[26px] lg:text-[30px]">
						<?php echo esc_html( $cta_title ); ?>
					</h2>
					<p class="mt-2.5 text-[14px] leading-[1.85] text-white/75">
						<?php echo esc_html( $lp_val( 'cta_desc', 'نمی‌دانید از کجا شروع کنید؟ بگویید چه بودجه‌ای در نظر گرفته‌اید و چه مشکلی را می‌خواهید با سایت حل کنید؛ ما چیز اضافه نمی‌فروشیم.' ) ); ?>
					</p>
				</div>

				<div class="flex flex-wrap items-center justify-center gap-3">
					<button
						type="button"
						data-open-consult
						class="inline-flex min-h-[48px] cursor-pointer items-center justify-center rounded-full bg-white px-6 text-[13px] font-bold text-[#071933] transition-colors hover:bg-[#EBF3FE]"
					>
						درخواست مشاوره رایگان
					</button>
					<a
						href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
						class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#0071E3] px-5 text-[13px] font-bold text-white shadow-[0_10px_24px_rgba(0,113,227,0.35)] transition-colors hover:bg-[#005BB5]"
					>
						تماس مستقیم: <span dir="ltr" class="mr-1"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
					</a>
					<?php if ( '' !== $catalog_url ) : ?>
						<a
							href="<?php echo esc_url( $catalog_url ); ?>"
							target="_blank"
							rel="noopener"
							download
							class="inline-flex min-h-[48px] items-center justify-center gap-1.5 rounded-full border border-[#60A5FA]/40 bg-white/10 px-5 text-[13px] font-bold text-white transition-colors hover:bg-white/20"
						>
							<span><?php echo esc_html( $catalog_text ); ?></span>
							<span aria-hidden="true">↓</span>
						</a>
					<?php else : ?>
						<button
							type="button"
							aria-disabled="true"
							title="فایل کاتالوگ به‌زودی قرار می‌گیرد"
							class="inline-flex min-h-[48px] cursor-default items-center justify-center gap-1.5 rounded-full border border-white/20 bg-white/5 px-5 text-[13px] font-bold text-white/85"
						>
							<span><?php echo esc_html( $catalog_text ); ?></span>
							<span aria-hidden="true">↓</span>
						</button>
					<?php endif; ?>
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
