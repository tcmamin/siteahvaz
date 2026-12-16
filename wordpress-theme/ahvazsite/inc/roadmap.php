<?php
/**
 * AhvazSite Rolling 7-Day Roadmap & Antigravity Auto-Prompt Engine
 *
 * Maintains an always-full 7-day rolling queue of high-impact SEO, UX, CRO,
 * and engineering tasks for AhvazSite, complete with ready-to-run Antigravity
 * prompts, REST API synchronization for team-session.ps1, and WordPress Admin UI.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AHV_ROADMAP_OPTION', 'ahvazsite_roadmap_state' );
define( 'AHV_ROADMAP_WINDOW', 7 );

/**
 * Default curated roadmap pool (initial 7 days + progressive evolution backlog).
 */
function ahvazsite_roadmap_seed_pool() {
	return array(
		array(
			'title'    => 'ساخت و انتشار صفحه رسمی تعرفه و خدمات طراحی سایت در اهواز',
			'category' => 'سئو و نرخ تبدیل',
			'impact'   => 'بالا · جذب مستقیم مشتری',
			'tasks'    => array(
				'بررسی و اصلاح وضعیت صفحه خدمات/تعرفه (یا ساخت صفحه رسمی index-able با جدول شفاف پلن‌های شرکتی، فروشگاهی و اختصاصی هماهنگ با ماشین‌حساب هزینه)',
				'افزودن اسکیما Service و OfferCatalog و بخش سوالات متداول اختصاصی تعرفه',
				'لینک‌سازی داخلی هدفمند از صفحه اصلی، فوتر و ۴ مقاله فعلی به صفحه تعرفه و بررسی حضور در سایت‌مپ',
				'تست کامل نمایش دسکتاپ و موبایل بدون خطای کنسول و اسکرول افقی',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) یک صفحه رسمی و سئو‌شده برای «خدمات و تعرفه طراحی سایت در اهواز» آماده و منتشر کن (با پلن‌های شفاف شرکتی، فروشگاهی و اختصاصی، اتصال مستقیم به ماشین‌حساب هزینه، اسکیما Service/OfferCatalog و تگ index,follow).\n۲) از صفحه اصلی، فوتر و مقالات فعلی لینک داخلی مرتبط به آن بده و مطمئن شو در sitemap ثبت شده است.\n۳) خروجی را روی موبایل و دسکتاپ بررسی کن، این روز رودمپ را تکمیل‌شده ثبت کن و یک روز ۷ جدید و هوشمندتر به انتهای رودمپ اضافه کن.",
		),
		array(
			'title'    => 'بهینه‌سازی سرعت لود (Core Web Vitals) و تصاویر کل سایت',
			'category' => 'فنی و سرعت',
			'impact'   => 'بالا · رتبه گوگل و UX',
			'tasks'    => array(
				'ممیزی LCP، CLS و وزن فایل‌های CSS، فونت و تصاویر در صفحه اصلی، بلاگ و صفحه تماس',
				'افزودن preload برای فونت اصلی و fetchpriority="high" برای تصویر شاخص/هیرو و تنظیم loading="lazy" و width/height صریح برای تصاویر پایین صفحه',
				'بررسی عدم وجود خطای 404 در منابع و کاهش منابع مسدودکننده رندر',
				'تست واقعی سرعت و چیدمان در مرورگر روی موبایل و دسکتاپ',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) سرعت و Core Web Vitals (به‌ویژه LCP و CLS) را در صفحه اصلی، صفحه مقالات و سینگل مقاله بررسی و بهینه کن.\n۲) برای فونت اصلی preload و برای تصاویر پایین صفحه loading=\"lazy\"، decoding=\"async\" و ابعاد صریح تنظیم کن و فایل‌های اضافی یا مسدودکننده رندر را بهینه کن.\n۳) نتیجه را در مرورگر تست کن، این روز رودمپ را تکمیل کن و یک روز جدید ارتقایافته به انتهای لیست ۷ روزه اضافه کن.",
		),
		array(
			'title'    => 'تولید مقاله سئو «طراحی سایت پزشکی و کلینیک در اهواز» + کاور اختصاصی',
			'category' => 'سئو و محتوا',
			'impact'   => 'خیلی بالا · بازار پرمتقاضی اهواز',
			'tasks'    => array(
				'نگارش مقاله تخصصی ۱۲۰۰+ کلمه‌ای با کلمه کلیدی «طراحی سایت پزشکی در اهواز» شامل جدول امکانات (نوبت‌دهی آنلاین، سئو اسم پزشک، معرفی خدمات)، نکات اعتمادسازی و ۴ سوال متداول',
				'تولید تصویر کاور اختصاصی ۱۶:۹ هماهنگ با هویت بصری سرمه‌ای-آبی اهواز سایت و تنظیم متادیتای کامل Rank Math',
				'لینک‌سازی داخلی دوطرفه با صفحه اصلی، ماشین‌حساب هزینه و مقالات مرتبط قبلی',
				'بررسی حضور مقاله در کروسل صفحه اصلی و post-sitemap.xml و تست نمایش زنده',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) یک مقاله کاملاً استاندارد و سئو‌شده (+۱۲۰۰ کلمه) با موضوع «طراحی سایت پزشکی و کلینیک در اهواز» همراه با جدول امکانات، چک‌لیست نوبت‌دهی آنلاین و ۴ سوال متداول (سازگار با FAQ Schema) منتشر کن.\n۲) تصویر کاور اختصاصی ۱۶:۹ تولید و آپلود کن، متای Rank Math را کامل پر کن و لینک‌سازی داخلی دوطرفه با مقالات قبلی و صفحه اصلی انجام بده.\n۳) نمایش زنده در صفحه اصلی و سینگل مقاله و حضور در post-sitemap.xml را چک کن، روز رودمپ را تکمیل کن و روز جدیدی به انتهای رودمپ بیفزا.",
		),
		array(
			'title'    => 'ارتقای بخش اعتمادسازی، کیس‌استادی نمونه‌کارها و Social Proof',
			'category' => 'طراحی و UX',
			'impact'   => 'بالا · افزایش نرخ تماس',
			'tasks'    => array(
				'بازبینی بخش نمونه‌کارها و اضافه‌کردن جزئیات ملموس (چالش، راهکار فنی و دستاورد عددی) برای ایجاد حس استودیوی مهندسی واقعی',
				'افزودن نوار/کارت‌های اعتمادسازی (۱۰ سال سابقه، قرارداد شفاف، پشتیبانی فنی، جلسه حضوری کیانپارس) در کنار فرم مشاوره',
				'بهبود کنتراست، خوانایی فارسی و حس پریمیوم کارت‌ها بدون شلوغی اضافی',
				'بررسی کامل ریسپانسیو موبایل و دسکتاپ روی سایت لایو',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) بخش نمونه‌کارها و عناصر اعتمادسازی (Social Proof) سایت را ارتقا بده تا تجربه ۱۰ ساله، شفافیت قرارداد، پشتیبانی واقعی و خروجی فنی پروژه‌ها خیلی ملموس‌تر و حرفه‌ای‌تر دیده شود.\n۲) کنار فرم مشاوره و صفحه تماس، سیگنال‌های اعتمادسازی تمیز و مینیمال اضافه کن بدون اینکه چیدمان فعلی شلوغ یا خراب شود.\n۳) تغییرات را روی موبایل و دسکتاپ تست کن، این روز رودمپ را تکمیل کن و یک روز جدید هوشمند به انتهای رودمپ اضافه کن.",
		),
		array(
			'title'    => 'پکیج سئو محلی اهواز و خوزستان (Local SEO + مقاله گوگل مپ)',
			'category' => 'سئو محلی',
			'impact'   => 'خیلی بالا · جستجوهای محلی',
			'tasks'    => array(
				'تکمیل اسکیما LocalBusiness با مناطق تحت پوشش خوزستان (اهواز، کیانپارس، زیتون، آبادان، ماهشهر، دزفول)، مختصات جغرافیایی و ساعات کاری دقیق',
				'تولید مقاله کاربردی «سئو محلی و ثبت کسب‌وکار در گوگل مپ در اهواز» + تصویر کاور اختصاصی و متای Rank Math',
				'لینک‌سازی داخلی هدفمند بین این مقاله، مقاله سئو سایت در اهواز و صفحه تماس با ما',
				'تست JSON-LD و نمایش زنده مقاله روی سایت',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) اسکیما LocalBusiness سایت را با جزئیات کامل سئو محلی اهواز و خوزستان (areaServed، ساعات کاری، آدرس کیانپارس و مختصات) تقویت کن.\n۲) مقاله تخصصی و کاربردی «سئو محلی و ثبت کسب‌وکار در گوگل مپ در اهواز» را با کاور اختصاصی، چک‌لیست عملی، FAQ و لینک‌سازی داخلی دوطرفه منتشر کن.\n۳) JSON-LD و نمایش زنده را تست کن، این روز رودمپ را ببند و روز ۷ جدیدی به انتهای لیست اضافه کن.",
		),
		array(
			'title'    => 'بهینه‌سازی نرخ تبدیل (CRO) مقالات و تجربه کاربری فرم مشاوره',
			'category' => 'نرخ تبدیل (CRO)',
			'impact'   => 'بالا · تبدیل خواننده به مشتری',
			'tasks'    => array(
				'افزودن باکس CTA میانی هوشمند و غیرمزاحم داخل سینگل مقالات (دعوت به محاسبه آنلاین هزینه یا تماس سریع)',
				'افزودن دکمه‌های کپی لینک و اشتراک‌گذاری سریع (واتساپ/تلگرام) و بخش «مقالات مرتبط» در انتهای هر مقاله',
				'بهبود پیام موفقیت فرم ویزارد مشاوره (نمایش زمان پاسخگویی و دکمه تماس مستقیم) و تست واقعی ثبت لید در پیشخوان',
				'تست کامل روی موبایل و دسکتاپ',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) در قالب سینگل مقاله، یک باکس CTA تمیز و هماهنگ با طراحی سایت + بخش «مقالات مرتبط» + دکمه کپی لینک و اشتراک‌گذاری اضافه کن.\n۲) تجربه کاربری مرحله پایانی فرم ویزارد مشاوره را بهبود بده تا پس از ثبت درخواست، حس اطمینان بیشتری ایجاد شود و یک تست واقعی روی عملکرد آن بگیر.\n۳) خروجی را روی موبایل و دسکتاپ چک کن، روز رودمپ را تکمیل کن و روز ۷ جدیدی پیشنهاد و اضافه کن.",
		),
		array(
			'title'    => 'ممیزی هفتگی سئو، بررسی لینک‌های شکسته و به‌روزرسانی محتوای سایت',
			'category' => 'ممیزی و رشد مستمر',
			'impact'   => 'بالا · حفظ سلامت و رشد مداوم',
			'tasks'    => array(
				'بررسی تمام لینک‌های داخلی، صفحات 404، تگ‌های canonical، متا تایتل‌ها و سلامت sitemap_index.xml و post-sitemap.xml',
				'بررسی گزارش‌های سرچ کنسول (در صورت لاگین بودن) و شناسایی فرصت‌های جدید کلمات کلیدی',
				'بازبینی و به‌روزرسانی لینک‌سازی داخلی مقالات (حذف صفحات یتیم و تقویت صفحات کلیدی)',
				'بازبینی کل رودمپ ۷ روز آینده و جایگزینی/ارتقای تسک‌ها بر اساس وضعیت جدید سایت',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) یک ممیزی فنی و سئویی کامل روی تمام صفحات اصلی، مقالات، لینک‌های داخلی، 404ها، اسکیماها و سایت‌مپ‌های siteahvaz.ir انجام بده و هر ایراد فنی یا لینک شکسته را برطرف کن.\n۲) ساختار لینک‌سازی داخلی تمام مقالات را بررسی و تقویت کن تا هیچ صفحه یتیمی وجود نداشته باشد.\n۳) پس از تایید سلامت سایت، این روز رودمپ را تکمیل کن و برنامه ۷ روز آینده را با ایده‌های پیشرفته‌تر آپدیت کن.",
		),
		// --- Progressive Evolution Backlog (Auto-appended whenever a day is completed manually or as inspiration) ---
		array(
			'title'    => 'تولید مقاله «طراحی سایت شرکتی و صنعتی در اهواز (نفت، پیمانکاری و بازرگانی)»',
			'category' => 'سئو و محتوا',
			'impact'   => 'خیلی بالا · پروژه‌های B2B با ارزش بالا',
			'tasks'    => array(
				'نگارش مقاله تخصصی هدفمند برای شرکت‌های پیمانکاری، نفتی و بازرگانی خوزستان (کاتالوگ آنلاین، دوزبانه، استعلام قیمت)',
				'تولید کاور اختصاصی ۱۶:۹ و تنظیم کامل Rank Math + FAQ Schema',
				'لینک‌سازی داخلی با صفحه اصلی، صفحه درباره ما و مقالات قبلی',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) مقاله تخصصی +۱۲۰۰ کلمه‌ای با موضوع «طراحی سایت شرکتی و صنعتی در اهواز» مناسب شرکت‌های نفتی، پیمانکاری و بازرگانی خوزستان همراه با جدول امکانات و ۴ سوال متداول منتشر کن.\n۲) کاور اختصاصی ۱۶:۹ بساز، Rank Math را کامل تنظیم کن و لینک‌سازی داخلی دوطرفه انجام بده.\n۳) تست زنده بگیر، این روز رودمپ را تکمیل کن و روز جدیدی به انتهای لیست ۷ روزه اضافه کن.",
		),
		array(
			'title'    => 'ارتقای صفحه «درباره ما» برای حداکثر اعتمادسازی و سئو برند',
			'category' => 'طراحی و برندینگ',
			'impact'   => 'متوسط تا بالا · نرخ تبدیل مشتریان بزرگ',
			'tasks'    => array(
				'تقویت روایت ۱۰ سال تجربه اهواز سایت، فرآیند شفاف اجرا و استانداردهای فنی تیم',
				'افزودن اسکیما AboutPage و لینک‌سازی داخلی به خدمات، مقالات و تماس با ما',
				'بررسی ریسپانسیو، تایپوگرافی فارسی و کیفیت بصری تصاویر صفحه درباره ما',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) صفحه «درباره ما» را از نظر متن، ساختار اعتمادسازی (۱۰ سال سابقه، استاندارد مهندسی، فرآیند کار)، لینک‌سازی داخلی و اسکیما AboutPage ارتقا بده.\n۲) در دسکتاپ و موبایل بررسی کن و پس از دیپلوی، این روز رودمپ را تکمیل و روز جدیدی اضافه کن.",
		),
		array(
			'title'    => 'تولید مقاله مقایسه‌ای «وردپرس یا کدنویسی اختصاصی؟ راهنمای انتخاب برای کسب‌وکارهای اهواز»',
			'category' => 'سئو و محتوا',
			'impact'   => 'بالا · جذب سرچ‌های تصمیم‌گیری خرید',
			'tasks'    => array(
				'نگارش راهنمای بی‌طرفانه و مهندسی با جدول مقایسه هزینه، سرعت، مقیاس‌پذیری و امنیت',
				'تولید کاور اختصاصی ۱۶:۹ و تنظیم Rank Math + FAQ',
				'اتصال داخلی به ماشین‌حساب هزینه و مقالات فروشگاهی و شرکتی',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) مقاله مقایسه‌ای «طراحی سایت با وردپرس یا کدنویسی اختصاصی؟» را با جدول مقایسه دقیق، سناریوهای واقعی کسب‌وکارهای اهواز و FAQ منتشر کن.\n۲) کاور اختصاصی بساز، لینک‌سازی داخلی انجام بده، تست زنده بگیر و پس از تکمیل روز رودمپ، روز ۷ جدیدی اضافه کن.",
		),
		array(
			'title'    => 'بهینه‌سازی OpenGraph، اشتراک‌گذاری شبکه‌های اجتماعی و فاوآیکون‌ها',
			'category' => 'فنی و برندینگ',
			'impact'   => 'متوسط · نرخ کلیک در تلگرام، واتساپ و لینکدین',
			'tasks'    => array(
				'بررسی و تکمیل تگ‌های og:title، og:description، og:image و twitter:card برای صفحه اصلی، بلاگ و تمام مقالات',
				'تنظیم تصویر پیش‌فرض حرفه‌ای برند برای اشتراک‌گذاری لینک صفحه اصلی در تلگرام و واتساپ',
				'تست متاتگ‌ها روی صفحات کلیدی سایت',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) تگ‌های OpenGraph و Twitter Card همه صفحات و مقالات را بررسی و تکمیل کن تا هنگام ارسال لینک سایت در تلگرام و واتساپ، عنوان، توضیح و تصویر تمیز و برندشده نمایش داده شود.\n۲) تغییرات را لایو تست کن، این روز رودمپ را تکمیل کن و روز جدیدی اضافه کن.",
		),
		array(
			'title'    => 'بهبود صفحه آرشیو مقالات (/blog/) با فیلتر دسته‌بندی سریع و تجربه مطالعه بهتر',
			'category' => 'طراحی و UX',
			'impact'   => 'بالا · کاهش نرخ پرش و افزایش زمان ماندگاری',
			'tasks'    => array(
				'افزودن نوار فیلتر دسته‌بندی تمیز (همه، طراحی سایت، سئو سایت و...) بالای لیست مقالات در /blog/',
				'بررسی نمایش کارت‌ها، صفحه‌بندی (Pagination) و خوانایی تیترها در موبایل و دسکتاپ',
				'تایید تگ‌های canonical و سئو صفحات آرشیو و دسته‌بندی',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) صفحه آرشیو مقالات (/blog/) را با فیلتر سریع دسته‌بندی‌ها و بهبود چیدمان کارت‌ها ارتقا بده تا کاربر خیلی راحت‌تر مقالات مرتبط را پیدا کند.\n۲) صفحه‌بندی، سئو آرشیو و نمایش موبایل/دسکتاپ را بررسی کن، این روز را تکمیل و روز جدیدی به رودمپ اضافه کن.",
		),
		array(
			'title'    => 'تولید مقاله «راهنمای کامل دریافت اینماد، درگاه پرداخت و اتصال فروشگاه به ترب در اهواز»',
			'category' => 'سئو و محتوا',
			'impact'   => 'بالا · جذب صاحبان فروشگاه آنلاین',
			'tasks'    => array(
				'نگارش راهنمای گام‌به‌گام و به‌روز ۱۴۰۵ برای گرفتن اینماد، درگاه پرداخت بانکی/واسط و اتصال به ترب',
				'تولید کاور اختصاصی ۱۶:۹ و تنظیم Rank Math + FAQ Schema',
				'لینک‌سازی قوی به مقاله «طراحی سایت فروشگاهی در اهواز» و فرم مشاوره',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) مقاله کاربردی «راهنمای کامل اینماد، درگاه پرداخت و اتصال به ترب» را با مراحل دقیق، جدول مدارک و ۴ سوال متداول منتشر کن.\n۲) کاور اختصاصی بساز، لینک‌سازی داخلی دوطرفه با مقاله طراحی سایت فروشگاهی انجام بده، تست زنده بگیر و رودمپ را به روز بعدی منتقل کن.",
		),
		array(
			'title'    => 'بهینه‌سازی دسترس‌پذیری (Accessibility)، کیبورد و هدرهای امنیتی سایت',
			'category' => 'فنی و کیفیت',
			'impact'   => 'متوسط · امتیاز Lighthouse و پایداری',
			'tasks'    => array(
				'بررسی کنتراست رنگ‌ها، برچسب‌های aria-label روی دکمه‌ها و آیکون‌ها و ناوبری با کیبورد در هدر، مودال و فرم ویزارد',
				'پاک‌سازی خروجی‌های غیرضروری wp_head و بررسی استانداردهای امنیتی فرم‌ها و REST API',
				'بررسی عدم وجود خطا یا هشدار در کنسول مرورگر در همه صفحات کلیدی',
			),
			'prompt'   => "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n۱) یک بازبینی کامل روی دسترس‌پذیری (ARIA، فوکوس کیبورد، کنتراست)، تمیزی wp_head و امنیت فرم‌ها انجام بده و موارد نیازمند بهبود را فیکس کن.\n۲) همه صفحات کلیدی را در مرورگر تست کن، این روز رودمپ را تکمیل کن و روز ۷ جدیدی اضافه کن.",
		),
	);
}

/**
 * Normalize a single roadmap day item.
 */
function ahvazsite_roadmap_normalize_day( $item, $fallback_id = 1 ) {
	$id = isset( $item['id'] ) ? absint( $item['id'] ) : absint( $fallback_id );
	if ( $id < 1 ) {
		$id = max( 1, absint( $fallback_id ) );
	}
	$tasks = array();
	if ( ! empty( $item['tasks'] ) ) {
		if ( is_string( $item['tasks'] ) ) {
			$raw_tasks = preg_split( '/\r\n|\r|\n/', $item['tasks'] );
		} elseif ( is_array( $item['tasks'] ) ) {
			$raw_tasks = $item['tasks'];
		} else {
			$raw_tasks = array();
		}
		foreach ( $raw_tasks as $t ) {
			$clean_t = sanitize_text_field( (string) $t );
			if ( '' !== $clean_t ) {
				$tasks[] = $clean_t;
			}
			if ( count( $tasks ) >= 8 ) {
				break;
			}
		}
	}

	$title    = sanitize_text_field( (string) ( $item['title'] ?? 'بهینه‌سازی و ارتقای سایت اهواز سایت' ) );
	$category = sanitize_text_field( (string) ( $item['category'] ?? 'بهبود مستمر' ) );
	$impact   = sanitize_text_field( (string) ( $item['impact'] ?? 'بالا' ) );
	$prompt   = sanitize_textarea_field( (string) ( $item['prompt'] ?? '' ) );
	if ( '' === $prompt ) {
		$prompt = "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده:\n" . $title . "\nپس از اجرای کامل و تست زنده روی موبایل و دسکتاپ، این روز رودمپ را تکمیل‌شده ثبت کن و یک روز جدید ارتقایافته به انتهای لیست ۷ روزه اضافه کن.";
	}

	return array(
		'id'         => $id,
		'title'      => $title,
		'category'   => $category,
		'impact'     => $impact,
		'tasks'      => $tasks,
		'prompt'     => $prompt,
		'created_at' => sanitize_text_field( (string) ( $item['created_at'] ?? wp_date( 'Y-m-d H:i:s' ) ) ),
		'updated_at' => sanitize_text_field( (string) ( $item['updated_at'] ?? wp_date( 'Y-m-d H:i:s' ) ) ),
		'source'     => sanitize_key( (string) ( $item['source'] ?? 'seed' ) ),
	);
}

/**
 * Generate the next fallback roadmap day when auto-refilling the 7-day rolling window.
 */
function ahvazsite_roadmap_next_fallback_day( &$state ) {
	$pool       = ahvazsite_roadmap_seed_pool();
	$cursor     = isset( $state['seed_cursor'] ) ? absint( $state['seed_cursor'] ) : 0;
	$next_id    = isset( $state['next_id'] ) ? absint( $state['next_id'] ) : 1;
	$now        = wp_date( 'Y-m-d H:i:s' );

	if ( $cursor < count( $pool ) ) {
		$tpl                  = $pool[ $cursor ];
		$state['seed_cursor'] = $cursor + 1;
		$tpl['id']            = $next_id;
		$tpl['created_at']    = $now;
		$tpl['updated_at']    = $now;
		$tpl['source']        = 'backlog';
		$state['next_id']     = $next_id + 1;
		return ahvazsite_roadmap_normalize_day( $tpl, $next_id );
	}

	// Infinite iterative evolution cycle after all curated seeds have been used.
	$cycle_num = (int) floor( ( $cursor - count( $pool ) ) / 4 ) + 2;
	$slot      = ( $cursor - count( $pool ) ) % 4;
	$templates = array(
		array(
			'title'    => sprintf( 'تولید مقاله سئو تخصصی جدید (فاز %s) + لینک‌سازی داخلی', ahvazsite_to_persian_digits( $cycle_num ) ),
			'category' => 'سئو و محتوا',
			'impact'   => 'خیلی بالا · رشد ورودی ارگانیک',
			'tasks'    => array(
				'انتخاب یک کلمه کلیدی پرتقاضا در حوزه طراحی سایت یا سئو در اهواز و خوزستان که هنوز مقاله اختصاصی ندارد',
				'نگارش مقاله +۱۲۰۰ کلمه‌ای با جدول مقایسه، ۴ سوال متداول (FAQ Schema) و تصویر کاور اختصاصی ۱۶:۹',
				'تنظیم کامل Rank Math، لینک‌سازی دوطرفه با مقالات قبلی و تایید حضور در post-sitemap.xml',
			),
		),
		array(
			'title'    => sprintf( 'بهینه‌سازی نرخ تبدیل (CRO) و تجربه موبایل (فاز %s)', ahvazsite_to_persian_digits( $cycle_num ) ),
			'category' => 'نرخ تبدیل (CRO)',
			'impact'   => 'بالا · افزایش تماس و درخواست مشاوره',
			'tasks'    => array(
				'بررسی مسیر کاربر از ورود به صفحه اصلی و مقالات تا ثبت فرم مشاوره یا تماس مستقیم',
				'بهبود میکروکپی CTAها، سرعت پاسخگویی فرم و حذف هر اصطکاک بصری در موبایل',
				'تست کامل تعاملات در عرض ۳۷۵px و ۱۴۴۰px',
			),
		),
		array(
			'title'    => sprintf( 'ممیزی فنی، سرعت Core Web Vitals و اسکیما (فاز %s)', ahvazsite_to_persian_digits( $cycle_num ) ),
			'category' => 'فنی و سرعت',
			'impact'   => 'بالا · کیفیت فنی و رتبه گوگل',
			'tasks'    => array(
				'بررسی وزن تصاویر جدید، سرعت لود، خطاهای کنسول و وضعیت 404 صفحات',
				'بازبینی JSON-LD و متادیتای صفحات جدید و اطمینان از سلامت سایت‌مپ‌ها',
				'اصلاح هر مورد فنی کشف‌شده و تست زنده روی سرور',
			),
		),
		array(
			'title'    => sprintf( 'بازبینی و آپدیت مقالات برتر + ارتقای برنامه ۷ روز آینده (فاز %s)', ahvazsite_to_persian_digits( $cycle_num ) ),
			'category' => 'ممیزی و رشد مستمر',
			'impact'   => 'بالا · حفظ تازگی و برتری در گوگل',
			'tasks'    => array(
				'به‌روزرسانی آمار، مثال‌ها و لینک‌های داخلی ۲ مقاله کلیدی قبلی برای حفظ Freshness',
				'بررسی عملکرد صفحات در سرچ کنسول (در صورت دسترسی) و افزودن بخش‌های تکمیلی پرتکرار',
				'بازبینی و هوشمندتر کردن تسک‌های ۷ روز آینده رودمپ',
			),
		),
	);

	$chosen               = $templates[ $slot ];
	$state['seed_cursor'] = $cursor + 1;
	$chosen['id']         = $next_id;
	$chosen['created_at'] = $now;
	$chosen['updated_at'] = $now;
	$chosen['source']     = 'auto-evolve';
	$state['next_id']     = $next_id + 1;
	return ahvazsite_roadmap_normalize_day( $chosen, $next_id );
}

/**
 * Retrieve and ensure the rolling 7-day roadmap state is initialized and always has 7 active days.
 */
function ahvazsite_get_roadmap_state() {
	$state   = get_option( AHV_ROADMAP_OPTION, array() );
	$changed = false;

	if ( ! is_array( $state ) || empty( $state['initialized'] ) ) {
		$state = array(
			'initialized'    => true,
			'next_id'        => 1,
			'seed_cursor'    => 0,
			'active_days'    => array(),
			'completed_days' => array(),
			'updated_at'     => wp_date( 'Y-m-d H:i:s' ),
		);
		$changed = true;
	}

	if ( ! isset( $state['active_days'] ) || ! is_array( $state['active_days'] ) ) {
		$state['active_days'] = array();
		$changed              = true;
	}
	if ( ! isset( $state['completed_days'] ) || ! is_array( $state['completed_days'] ) ) {
		$state['completed_days'] = array();
		$changed                 = true;
	}
	if ( empty( $state['next_id'] ) ) {
		$state['next_id'] = count( $state['active_days'] ) + count( $state['completed_days'] ) + 1;
		$changed          = true;
	}

	// Ensure rolling 7-day window is always full.
	while ( count( $state['active_days'] ) < AHV_ROADMAP_WINDOW ) {
		$state['active_days'][] = ahvazsite_roadmap_next_fallback_day( $state );
		$changed                = true;
	}

	if ( $changed ) {
		$state['updated_at'] = wp_date( 'Y-m-d H:i:s' );
		update_option( AHV_ROADMAP_OPTION, $state, false );
	}

	return $state;
}

/**
 * Attach computed Jalali rolling schedule dates (Today + 0..6 days) for display/API.
 */
function ahvazsite_roadmap_enrich_days( $active_days ) {
	$tz        = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'Asia/Tehran' );
	$base_date = new DateTimeImmutable( 'now', $tz );
	$weekdays  = array(
		'Saturday'  => 'شنبه',
		'Sunday'    => 'یکشنبه',
		'Monday'    => 'دوشنبه',
		'Tuesday'   => 'سه‌شنبه',
		'Wednesday' => 'چهارشنبه',
		'Thursday'  => 'پنج‌شنبه',
		'Friday'    => 'جمعه',
	);

	$enriched = array();
	foreach ( array_values( $active_days ) as $idx => $day ) {
		$target_dt  = $base_date->modify( '+' . $idx . ' days' );
		$jalali_str = function_exists( 'ahvazsite_format_jalali_datetime' )
			? ahvazsite_format_jalali_datetime( $target_dt->format( 'Y-m-d H:i:s' ), false )
			: $target_dt->format( 'Y-m-d' );
		$weekday_fa = $weekdays[ $target_dt->format( 'l' ) ] ?? '';
		$rel_label  = ( 0 === $idx ) ? 'امروز (اولویت فعلی)' : ( ( 1 === $idx ) ? 'فردا' : ( 'روز ' . ahvazsite_to_persian_digits( $idx + 1 ) ) );

		$day['slot_index']     = $idx + 1;
		$day['is_today']       = ( 0 === $idx );
		$day['relative_label'] = $rel_label;
		$day['weekday_fa']     = $weekday_fa;
		$day['date_jalali']    = $jalali_str;
		$day['date_iso']       = $target_dt->format( 'Y-m-d' );
		$enriched[]            = $day;
	}

	return $enriched;
}

/**
 * Sanitize an array of roadmap screenshot entries ({ url, caption }).
 */
function ahvazsite_roadmap_sanitize_screenshots( $items ) {
	if ( ! is_array( $items ) ) {
		return array();
	}
	$clean = array();
	$seen  = array();
	foreach ( $items as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}
		$url = isset( $item['url'] ) ? esc_url_raw( trim( (string) $item['url'] ) ) : '';
		if ( '' === $url || isset( $seen[ $url ] ) ) {
			continue;
		}
		$seen[ $url ] = true;
		$caption      = isset( $item['caption'] ) ? sanitize_text_field( trim( (string) $item['caption'] ) ) : '';
		$clean[]      = array(
			'url'     => $url,
			'caption' => $caption,
		);
		if ( count( $clean ) >= 8 ) {
			break;
		}
	}
	return $clean;
}

/**
 * Save a base64-encoded screenshot cleanly into uploads/ahvazsite-roadmap/YYYY-MM/.
 */
function ahvazsite_roadmap_save_screenshot( $data_base64, $filename = '', $caption = '' ) {
	$raw_b64 = trim( (string) $data_base64 );
	if ( preg_match( '/^data:image\/[a-z0-9.+-]+;base64,/i', $raw_b64 ) ) {
		$raw_b64 = preg_replace( '/^data:image\/[a-z0-9.+-]+;base64,/i', '', $raw_b64 );
	}
	$binary = base64_decode( $raw_b64, true );
	if ( false === $binary || '' === $binary ) {
		return array( 'ok' => false, 'error' => 'INVALID_BASE64' );
	}
	if ( strlen( $binary ) > 4 * 1024 * 1024 ) {
		return array( 'ok' => false, 'error' => 'FILE_TOO_LARGE' );
	}

	$ext = '';
	if ( 0 === strncmp( $binary, "\x89PNG\r\n\x1a\n", 8 ) ) {
		$ext = 'png';
	} elseif ( 0 === strncmp( $binary, "\xFF\xD8\xFF", 3 ) ) {
		$ext = 'jpg';
	} elseif ( strlen( $binary ) >= 12 && 'RIFF' === substr( $binary, 0, 4 ) && 'WEBP' === substr( $binary, 8, 4 ) ) {
		$ext = 'webp';
	}
	if ( '' === $ext ) {
		return array( 'ok' => false, 'error' => 'UNSUPPORTED_IMAGE_TYPE' );
	}

	$uploads = wp_upload_dir();
	if ( ! empty( $uploads['error'] ) ) {
		return array( 'ok' => false, 'error' => 'UPLOAD_DIR_ERROR' );
	}

	$ym      = wp_date( 'Y-m' );
	$sub_rel = '/ahvazsite-roadmap/' . $ym;
	$dir     = trailingslashit( $uploads['basedir'] ) . ltrim( $sub_rel, '/' );
	if ( ! wp_mkdir_p( $dir ) ) {
		return array( 'ok' => false, 'error' => 'MKDIR_FAILED' );
	}

	$base_slug = sanitize_file_name( pathinfo( (string) $filename, PATHINFO_FILENAME ) );
	$base_slug = preg_replace( '/[^a-zA-Z0-9_-]+/', '-', $base_slug );
	$base_slug = trim( (string) $base_slug, '-' );
	if ( '' === $base_slug ) {
		$base_slug = 'shot';
	}
	$final_name = substr( $base_slug, 0, 40 ) . '-' . wp_date( 'Ymd-His' ) . '-' . wp_generate_password( 4, false, false ) . '.' . $ext;
	$full_path  = trailingslashit( $dir ) . $final_name;

	if ( false === file_put_contents( $full_path, $binary ) ) {
		return array( 'ok' => false, 'error' => 'WRITE_FAILED' );
	}

	$public_url = trailingslashit( $uploads['baseurl'] ) . ltrim( $sub_rel, '/' ) . '/' . $final_name;
	return array(
		'ok'      => true,
		'url'     => esc_url_raw( $public_url ),
		'caption' => sanitize_text_field( trim( (string) $caption ) ),
	);
}

/**
 * Attach or append screenshots to an already completed roadmap day.
 */
function ahvazsite_roadmap_attach_screenshots( $day_id, $screenshots ) {
	$state = ahvazsite_get_roadmap_state();
	$clean = ahvazsite_roadmap_sanitize_screenshots( $screenshots );
	if ( empty( $clean ) ) {
		return array( 'ok' => false, 'error' => 'NO_VALID_SCREENSHOTS' );
	}

	$found = -1;
	if ( $day_id > 0 ) {
		foreach ( $state['completed_days'] as $i => $d ) {
			if ( absint( $d['id'] ?? 0 ) === absint( $day_id ) ) {
				$found = $i;
				break;
			}
		}
	} elseif ( ! empty( $state['completed_days'] ) ) {
		$found = 0;
	}

	if ( $found < 0 ) {
		return array( 'ok' => false, 'error' => 'COMPLETED_DAY_NOT_FOUND' );
	}

	$existing = isset( $state['completed_days'][ $found ]['screenshots'] ) && is_array( $state['completed_days'][ $found ]['screenshots'] )
		? $state['completed_days'][ $found ]['screenshots']
		: array();
	$merged   = ahvazsite_roadmap_sanitize_screenshots( array_merge( $existing, $clean ) );

	$state['completed_days'][ $found ]['screenshots'] = $merged;
	$state['updated_at']                              = wp_date( 'Y-m-d H:i:s' );
	update_option( AHV_ROADMAP_OPTION, $state, false );

	return array(
		'ok'            => true,
		'completed_day' => $state['completed_days'][ $found ],
		'state'         => $state,
	);
}

/**
 * Complete an active roadmap day, archive it, and automatically append a new day at the end
 * so the rolling 7-day window always stays full and continuously evolves.
 */
function ahvazsite_roadmap_complete_day( $day_id = 0, $editor = '', $summary = '', $commit_url = '', $next_day_input = null, $screenshots = array() ) {
	$state  = ahvazsite_get_roadmap_state();
	$active = $state['active_days'];

	$found_index = -1;
	if ( $day_id > 0 ) {
		foreach ( $active as $i => $d ) {
			if ( absint( $d['id'] ?? 0 ) === absint( $day_id ) ) {
				$found_index = $i;
				break;
			}
		}
	} elseif ( ! empty( $active ) ) {
		$found_index = 0; // Default: complete Today's day (index 0).
	}

	if ( $found_index < 0 || ! isset( $active[ $found_index ] ) ) {
		return array(
			'ok'    => false,
			'error' => 'DAY_NOT_FOUND',
			'state' => $state,
		);
	}

	$completed_item                   = $active[ $found_index ];
	$completed_item['completed_at']   = wp_date( 'Y-m-d H:i:s' );
	$completed_item['completed_by']   = sanitize_text_field( $editor ?: 'تیم اهواز سایت' );
	$completed_item['result_summary'] = sanitize_textarea_field( $summary ?: 'تمامی تسک‌های این روز اجرا، بررسی و روی سایت منتشر شد.' );
	$completed_item['commit_url']     = $commit_url ? esc_url_raw( $commit_url ) : '';
	$completed_item['screenshots']    = ahvazsite_roadmap_sanitize_screenshots( $screenshots );

	array_splice( $active, $found_index, 1 );
	$state['active_days'] = array_values( $active );

	array_unshift( $state['completed_days'], $completed_item );
	$state['completed_days'] = array_slice( $state['completed_days'], 0, 60 );

	$appended_day = null;
	if ( is_array( $next_day_input ) && ! empty( $next_day_input['title'] ) ) {
		$next_id                       = absint( $state['next_id'] ?? 1 );
		$next_day_input['id']          = $next_id;
		$next_day_input['source']      = sanitize_key( (string) ( $next_day_input['source'] ?? 'ai-evolved' ) );
		$next_day_input['created_at']  = wp_date( 'Y-m-d H:i:s' );
		$next_day_input['updated_at']  = wp_date( 'Y-m-d H:i:s' );
		$appended_day                  = ahvazsite_roadmap_normalize_day( $next_day_input, $next_id );
		$state['next_id']              = $next_id + 1;
		$state['active_days'][]        = $appended_day;
	}

	// Guarantee at least 7 upcoming days.
	while ( count( $state['active_days'] ) < AHV_ROADMAP_WINDOW ) {
		$auto_day               = ahvazsite_roadmap_next_fallback_day( $state );
		$state['active_days'][] = $auto_day;
		if ( null === $appended_day ) {
			$appended_day = $auto_day;
		}
	}

	$state['updated_at'] = wp_date( 'Y-m-d H:i:s' );
	update_option( AHV_ROADMAP_OPTION, $state, false );

	return array(
		'ok'            => true,
		'completed_day' => $completed_item,
		'appended_day'  => $appended_day,
		'state'         => $state,
	);
}

/**
 * Update an existing active day's title, category, impact, tasks, and prompt.
 */
function ahvazsite_roadmap_update_day( $day_id, $fields ) {
	$state   = ahvazsite_get_roadmap_state();
	$updated = false;
	foreach ( $state['active_days'] as $i => $d ) {
		if ( absint( $d['id'] ?? 0 ) === absint( $day_id ) ) {
			$merged                 = array_merge( $d, is_array( $fields ) ? $fields : array() );
			$merged['id']           = absint( $d['id'] );
			$merged['updated_at']   = wp_date( 'Y-m-d H:i:s' );
			$state['active_days'][ $i ] = ahvazsite_roadmap_normalize_day( $merged, $d['id'] );
			$updated                = true;
			break;
		}
	}
	if ( $updated ) {
		$state['updated_at'] = wp_date( 'Y-m-d H:i:s' );
		update_option( AHV_ROADMAP_OPTION, $state, false );
	}
	return array(
		'ok'    => $updated,
		'state' => $state,
	);
}

/**
 * Promote an active day to Today (index 0).
 */
function ahvazsite_roadmap_promote_day( $day_id ) {
	$state = ahvazsite_get_roadmap_state();
	foreach ( $state['active_days'] as $i => $d ) {
		if ( absint( $d['id'] ?? 0 ) === absint( $day_id ) ) {
			if ( $i > 0 ) {
				$picked = $state['active_days'][ $i ];
				array_splice( $state['active_days'], $i, 1 );
				array_unshift( $state['active_days'], $picked );
				$state['updated_at'] = wp_date( 'Y-m-d H:i:s' );
				update_option( AHV_ROADMAP_OPTION, $state, false );
			}
			return true;
		}
	}
	return false;
}

/**
 * Add a custom day to the roadmap queue (at the top or end).
 */
function ahvazsite_roadmap_add_custom_day( $fields, $position = 'end' ) {
	$state                = ahvazsite_get_roadmap_state();
	$next_id              = absint( $state['next_id'] ?? 1 );
	$fields['id']         = $next_id;
	$fields['source']     = sanitize_key( (string) ( $fields['source'] ?? 'manual' ) );
	$fields['created_at'] = wp_date( 'Y-m-d H:i:s' );
	$fields['updated_at'] = wp_date( 'Y-m-d H:i:s' );
	$new_day              = ahvazsite_roadmap_normalize_day( $fields, $next_id );
	$state['next_id']     = $next_id + 1;

	if ( 'top' === $position ) {
		array_unshift( $state['active_days'], $new_day );
	} else {
		$state['active_days'][] = $new_day;
	}
	$state['updated_at'] = wp_date( 'Y-m-d H:i:s' );
	update_option( AHV_ROADMAP_OPTION, $state, false );
	return $new_day;
}

/**
 * Verify either a valid X-Ahv-Team-Key header or logged-in WP admin capability.
 */
function ahvazsite_roadmap_is_authorized( WP_REST_Request $request ) {
	if ( current_user_can( 'manage_options' ) ) {
		return true;
	}
	$key = (string) $request->get_header( 'x-ahv-team-key' );
	if ( '' !== $key && defined( 'AHV_TEAM_KEY_HASH' ) && hash_equals( AHV_TEAM_KEY_HASH, hash( 'sha256', $key ) ) ) {
		return true;
	}
	return false;
}

/**
 * Build REST API response payload.
 */
function ahvazsite_roadmap_api_payload( $state ) {
	$enriched = ahvazsite_roadmap_enrich_days( $state['active_days'] ?? array() );
	return array(
		'today'           => $enriched[0] ?? null,
		'active_days'     => $enriched,
		'active_count'    => count( $enriched ),
		'completed_days'  => array_slice( $state['completed_days'] ?? array(), 0, 15 ),
		'completed_count' => count( $state['completed_days'] ?? array() ),
		'updated_at'      => $state['updated_at'] ?? '',
	);
}

/**
 * Register private team REST API routes for `/wp-json/ahvazsite/v1/roadmap`.
 */
function ahvazsite_register_roadmap_routes() {
	register_rest_route(
		'ahvazsite/v1',
		'/roadmap',
		array(
			array(
				'methods'             => 'GET',
				'callback'            => function ( WP_REST_Request $request ) {
					if ( ! ahvazsite_roadmap_is_authorized( $request ) ) {
						return new WP_REST_Response( array( 'error' => 'Unauthorized team key.' ), 403 );
					}
					$state = ahvazsite_get_roadmap_state();
					$res   = new WP_REST_Response( ahvazsite_roadmap_api_payload( $state ), 200 );
					$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
					return $res;
				},
				'permission_callback' => '__return_true',
			),
			array(
				'methods'             => 'POST',
				'callback'            => function ( WP_REST_Request $request ) {
					if ( ! ahvazsite_roadmap_is_authorized( $request ) ) {
						return new WP_REST_Response( array( 'error' => 'Unauthorized team key.' ), 403 );
					}

					$params = $request->get_json_params();
					if ( ! is_array( $params ) ) {
						$params = $request->get_body_params();
					}

					$action = sanitize_key( (string) ( $params['action'] ?? '' ) );
					$editor = sanitize_text_field( (string) ( $params['editor'] ?? '' ) );

					if ( 'complete' === $action ) {
						$day_id      = absint( $params['day_id'] ?? 0 );
						$summary     = (string) ( $params['summary'] ?? '' );
						$commit_url  = (string) ( $params['commit_url'] ?? '' );
						$next_day    = isset( $params['next_day'] ) && is_array( $params['next_day'] ) ? $params['next_day'] : null;
						$screenshots = isset( $params['screenshots'] ) && is_array( $params['screenshots'] ) ? $params['screenshots'] : array();

						$result = ahvazsite_roadmap_complete_day( $day_id, $editor, $summary, $commit_url, $next_day, $screenshots );
						if ( empty( $result['ok'] ) ) {
							return new WP_REST_Response( array( 'error' => $result['error'] ?? 'FAILED' ), 404 );
						}
						$payload                  = ahvazsite_roadmap_api_payload( $result['state'] );
						$payload['completed_day'] = $result['completed_day'];
						$payload['appended_day']  = $result['appended_day'];
						$res                      = new WP_REST_Response( $payload, 200 );
						$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
						return $res;
					}

					if ( 'upload_screenshot' === $action ) {
						$data_b64 = (string) ( $params['data_base64'] ?? '' );
						$filename = (string) ( $params['filename'] ?? 'shot.png' );
						$caption  = (string) ( $params['caption'] ?? '' );
						$saved    = ahvazsite_roadmap_save_screenshot( $data_b64, $filename, $caption );
						if ( empty( $saved['ok'] ) ) {
							return new WP_REST_Response( array( 'error' => $saved['error'] ?? 'UPLOAD_FAILED' ), 400 );
						}
						$res = new WP_REST_Response( $saved, 200 );
						$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
						return $res;
					}

					if ( 'attach_screenshots' === $action ) {
						$day_id      = absint( $params['day_id'] ?? 0 );
						$screenshots = isset( $params['screenshots'] ) && is_array( $params['screenshots'] ) ? $params['screenshots'] : array();
						$result      = ahvazsite_roadmap_attach_screenshots( $day_id, $screenshots );
						if ( empty( $result['ok'] ) ) {
							return new WP_REST_Response( array( 'error' => $result['error'] ?? 'ATTACH_FAILED' ), 400 );
						}
						$payload                  = ahvazsite_roadmap_api_payload( $result['state'] );
						$payload['completed_day'] = $result['completed_day'];
						$res                      = new WP_REST_Response( $payload, 200 );
						$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
						return $res;
					}

					if ( 'update' === $action ) {
						$day_id = absint( $params['day_id'] ?? 0 );
						$fields = isset( $params['day'] ) && is_array( $params['day'] ) ? $params['day'] : $params;
						$result = ahvazsite_roadmap_update_day( $day_id, $fields );
						if ( empty( $result['ok'] ) ) {
							return new WP_REST_Response( array( 'error' => 'DAY_NOT_FOUND' ), 404 );
						}
						$res = new WP_REST_Response( ahvazsite_roadmap_api_payload( $result['state'] ), 200 );
						$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
						return $res;
					}

					if ( 'add' === $action ) {
						$fields   = isset( $params['day'] ) && is_array( $params['day'] ) ? $params['day'] : $params;
						$position = ( 'top' === ( $params['position'] ?? '' ) ) ? 'top' : 'end';
						$created  = ahvazsite_roadmap_add_custom_day( $fields, $position );
						$payload  = ahvazsite_roadmap_api_payload( ahvazsite_get_roadmap_state() );
						$payload['created_day'] = $created;
						$res      = new WP_REST_Response( $payload, 200 );
						$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
						return $res;
					}

					if ( 'promote' === $action ) {
						$day_id = absint( $params['day_id'] ?? 0 );
						ahvazsite_roadmap_promote_day( $day_id );
						$res = new WP_REST_Response( ahvazsite_roadmap_api_payload( ahvazsite_get_roadmap_state() ), 200 );
						$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
						return $res;
					}

					return new WP_REST_Response( array( 'error' => 'Invalid roadmap action.' ), 400 );
				},
				'permission_callback' => '__return_true',
			),
		)
	);
}
add_action( 'rest_api_init', 'ahvazsite_register_roadmap_routes' );

/**
 * Register WP Admin submenu under "اهواز سایت".
 */
function ahvazsite_roadmap_admin_menu() {
	add_submenu_page(
		'ahvazsite-settings',
		'رودمپ ۷ روزه اهواز سایت',
		'رودمپ اهواز سایت',
		'manage_options',
		'ahvazsite-roadmap',
		'ahvazsite_render_roadmap_page'
	);
}
add_action( 'admin_menu', 'ahvazsite_roadmap_admin_menu', 18 );

/**
 * Handle WP Admin POST actions for the roadmap page.
 */
function ahvazsite_roadmap_handle_admin_post() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Unauthorized' );
	}
	check_admin_referer( 'ahv_roadmap_admin_action', 'ahv_roadmap_nonce' );

	$op     = sanitize_key( $_POST['ahv_roadmap_op'] ?? '' );
	$day_id = absint( $_POST['ahv_day_id'] ?? 0 );
	$notice = 'updated';

	if ( 'complete' === $op ) {
		$editor  = sanitize_text_field( wp_unslash( $_POST['ahv_editor'] ?? '' ) );
		$summary = sanitize_textarea_field( wp_unslash( $_POST['ahv_summary'] ?? '' ) );
		ahvazsite_roadmap_complete_day( $day_id, $editor ?: 'تیم اهواز سایت', $summary );
		$notice = 'completed';
	} elseif ( 'edit' === $op && $day_id > 0 ) {
		$fields = array(
			'title'    => wp_unslash( $_POST['ahv_title'] ?? '' ),
			'category' => wp_unslash( $_POST['ahv_category'] ?? '' ),
			'impact'   => wp_unslash( $_POST['ahv_impact'] ?? '' ),
			'tasks'    => wp_unslash( $_POST['ahv_tasks'] ?? '' ),
			'prompt'   => wp_unslash( $_POST['ahv_prompt'] ?? '' ),
			'source'   => 'manual',
		);
		ahvazsite_roadmap_update_day( $day_id, $fields );
		$notice = 'saved';
	} elseif ( 'promote' === $op && $day_id > 0 ) {
		ahvazsite_roadmap_promote_day( $day_id );
		$notice = 'promoted';
	} elseif ( 'add' === $op ) {
		$position = ( 'top' === ( $_POST['ahv_position'] ?? '' ) ) ? 'top' : 'end';
		$fields   = array(
			'title'    => wp_unslash( $_POST['ahv_title'] ?? '' ),
			'category' => wp_unslash( $_POST['ahv_category'] ?? 'بهبود مستمر' ),
			'impact'   => wp_unslash( $_POST['ahv_impact'] ?? 'بالا' ),
			'tasks'    => wp_unslash( $_POST['ahv_tasks'] ?? '' ),
			'prompt'   => wp_unslash( $_POST['ahv_prompt'] ?? '' ),
			'source'   => 'manual',
		);
		if ( ! empty( trim( (string) $fields['title'] ) ) ) {
			ahvazsite_roadmap_add_custom_day( $fields, $position );
			$notice = 'added';
		}
	}

	wp_safe_redirect( add_query_arg( array( 'page' => 'ahvazsite-roadmap', 'notice' => $notice ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_ahv_roadmap_manage', 'ahvazsite_roadmap_handle_admin_post' );

/**
 * Render WordPress Admin page: "رودمپ اهواز سایت".
 */
function ahvazsite_render_roadmap_page() {
	$state       = ahvazsite_get_roadmap_state();
	$active_days = ahvazsite_roadmap_enrich_days( $state['active_days'] );
	$completed   = $state['completed_days'];
	$today       = $active_days[0] ?? null;
	$upcoming    = array_slice( $active_days, 1 );
	$notice      = sanitize_key( $_GET['notice'] ?? '' );
	$active_tab  = sanitize_key( $_GET['tab'] ?? 'roadmap' );
	if ( ! in_array( $active_tab, array( 'roadmap', 'keywords' ), true ) ) {
		$active_tab = 'roadmap';
	}
	$kw_rows      = function_exists( 'ahvazsite_get_keyword_sheet' ) ? ahvazsite_get_keyword_sheet() : array();
	$kw_conflicts = ( ! empty( $kw_rows ) && function_exists( 'ahvazsite_keyword_sheet_detect_conflicts' ) )
		? ahvazsite_keyword_sheet_detect_conflicts( $kw_rows )['conflicts']
		: array();

	if ( function_exists( 'ahvazsite_render_admin_styles' ) ) {
		ahvazsite_render_admin_styles();
	}
	?>
	<style>
		.ahv-rm-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-top: 18px; }
		.ahv-rm-stat { background: #fff; border: 1px solid #E2EAF6; border-radius: 18px; padding: 16px 20px; box-shadow: 0 8px 22px rgba(7,25,51,0.03); }
		.ahv-rm-stat .k { font-size: 12px; color: #5B6B82; font-weight: 600; }
		.ahv-rm-stat .v { font-size: 20px; font-weight: 800; color: #071933; margin-top: 6px; }
		.ahv-rm-spotlight { background: linear-gradient(180deg, #FFFFFF 0%, #F5F9FF 100%); border: 2px solid #0071E3; border-radius: 22px; padding: 24px; margin-top: 20px; box-shadow: 0 18px 42px rgba(0, 113, 227, 0.10); }
		.ahv-rm-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
		.ahv-rm-pills { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
		.ahv-rm-badge-today { background: #0071E3; color: #fff; padding: 5px 13px; border-radius: 999px; font-size: 12px; font-weight: 700; }
		.ahv-rm-badge-date { background: #EEF4FD; color: #0B2D5C; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
		.ahv-rm-badge-cat { background: #F1F5F9; color: #334155; padding: 5px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
		.ahv-rm-badge-impact { background: #E8F5EE; color: #146C3E; padding: 5px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
		.ahv-rm-title { margin: 14px 0 10px; font-size: 19px; font-weight: 800; color: #071933; line-height: 1.5; }
		.ahv-rm-tasks { margin: 12px 0 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 8px; }
		.ahv-rm-tasks li { display: flex; align-items: flex-start; gap: 9px; font-size: 13.5px; color: #1F2D42; line-height: 1.8; }
		.ahv-rm-check { flex: 0 0 auto; width: 20px; height: 20px; border-radius: 6px; background: #EBF3FE; color: #0071E3; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; margin-top: 3px; }
		.ahv-rm-prompt-box { margin-top: 16px; background: #071933; color: #E8F1FF; border-radius: 16px; padding: 16px 18px; position: relative; }
		.ahv-rm-shots { margin-top: 12px; display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 10px; }
		.ahv-rm-shot-card { border: 1px solid #DCE7F5; border-radius: 14px; background: #F8FBFF; overflow: hidden; cursor: pointer; padding: 0; text-align: right; transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease; }
		.ahv-rm-shot-card:hover { transform: translateY(-2px); border-color: #0071E3; box-shadow: 0 10px 24px rgba(0, 113, 227, 0.12); }
		.ahv-rm-shot-thumb { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; object-position: top center; display: block; background: #EEF4FD; }
		.ahv-rm-shot-cap { padding: 8px 10px; font-size: 11.5px; font-weight: 700; color: #1E293B; line-height: 1.5; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
		.ahv-rm-lightbox { position: fixed; inset: 0; z-index: 100000; background: rgba(7, 25, 51, 0.84); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; padding: 24px; }
		.ahv-rm-lightbox.is-open { display: flex; }
		.ahv-rm-lightbox-inner { position: relative; max-width: 1060px; max-height: 90vh; width: 100%; background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 30px 90px rgba(0,0,0,0.45); display: flex; flex-direction: column; }
		.ahv-rm-lightbox-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 18px; border-bottom: 1px solid #E2EAF6; background: #F8FBFF; }
		.ahv-rm-lightbox-title { font-size: 13.5px; font-weight: 800; color: #071933; }
		.ahv-rm-lightbox-close { border: 0; background: #E2EAF6; color: #071933; width: 32px; height: 32px; border-radius: 999px; cursor: pointer; font-size: 15px; font-weight: 800; }
		.ahv-rm-lightbox-close:hover { background: #0071E3; color: #fff; }
		.ahv-rm-lightbox-body { overflow: auto; padding: 14px; text-align: center; background: #0F172A; }
		.ahv-rm-lightbox-body img { max-width: 100%; max-height: 75vh; height: auto; border-radius: 10px; display: inline-block; }
		.ahv-rm-prompt-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
		.ahv-rm-prompt-head span { font-size: 12px; font-weight: 700; color: #93C5FD; }
		.ahv-rm-prompt-pre { margin: 0; white-space: pre-wrap; font-family: inherit; font-size: 12.8px; line-height: 1.9; color: #F1F6FF; }
		.ahv-copy-btn { background: #0071E3; color: #fff; border: 0; border-radius: 999px; padding: 6px 15px; font-family: inherit; font-size: 12px; font-weight: 700; cursor: pointer; transition: background .15s ease; }
		.ahv-copy-btn:hover { background: #1B84F0; }
		.ahv-copy-btn.copied { background: #16A34A; }
		.ahv-rm-quickbar { margin-top: 16px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; background: #F0F7FF; border: 1px dashed #93C5FD; border-radius: 14px; padding: 12px 16px; font-size: 12.5px; color: #0B2D5C; }
		.ahv-rm-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(460px, 1fr)); gap: 16px; margin-top: 18px; }
		@media (max-width: 782px) { .ahv-rm-grid { grid-template-columns: 1fr; } }
		.ahv-rm-card { background: #fff; border: 1px solid #E2EAF6; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px; transition: border-color .16s ease, box-shadow .16s ease; }
		.ahv-rm-card:hover { border-color: #BFD7F7; box-shadow: 0 12px 28px rgba(7,25,51,0.05); }
		.ahv-rm-card h3 { margin: 10px 0 6px; font-size: 15.5px; font-weight: 800; color: #071933; line-height: 1.6; }
		.ahv-rm-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; padding-top: 12px; border-top: 1px solid #EDF2FA; }
		.ahv-rm-details summary { cursor: pointer; font-size: 12.5px; font-weight: 700; color: #0071E3; user-select: none; }
		.ahv-rm-details[open] summary { margin-bottom: 10px; }
		.ahv-rm-form-box { margin-top: 12px; background: #F8FAFC; border: 1px solid #E2EAF6; border-radius: 14px; padding: 14px; }
		.ahv-rm-hist-item { border: 1px solid #E2EAF6; border-radius: 16px; padding: 15px 18px; background: #FAFBFD; margin-bottom: 10px; }
		.ahv-rm-tabs { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
		.ahv-rm-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 14px; border: 1px solid #DCE7F5; background: #fff; color: #334155; font-size: 13px; font-weight: 800; text-decoration: none; transition: all .15s; }
		.ahv-rm-tab:hover { border-color: #0071E3; color: #0071E3; }
		.ahv-rm-tab.is-active { background: #0071E3; border-color: #0071E3; color: #fff; box-shadow: 0 10px 24px rgba(0, 113, 227, 0.22); }
		.ahv-rm-tab-pill { font-size: 11px; padding: 2px 8px; border-radius: 999px; background: rgba(7,25,51,0.08); }
		.ahv-rm-tab.is-active .ahv-rm-tab-pill { background: rgba(255,255,255,0.22); color: #fff; }
	</style>

	<div class="ahv-admin-wrap">
		<div class="ahv-header">
			<div>
				<h1>رودمپ ۷ روزه و نقشه سئوی اهواز سایت</h1>
				<p>برنامه همیشه به‌روز ۷ روز آینده، گزارش تصویری روزهای تکمیل‌شده و شیت جامع کلمات کلیدی ضدکنیبالیزیشن</p>
			</div>
			<div style="display:flex;flex-wrap:wrap;gap:8px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=ahvazsite-team-sync' ) ); ?>" class="ahv-btn-light" style="background:#fff;color:#071933;">لاگ تیم و گیت‌هاب</a>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener" class="ahv-btn-light" style="background:rgba(255,255,255,0.16);color:#fff;">مشاهده سایت ↖</a>
			</div>
		</div>

		<nav class="ahv-rm-tabs" aria-label="تب‌های رودمپ اهواز سایت">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=ahvazsite-roadmap&tab=roadmap' ) ); ?>" class="ahv-rm-tab <?php echo 'roadmap' === $active_tab ? 'is-active' : ''; ?>">
				<span>برنامه ۷ روزه و تاریخچه تصویری</span>
				<span class="ahv-rm-tab-pill"><?php echo esc_html( ahvazsite_to_persian_digits( count( $active_days ) ) ); ?> روز</span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=ahvazsite-roadmap&tab=keywords' ) ); ?>" class="ahv-rm-tab <?php echo 'keywords' === $active_tab ? 'is-active' : ''; ?>">
				<span>شیت کلمات کلیدی و ضدکنیبالیزیشن</span>
				<span class="ahv-rm-tab-pill"><?php echo esc_html( ahvazsite_to_persian_digits( count( $kw_rows ) ) ); ?> کلمه · <?php echo empty( $kw_conflicts ) ? '۰ تداخل ✓' : ( ahvazsite_to_persian_digits( count( $kw_conflicts ) ) . ' هشدار' ); ?></span>
			</a>
		</nav>

		<?php if ( 'completed' === $notice ) : ?>
			<div class="ahv-toast">✓ روز انتخاب‌شده با موفقیت تکمیل و در تاریخچه ثبت شد و یک روز جدید به انتهای رودمپ ۷ روزه اضافه گردید.</div>
		<?php elseif ( 'saved' === $notice ) : ?>
			<div class="ahv-toast">✓ تغییرات این روز از رودمپ ذخیره شد.</div>
		<?php elseif ( 'added' === $notice ) : ?>
			<div class="ahv-toast">✓ روز جدید با موفقیت به رودمپ اضافه شد.</div>
		<?php elseif ( 'promoted' === $notice ) : ?>
			<div class="ahv-toast">✓ این روز به اولویت اول (امروز) منتقل شد.</div>
		<?php elseif ( 'kw_added' === $notice ) : ?>
			<div class="ahv-toast">✓ کلمه کلیدی جدید به شیت سئو اضافه شد و بررسی کنیبالیزیشن انجام گرفت.</div>
		<?php elseif ( 'kw_updated' === $notice ) : ?>
			<div class="ahv-toast">✓ وضعیت ردیف کلمه کلیدی به‌روزرسانی شد.</div>
		<?php elseif ( 'kw_deleted' === $notice ) : ?>
			<div class="ahv-toast">✓ ردیف انتخاب‌شده از شیت کلمات کلیدی حذف شد.</div>
		<?php endif; ?>

		<?php if ( 'keywords' === $active_tab && function_exists( 'ahvazsite_render_keyword_sheet_panel' ) ) : ?>
			<?php ahvazsite_render_keyword_sheet_panel(); ?>
		<?php else : ?>

		<div class="ahv-rm-stats">
			<div class="ahv-rm-stat">
				<div class="k">افق فعال رودمپ</div>
				<div class="v"><?php echo esc_html( ahvazsite_to_persian_digits( count( $active_days ) ) ); ?> روز پیش‌رو</div>
			</div>
			<div class="ahv-rm-stat">
				<div class="k">روزهای تکمیل‌شده</div>
				<div class="v"><?php echo esc_html( ahvazsite_to_persian_digits( count( $completed ) ) ); ?> روز</div>
			</div>
			<div class="ahv-rm-stat">
				<div class="k">آخرین به‌روزرسانی</div>
				<div class="v" style="font-size:14.5px;margin-top:10px;"><?php echo esc_html( ahvazsite_format_jalali_datetime( $state['updated_at'] ?? '' ) ); ?></div>
			</div>
			<div class="ahv-rm-stat">
				<div class="k">دستور سریع در آنتی‌گرویتی</div>
				<div style="margin-top:8px;">
					<button type="button" class="ahv-copy-btn" data-copy-text="وصل شو و کارای امروز اهواز سایت رو انجام بده">کپی دستور شروع امروز</button>
				</div>
			</div>
		</div>

		<?php if ( $today ) : ?>
			<div class="ahv-rm-spotlight">
				<div class="ahv-rm-top">
					<div class="ahv-rm-pills">
						<span class="ahv-rm-badge-today">★ <?php echo esc_html( $today['relative_label'] ); ?></span>
						<span class="ahv-rm-badge-date"><?php echo esc_html( $today['weekday_fa'] . ' · ' . $today['date_jalali'] ); ?></span>
						<span class="ahv-rm-badge-cat"><?php echo esc_html( $today['category'] ); ?></span>
						<span class="ahv-rm-badge-impact">تاثیر: <?php echo esc_html( $today['impact'] ); ?></span>
					</div>
					<span style="font-size:12px;color:#64748B;font-weight:700;">شناسه روز: #<?php echo esc_html( ahvazsite_to_persian_digits( $today['id'] ) ); ?></span>
				</div>

				<h2 class="ahv-rm-title"><?php echo esc_html( $today['title'] ); ?></h2>

				<ul class="ahv-rm-tasks">
					<?php foreach ( $today['tasks'] as $task ) : ?>
						<li>
							<span class="ahv-rm-check">✓</span>
							<span><?php echo esc_html( $task ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="ahv-rm-prompt-box">
					<div class="ahv-rm-prompt-head">
						<span>پرامپت آماده برای آنتی‌گرویتی (مخصوص کارهای امروز)</span>
						<button type="button" class="ahv-copy-btn" data-copy-target="ahv-prompt-<?php echo esc_attr( $today['id'] ); ?>">کپی پرامپت امروز</button>
					</div>
					<pre class="ahv-rm-prompt-pre" id="ahv-prompt-<?php echo esc_attr( $today['id'] ); ?>"><?php echo esc_html( $today['prompt'] ); ?></pre>
				</div>

				<div class="ahv-rm-quickbar">
					<div>
						<strong>شروع خودکار برای امین، امین پرتابل و پیمان:</strong>
						کافیست به آنتی‌گرویتی بگویید <code>«وصل شو و کارای امروز اهواز سایت رو انجام بده»</code> — آنتی‌گرویتی خودکار همین روز را می‌خواند، اجرا می‌کند، تکمیلش را ثبت می‌کند و یک روز جدید به انتهای لیست ۷ روزه اضافه می‌کند.
					</div>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
						<?php wp_nonce_field( 'ahv_roadmap_admin_action', 'ahv_roadmap_nonce' ); ?>
						<input type="hidden" name="action" value="ahv_roadmap_manage" />
						<input type="hidden" name="ahv_roadmap_op" value="complete" />
						<input type="hidden" name="ahv_day_id" value="<?php echo esc_attr( $today['id'] ); ?>" />
						<select name="ahv_editor" style="min-height:36px;border-radius:10px;border:1px solid #BFD7F7;padding:0 10px;font-family:inherit;font-size:12px;">
							<option value="امین">امین</option>
							<option value="امین پرتابل">امین پرتابل</option>
							<option value="پیمان">پیمان</option>
						</select>
						<button type="submit" class="ahv-btn-primary" style="padding:8px 18px;font-size:12.5px;" onclick="return confirm('این روز به عنوان تکمیل‌شده ثبت شود و یک روز جدید به انتهای رودمپ اضافه گردد؟');">تکمیل امروز و افزودن روز جدید ✓</button>
					</form>
				</div>

				<details class="ahv-rm-details" style="margin-top:14px;">
					<summary>ویرایش تسک‌ها یا پرامپت امروز</summary>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ahv-rm-form-box">
						<?php wp_nonce_field( 'ahv_roadmap_admin_action', 'ahv_roadmap_nonce' ); ?>
						<input type="hidden" name="action" value="ahv_roadmap_manage" />
						<input type="hidden" name="ahv_roadmap_op" value="edit" />
						<input type="hidden" name="ahv_day_id" value="<?php echo esc_attr( $today['id'] ); ?>" />
						<div class="ahv-grid">
							<div class="ahv-field">
								<label>عنوان روز</label>
								<input type="text" name="ahv_title" value="<?php echo esc_attr( $today['title'] ); ?>" required />
							</div>
							<div class="ahv-field">
								<label>دسته‌بندی</label>
								<input type="text" name="ahv_category" value="<?php echo esc_attr( $today['category'] ); ?>" />
							</div>
							<div class="ahv-field">
								<label>میزان تاثیر</label>
								<input type="text" name="ahv_impact" value="<?php echo esc_attr( $today['impact'] ); ?>" />
							</div>
						</div>
						<div class="ahv-field" style="margin-top:12px;">
							<label>لیست تسک‌ها (هر خط یک تسک)</label>
							<textarea rows="4" name="ahv_tasks"><?php echo esc_textarea( implode( "\n", $today['tasks'] ) ); ?></textarea>
						</div>
						<div class="ahv-field" style="margin-top:12px;">
							<label>پرامپت آماده آنتی‌گرویتی</label>
							<textarea rows="4" name="ahv_prompt"><?php echo esc_textarea( $today['prompt'] ); ?></textarea>
						</div>
						<div style="margin-top:12px;">
							<button type="submit" class="ahv-btn-primary" style="padding:8px 20px;font-size:12.5px;">ذخیره تغییرات این روز</button>
						</div>
					</form>
				</details>
			</div>
		<?php endif; ?>

		<div style="margin-top:26px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
			<h2 style="margin:0;font-size:17px;font-weight:800;color:#071933;">برنامه ۶ روز آینده (صف چرخشی ۷ روزه)</h2>
			<span style="font-size:12.5px;color:#5B6B82;">با تکمیل هر روز، صف یک پله جلو می‌آید و یک روز جدید در انتها اضافه می‌شود.</span>
		</div>

		<div class="ahv-rm-grid">
			<?php foreach ( $upcoming as $day ) : ?>
				<div class="ahv-rm-card">
					<div>
						<div class="ahv-rm-top">
							<div class="ahv-rm-pills">
								<span class="ahv-rm-badge-date"><?php echo esc_html( $day['relative_label'] . ' · ' . $day['weekday_fa'] . ' ' . $day['date_jalali'] ); ?></span>
								<span class="ahv-rm-badge-cat"><?php echo esc_html( $day['category'] ); ?></span>
							</div>
							<span style="font-size:11.5px;color:#64748B;">#<?php echo esc_html( ahvazsite_to_persian_digits( $day['id'] ) ); ?></span>
						</div>
						<h3><?php echo esc_html( $day['title'] ); ?></h3>
						<div style="margin-bottom:8px;">
							<span class="ahv-rm-badge-impact">تاثیر: <?php echo esc_html( $day['impact'] ); ?></span>
						</div>
						<ul class="ahv-rm-tasks">
							<?php foreach ( $day['tasks'] as $task ) : ?>
								<li style="font-size:12.8px;">
									<span class="ahv-rm-check" style="width:18px;height:18px;font-size:10px;">•</span>
									<span><?php echo esc_html( $task ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div>
						<details class="ahv-rm-details" style="margin-bottom:10px;">
							<summary>مشاهده و کپی پرامپت آنتی‌گرویتی</summary>
							<div class="ahv-rm-prompt-box" style="margin-top:8px;padding:12px 14px;">
								<div class="ahv-rm-prompt-head">
									<span>پرامپت آماده روز <?php echo esc_html( ahvazsite_to_persian_digits( $day['slot_index'] ) ); ?></span>
									<button type="button" class="ahv-copy-btn" data-copy-target="ahv-prompt-<?php echo esc_attr( $day['id'] ); ?>">کپی پرامپت</button>
								</div>
								<pre class="ahv-rm-prompt-pre" id="ahv-prompt-<?php echo esc_attr( $day['id'] ); ?>"><?php echo esc_html( $day['prompt'] ); ?></pre>
							</div>
						</details>

						<details class="ahv-rm-details" style="margin-bottom:10px;">
							<summary style="color:#475569;">ویرایش این روز</summary>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ahv-rm-form-box">
								<?php wp_nonce_field( 'ahv_roadmap_admin_action', 'ahv_roadmap_nonce' ); ?>
								<input type="hidden" name="action" value="ahv_roadmap_manage" />
								<input type="hidden" name="ahv_roadmap_op" value="edit" />
								<input type="hidden" name="ahv_day_id" value="<?php echo esc_attr( $day['id'] ); ?>" />
								<div class="ahv-field">
									<label>عنوان</label>
									<input type="text" name="ahv_title" value="<?php echo esc_attr( $day['title'] ); ?>" required />
								</div>
								<div class="ahv-grid" style="margin-top:8px;">
									<div class="ahv-field">
										<label>دسته‌بندی</label>
										<input type="text" name="ahv_category" value="<?php echo esc_attr( $day['category'] ); ?>" />
									</div>
									<div class="ahv-field">
										<label>تاثیر</label>
										<input type="text" name="ahv_impact" value="<?php echo esc_attr( $day['impact'] ); ?>" />
									</div>
								</div>
								<div class="ahv-field" style="margin-top:8px;">
									<label>تسک‌ها (هر خط یک مورد)</label>
									<textarea rows="3" name="ahv_tasks"><?php echo esc_textarea( implode( "\n", $day['tasks'] ) ); ?></textarea>
								</div>
								<div class="ahv-field" style="margin-top:8px;">
									<label>پرامپت آنتی‌گرویتی</label>
									<textarea rows="3" name="ahv_prompt"><?php echo esc_textarea( $day['prompt'] ); ?></textarea>
								</div>
								<div style="margin-top:10px;">
									<button type="submit" class="ahv-btn-primary" style="padding:7px 16px;font-size:12px;">ذخیره</button>
								</div>
							</form>
						</details>

						<div class="ahv-rm-actions">
							<button type="button" class="ahv-btn-light" data-copy-target="ahv-prompt-<?php echo esc_attr( $day['id'] ); ?>">کپی پرامپت</button>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;">
								<?php wp_nonce_field( 'ahv_roadmap_admin_action', 'ahv_roadmap_nonce' ); ?>
								<input type="hidden" name="action" value="ahv_roadmap_manage" />
								<input type="hidden" name="ahv_roadmap_op" value="promote" />
								<input type="hidden" name="ahv_day_id" value="<?php echo esc_attr( $day['id'] ); ?>" />
								<button type="submit" class="ahv-btn-light" style="background:#F1F5F9;color:#0F172A;">انتقال به امروز ↑</button>
							</form>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;">
								<?php wp_nonce_field( 'ahv_roadmap_admin_action', 'ahv_roadmap_nonce' ); ?>
								<input type="hidden" name="action" value="ahv_roadmap_manage" />
								<input type="hidden" name="ahv_roadmap_op" value="complete" />
								<input type="hidden" name="ahv_day_id" value="<?php echo esc_attr( $day['id'] ); ?>" />
								<button type="submit" class="ahv-btn-light" style="background:#E8F5EE;color:#146C3E;" onclick="return confirm('این روز تکمیل شود و یک روز جدید به انتهای رودمپ اضافه گردد؟');">تکمیل شد ✓</button>
							</form>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ahv-card" style="margin-top:22px;">
			<details class="ahv-rm-details">
				<summary style="font-size:14px;">+ افزودن دستی یک روز سفارشی جدید به رودمپ</summary>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:14px;">
					<?php wp_nonce_field( 'ahv_roadmap_admin_action', 'ahv_roadmap_nonce' ); ?>
					<input type="hidden" name="action" value="ahv_roadmap_manage" />
					<input type="hidden" name="ahv_roadmap_op" value="add" />
					<div class="ahv-grid">
						<div class="ahv-field">
							<label>عنوان روز جدید *</label>
							<input type="text" name="ahv_title" placeholder="مثلاً: طراحی لندینگ اختصاصی سئو فروشگاهی" required />
						</div>
						<div class="ahv-field">
							<label>دسته‌بندی</label>
							<input type="text" name="ahv_category" value="سئو و محتوا" />
						</div>
						<div class="ahv-field">
							<label>میزان تاثیر</label>
							<input type="text" name="ahv_impact" value="بالا" />
						</div>
						<div class="ahv-field">
							<label>جایگاه در صف</label>
							<select name="ahv_position">
								<option value="end">انتهای صف ۷ روزه</option>
								<option value="top">اولویت اول (امروز)</option>
							</select>
						</div>
					</div>
					<div class="ahv-field" style="margin-top:12px;">
						<label>لیست تسک‌ها (هر خط یک تسک)</label>
						<textarea rows="3" name="ahv_tasks" placeholder="تسک اول&#10;تسک دوم&#10;تسک سوم"></textarea>
					</div>
					<div class="ahv-field" style="margin-top:12px;">
						<label>پرامپت آماده برای آنتی‌گرویتی (اختیاری — در صورت خالی بودن خودکار ساخته می‌شود)</label>
						<textarea rows="3" name="ahv_prompt" placeholder="وصل شو و کارای امروز اهواز سایت رو انجام بده..."></textarea>
					</div>
					<div style="margin-top:14px;">
						<button type="submit" class="ahv-btn-primary" style="padding:9px 22px;font-size:13px;">افزودن به رودمپ</button>
					</div>
				</form>
			</details>
		</div>

		<div class="ahv-card">
			<h2>تاریخچه روزهای تکمیل‌شده (<?php echo esc_html( ahvazsite_to_persian_digits( count( $completed ) ) ); ?> روز)</h2>
			<?php if ( empty( $completed ) ) : ?>
				<p style="color:#64748B;font-size:13px;margin:0;">هنوز روزی از رودمپ تکمیل نشده است. با اولین اجرای «کارای امروز اهواز سایت رو انجام بده»، تاریخچه اینجا ثبت می‌شود.</p>
			<?php else : ?>
				<?php foreach ( array_slice( $completed, 0, 20 ) as $done ) : ?>
					<div class="ahv-rm-hist-item">
						<div class="ahv-rm-top">
							<div class="ahv-rm-pills">
								<span class="ahv-badge-done">✓ تکمیل شد</span>
								<span class="ahv-badge-new"><?php echo esc_html( $done['completed_by'] ?? 'تیم' ); ?></span>
								<span class="ahv-rm-badge-date"><?php echo esc_html( ahvazsite_format_jalali_datetime( $done['completed_at'] ?? '' ) ); ?></span>
								<span class="ahv-rm-badge-cat"><?php echo esc_html( $done['category'] ?? '' ); ?></span>
							</div>
							<?php if ( ! empty( $done['commit_url'] ) ) : ?>
								<a href="<?php echo esc_url( $done['commit_url'] ); ?>" target="_blank" rel="noopener" class="ahv-btn-light" style="background:#071933;color:#fff;">کامیت گیت‌هاب ↖</a>
							<?php endif; ?>
						</div>
						<div style="margin-top:10px;font-size:14.5px;font-weight:800;color:#071933;"><?php echo esc_html( $done['title'] ?? '' ); ?></div>
						<?php if ( ! empty( $done['result_summary'] ) ) : ?>
							<p style="margin:6px 0 0;font-size:12.8px;color:#334155;line-height:1.8;"><?php echo esc_html( $done['result_summary'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $done['screenshots'] ) && is_array( $done['screenshots'] ) ) : ?>
							<div class="ahv-rm-shots">
								<?php foreach ( $done['screenshots'] as $shot ) : ?>
									<?php
									$shot_url = isset( $shot['url'] ) ? (string) $shot['url'] : '';
									$shot_cap = isset( $shot['caption'] ) && '' !== $shot['caption'] ? (string) $shot['caption'] : 'پیش‌نمایش تغییر ثبت‌شده';
									if ( '' === $shot_url ) {
										continue;
									}
									?>
									<button
										type="button"
										class="ahv-rm-shot-card"
										data-ahv-shot-url="<?php echo esc_url( $shot_url ); ?>"
										data-ahv-shot-cap="<?php echo esc_attr( $shot_cap ); ?>"
									>
										<img src="<?php echo esc_url( $shot_url ); ?>" alt="<?php echo esc_attr( $shot_cap ); ?>" loading="lazy" class="ahv-rm-shot-thumb" />
										<div class="ahv-rm-shot-cap" title="<?php echo esc_attr( $shot_cap ); ?>"><?php echo esc_html( $shot_cap ); ?></div>
									</button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</div>

	<div class="ahv-rm-lightbox" id="ahv-rm-lightbox" role="dialog" aria-modal="true" aria-label="پیش‌نمایش اسکرین‌شات">
		<div class="ahv-rm-lightbox-inner">
			<div class="ahv-rm-lightbox-head">
				<span class="ahv-rm-lightbox-title" id="ahv-rm-lightbox-title">پیش‌نمایش</span>
				<button type="button" class="ahv-rm-lightbox-close" id="ahv-rm-lightbox-close" aria-label="بستن">✕</button>
			</div>
			<div class="ahv-rm-lightbox-body">
				<img src="" alt="" id="ahv-rm-lightbox-img" />
			</div>
		</div>
	</div>

	<script>
	(function(){
		function copyText(text, btn) {
			if (!text) return;
			var orig = btn.textContent;
			var done = function() {
				btn.textContent = '✓ کپی شد';
				btn.classList.add('copied');
				setTimeout(function(){
					btn.textContent = orig;
					btn.classList.remove('copied');
				}, 1800);
			};
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(text).then(done).catch(function(){
					var ta = document.createElement('textarea');
					ta.value = text;
					document.body.appendChild(ta);
					ta.select();
					document.execCommand('copy');
					document.body.removeChild(ta);
					done();
				});
			} else {
				var ta = document.createElement('textarea');
				ta.value = text;
				document.body.appendChild(ta);
				ta.select();
				document.execCommand('copy');
				document.body.removeChild(ta);
				done();
			}
		}

		document.querySelectorAll('[data-copy-target]').forEach(function(btn){
			btn.addEventListener('click', function(){
				var el = document.getElementById(btn.getAttribute('data-copy-target'));
				if (el) copyText(el.textContent.trim(), btn);
			});
		});

		document.querySelectorAll('[data-copy-text]').forEach(function(btn){
			btn.addEventListener('click', function(){
				copyText(btn.getAttribute('data-copy-text'), btn);
			});
		});

		var lb = document.getElementById('ahv-rm-lightbox');
		var lbImg = document.getElementById('ahv-rm-lightbox-img');
		var lbTitle = document.getElementById('ahv-rm-lightbox-title');
		var lbClose = document.getElementById('ahv-rm-lightbox-close');
		function closeLb() {
			if (!lb) return;
			lb.classList.remove('is-open');
			if (lbImg) lbImg.src = '';
		}
		document.querySelectorAll('[data-ahv-shot-url]').forEach(function(card){
			card.addEventListener('click', function(){
				if (!lb || !lbImg) return;
				lbImg.src = card.getAttribute('data-ahv-shot-url') || '';
				lbImg.alt = card.getAttribute('data-ahv-shot-cap') || '';
				if (lbTitle) lbTitle.textContent = card.getAttribute('data-ahv-shot-cap') || 'پیش‌نمایش اسکرین‌شات';
				lb.classList.add('is-open');
			});
		});
		if (lbClose) lbClose.addEventListener('click', closeLb);
		if (lb) {
			lb.addEventListener('click', function(e){
				if (e.target === lb) closeLb();
			});
		}
		document.addEventListener('keydown', function(e){
			if (e.key === 'Escape') closeLb();
		});
	})();
	</script>
	<?php
}

/**
 * Add Today's Roadmap Dashboard Widget right next to Team Status Widget.
 */
function ahvazsite_roadmap_dashboard_widget() {
	wp_add_dashboard_widget(
		'ahvazsite_roadmap_today_widget',
		'رودمپ امروز اهواز سایت (۷ روز آینده)',
		function () {
			$state       = ahvazsite_get_roadmap_state();
			$active_days = ahvazsite_roadmap_enrich_days( $state['active_days'] );
			$today       = $active_days[0] ?? null;
			if ( ! $today ) {
				echo '<p>برنامه‌ای ثبت نشده است.</p>';
				return;
			}
			echo '<div style="background:#F5F9FF;border:1px solid #BFD7F7;border-radius:12px;padding:12px 14px;">';
			echo '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;font-size:11.5px;color:#0071E3;font-weight:700;">';
			echo '<span>★ ' . esc_html( $today['relative_label'] . ' · ' . $today['date_jalali'] ) . '</span>';
			echo '<span>' . esc_html( $today['category'] ) . '</span>';
			echo '</div>';
			echo '<div style="font-size:14px;font-weight:800;color:#071933;margin:8px 0;">' . esc_html( $today['title'] ) . '</div>';
			echo '<ul style="margin:6px 0 0;padding:0 16px 0 0;font-size:12px;color:#334155;line-height:1.8;">';
			foreach ( $today['tasks'] as $t ) {
				echo '<li>' . esc_html( $t ) . '</li>';
			}
			echo '</ul>';
			echo '</div>';
			echo '<p style="margin:10px 0 0;font-size:12px;color:#475569;">دستور سریع به آنتی‌گرویتی: <code>وصل شو و کارای امروز اهواز سایت رو انجام بده</code></p>';
			echo '<p style="display:flex;gap:8px;flex-wrap:wrap;margin:10px 0 0;">';
			echo '<a href="' . esc_url( admin_url( 'admin.php?page=ahvazsite-roadmap' ) ) . '" class="button button-primary">مشاهده رودمپ ۷ روزه و پرامپت‌ها</a>';
			echo '</p>';
		}
	);
}
add_action( 'wp_dashboard_setup', 'ahvazsite_roadmap_dashboard_widget' );
