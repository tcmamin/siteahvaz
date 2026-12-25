<?php
/**
 * Template Name: طراحی سایت در کیانپارس اهواز
 * Template Post Type: page
 *
 * Hyper-local geo landing page targeting Row #12 of the Master Keyword Sheet
 * (`/web-design-kianpars-ahvaz/`): in-person consultation at AhvazSite's Kianpars
 * studio, NAP consistency, local Ahvaz portfolios, and zero cannibalization with `/`.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact = ahvazsite_get_contact_info();
$faqs    = function_exists( 'ahvazsite_get_kianpars_faqs' ) ? ahvazsite_get_kianpars_faqs() : array();

$get_pf = static function ( $post_id, $fallback_img, $fallback_title, $tag ) {
	$p = get_post( $post_id );
	if ( $p && 'publish' === $p->post_status ) {
		$thumb = get_the_post_thumbnail_url( $p->ID, 'medium_large' );
		return array(
			'tag'   => $tag,
			'title' => get_the_title( $p->ID ),
			'url'   => get_permalink( $p->ID ),
			'img'   => $thumb ?: $fallback_img,
		);
	}
	return array(
		'tag'   => $tag,
		'title' => $fallback_title,
		'url'   => home_url( '/portfolio/' ),
		'img'   => $fallback_img,
	);
};

$local_samples = array(
	$get_pf( 3007, ahvazsite_img( 'contact_studio.jpg' ), 'سایت دندانپزشکی و نوبت‌دهی دکتر نادر کاظم‌زاده', 'مطب و کلینیک پزشکی' ),
	$get_pf( 2974, ahvazsite_img( 'lp_web_engineering.jpg' ), 'پلتفرم فروش آنلاین طلا | خلیلاوی گلد', 'فروشگاه لوکس و آنلاین' ),
	$get_pf( 2600, ahvazsite_img( 'lp_web_showcase.jpg' ), 'وب‌سایت معماری و مجتمع لیلیان پارک', 'برند و دفتر مهندسی' ),
);

$kianpars_benefits = array(
	array(
		'tag'   => 'حضور واقعی و قابل پیگیری',
		'title' => 'جلسه حضوری در دفتر نبش خیابان ۱ شرقی کیانپارس',
		'desc'  => 'پیش از شروع پروژه در دفتر اهواز سایت کنار هم می‌نشینیم، نیاز واقعی کسب‌وکارتان را تحلیل می‌کنیم، نمونه‌کارهای زنده را می‌بینید و قرارداد مکتوب می‌بندید.',
	),
	array(
		'tag'   => 'شناخت بازار محلی',
		'title' => 'متناسب با مخاطب مطب‌ها و برندهای کیانپارس',
		'desc'  => 'مشتریان مطب‌های پزشکی و زیبایی، فروشگاه‌های بلوار چمران، کافه‌ها و دفاتر بازرگانی کیانپارس توقع ظاهر تمیز، پرستیژ بالا و سرعت بازشدن فوری در موبایل دارند.',
	),
	array(
		'tag'   => 'استاندارد فنی گوگل',
		'title' => 'سرعت زیر ۱ ثانیه و آمادگی کامل برای سئوی محلی',
		'desc'  => 'تمام وب‌سایت‌ها با کدنویسی سبک، اسکیما LocalBusiness، هماهنگی دقیق NAP (نام، آدرس و تلفن) و اتصال به گوگل مپ و سرچ کنسول تحویل داده می‌شوند.',
	),
	array(
		'tag'   => 'همراهی پس از تحویل',
		'title' => 'آموزش مستقیم پرسنل و پشتیبانی پایدار',
		'desc'  => 'به جای رها کردن سایت بعد از تسویه، مدیریت پنل را به خودتان یا ادمین مجموعه آموزش می‌دهیم و برای توسعه، امنیت و سئوی مداوم در دسترس هستیم.',
	),
);

$kianpars_sectors = array(
	array(
		'title' => 'پزشکان، دندانپزشکان و کلینیک‌های زیبایی کیانپارس',
		'desc'  => 'نوبت‌دهی آنلاین با یادآور پیامکی، گالری قبل و بعد، معرفی نظام پزشکی و سئو روی اسم پزشک و خدمات تخصصی.',
		'link'  => home_url( '/dental-website-design-ahvaz/' ),
		'cta'   => 'مشاهده صفحه تخصصی دندانپزشکی ←',
	),
	array(
		'title' => 'فروشگاه‌ها، مزون‌ها و طلا و جواهر بلوار چمران و وهابی',
		'desc'  => 'فروشگاه اینترنتی سریع با درگاه بانکی، ورود پیامکی OTP، آماده‌سازی اینماد و خروجی استاندارد برای ترب و ایمالز.',
		'link'  => home_url( '/ecommerce-website-design-ahvaz/' ),
		'cta'   => 'راهنمای سایت فروشگاهی در اهواز ←',
	),
	array(
		'title' => 'شرکت‌های بازرگانی، نفتی، املاک و دفاتر مهندسی',
		'desc'  => 'وب‌سایت رسمی و دوزبانه (فارسی/انگلیسی یا عربی) با معرفی پروژه، کاتالوگ آنلاین و دریافت سریع استعلام.',
		'link'  => home_url( '/corporate-industrial-website-design-ahvaz/' ),
		'cta'   => 'راهنمای سایت شرکتی و صنعتی ←',
	),
);
?>

<!-- 1. LOCAL HERO + KIANPARS OFFICE NAP FRAME -->
<section id="kianpars-hero" class="ahv-hero-pattern relative bg-transparent pb-10 pt-28 text-[#071933] sm:pb-12 sm:pt-32 lg:pt-36">
	<div class="relative z-10 mx-auto max-w-[1240px] px-4 sm:px-6">
		<nav aria-label="مسیر صفحه" class="inline-flex max-w-full items-center gap-1.5 overflow-x-auto whitespace-nowrap rounded-full border border-[#071933]/10 bg-white/90 px-3.5 py-1 text-[12px] text-[#42526E] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-[#0066CC]">صفحه اصلی</a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="transition-colors hover:text-[#0066CC]">دفتر اهواز</a>
			<span aria-hidden="true">/</span>
			<span class="font-bold text-[#0066CC]" aria-current="page">طراحی سایت در کیانپارس اهواز</span>
		</nav>

		<div class="mt-6 grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
			<div class="lg:col-span-6">
				<span class="inline-flex items-center gap-2 rounded-full border border-[#0066CC]/20 bg-white/95 px-3.5 py-1 text-[12px] font-bold text-[#0066CC] shadow-xs">
					دفتر حضوری: <?php echo esc_html( $contact['address'] ); ?>
				</span>

				<h1 class="mt-4 text-[25px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[34px] lg:text-[40px]">
					طراحی سایت در کیانپارس اهواز
				</h1>

				<p class="mt-4 text-[14.5px] leading-[1.9] text-[#42526E] sm:text-[15.5px]">
					اگر به دنبال یک تیم طراحی وب‌سایت و سئو مستقر در کیانپارس هستید که بتوانید حضوری درباره جزئیات پروژه صحبت کنید، قرارداد شفاف ببندید و سایتی پرسرعت و قابل اتکا تحویل بگیرید، استودیوی اهواز سایت با بیش از ۱۰ سال سابقه در نبش خیابان ۱ شرقی کیانپارس کنار کسب‌وکار شماست.
				</p>

				<div class="mt-7 flex flex-wrap items-center gap-3">
					<a
						href="#kianpars-inquiry"
						class="ahv-btn-shimmer ahv-magnetic inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#0066CC] px-6 text-[13.5px] font-bold text-white shadow-[0_12px_28px_rgba(0,102,204,0.28)] transition-colors hover:bg-[#071933]"
					>
						رزرو جلسه مشاوره حضوری ←
					</a>
					<a
						href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
						class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-full border border-[#071933]/14 bg-white/95 px-5 text-[13.5px] font-bold text-[#071933] transition-colors hover:border-[#0066CC] hover:text-[#0066CC]"
					>
						<span>تماس مستقیم:</span>
						<span dir="ltr" class="tabular-persian"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
					</a>
				</div>

				<div class="mt-7 grid grid-cols-3 gap-2.5 sm:max-w-lg">
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="tabular-persian text-[16px] font-extrabold text-[#0066CC]">۱۰+ سال</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">سابقه مستقر در اهواز</div>
					</div>
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="tabular-persian text-[16px] font-extrabold text-[#071933]">۱۰۰/۱۰۰</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">استاندارد سرعت گوگل</div>
					</div>
					<div class="rounded-2xl border border-[#071933]/[0.08] bg-white/90 px-3.5 py-3 shadow-xs">
						<div class="text-[16px] font-extrabold text-[#0066CC]">حضوری</div>
						<div class="mt-0.5 text-[11.5px] font-medium text-[#42526E]">مشاوره در کیانپارس</div>
					</div>
				</div>
			</div>

			<div class="lg:col-span-6">
				<div class="relative mx-auto w-full max-w-[560px]">
					<div class="overflow-hidden rounded-[26px] border border-[#071933]/10 bg-white/95 p-3 shadow-[0_26px_65px_rgba(7,25,51,0.11)] sm:p-4">
						<img
							src="<?php echo ahvazsite_img( 'contact_studio.jpg' ); ?>"
							alt="دفتر طراحی سایت و مشاوره حضوری اهواز سایت در کیانپارس اهواز"
							width="960"
							height="640"
							fetchpriority="high"
							decoding="async"
							class="aspect-[16/10] h-auto w-full rounded-[18px] object-cover"
						/>
						<div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-2xl bg-[#F4F8FF] px-4 py-3 text-[12px]">
							<div>
								<span class="block text-[11px] font-bold text-[#0066CC]">آدرس رسمی دفتر (NAP تاییدشده)</span>
								<span class="font-bold text-[#071933]"><?php echo esc_html( $contact['address'] ); ?></span>
							</div>
							<span class="tabular-persian rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#42526E] shadow-xs">
								<?php echo esc_html( $contact['workingHours'] ); ?>
							</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 2. WHY A LOCAL KIANPARS STUDIO (4 CARDS) -->
<section id="kianpars-benefits" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal flex flex-col items-start justify-between gap-3 md:flex-row md:items-end">
			<div>
				<p class="text-[12px] font-bold text-[#0066CC]">مزیت همکاری با استودیوی مستقر در کیانپارس</p>
				<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[28px]">
					چرا کسب‌وکارهای کیانپارس اهواز سایت را برای طراحی سایت انتخاب می‌کنند؟
				</h2>
			</div>
			<p class="max-w-md text-[13px] leading-[1.8] text-[#42526E]">
				ترکیب دسترسی حضوری و پاسخگویی شفاف با استاندارد فنی روز برای کسب‌وکارهای جدی منطقه کیانپارس و اهواز.
			</p>
		</div>

		<div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $kianpars_benefits as $idx => $item ) : ?>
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

<!-- 3. LOCAL SECTORS IN KIANPARS -->
<section id="kianpars-sectors" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">راهکار متناسب با هر صنف در کیانپارس</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[28px]">
				چه کسب‌وکارهایی در کیانپارس بیشترین بازگشت سرمایه را از سایت می‌گیرند؟
			</h2>
		</div>

		<div class="mt-7 grid grid-cols-1 gap-5 md:grid-cols-3">
			<?php foreach ( $kianpars_sectors as $s_idx => $sec ) : ?>
				<div data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $s_idx * 70 ) ); ?>" class="ahv-reveal flex flex-col justify-between rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_12px_34px_rgba(7,25,51,0.04)]">
					<div>
						<h3 class="text-[16.5px] font-bold leading-snug text-[#071933]">
							<?php echo esc_html( $sec['title'] ); ?>
						</h3>
						<p class="mt-2.5 text-[13px] leading-[1.85] text-[#42526E]">
							<?php echo esc_html( $sec['desc'] ); ?>
						</p>
					</div>
					<a href="<?php echo esc_url( $sec['link'] ); ?>" class="mt-5 inline-flex items-center text-[13px] font-bold text-[#0066CC] hover:underline">
						<?php echo esc_html( $sec['cta'] ); ?>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 4. REAL AHVAZ PORTFOLIO PROOF (3 LIVE PROJECTS) -->
<section id="kianpars-portfolio" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal flex flex-wrap items-end justify-between gap-3">
			<div>
				<p class="text-[12px] font-bold text-[#0066CC]">پروژه‌های اجراشده برای برندها و متخصصان اهواز</p>
				<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
					بخشی از نمونه‌کارهای بومی اهواز سایت
				</h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="inline-flex min-h-[40px] items-center rounded-full bg-[#EBF3FE] px-4 text-[12.5px] font-bold text-[#0066CC] transition-colors hover:bg-[#0066CC] hover:text-white">
				مشاهده همه نمونه‌کارها ←
			</a>
		</div>

		<div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ( $local_samples as $p_idx => $pf ) : ?>
				<article data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $p_idx * 70 ) ); ?>" class="ahv-reveal ahv-pr-card-lift group flex flex-col overflow-hidden rounded-[22px] border border-[#071933]/[0.08] bg-white/95 shadow-[0_12px_34px_rgba(7,25,51,0.04)] hover:border-[#0066CC]/35">
					<a href="<?php echo esc_url( $pf['url'] ); ?>" aria-label="<?php echo esc_attr( $pf['title'] ); ?>" class="relative block aspect-[16/10] overflow-hidden bg-[#F4F8FF]">
						<img
							src="<?php echo esc_url( $pf['img'] ); ?>"
							alt="<?php echo esc_attr( $pf['title'] ); ?>"
							width="768"
							height="480"
							loading="lazy"
							decoding="async"
							class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
						/>
						<span class="pointer-events-none absolute right-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-[#0066CC]">
							<?php echo esc_html( $pf['tag'] ); ?>
						</span>
					</a>
					<div class="flex flex-1 items-center justify-between gap-3 px-4 py-3.5">
						<h3 class="line-clamp-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">
							<a href="<?php echo esc_url( $pf['url'] ); ?>"><?php echo esc_html( $pf['title'] ); ?></a>
						</h3>
						<a href="<?php echo esc_url( $pf['url'] ); ?>" aria-label="<?php echo esc_attr( 'بررسی پروژه: ' . $pf['title'] ); ?>" class="shrink-0 text-[12.5px] font-bold text-[#0066CC]">
							بررسی ←
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 5. DARK NAVY OFFICIAL OFFICE & NAP CARD -->
<section id="kianpars-office" class="bg-transparent py-8 md:py-12">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="ahv-cta-pattern relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#071933] via-[#0B2650] to-[#0E3A7A] p-6 text-white shadow-[0_26px_70px_rgba(7,25,51,0.22)] sm:p-10">
			<div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
				<div class="lg:col-span-7">
					<span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-[11.5px] font-bold text-white">
						اطلاعات رسمی دفتر مرکزی (NAP)
					</span>
					<h2 class="mt-4 text-[21px] font-bold leading-[1.4] text-white sm:text-[28px]">
						برای جلسه مشاوره حضوری طراحی سایت در کیانپارس هماهنگ کنید
					</h2>
					<p class="mt-3 text-[13.5px] leading-[1.9] text-white/90 sm:text-[14.5px]">
						قبل از شروع پروژه می‌توانید به‌صورت حضوری در دفتر کیانپارس یا تلفنی با تیم فنی اهواز سایت مشورت کنید و برآورد دقیق هزینه (از ۲۵ تا ۹۹ میلیون تومان در ۳ قسط) و زمان تحویل را همان روز دریافت نمایید.
					</p>
					<div class="mt-6 flex flex-wrap items-center gap-3">
						<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" class="ahv-btn-shimmer inline-flex min-h-[46px] items-center justify-center gap-2 rounded-full bg-white px-5 text-[13px] font-bold text-[#071933] transition-colors hover:bg-[#EBF3FE]">
							<span>تماس با دفتر کیانپارس:</span>
							<span dir="ltr" class="tabular-persian"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
						</a>
						<a href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>" class="inline-flex min-h-[46px] items-center justify-center rounded-full border border-white/30 px-5 text-[13px] font-bold text-white transition-colors hover:bg-white/15">
							مشاهده جدول تعرفه‌ها ←
						</a>
					</div>
				</div>

				<div class="lg:col-span-5">
					<div class="space-y-3 rounded-[22px] border border-white/15 bg-white/[0.08] p-5 backdrop-blur-sm">
						<div class="flex items-start justify-between gap-3 border-b border-white/12 pb-3">
							<div>
								<div class="text-[11px] font-bold text-[#93C5FD]">نشانی دقیق دفتر</div>
								<div class="mt-1 text-[13.5px] font-bold text-white"><?php echo esc_html( $contact['address'] ); ?></div>
							</div>
							<button type="button" data-copy-text="<?php echo esc_attr( $contact['address'] ); ?>" class="shrink-0 cursor-pointer rounded-xl bg-white/15 px-3 py-1.5 text-[11px] font-bold text-white hover:bg-white/25">کپی آدرس</button>
						</div>
						<div class="flex items-center justify-between gap-3 border-b border-white/12 pb-3">
							<div>
								<div class="text-[11px] font-bold text-[#93C5FD]">تلفن ثابت دفتر</div>
								<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" dir="ltr" class="mt-1 block text-right text-[15px] font-bold text-white hover:underline"><?php echo esc_html( $contact['phoneDisplay'] ); ?></a>
							</div>
							<span class="tabular-persian text-[12px] text-white/90"><?php echo esc_html( $contact['workingHours'] ); ?></span>
						</div>
						<div class="flex items-center justify-between gap-3">
							<div>
								<div class="text-[11px] font-bold text-[#93C5FD]">ایمیل رسمی</div>
								<a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>" dir="ltr" class="mt-1 block text-right text-[13.5px] font-medium text-white/95 hover:underline"><?php echo esc_html( $contact['email'] ); ?></a>
							</div>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="text-[12px] font-bold text-[#BAE6FD] hover:underline">صفحه تماس ←</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 6. KIANPARS LOCAL FAQ ACCORDION (SYNCED WITH FAQPage JSON-LD) -->
<?php if ( ! empty( $faqs ) ) : ?>
<section id="kianpars-faq" class="bg-transparent py-8 md:py-10">
	<div class="mx-auto max-w-[820px] px-4 sm:px-6">
		<div data-reveal class="ahv-reveal text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">پرسش‌های رایج درباره جلسه حضوری و سفارش در کیانپارس</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
				سوالات متداول طراحی سایت در کیانپارس اهواز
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
<section id="kianpars-inquiry" class="scroll-mt-24 bg-transparent py-6">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="mb-5 text-center">
			<p class="text-[12px] font-bold text-[#0066CC]">هماهنگی سریع جلسه حضوری یا تلفنی</p>
			<h2 class="mt-1 text-[20px] font-bold text-[#071933] sm:text-[26px]">
				ثبت درخواست مشاوره طراحی سایت در کیانپارس
			</h2>
		</div>
		<?php
		get_template_part(
			'template-parts/inquiry-wizard',
			null,
			array(
				'card_class'  => 'rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_14px_38px_rgba(7,25,51,0.04)] sm:p-8',
				'success_msg' => 'درخواست مشاوره شما ثبت شد؛ همکاران ما در دفتر کیانپارس اهواز سایت به‌زودی برای هماهنگی جلسه با شما تماس می‌گیرند.',
			)
		);
		?>
	</div>
</section>

<!-- 8. INTERNAL CLUSTER LINKS (UPWARD TO PILLAR `/` + LOCAL GUIDES) -->
<section id="kianpars-links" class="bg-transparent pb-14 pt-6">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="rounded-[24px] border border-[#071933]/[0.08] bg-white/95 p-6 shadow-[0_12px_34px_rgba(7,25,51,0.04)] sm:p-8">
			<h2 class="text-[17px] font-bold text-[#071933] sm:text-[20px]">
				مسیرهای مرتبط برای رشد آنلاین کسب‌وکارهای اهواز
			</h2>
			<p class="mt-2 text-[13.5px] leading-[1.9] text-[#42526E]">
				برای بررسی خدمات جامع <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-bold text-[#0066CC] underline underline-offset-4">طراحی سایت در اهواز</a>، جدول شفاف هزینه‌ها و روش دیده‌شدن در نقشه گوگل، صفحات زیر را ببینید:
			</p>
			<div class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-3">
				<a href="<?php echo esc_url( home_url( '/google-maps-local-seo-ahvaz/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">سئوی محلی و نقشه</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">ثبت کسب‌وکار در گوگل مپ اهواز ←</div>
				</a>
				<a href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">برآورد دقیق هزینه</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">تعرفه و پکیج‌های طراحی سایت ۱۴۰۵ ←</div>
				</a>
				<a href="<?php echo esc_url( home_url( '/local-seo-ahvaz-business-growth/' ) ); ?>" class="group rounded-2xl border border-[#071933]/[0.08] bg-[#F7FAFF] p-4 transition-colors hover:border-[#0066CC]/40">
					<span class="text-[11px] font-bold text-[#0066CC]">رتبه اول گوگل</span>
					<div class="mt-1 text-[14px] font-bold text-[#071933] group-hover:text-[#0066CC]">سئو سایت در اهواز و جذب مشتری ←</div>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
