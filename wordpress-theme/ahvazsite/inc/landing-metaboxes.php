<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ahvazsite_get_landing_defaults() {
	return array(
		'hero_breadcrumb'      => 'خدمات طراحی سایت حرفه‌ای',
		'hero_h1'              => 'طراحی سایت حرفه‌ای برای شرکت‌ها، فروشگاه‌ها و کسب‌وکارهای خدماتی',
		'hero_lead'            => 'ما فقط یک قالب ساده نصب نمی‌کنیم؛ پلتفرمی پرسرعت، امن و کاملاً آماده سئو را دقیقاً بر اساس نیاز واقعی کسب‌وکار شما طراحی می‌کنیم تا وب‌سایت‌تان به یک شعبه آنلاین فعال و قابل اعتماد تبدیل شود.',
		'hero_cta_text'        => 'درخواست مشاوره رایگان',
		'hero_cta_url'         => '#lp-contact-form',
		'hero_sec_text'        => 'مشاهده پکیج‌ها و تعرفه',
		'hero_sec_url'         => '#lp-packages',
		'hero_image'           => ahvazsite_img( 'lp_web_showcase.jpg' ),
		'hero_image_alt'       => 'طراحی سایت حرفه‌ای شرکتی، فروشگاهی و خدماتی در دسکتاپ و موبایل',
		'hero_bar_1'           => 'سرعت، سئو فنی و تجربه موبایل',
		'hero_bar_2'           => 'مالکیت کامل دامنه و پنل',
		'hero_metrics'         => array(
			array( 'val' => '۲۵۰+', 'label' => 'پروژه تحویلی' ),
			array( 'val' => '۹۸٪', 'label' => 'امتیاز سرعت' ),
			array( 'val' => '۱۰+', 'label' => 'سال تجربه تخصصی' ),
		),
		'trust_title'          => 'مورد اعتماد بیش از ۲۵۰ شرکت، کلینیک، فروشگاه و کسب‌وکار در اهواز و سراسر ایران',
		'outcomes_eyebrow'     => 'طراحی سایت حرفه‌ای یعنی چه؟',
		'outcomes_title'       => 'استانداردهایی که سایت شما را به ابزار واقعی فروش تبدیل می‌کند',
		'outcomes_desc'        => 'ظاهر زیبا تنها یک بخش از پروژه است؛ سرعت، ساختار سئو، موبایل‌پسندی، امنیت و مدیریت آسان باید هم‌زمان در هسته سایت باشند.',
		'outcomes'             => array(
			array(
				'tag'       => 'UI/UX هدفمند',
				'kpi'       => '۹۸٪',
				'kpi_label' => 'رضایت از تجربه کاربری',
				'title'     => 'طراحی مسیر کاربر پیش از انتخاب رنگ و گرافیک',
				'desc'      => 'از لحظه ورود بازدیدکننده، مسیر رسیدن به تماس، استعلام یا خرید آنلاین بدون سردرگمی و پیچیدگی طراحی می‌شود.',
				'image'     => ahvazsite_img( 'lp_web_showcase.jpg' ),
			),
			array(
				'tag'       => 'سئوی فنی و سرعت',
				'kpi'       => '< ۰.۸s',
				'kpi_label' => 'سرعت بارگذاری اولیه',
				'title'     => 'معماری بهینه برای موبایل و رتبه‌گیری گوگل',
				'desc'      => 'ساختار تیتربندی استاندارد، اسکیما، تصاویر بهینه و کش مهندسی‌شده؛ سئو از روز اول در کد سایت لحاظ می‌شود.',
				'image'     => ahvazsite_img( 'lp_web_engineering.jpg' ),
			),
			array(
				'tag'       => 'امنیت و مالکیت کامل',
				'kpi'       => '۱۰۰٪',
				'kpi_label' => 'کنترل دامنه و هاست',
				'title'     => 'مدیریت آسان محتوا بدون وابستگی به طراح',
				'desc'      => 'گواهی امنیتی SSL، بکاپ منظم، آموزش کامل پنل مدیریت و ثبت کامل دامنه و هاست به نام خود کارفرما.',
				'image'     => ahvazsite_img( 'contact_studio.jpg' ),
			),
		),
		'types_eyebrow'        => 'انتخاب دقیق متناسب با مدل کسب‌وکار شما',
		'types_title'          => 'کدام نوع سایت برای شما مناسب‌تر است؟',
		'types_subtitle'       => 'مدل مورد نظر را انتخاب کنید تا امکانات و زمان اجرا را ببینید',
		'types'                => array(
			array(
				'id'       => 'corporate',
				'tab'      => 'سایت شرکتی و معرفی',
				'badge'    => 'مناسب شرکت‌ها، کلینیک‌ها و برندهای خدماتی',
				'title'    => 'ویترین رسمی و آبرومند برای معرفی برند و جذب مشتری',
				'desc'     => 'اگر هدف شما معرفی حرفه‌ای خدمات، نمایش نمونه‌کارها، اعتمادسازی در برابر مشتریان سازمانی و دریافت تماس یا استعلام است، این ساختار بهترین بازدهی را دارد.',
				'duration' => '۷ تا ۱۰ روز کاری',
				'metric'   => 'طراحی متناسب با هویت برند + فرم استعلام و سئو محلی',
				'image'    => ahvazsite_img( 'lp_web_showcase.jpg' ),
				'features' => "طراحی استاندارد و مدرن متناسب با هویت بصری برند شما\nصفحات معرفی خدمات، نمونه‌کارها، درباره ما و تماس با ما\nاتصال به فرم دریافت سفارش، واتساپ و موقعیت نقشه\nپنل مدیریت ساده برای ویرایش متن، عکس و مقالات توسط خودتان",
			),
			array(
				'id'       => 'ecommerce',
				'tab'      => 'فروشگاه اینترنتی',
				'badge'    => 'پرفروش‌ترین مدل برای کسب‌وکارهای فروش کالا',
				'title'    => 'فروش ۲۴ ساعته در سراسر ایران با درگاه بانکی و پیامک',
				'desc'     => 'ایده‌آل برای فروشگاه‌هایی که می‌خواهند فراتر از محدودیت اینستاگرام و فروش حضوری بروند و با سبد خرید سریع، درگاه پرداخت و پیامک خودکار فروش منظم داشته باشند.',
				'duration' => '۱۰ تا ۳۰ روز کاری',
				'metric'   => 'درگاه بانکی، پیامک OTP، اینماد و اتصال ترب/ایمالز',
				'image'    => ahvazsite_img( 'lp_web_engineering.jpg' ),
				'features' => "طراحی صفحه محصول و فرآیند تسویه سریع در موبایل\nاتصال مستقیم به درگاه پرداخت بانکی (زرین‌پال، زیبال و...)\nورود پیامکی OTP، اطلاع‌رسانی وضعیت سفارش و روش‌های ارسال\nآماده‌سازی فنی برای دریافت اینماد و یکپارچه‌سازی با ترب و ایمالز",
			),
			array(
				'id'       => 'service-landing',
				'tab'      => 'خدماتی و نوبت‌دهی',
				'badge'    => 'ویژه کلینیک‌ها، آموزشگاه‌ها و کمپین‌های فروش',
				'title'    => 'جذب لید هدفمند، نوبت‌دهی آنلاین و لندینگ کمپین',
				'desc'     => 'مناسب پزشکان، کلینیک‌ها، آموزشگاه‌ها، وکلا و کسب‌وکارهایی که یک خدمت مشخص یا کمپین تبلیغاتی دارند و می‌خواهند بیشترین نرخ تبدیل را از ترافیک تبلیغات بگیرند.',
				'duration' => '۱۰ تا ۱۴ روز کاری',
				'metric'   => 'سیستم نوبت‌دهی/رزرو آنلاین + نرخ تبدیل بالا (CRO)',
				'image'    => ahvazsite_img( 'contact_studio.jpg' ),
				'features' => "طراحی متمرکز بر اعتمادسازی، نمایش نتایج و دعوت به اقدام شفاف\nامکان پیاده‌سازی نوبت‌دهی آنلاین، ثبت دوره یا محاسبه هزینه\nفرم‌های کوتاه و سریع برای ثبت درخواست مشاوره در موبایل\nاتصال به آنالیتیکس و سرچ کنسول برای سنجش دقیق بازده تبلیغات",
			),
			array(
				'id'       => 'custom',
				'tab'      => 'سامانه و توسعه اختصاصی',
				'badge'    => 'معماری اختصاصی برای نیازهای فنی پیشرفته',
				'title'    => 'اتصال به حسابداری، APIهای لحظه‌ای و پلتفرم‌های سفارشی',
				'desc'     => 'وقتی قالب و افزونه‌های آماده پاسخ‌گوی فرآیند خاص کسب‌وکار شما نیستند—مانند اتصال به نرم‌افزار حسابداری، قیمت‌گذاری لحظه‌ای (طلا، ارز و...) یا پنل کاربری پیشرفته.',
				'duration' => '۳ تا ۸ هفته کاری',
				'metric'   => 'کدنویسی اختصاصی + اتصال API، حسابداری و امنیت WAF',
				'image'    => ahvazsite_img( 'hero_showcase.jpg' ),
				'features' => "برنامه‌نویسی اختصاصی با PHP/WordPress مهندسی یا فریم‌ورک‌های مدرن\nاتصال به وب‌سرویس‌های حسابداری، CRM و APIهای نرخ لحظه‌ای\nدیتابیس بهینه برای ترافیک سنگین و زیرساخت چندزبانه\nفایروال WAF، قرارداد SLA سازمانی و تحویل سورس‌کد در پروژه‌های اختصاصی",
			),
		),
		'eng_pill'             => 'UI/UX · Technical SEO · Security',
		'eng_title'            => 'طراحی سایت دقیقاً شامل چه کارهایی است؟ از معماری تا تحویل',
		'eng_desc'             => 'بسیاری طراحی سایت را فقط «ظاهر گرافیکی» می‌دانند؛ اما یک پروژه موفق حاصل شش لایه مهندسی از تحلیل مسیر کاربر تا تست امنیت و آموزش پنل است.',
		'eng_pillars'          => array(
			array(
				'title' => 'تحلیل مسیر کاربر پیش از طراحی گرافیکی',
				'desc'  => 'ابتدا مشخص می‌کنیم مشتری از کجا وارد می‌شود، دنبال چیست و چطور به خرید یا تماس برسد؛ سپس سراغ رنگ و چیدمان می‌رویم.',
			),
			array(
				'title' => 'پیاده‌سازی منعطف و اتصال سرویس‌های کاربردی',
				'desc'  => 'اجرا با وردپرس مهندسی یا کدنویسی اختصاصی به همراه اتصال درگاه بانکی، پنل پیامک و در صورت نیاز APIهای خارجی.',
			),
			array(
				'title' => 'سئوی فنی از پایه، امنیت و آموزش کارفرما',
				'desc'  => 'تنظیم ساختار تیترها، آدرس‌ها، سرچ کنسول، بهینه‌سازی سرعت، SSL و آموزش کامل مدیریت سایت پیش از تحویل.',
			),
		),
		'eng_foot'             => array(
			array( 'val' => '۲۵۰+', 'label' => 'پروژه تحویلی' ),
			array( 'val' => '< ۰.۸s', 'label' => 'زمان لود اولیه' ),
			array( 'val' => '۱۰۰٪', 'label' => 'مالکیت کارفرما' ),
		),
		'process_eyebrow'      => 'فرآیند شفاف و قابل پیش‌بینی',
		'process_title'        => 'مراحل کار از روز اول تا تحویل سایت در ۴ گام',
		'process_badge'        => 'تحویل مرحله‌ای با تایید شما',
		'process_steps'        => array(
			array(
				'num'         => '۰۱',
				'phase'       => 'روز ۱ تا ۲',
				'title'       => 'تحلیل نیاز، هدف و نقشه سایت',
				'desc'        => 'بررسی دقیق مدل کسب‌وکار، تعیین صفحه‌ها و امکانات واقعی مورد نیاز و تدوین قرارداد شفاف بدون هزینه‌های مبهم.',
				'deliverable' => 'خروجی: نقشه سایت و زمان‌بندی مکتوب',
			),
			array(
				'num'         => '۰۲',
				'phase'       => 'هفته ۱',
				'title'       => 'طراحی UI/UX و مسیر کاربر',
				'desc'        => 'چیدمان صفحات، سلسله‌مراتب اطلاعات و طراحی رابط کاربری با تمرکز بر خوانایی و راحتی استفاده در گوشی موبایل.',
				'deliverable' => 'خروجی: پیش‌نمایش تاییدشده طراحی',
			),
			array(
				'num'         => '۰۳',
				'phase'       => 'هفته ۱ تا ۳',
				'title'       => 'توسعه، اتصال سرویس‌ها و سئو',
				'desc'        => 'پیاده‌سازی فنی، اتصال درگاه پرداخت، پنل پیامک یا API، بهینه‌سازی سرعت بارگذاری و تنظیم ساختار سئوی تکنیکال.',
				'deliverable' => 'خروجی: سایت متصل روی دمو و تست‌شده',
			),
			array(
				'num'         => '۰۴',
				'phase'       => 'تحویل و همراهی',
				'title'       => 'تست نهایی، آموزش و پشتیبانی',
				'desc'        => 'آزمایش کامل فرم‌ها، پرداخت و نمایش موبایل، تحویل مالکیت دامنه و هاست، آموزش پنل و شروع دوره پشتیبانی فنی.',
				'deliverable' => 'خروجی: آموزش پنل + پشتیبانی فنی',
			),
		),
		'pkg_eyebrow'          => 'تعرفه شفاف و پرداخت مرحله‌ای',
		'pkg_title'            => 'پکیج‌های طراحی سایت اهواز سایت',
		'pkg_desc'             => 'بدون هزینه پنهان؛ همه پلن‌ها شامل طراحی ریسپانسیو، گواهی امنیتی SSL، آموزش مدیریت وب‌سایت و پشتیبانی فنی پس از تحویل هستند.',
		'packages'             => array(
			array(
				'badge'        => 'شرکتی و معرفی',
				'duration'     => '۷ تا ۱۰ روز کاری',
				'title'        => 'پلن تجاری (استاندارد)',
				'subtitle'     => 'مناسب شرکت‌ها و شروع کسب‌وکارهای خدماتی و نوپا.',
				'price_prefix' => 'تعرفه',
				'price_val'    => '۲۵ میلیون تومان',
				'features'     => "طراحی استاندارد، مدرن و ۱۰۰٪ ریسپانسیو در موبایل\nثبت دامنه .ir یک‌ساله و گواهی امنیتی SSL رایگان\nزیرساخت استاندارد، سئو پایه و سرعت بارگذاری بالا\nفرم تماس، دریافت سفارش و اتصال به شبکه‌های اجتماعی\nآموزش کامل مدیریت سایت + پشتیبانی فنی و رفع باگ",
				'btn_text'     => 'انتخاب و دریافت پیش‌فاکتور',
				'featured'     => '0',
			),
			array(
				'badge'        => 'پیشنهاد استودیو',
				'duration'     => '۱۰ تا ۳۰ روز کاری',
				'title'        => 'پلن پریمیوم (حرفه‌ای)',
				'subtitle'     => 'طراحی متمایز برای فروشگاه‌ها و برندهای در حال رشد.',
				'price_prefix' => 'تعرفه',
				'price_val'    => '۴۵ میلیون تومان',
				'features'     => "طراحی رابط کاربری (UI) اختصاصی و متمایز\nهاست پرسرعت NVMe + تنظیمات پیشرفته سئو و سرچ کنسول\nاتصال مستقیم به درگاه پرداخت بانکی و ورود پیامکی OTP\nآماده‌سازی کامل برای اینماد + یکپارچه‌سازی با ترب و ایمالز\nپشتیبانی فنی و مانیتورینگ مستمر پس از تحویل",
				'btn_text'     => 'شروع پروژه با پلن پریمیوم ←',
				'featured'     => '1',
			),
			array(
				'badge'        => 'سازمانی و اختصاصی',
				'duration'     => '۴ تا ۸ هفته کاری',
				'title'        => 'پلن اینترپرایز (سازمانی)',
				'subtitle'     => 'توسعه اختصاصی برای سامانه‌ها، API و پروژه‌های بزرگ.',
				'price_prefix' => 'تعرفه',
				'price_val'    => '۹۹ میلیون تومان',
				'features'     => "برنامه‌نویسی و معماری کاملاً اختصاصی + UI/UX سفارشی\nسرور ابری، دیتابیس بهینه و زیرساخت چندزبانه\nاتصال به وب‌سرویس‌ها، حسابداری و APIهای نرخ لحظه‌ای\nفایروال WAF، امنیت چندلایه و قرارداد SLA\nتحویل سورس‌کد در پروژه‌های اختصاصی و پشتیبانی VIP",
				'btn_text'     => 'درخواست جلسه فنی و پروپوزال',
				'featured'     => '0',
			),
		),
		'cmp_eyebrow'          => 'چرا انتخاب تیم فنی اهمیت دارد؟',
		'cmp_title'            => 'تفاوت طراحی سایت مهندسی اهواز سایت با سفارش‌های پرریسک بازار',
		'cmp_good_title'       => 'طراحی حرفه‌ای در اهواز سایت',
		'cmp_bad_title'        => 'قالب‌های آماده و سفارش‌های غیرتخصصی',
		'compare_rows'         => array(
			array(
				'good' => 'قرارداد شفاف با فهرست دقیق صفحات، زمان‌بندی و مالکیت کامل دامنه و هاست به نام کارفرما',
				'bad'  => 'ابهام در تعهدات، مالکیت نامشخص دامنه و هزینه‌های اضافی وسط پروژه',
			),
			array(
				'good' => 'طراحی مسیر کاربر (UX) و سرعت لود زیر ۱ ثانیه در موبایل همراه با سئوی فنی از پایه',
				'bad'  => 'سایت‌های کند با قالب آماده و افزونه‌های ناسازگار که مشتری را فراری می‌دهند',
			),
			array(
				'good' => 'امکان شروع منطقی از هسته ضروری و توسعه مرحله‌ای به فروشگاه، نوبت‌دهی یا API',
				'bad'  => 'ساختار بسته و شکننده که با کوچک‌ترین تغییر یا رشد کسب‌وکار دچار مشکل می‌شود',
			),
			array(
				'good' => 'تست کامل موبایل، فرم‌ها و درگاه پرداخت + آموزش کامل مدیریت سایت پیش از تحویل',
				'bad'  => 'تحویل بدون تست و رها کردن کارفرما برای ساده‌ترین ویرایش‌های متن و محصول',
			),
			array(
				'good' => 'تیم مستقر در اهواز (کیانپارس) با بیش از ۱۰ سال سابقه و پشتیبانی واقعی و قابل پیگیری',
				'bad'  => 'پیمانکاران غیرمتعهد و تأخیرهای طولانی‌مدت بدون پاسخگویی مشخص',
			),
		),
		'faq_eyebrow'          => 'پاسخ شفاف به سوالات رایج',
		'faq_title'            => 'سوالات متداول طراحی سایت',
		'faq_desc'             => 'درباره زمان تحویل، هزینه واقعی، اینماد، هاست یا قابلیت توسعه سایت در آینده سوالی دارید؟ مستقیم با کارشناس فنی صحبت کنید.',
		'faqs'                 => array(
			array(
				'q' => 'طراحی سایت چقدر زمان می‌برد؟',
				'a' => 'بسته به نوع و پیچیدگی پروژه متفاوت است؛ معمولاً سایت‌های شرکتی و معرفی بین ۷ تا ۱۰ روز کاری و فروشگاه‌های اینترنتی بین ۱۰ تا ۳۰ روز کاری زمان می‌برند. در پروژه‌های اختصاصی و متصل به API نیز زمان‌بندی دقیق پیش از شروع در قرارداد مکتوب می‌شود.',
			),
			array(
				'q' => 'برای راه‌اندازی فروشگاه اینترنتی چه چیزهایی لازم است؟',
				'a' => 'درگاه پرداخت بانکی، پنل پیامک، تعریف محصولات و روش‌های ارسال و اخذ نماد اعتماد الکترونیک (اینماد). از آنجا که مراحل اداری اینماد و درگاه زمان‌بر است، در ابتدای پروژه راهنمایی و همگام‌سازی لازم را انجام می‌دهیم تا هم‌زمان با ساخت سایت آماده شوند.',
			),
			array(
				'q' => 'آیا سایت روی موبایل خوب نمایش داده می‌شود؟',
				'a' => 'بله؛ بیش از ۷۰ درصد کاربران با گوشی وارد سایت می‌شوند. تمامی صفحات با رویکرد Mobile-First طراحی می‌شوند و پیش از تحویل نهایی روی اندازه‌های مختلف موبایل و دسکتاپ تست می‌گردند.',
			),
			array(
				'q' => 'آیا بعد از تحویل می‌توانم خودم محتوا و محصولات را تغییر دهم؟',
				'a' => 'بله؛ پنل مدیریت سایت به‌گونه‌ای چیده می‌شود که برای تغییر متن، عکس، قیمت یا افزودن محصول و مقاله نیاز به دانش برنامه‌نویسی یا تماس با طراح نداشته باشید و در زمان تحویل آموزش کامل پنل ارائه می‌شود.',
			),
			array(
				'q' => 'درباره ترافیک گوگل و سئو چه انتظاری داشته باشم؟',
				'a' => 'ساختار فنی سئو (سرعت، هدینگ‌ها، URL استاندارد، اسکیما و اتصال سرچ کنسول) از ابتدا در سایت پیاده می‌شود؛ اما سایت جدید فوراً ترافیک نمی‌گیرد. سئو و تولید محتوای مستمر برنامه‌ای جداگانه و زمان‌بر است که بر بستر فنی درست، نتیجه بسیار سریعتری می‌دهد.',
			),
			array(
				'q' => 'سایت را روی هاست ایرانی بگذاریم یا خارجی؟',
				'a' => 'بسته به مخاطب و نوع پروژه انتخاب می‌شود. اگر بیشتر بازدیدکنندگان داخل ایران هستند، هاست پرسرعت ایرانی (NVMe) سرعت باز شدن بهتر و پایداری بالاتری می‌دهد؛ در جلسه مشاوره بهترین گزینه را متناسب با بودجه و نیاز شما پیشنهاد می‌دهیم.',
			),
			array(
				'q' => 'آیا می‌شود بعداً امکانات جدید به سایت اضافه کرد؟',
				'a' => 'بله؛ معماری سایت را طوری می‌چینیم که قابل توسعه باشد. برای بسیاری از کسب‌وکارها پیشنهاد می‌کنیم با هسته ضروری و استاندارد شروع کنند و به مرور امکانات پیشرفته‌تر را اضافه نمایند.',
			),
		),
		'cta_badge'            => 'مشاوره رایگان طراحی سایت',
		'cta_title'            => 'آماده راه‌اندازی سایت حرفه‌ای هستید؟',
		'cta_desc'             => 'بگویید چه کسب‌وکاری دارید و چه هدفی دنبال می‌کنید؛ برآورد شفاف هزینه و زمان را بدون فروش امکانات اضافه دریافت کنید.',
		'form_brief_label'     => 'نوع سایت مورد نیاز *',
		'form_brief_ph'        => 'شرکتی، فروشگاهی، خدماتی...',
		'form_success_msg'     => 'درخواست مشاوره طراحی سایت شما ثبت شد؛ کارشناسان ما به‌زودی تماس می‌گیرند.',
		'catalog_url'          => '',
		'catalog_text'         => 'دانلود کاتالوگ',
	);
}

function ahvazsite_get_landing_data( $post_id = 0 ) {
	$post_id  = $post_id ?: get_the_ID();
	$defaults = ahvazsite_get_landing_defaults();
	if ( ! $post_id ) {
		return $defaults;
	}
	$saved = get_post_meta( $post_id, '_ahv_landing_data', true );
	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	foreach ( $defaults as $key => $default_val ) {
		if ( ! isset( $saved[ $key ] ) || '' === $saved[ $key ] ) {
			continue;
		}
		if ( is_array( $default_val ) ) {
			if ( is_array( $saved[ $key ] ) && ! empty( $saved[ $key ] ) ) {
				if ( 'faqs' === $key ) {
					$clean_faqs = array();
					foreach ( $saved[ $key ] as $row ) {
						$q = trim( (string) ( $row['q'] ?? '' ) );
						$a = trim( (string) ( $row['a'] ?? '' ) );
						if ( '' !== $q && '' !== $a ) {
							$clean_faqs[] = array( 'q' => $q, 'a' => $a );
						}
					}
					if ( ! empty( $clean_faqs ) ) {
						$defaults['faqs'] = $clean_faqs;
					}
				} else {
					foreach ( $default_val as $idx => $item_def ) {
						if ( isset( $saved[ $key ][ $idx ] ) && is_array( $saved[ $key ][ $idx ] ) ) {
							foreach ( $item_def as $sub_k => $sub_def ) {
								if ( isset( $saved[ $key ][ $idx ][ $sub_k ] ) && '' !== trim( (string) $saved[ $key ][ $idx ][ $sub_k ] ) ) {
									$defaults[ $key ][ $idx ][ $sub_k ] = $saved[ $key ][ $idx ][ $sub_k ];
								}
							}
						}
					}
				}
			}
		} else {
			$defaults[ $key ] = $saved[ $key ];
		}
	}

	return $defaults;
}

function ahvazsite_landing_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'page' === $screen->post_type ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'ahvazsite_landing_admin_assets' );

function ahvazsite_add_landing_metabox() {
	add_meta_box(
		'ahv_landing_metabox',
		'مدیریت محتوای لندینگ پیج (مخصوص قالب‌های لندینگ)',
		'ahvazsite_render_landing_metabox',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'ahvazsite_add_landing_metabox' );

function ahvazsite_render_landing_metabox( $post ) {
	wp_nonce_field( 'ahv_landing_save', 'ahv_landing_nonce' );
	$data    = ahvazsite_get_landing_data( $post->ID );
	$noindex = get_post_meta( $post->ID, '_ahv_landing_noindex', true );
	$tpl     = get_page_template_slug( $post->ID );
	$is_mod  = in_array( $tpl, array( 'template-landing-modular.php', 'template-landing-web-design.php' ), true );
	?>
	<style>
		.ahv-mb{direction:rtl;font-family:inherit;color:#1d2327}
		.ahv-mb-notice{background:#f0f6fc;border:1px solid #c5d9ed;border-radius:8px;padding:10px 14px;margin-bottom:14px;font-size:12.5px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
		.ahv-mb-tabs{display:flex;flex-wrap:wrap;gap:6px;border-bottom:1px solid #dcdcde;padding-bottom:10px;margin-bottom:16px}
		.ahv-mb-tab{border:1px solid #dcdcde;background:#f6f7f7;color:#2c3338;border-radius:6px;padding:7px 12px;font-size:12px;font-weight:600;cursor:pointer}
		.ahv-mb-tab.is-active{background:#0071e3;color:#fff;border-color:#0071e3}
		.ahv-mb-pane{display:none}
		.ahv-mb-pane.is-active{display:block}
		.ahv-mb-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
		.ahv-mb-full{grid-column:1 / -1}
		.ahv-mb-field label{display:block;font-size:12px;font-weight:600;margin-bottom:4px;color:#1d2327}
		.ahv-mb-field input[type="text"],.ahv-mb-field input[type="url"],.ahv-mb-field textarea,.ahv-mb-field select{width:100%;box-sizing:border-box}
		.ahv-mb-card{border:1px solid #dcdcde;border-radius:8px;padding:12px;margin-bottom:12px;background:#fafafa}
		.ahv-mb-card-title{font-weight:700;font-size:13px;margin:0 0 10px;color:#071933}
		.ahv-mb-media-row{display:flex;gap:6px;align-items:center}
		.ahv-mb-media-row input{flex:1}
		.ahv-mb-faq-row{position:relative}
		.ahv-mb-remove-faq{background:#fff;border:1px solid #d63638;color:#d63638;border-radius:5px;padding:3px 9px;cursor:pointer;font-size:11px}
		@media(max-width:782px){.ahv-mb-grid{grid-template-columns:1fr}}
	</style>
	<div class="ahv-mb" data-ahv-mb>
		<div class="ahv-mb-notice">
			<span>
				<?php if ( $is_mod ) : ?>
					<strong>فعال:</strong> این برگه از قالب لندینگ متصل به متاباکس استفاده می‌کند و مقادیر ذخیره‌شده در بخش‌های زیر مستقیماً روی صفحه اعمال می‌شوند (فیلدهای خالی از متن پیش‌فرض قالب استفاده می‌کنند).
				<?php else : ?>
					برای استفاده از این متاباکس‌ها، در ستون سمت چپ (تنظیمات برگه) <strong>قالب (Template)</strong> را روی <code>لندینگ طراحی سایت حرفه‌ای</code> یا <code>لندینگ اختصاصی (قابل ویرایش با متاباکس)</code> قرار دهید. فیلدهای خالی از متن پیش‌فرض استفاده می‌کنند.
				<?php endif; ?>
			</span>
			<label style="display:inline-flex;align-items:center;gap:6px;font-weight:600;cursor:pointer;">
				<input type="checkbox" name="ahv_landing_noindex" value="1" <?php checked( '1', $noindex ); ?> />
				<span>عدم ایندکس در گوگل (noindex)</span>
			</label>
		</div>

		<div class="ahv-mb-tabs" role="tablist">
			<button type="button" class="ahv-mb-tab is-active" data-ahv-tab="hero">۱. هیرو و آمار</button>
			<button type="button" class="ahv-mb-tab" data-ahv-tab="outcomes">۲. کارت‌های استاندارد</button>
			<button type="button" class="ahv-mb-tab" data-ahv-tab="types">۳. تب‌های مدل سایت</button>
			<button type="button" class="ahv-mb-tab" data-ahv-tab="eng">۴. بخش مهندسی</button>
			<button type="button" class="ahv-mb-tab" data-ahv-tab="process">۵. مراحل اجرا</button>
			<button type="button" class="ahv-mb-tab" data-ahv-tab="packages">۶. پکیج‌ها و تعرفه</button>
			<button type="button" class="ahv-mb-tab" data-ahv-tab="compare">۷. جدول مقایسه</button>
			<button type="button" class="ahv-mb-tab" data-ahv-tab="faq">۸. سوالات متداول</button>
			<button type="button" class="ahv-mb-tab" data-ahv-tab="cta">۹. فرم و CTA پایانی</button>
		</div>

		<div class="ahv-mb-pane is-active" data-ahv-pane="hero">
			<div class="ahv-mb-grid">
				<div class="ahv-mb-field">
					<label>عنوان در مسیر صفحه (Breadcrumb)</label>
					<input type="text" name="ahv_lp[hero_breadcrumb]" value="<?php echo esc_attr( $data['hero_breadcrumb'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>تیتر نوار لوگوها (Trust Strip)</label>
					<input type="text" name="ahv_lp[trust_title]" value="<?php echo esc_attr( $data['trust_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>تیتر اصلی (H1)</label>
					<input type="text" name="ahv_lp[hero_h1]" value="<?php echo esc_attr( $data['hero_h1'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>متن توضیح زیر تیتر</label>
					<textarea rows="3" name="ahv_lp[hero_lead]"><?php echo esc_textarea( $data['hero_lead'] ); ?></textarea>
				</div>
				<div class="ahv-mb-field">
					<label>متن دکمه اصلی</label>
					<input type="text" name="ahv_lp[hero_cta_text]" value="<?php echo esc_attr( $data['hero_cta_text'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>لینک دکمه اصلی</label>
					<input type="text" dir="ltr" name="ahv_lp[hero_cta_url]" value="<?php echo esc_attr( $data['hero_cta_url'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>متن دکمه دوم</label>
					<input type="text" name="ahv_lp[hero_sec_text]" value="<?php echo esc_attr( $data['hero_sec_text'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>لینک دکمه دوم</label>
					<input type="text" dir="ltr" name="ahv_lp[hero_sec_url]" value="<?php echo esc_attr( $data['hero_sec_url'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>تصویر هیرو</label>
					<div class="ahv-mb-media-row">
						<input type="text" dir="ltr" name="ahv_lp[hero_image]" value="<?php echo esc_attr( $data['hero_image'] ); ?>" />
						<button type="button" class="button ahv-mb-pick-img">انتخاب تصویر</button>
					</div>
				</div>
				<div class="ahv-mb-field">
					<label>متن جایگزین تصویر (Alt)</label>
					<input type="text" name="ahv_lp[hero_image_alt]" value="<?php echo esc_attr( $data['hero_image_alt'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>برچسب سبز پایین تصویر</label>
					<input type="text" name="ahv_lp[hero_bar_1]" value="<?php echo esc_attr( $data['hero_bar_1'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>برچسب آبی پایین تصویر</label>
					<input type="text" name="ahv_lp[hero_bar_2]" value="<?php echo esc_attr( $data['hero_bar_2'] ); ?>" />
				</div>
			</div>
			<div class="ahv-mb-card" style="margin-top:12px;">
				<p class="ahv-mb-card-title">آمار ۳گانه هیرو</p>
				<div class="ahv-mb-grid">
					<?php foreach ( $data['hero_metrics'] as $i => $m ) : ?>
						<div class="ahv-mb-field">
							<label>عدد آمار <?php echo (int) ( $i + 1 ); ?></label>
							<input type="text" name="ahv_lp[hero_metrics][<?php echo (int) $i; ?>][val]" value="<?php echo esc_attr( $m['val'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>توضیح آمار <?php echo (int) ( $i + 1 ); ?></label>
							<input type="text" name="ahv_lp[hero_metrics][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $m['label'] ); ?>" />
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<div class="ahv-mb-pane" data-ahv-pane="outcomes">
			<div class="ahv-mb-grid" style="margin-bottom:12px;">
				<div class="ahv-mb-field">
					<label>روتیتر بخش</label>
					<input type="text" name="ahv_lp[outcomes_eyebrow]" value="<?php echo esc_attr( $data['outcomes_eyebrow'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>تیتر بخش</label>
					<input type="text" name="ahv_lp[outcomes_title]" value="<?php echo esc_attr( $data['outcomes_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>توضیح بخش</label>
					<textarea rows="2" name="ahv_lp[outcomes_desc]"><?php echo esc_textarea( $data['outcomes_desc'] ); ?></textarea>
				</div>
			</div>
			<?php foreach ( $data['outcomes'] as $i => $o ) : ?>
				<div class="ahv-mb-card">
					<p class="ahv-mb-card-title">کارت شماره <?php echo (int) ( $i + 1 ); ?></p>
					<div class="ahv-mb-grid">
						<div class="ahv-mb-field">
							<label>برچسب روی تصویر (Tag)</label>
							<input type="text" name="ahv_lp[outcomes][<?php echo (int) $i; ?>][tag]" value="<?php echo esc_attr( $o['tag'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>عدد شاخص (KPI)</label>
							<input type="text" name="ahv_lp[outcomes][<?php echo (int) $i; ?>][kpi]" value="<?php echo esc_attr( $o['kpi'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>توضیح شاخص</label>
							<input type="text" name="ahv_lp[outcomes][<?php echo (int) $i; ?>][kpi_label]" value="<?php echo esc_attr( $o['kpi_label'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>تیتر کارت</label>
							<input type="text" name="ahv_lp[outcomes][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( $o['title'] ); ?>" />
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>توضیح کارت</label>
							<textarea rows="2" name="ahv_lp[outcomes][<?php echo (int) $i; ?>][desc]"><?php echo esc_textarea( $o['desc'] ); ?></textarea>
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>تصویر کارت</label>
							<div class="ahv-mb-media-row">
								<input type="text" dir="ltr" name="ahv_lp[outcomes][<?php echo (int) $i; ?>][image]" value="<?php echo esc_attr( $o['image'] ); ?>" />
								<button type="button" class="button ahv-mb-pick-img">انتخاب تصویر</button>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ahv-mb-pane" data-ahv-pane="types">
			<div class="ahv-mb-grid" style="margin-bottom:12px;">
				<div class="ahv-mb-field">
					<label>روتیتر بخش</label>
					<input type="text" name="ahv_lp[types_eyebrow]" value="<?php echo esc_attr( $data['types_eyebrow'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>تیتر بخش</label>
					<input type="text" name="ahv_lp[types_title]" value="<?php echo esc_attr( $data['types_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>زیرتیتر بخش</label>
					<input type="text" name="ahv_lp[types_subtitle]" value="<?php echo esc_attr( $data['types_subtitle'] ); ?>" />
				</div>
			</div>
			<?php foreach ( $data['types'] as $i => $t ) : ?>
				<div class="ahv-mb-card">
					<p class="ahv-mb-card-title">تب شماره <?php echo (int) ( $i + 1 ); ?></p>
					<div class="ahv-mb-grid">
						<div class="ahv-mb-field">
							<label>عنوان دکمه تب</label>
							<input type="text" name="ahv_lp[types][<?php echo (int) $i; ?>][tab]" value="<?php echo esc_attr( $t['tab'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>بج بالای پنل</label>
							<input type="text" name="ahv_lp[types][<?php echo (int) $i; ?>][badge]" value="<?php echo esc_attr( $t['badge'] ); ?>" />
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>تیتر پنل</label>
							<input type="text" name="ahv_lp[types][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( $t['title'] ); ?>" />
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>توضیح پنل</label>
							<textarea rows="2" name="ahv_lp[types][<?php echo (int) $i; ?>][desc]"><?php echo esc_textarea( $t['desc'] ); ?></textarea>
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>لیست ویژگی‌ها (هر مورد در یک خط)</label>
							<textarea rows="4" name="ahv_lp[types][<?php echo (int) $i; ?>][features]"><?php echo esc_textarea( $t['features'] ); ?></textarea>
						</div>
						<div class="ahv-mb-field">
							<label>زمان تحویل تخمینی</label>
							<input type="text" name="ahv_lp[types][<?php echo (int) $i; ?>][duration]" value="<?php echo esc_attr( $t['duration'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>کپشن زیر تصویر</label>
							<input type="text" name="ahv_lp[types][<?php echo (int) $i; ?>][metric]" value="<?php echo esc_attr( $t['metric'] ); ?>" />
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>تصویر پنل</label>
							<div class="ahv-mb-media-row">
								<input type="text" dir="ltr" name="ahv_lp[types][<?php echo (int) $i; ?>][image]" value="<?php echo esc_attr( $t['image'] ); ?>" />
								<button type="button" class="button ahv-mb-pick-img">انتخاب تصویر</button>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ahv-mb-pane" data-ahv-pane="eng">
			<div class="ahv-mb-grid" style="margin-bottom:12px;">
				<div class="ahv-mb-field">
					<label>نشان بالای بخش (Pill)</label>
					<input type="text" dir="ltr" name="ahv_lp[eng_pill]" value="<?php echo esc_attr( $data['eng_pill'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>تیتر بخش</label>
					<input type="text" name="ahv_lp[eng_title]" value="<?php echo esc_attr( $data['eng_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>توضیح بخش</label>
					<textarea rows="2" name="ahv_lp[eng_desc]"><?php echo esc_textarea( $data['eng_desc'] ); ?></textarea>
				</div>
			</div>
			<?php foreach ( $data['eng_pillars'] as $i => $ep ) : ?>
				<div class="ahv-mb-card">
					<p class="ahv-mb-card-title">ستون مزیت فنی <?php echo (int) ( $i + 1 ); ?></p>
					<div class="ahv-mb-grid">
						<div class="ahv-mb-field ahv-mb-full">
							<label>تیتر</label>
							<input type="text" name="ahv_lp[eng_pillars][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( $ep['title'] ); ?>" />
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>توضیح</label>
							<textarea rows="2" name="ahv_lp[eng_pillars][<?php echo (int) $i; ?>][desc]"><?php echo esc_textarea( $ep['desc'] ); ?></textarea>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
			<div class="ahv-mb-card">
				<p class="ahv-mb-card-title">آمار پایین کارت سرعت</p>
				<div class="ahv-mb-grid">
					<?php foreach ( $data['eng_foot'] as $i => $ef ) : ?>
						<div class="ahv-mb-field">
							<label>مقدار <?php echo (int) ( $i + 1 ); ?></label>
							<input type="text" name="ahv_lp[eng_foot][<?php echo (int) $i; ?>][val]" value="<?php echo esc_attr( $ef['val'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>برچسب <?php echo (int) ( $i + 1 ); ?></label>
							<input type="text" name="ahv_lp[eng_foot][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $ef['label'] ); ?>" />
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<div class="ahv-mb-pane" data-ahv-pane="process">
			<div class="ahv-mb-grid" style="margin-bottom:12px;">
				<div class="ahv-mb-field">
					<label>روتیتر</label>
					<input type="text" name="ahv_lp[process_eyebrow]" value="<?php echo esc_attr( $data['process_eyebrow'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>بج کنار تیتر</label>
					<input type="text" name="ahv_lp[process_badge]" value="<?php echo esc_attr( $data['process_badge'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>تیتر بخش</label>
					<input type="text" name="ahv_lp[process_title]" value="<?php echo esc_attr( $data['process_title'] ); ?>" />
				</div>
			</div>
			<?php foreach ( $data['process_steps'] as $i => $st ) : ?>
				<div class="ahv-mb-card">
					<p class="ahv-mb-card-title">گام <?php echo (int) ( $i + 1 ); ?></p>
					<div class="ahv-mb-grid">
						<div class="ahv-mb-field">
							<label>شماره گام</label>
							<input type="text" name="ahv_lp[process_steps][<?php echo (int) $i; ?>][num]" value="<?php echo esc_attr( $st['num'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>بازه زمانی</label>
							<input type="text" name="ahv_lp[process_steps][<?php echo (int) $i; ?>][phase]" value="<?php echo esc_attr( $st['phase'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>عنوان گام</label>
							<input type="text" name="ahv_lp[process_steps][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( $st['title'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>خروجی گام</label>
							<input type="text" name="ahv_lp[process_steps][<?php echo (int) $i; ?>][deliverable]" value="<?php echo esc_attr( $st['deliverable'] ); ?>" />
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>توضیح گام</label>
							<textarea rows="2" name="ahv_lp[process_steps][<?php echo (int) $i; ?>][desc]"><?php echo esc_textarea( $st['desc'] ); ?></textarea>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ahv-mb-pane" data-ahv-pane="packages">
			<div class="ahv-mb-grid" style="margin-bottom:12px;">
				<div class="ahv-mb-field">
					<label>روتیتر</label>
					<input type="text" name="ahv_lp[pkg_eyebrow]" value="<?php echo esc_attr( $data['pkg_eyebrow'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>تیتر بخش</label>
					<input type="text" name="ahv_lp[pkg_title]" value="<?php echo esc_attr( $data['pkg_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>توضیح بخش</label>
					<textarea rows="2" name="ahv_lp[pkg_desc]"><?php echo esc_textarea( $data['pkg_desc'] ); ?></textarea>
				</div>
			</div>
			<?php foreach ( $data['packages'] as $i => $pk ) : ?>
				<div class="ahv-mb-card">
					<p class="ahv-mb-card-title">پکیج شماره <?php echo (int) ( $i + 1 ); ?></p>
					<div class="ahv-mb-grid">
						<div class="ahv-mb-field">
							<label>برچسب پکیج</label>
							<input type="text" name="ahv_lp[packages][<?php echo (int) $i; ?>][badge]" value="<?php echo esc_attr( $pk['badge'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>مدت اجرا</label>
							<input type="text" name="ahv_lp[packages][<?php echo (int) $i; ?>][duration]" value="<?php echo esc_attr( $pk['duration'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>نام پکیج</label>
							<input type="text" name="ahv_lp[packages][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( $pk['title'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>حالت ویژه (پیشنهاد استودیو)</label>
							<select name="ahv_lp[packages][<?php echo (int) $i; ?>][featured]">
								<option value="0" <?php selected( '0', (string) $pk['featured'] ); ?>>معمولی (کارت روشن)</option>
								<option value="1" <?php selected( '1', (string) $pk['featured'] ); ?>>ویژه (کارت سرمه‌ای)</option>
							</select>
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>توضیح کوتاه پکیج</label>
							<input type="text" name="ahv_lp[packages][<?php echo (int) $i; ?>][subtitle]" value="<?php echo esc_attr( $pk['subtitle'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>پیشوند قیمت (مثلاً: شروع از)</label>
							<input type="text" name="ahv_lp[packages][<?php echo (int) $i; ?>][price_prefix]" value="<?php echo esc_attr( $pk['price_prefix'] ); ?>" />
						</div>
						<div class="ahv-mb-field">
							<label>مبلغ / متن قیمت</label>
							<input type="text" name="ahv_lp[packages][<?php echo (int) $i; ?>][price_val]" value="<?php echo esc_attr( $pk['price_val'] ); ?>" />
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>ویژگی‌های پکیج (هر مورد در یک خط)</label>
							<textarea rows="5" name="ahv_lp[packages][<?php echo (int) $i; ?>][features]"><?php echo esc_textarea( $pk['features'] ); ?></textarea>
						</div>
						<div class="ahv-mb-field ahv-mb-full">
							<label>متن دکمه</label>
							<input type="text" name="ahv_lp[packages][<?php echo (int) $i; ?>][btn_text]" value="<?php echo esc_attr( $pk['btn_text'] ); ?>" />
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ahv-mb-pane" data-ahv-pane="compare">
			<div class="ahv-mb-grid" style="margin-bottom:12px;">
				<div class="ahv-mb-field">
					<label>روتیتر</label>
					<input type="text" name="ahv_lp[cmp_eyebrow]" value="<?php echo esc_attr( $data['cmp_eyebrow'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>تیتر بخش</label>
					<input type="text" name="ahv_lp[cmp_title]" value="<?php echo esc_attr( $data['cmp_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>عنوان ستون مثبت (ما)</label>
					<input type="text" name="ahv_lp[cmp_good_title]" value="<?php echo esc_attr( $data['cmp_good_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>عنوان ستون منفی (بازار)</label>
					<input type="text" name="ahv_lp[cmp_bad_title]" value="<?php echo esc_attr( $data['cmp_bad_title'] ); ?>" />
				</div>
			</div>
			<?php foreach ( $data['compare_rows'] as $i => $cr ) : ?>
				<div class="ahv-mb-card">
					<p class="ahv-mb-card-title">ردیف مقایسه <?php echo (int) ( $i + 1 ); ?></p>
					<div class="ahv-mb-grid">
						<div class="ahv-mb-field">
							<label>مزیت ما (✓)</label>
							<textarea rows="2" name="ahv_lp[compare_rows][<?php echo (int) $i; ?>][good]"><?php echo esc_textarea( $cr['good'] ); ?></textarea>
						</div>
						<div class="ahv-mb-field">
							<label>مشکل روش سنتی (✕)</label>
							<textarea rows="2" name="ahv_lp[compare_rows][<?php echo (int) $i; ?>][bad]"><?php echo esc_textarea( $cr['bad'] ); ?></textarea>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ahv-mb-pane" data-ahv-pane="faq">
			<div class="ahv-mb-grid" style="margin-bottom:12px;">
				<div class="ahv-mb-field">
					<label>روتیتر</label>
					<input type="text" name="ahv_lp[faq_eyebrow]" value="<?php echo esc_attr( $data['faq_eyebrow'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>تیتر بخش</label>
					<input type="text" name="ahv_lp[faq_title]" value="<?php echo esc_attr( $data['faq_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>توضیح کنار سوالات</label>
					<textarea rows="2" name="ahv_lp[faq_desc]"><?php echo esc_textarea( $data['faq_desc'] ); ?></textarea>
				</div>
			</div>
			<div data-ahv-faq-list>
				<?php foreach ( $data['faqs'] as $i => $fq ) : ?>
					<div class="ahv-mb-card ahv-mb-faq-row" data-ahv-faq-row>
						<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
							<span class="ahv-mb-card-title" style="margin:0;">سوال <?php echo (int) ( $i + 1 ); ?></span>
							<button type="button" class="ahv-mb-remove-faq" data-ahv-remove-faq>حذف</button>
						</div>
						<div class="ahv-mb-grid">
							<div class="ahv-mb-field ahv-mb-full">
								<label>متن سوال</label>
								<input type="text" name="ahv_lp[faqs][<?php echo (int) $i; ?>][q]" value="<?php echo esc_attr( $fq['q'] ); ?>" />
							</div>
							<div class="ahv-mb-field ahv-mb-full">
								<label>متن پاسخ</label>
								<textarea rows="2" name="ahv_lp[faqs][<?php echo (int) $i; ?>][a]"><?php echo esc_textarea( $fq['a'] ); ?></textarea>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" data-ahv-add-faq>+ افزودن سوال جدید</button>
		</div>

		<div class="ahv-mb-pane" data-ahv-pane="cta">
			<div class="ahv-mb-grid">
				<div class="ahv-mb-field">
					<label>بج بالای بنر پایانی</label>
					<input type="text" name="ahv_lp[cta_badge]" value="<?php echo esc_attr( $data['cta_badge'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>برچسب فیلد آخر فرم</label>
					<input type="text" name="ahv_lp[form_brief_label]" value="<?php echo esc_attr( $data['form_brief_label'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>تیتر بنر پایانی</label>
					<input type="text" name="ahv_lp[cta_title]" value="<?php echo esc_attr( $data['cta_title'] ); ?>" />
				</div>
				<div class="ahv-mb-field ahv-mb-full">
					<label>توضیح بنر پایانی</label>
					<textarea rows="2" name="ahv_lp[cta_desc]"><?php echo esc_textarea( $data['cta_desc'] ); ?></textarea>
				</div>
				<div class="ahv-mb-field">
					<label>متن راهنمای فیلد آخر فرم (Placeholder)</label>
					<input type="text" name="ahv_lp[form_brief_ph]" value="<?php echo esc_attr( $data['form_brief_ph'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>پیام موفقیت ثبت فرم</label>
					<input type="text" name="ahv_lp[form_success_msg]" value="<?php echo esc_attr( $data['form_success_msg'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>متن دکمه دانلود کاتالوگ</label>
					<input type="text" name="ahv_lp[catalog_text]" value="<?php echo esc_attr( $data['catalog_text'] ); ?>" />
				</div>
				<div class="ahv-mb-field">
					<label>لینک فایل کاتالوگ (PDF)</label>
					<div class="ahv-mb-media-row">
						<input type="url" dir="ltr" name="ahv_lp[catalog_url]" value="<?php echo esc_attr( $data['catalog_url'] ); ?>" placeholder="https://..." />
						<button type="button" class="button ahv-mb-pick-img">انتخاب فایل</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
	(function(){
		var box = document.querySelector('[data-ahv-mb]');
		if (!box) return;
		var tabs = box.querySelectorAll('[data-ahv-tab]');
		var panes = box.querySelectorAll('[data-ahv-pane]');
		tabs.forEach(function(t){
			t.addEventListener('click', function(){
				var k = t.getAttribute('data-ahv-tab');
				tabs.forEach(function(b){ b.classList.toggle('is-active', b === t); });
				panes.forEach(function(p){ p.classList.toggle('is-active', p.getAttribute('data-ahv-pane') === k); });
			});
		});

		box.addEventListener('click', function(e){
			var pick = e.target.closest('.ahv-mb-pick-img');
			if (pick && typeof wp !== 'undefined' && wp.media) {
				e.preventDefault();
				var input = pick.parentElement.querySelector('input');
				var frame = wp.media({ title: 'انتخاب تصویر', button: { text: 'استفاده از تصویر' }, multiple: false });
				frame.on('select', function(){
					var att = frame.state().get('selection').first().toJSON();
					if (att && att.url && input) input.value = att.url;
				});
				frame.open();
				return;
			}
			var rem = e.target.closest('[data-ahv-remove-faq]');
			if (rem) {
				var row = rem.closest('[data-ahv-faq-row]');
				if (row && box.querySelectorAll('[data-ahv-faq-row]').length > 1) row.remove();
			}
		});

		var addFaq = box.querySelector('[data-ahv-add-faq]');
		var faqList = box.querySelector('[data-ahv-faq-list]');
		if (addFaq && faqList) {
			addFaq.addEventListener('click', function(){
				var idx = Date.now();
				var div = document.createElement('div');
				div.className = 'ahv-mb-card ahv-mb-faq-row';
				div.setAttribute('data-ahv-faq-row', '');
				div.innerHTML = '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;"><span class="ahv-mb-card-title" style="margin:0;">سوال جدید</span><button type="button" class="ahv-mb-remove-faq" data-ahv-remove-faq>حذف</button></div><div class="ahv-mb-grid"><div class="ahv-mb-field ahv-mb-full"><label>متن سوال</label><input type="text" name="ahv_lp[faqs][' + idx + '][q]" value="" /></div><div class="ahv-mb-field ahv-mb-full"><label>متن پاسخ</label><textarea rows="2" name="ahv_lp[faqs][' + idx + '][a]"></textarea></div></div>';
				faqList.appendChild(div);
			});
		}
	})();
	</script>
	<?php
}

function ahvazsite_sanitize_landing_recursive( $val ) {
	if ( is_array( $val ) ) {
		$out = array();
		foreach ( $val as $k => $v ) {
			$clean_k         = sanitize_key( (string) $k );
			$out[ $clean_k ] = ahvazsite_sanitize_landing_recursive( $v );
		}
		return $out;
	}
	$str = (string) $val;
	if ( false !== strpos( $str, "\n" ) ) {
		return sanitize_textarea_field( wp_unslash( $str ) );
	}
	return sanitize_text_field( wp_unslash( $str ) );
}

function ahvazsite_save_landing_metabox( $post_id ) {
	if ( ! isset( $_POST['ahv_landing_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ahv_landing_nonce'] ) ), 'ahv_landing_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['ahv_lp'] ) && is_array( $_POST['ahv_lp'] ) ) {
		$clean = ahvazsite_sanitize_landing_recursive( $_POST['ahv_lp'] );
		if ( isset( $clean['faqs'] ) && is_array( $clean['faqs'] ) ) {
			$clean['faqs'] = array_values( $clean['faqs'] );
		}
		update_post_meta( $post_id, '_ahv_landing_data', $clean );
	}

	$noindex = isset( $_POST['ahv_landing_noindex'] ) ? '1' : '0';
	update_post_meta( $post_id, '_ahv_landing_noindex', $noindex );
}
add_action( 'save_post_page', 'ahvazsite_save_landing_metabox' );
