<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ahvazsite_get_options() {
	$defaults = array(
		'brandFa'          => 'اهواز سایت',
		'phoneDisplay'     => '061-91012391',
		'email'            => 'info@ahvazsite.ir',
		'address'          => 'اهواز، کیانپارس، نبش خیابان ۱ شرقی',
		'workingHours'     => 'شنبه تا چهارشنبه، ۹ تا ۱۷',
		'heroBadge'        => 'استودیوی طراحی وب، اپلیکیشن و سئو در اهواز',
		'heroTitle'        => 'طراحی سایت در اهواز؛ وب‌سایتی که از نگاه اول اعتماد بسازد و بفروشد.',
		'heroSubtitle'     => 'برند اهواز سایت بیش از ۱۰ سال است که کنار کسب‌وکارهای پیشرو در اهواز و سراسر ایران فعالیت می‌کند؛ با طراحی اختصاصی، سرعت زیر یک ثانیه و سئوی اصولی، حضور دیجیتال برند شما را به یک مزیت رقابتی واقعی تبدیل می‌کنیم.',
		'ctaBannerTitle'   => 'وقت آن است برندتان آنلاین هم بدرخشد!',
		'ctaBannerDesc'    => 'برای دریافت مشاوره فنی رایگان، آنالیز سایت فعلی یا استعلام دقیق هزینه و زمان‌بندی پروژه، همین حالا تماس بگیرید یا فرم زیر را ارسال کنید.',
		'aboutImageMain'   => '',
		'aboutImageDetail' => '',
		'calcWebBase'      => 18,
		'calcSeoBase'      => 12,
		'calcMobileBase'   => 38,
		'calcSupportBase'  => 7,
		'seoBoxEnabled'    => '1',
		'seoBoxHeadingTag' => 'h2',
		'seoBoxTitle'          => 'طراحی سایت اهواز به‌صورت اختصاصی و استاندارد',
		'seoBoxContent'        => '<p>اگر به دنبال <strong>طراحی سایت اهواز</strong> هستید که علاوه بر ظاهر مدرن، سرعت بارگذاری بالا و ساختار استاندارد برای موتورهای جستجو داشته باشد، تیم <strong>اهواز سایت</strong> بیش از ۱۰ سال است که همراه مطمئن کسب‌وکارهای پیشرو بوده است.</p><h3>چرا طراحی سایت اختصاصی برای رشد کسب‌وکار ضروری است؟</h3><p>برخلاف قالب‌های آماده و سنگین، کدنویسی اختصاصی با تایپوگرافی استاندارد فارسی، سئو تکنیکال و طراحی واکنش‌گرا باعث می‌شود مشتریان در چند ثانیه اول به برند شما اعتماد کنند و نرخ تبدیل بازدیدکننده به خریدار افزایش یابد.</p><h3>خدمات جامع طراحی وب، فروشگاه اینترنتی و سئو</h3><p>از طراحی سایت شرکتی و کلینیک‌های تخصصی تا پیاده‌سازی فروشگاه‌های آنلاین متصل به درگاه بانکی و اپلیکیشن‌های موبایل iOS و اندروید، تمامی مراحل به‌صورت یکپارچه و با پشتیبانی مستمر انجام می‌شود.</p>',
		'recaptchaEnabled'     => '0',
		'recaptchaVersion'     => 'v3',
		'recaptchaSiteKey'     => '',
		'recaptchaSecretKey'   => '',
		'recaptchaEnableForms' => '1',
		'recaptchaEnableLogin' => '1',
		'recaptchaMinScore'    => '0.5',
		'recaptchaFailOpen'    => '1',
	);
	$saved = get_option( 'ahvazsite_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( $defaults, $saved );
}

function ahvazsite_get_contact_info() {
	$opts  = ahvazsite_get_options();
	$phone = $opts['phoneDisplay'];
	$tel   = preg_replace( '/[^0-9+]/', '', $phone );
	return array(
		'brandFa'      => $opts['brandFa'],
		'brandEn'      => 'AHVAZSITE',
		'phoneDisplay' => $phone,
		'phoneHref'    => 'tel:' . ( $tel ?: '06191012391' ),
		'email'        => $opts['email'],
		'website'      => 'https://siteahvaz.ir',
		'websiteLabel' => 'siteahvaz.ir',
		'address'      => $opts['address'],
		'workingHours' => $opts['workingHours'],
		'foundedYear'  => 'بیش از ۱۰ سال',
	);
}

function ahvazsite_get_about_images() {
	$opts = ahvazsite_get_options();
	return array(
		'main'   => ! empty( $opts['aboutImageMain'] ) ? $opts['aboutImageMain'] : ahvazsite_img( 'studio_main.jpg' ),
		'detail' => ! empty( $opts['aboutImageDetail'] ) ? $opts['aboutImageDetail'] : ahvazsite_img( 'studio_detail.jpg' ),
	);
}

function ahvazsite_get_calculator_config() {
	$opts = ahvazsite_get_options();
	return array(
		'web'     => array(
			'label'    => 'طراحی سایت',
			'base'     => floatval( $opts['calcWebBase'] ),
			'duration' => array( 'basic' => '۲ تا ۳ هفته کاری', 'pro' => '۳ تا ۵ هفته کاری', 'enterprise' => '۶ تا ۸ هفته کاری' ),
		),
		'seo'     => array(
			'label'    => 'سئو و بهینه‌سازی',
			'base'     => floatval( $opts['calcSeoBase'] ),
			'duration' => array( 'basic' => 'ماهانه (شروع از ماه اول)', 'pro' => 'پکیج ۳ ماهه رشد سریع', 'enterprise' => 'پکیج ۶ ماهه تسلط بازار' ),
		),
		'mobile'  => array(
			'label'    => 'اپلیکیشن موبایل',
			'base'     => floatval( $opts['calcMobileBase'] ),
			'duration' => array( 'basic' => '۴ تا ۶ هفته کاری', 'pro' => '۶ تا ۹ هفته کاری', 'enterprise' => '۸ تا ۱۲ هفته کاری' ),
		),
		'support' => array(
			'label'    => 'پشتیبانی و نگهداری',
			'base'     => floatval( $opts['calcSupportBase'] ),
			'duration' => array( 'basic' => 'پایش ماهانه', 'pro' => 'پایش و ارتقای فصلی', 'enterprise' => 'پشتیبانی اختصاصی ۲۴/۷' ),
		),
	);
}

function ahvazsite_get_hero_modes() {
	return array(
		array(
			'id'            => 'web',
			'label'         => 'طراحی وب',
			'domain'        => 'siteahvaz.ir/studio',
			'title'         => 'طراحی اختصاصی با سرعت و ظرافت کم‌نظیر',
			'subtitle'      => 'چیدمان دقیق با تایپوگرافی ایران‌سنس، ریسپانسیو کامل و بارگذاری زیر یک ثانیه',
			'metricLabel'   => 'امتیاز سرعت گوگل',
			'metricValue'   => '۹۸/۱۰۰',
			'floatingTitle' => 'سیستم طراحی',
			'floatingValue' => 'UI / UX اختصاصی',
		),
		array(
			'id'            => 'shop',
			'label'         => 'فروشگاه آنلاین',
			'domain'        => 'khalilavigold.com',
			'title'         => 'فروشگاهی که بازدیدکننده را به خریدار تبدیل می‌کند',
			'subtitle'      => 'سبد خرید هوشمند، اتصال مستقیم به شاپرک و تسویه آنی بدون معطلی کاربر',
			'metricLabel'   => 'رشد نرخ تبدیل',
			'metricValue'   => '+۶۴٪',
			'floatingTitle' => 'وضعیت سفارش',
			'floatingValue' => 'پرداخت آنی موفق',
		),
		array(
			'id'            => 'mobile',
			'label'         => 'اپلیکیشن موبایل',
			'domain'        => 'app.siteahvaz.ir',
			'title'         => 'اپلیکیشن روان و بومی برای iOS و اندروید',
			'subtitle'      => 'تجربه ۶۰ فریم، اتصال لحظه‌ای به سایت و ارسال اعلان‌های هوشمند برای مشتریان',
			'metricLabel'   => 'پایداری سرویس',
			'metricValue'   => '۹۹.۹٪',
			'floatingTitle' => 'پلتفرم هدف',
			'floatingValue' => 'iOS و Android',
		),
		array(
			'id'            => 'seo',
			'label'         => 'سئو و رشد',
			'domain'        => 'google.com/search',
			'title'         => 'رتبه اول گوگل؛ جایی که مشتریان واقعی می‌گردند',
			'subtitle'      => 'سئو تکنیکال، اسکیما استاندارد و استراتژی محتوا برای جذب ترافیک هدفمند',
			'metricLabel'   => 'رشد ورودی ارگانیک',
			'metricValue'   => '+۱۸۴٪',
			'floatingTitle' => 'رتبه کلیدی',
			'floatingValue' => 'لینک ۱ گوگل',
		),
	);
}

function ahvazsite_get_hero_pillars() {
	return array(
		array(
			'id'          => 'experience',
			'title'       => 'بیش از ۱۰ سال تجربه واقعی کنار برندها',
			'description' => 'در بیش از ۱۰ سال فعالیت تخصصی، صدها چالش فنی و تجاری را در پروژه‌های واقعی حل کرده‌ایم تا امروز بهترین مسیر را به شما پیشنهاد دهیم.',
		),
		array(
			'id'          => 'custom',
			'title'       => 'صفر تا صد اختصاصی، بدون قالب تکراری',
			'description' => 'سایت شما دقیقاً بر اساس هویت بصری برند، نیاز مخاطب و استانداردهای روز طراحی و کدنویسی می‌شود.',
		),
		array(
			'id'          => 'reach',
			'title'       => 'مستقر در اهواز، همگام با کل ایران',
			'description' => 'دفتر مرکزی ما در کیانپارس اهواز است و به کسب‌وکارهای سراسر کشور خدمات حضوری و آنلاین ارائه می‌دهیم.',
		),
	);
}

function ahvazsite_get_services() {
	$opts = ahvazsite_get_options();
	$base = array(
		array(
			'id'           => 'web',
			'index'        => '۰۱',
			'shortTitle'   => 'طراحی سایت',
			'englishLabel' => 'Web Design',
			'description'  => 'وب‌سایت‌های شرکتی، فروشگاهی و پلتفرم‌های اختصاصی با ظاهر چشم‌نواز و سرعت برق‌آسا.',
		),
		array(
			'id'           => 'seo',
			'index'        => '۰۲',
			'shortTitle'   => 'سئو و بهینه‌سازی',
			'englishLabel' => 'Search & SEO',
			'description'  => 'رسیدن به صفحه اول گوگل با سئو تکنیکال، ساختار اصولی و جذب مشتریان آماده خرید.',
		),
		array(
			'id'           => 'mobile',
			'index'        => '۰۳',
			'shortTitle'   => 'اپلیکیشن موبایل',
			'englishLabel' => 'Mobile Apps',
			'description'  => 'ساخت اپلیکیشن‌های خوش‌دست iOS و اندروید متصل به انبار، پنل کاربری و درگاه پرداخت.',
		),
		array(
			'id'           => 'support',
			'index'        => '۰۴',
			'shortTitle'   => 'پشتیبانی و نگهداری',
			'englishLabel' => 'Care & Speed',
			'description'  => 'پایش امنیتی، بکاپ منظم، افزایش سرعت لود و همراهی همیشگی برای رشد بی‌دردسر سایت.',
		),
	);

	if ( ! empty( $opts['services'] ) && is_array( $opts['services'] ) ) {
		foreach ( $base as &$item ) {
			$sid = $item['id'];
			if ( ! empty( $opts['services'][ $sid ]['shortTitle'] ) ) {
				$item['shortTitle'] = $opts['services'][ $sid ]['shortTitle'];
			}
			if ( ! empty( $opts['services'][ $sid ]['description'] ) ) {
				$item['description'] = $opts['services'][ $sid ]['description'];
			}
		}
	}
	return $base;
}

function ahvazsite_get_why_us() {
	return array(
		array(
			'number'      => '۰۱',
			'title'       => 'طراحی اختصاصی متمایز از رقبا',
			'description' => 'هیچ قالب آماده و سنگینی تحویل نمی‌گیرید؛ هر صفحه دقیقاً برای برند شما و با تمرکز بر تجربه کاربر ساخته می‌شود.',
		),
		array(
			'number'      => '۰۲',
			'title'       => 'سرعت بالا و سئو از زیربنای کد',
			'description' => 'کدنویسی سبک، بهینه‌سازی Core Web Vitals و پیاده‌سازی اسکیما کمک می‌کند گوگل سایت شما را زودتر بالا بیاورد.',
		),
		array(
			'number'      => '۰۳',
			'title'       => 'همه تخصص‌ها زیر یک سقف',
			'description' => 'از وایرفریم و UI/UX تا کدنویسی، اتصال درگاه، سئو و سرور توسط یک تیم هماهنگ انجام می‌شود.',
		),
		array(
			'number'      => '۰۴',
			'title'       => 'شفافیت کامل در قیمت و پشتیبانی',
			'description' => 'پیش از شروع هزینه و زمان تحویل را شفاف می‌دانید و پس از راه‌اندازی هم کنار شما می‌مانیم.',
		),
	);
}

function ahvazsite_get_faqs() {
	$opts = ahvazsite_get_options();
	if ( ! empty( $opts['faqs'] ) && is_array( $opts['faqs'] ) ) {
		return $opts['faqs'];
	}
	return array(
		array(
			'q' => 'طراحی و تحویل یک وب‌سایت اختصاصی چقدر زمان می‌برد؟',
			'a' => 'وب‌سایت‌های شرکتی و معرفی برند معمولاً بین ۲ تا ۳ هفته کاری و فروشگاه‌های اینترنتی یا سامانه‌های اختصاصی بین ۴ تا ۶ هفته کاری طراحی، تست و تحویل داده می‌شوند.',
		),
		array(
			'q' => 'آیا سایت از نظر سرعت و نمایش در موبایل کاملاً بهینه است؟',
			'a' => 'بله، تمام پروژه‌ها با اولویت موبایل (Mobile-First) و فونت فارسی استاندارد طراحی می‌شوند و از نظر سرعت بارگذاری و شاخص‌های Core Web Vitals در بالاترین سطح تحویل داده می‌شوند.',
		),
		array(
			'q' => 'امکان طراحی قالب اختصاصی وردپرس هم وجود دارد؟',
			'a' => 'بله؛ اگر بخواهید مدیریت محتوای سایت ساده و در دسترس باشد، قالب اختصاصی وردپرس را دقیقاً با همین ظاهر مدرن و سرعت بالا بدون افزونه‌های اضافی برایتان کدنویسی می‌کنیم.',
		),
		array(
			'q' => 'پشتیبانی بعد از تحویل پروژه به چه صورت انجام می‌شود؟',
			'a' => 'پس از آموزش کامل کار با پنل مدیریت، تیم اهواز سایت برای بکاپ‌گیری منظم، تامین امنیت، رفع خطاهای احتمالی و توسعه امکانات جدید همواره در کنار شماست.',
		),
		array(
			'q' => 'چطور می‌توانم هزینه دقیق پروژه خودم را بدانم و شروع کنم؟',
			'a' => 'از محاسبه‌گر همین صفحه یک برآورد فوری بگیرید یا با شماره ۰۶۱-۹۱۰۱۲۳۹۱ تماس بگیرید تا پس از شنیدن نیازهای شما، پیش‌فاکتور دقیق و برنامه زمان‌بندی ارسال شود.',
		),
	);
}

function ahvazsite_get_process_steps() {
	return array(
		array(
			'number'      => '۰۱',
			'title'       => 'کشف نیاز و هدف‌گذاری',
			'description' => 'با مدل کسب‌وکار، مشتریان هدف و مزیت‌های رقابتی شما آشنا می‌شویم تا نقشه راه دقیق و واقعی ترسیم کنیم.',
		),
		array(
			'number'      => '۰۲',
			'title'       => 'طراحی رابط و تجربه کاربری',
			'description' => 'ساختار صفحات، مسیر کاربر و هویت بصری اختصاصی برند را با استانداردهای روز طراحی می‌کنیم.',
		),
		array(
			'number'      => '۰۳',
			'title'       => 'توسعه تمیز و تست دقیق',
			'description' => 'طرح تاییدشده را با کدنویسی سریع و امن پیاده‌سازی کرده و در تمام نمایشگرها و مرورگرها آزمون می‌کنیم.',
		),
		array(
			'number'      => '۰۴',
			'title'       => 'انتشار، آموزش و رشد',
			'description' => 'سایت را روی سرور نهایی مستقر می‌کنیم، آموزش کامل می‌دهیم و برای سئو و توسعه آینده همراهتان می‌مانیم.',
		),
	);
}
