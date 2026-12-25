<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact  = ahvazsite_get_contact_info();
$services = ahvazsite_get_services();
?>

<section class="relative overflow-hidden bg-transparent pb-12 pt-28 text-[#071933] sm:pb-14 sm:pt-32 lg:pt-36">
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
					<span class="font-bold text-[#0066CC]" aria-current="page">تماس با ما</span>
				</nav>

				<h1 class="mt-5 text-[23px] font-bold leading-[1.35] tracking-tight text-[#071933] sm:text-[32px] lg:text-[38px]">
					بیایید درباره ایده و پروژه بعدی شما گفتگو کنیم
				</h1>

				<p class="mt-4 max-w-2xl text-[15px] leading-[1.9] text-[#42526E] md:text-[16px]">
					تیم اهواز سایت با بیش از ۱۰ سال تجربه در طراحی وب‌سایت اختصاصی، راه‌اندازی فروشگاه آنلاین و سئو، آماده ارائه مشاوره شفاف و فنی به شماست.
				</p>

				<div class="mt-7 flex flex-wrap items-center gap-4 text-[12px] font-medium text-[#42526E]">
					<span class="inline-flex items-center gap-1.5">
						<span class="h-2 w-2 rounded-full bg-[#0071E3]"></span>
						مشاوره فنی و برآورد شفاف
					</span>
					<span class="inline-flex items-center gap-1.5">
						<span class="h-2 w-2 rounded-full bg-[#146C3E]"></span>
						پاسخگویی سریع در ساعات کاری
					</span>
				</div>
			</div>

			<div class="lg:col-span-5">
				<div class="ahv-contact-photo-card">
					<div class="ahv-contact-photo-frame">
						<img
							src="<?php echo ahvazsite_img( 'contact_studio.jpg' ); ?>"
							alt="فضای مشاوره و طراحی استودیو اهواز سایت"
							width="960"
							height="720"
							fetchpriority="high"
							decoding="async"
							class="ahv-contact-photo-img"
						/>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="py-10 md:py-16">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
			<div class="space-y-4 lg:col-span-5">
				<div data-reveal class="ahv-reveal ahv-sheen-card flex items-center justify-between rounded-[24px] border border-[#071933]/[0.07] bg-white/90 p-6 shadow-xs backdrop-blur-sm hover:-translate-y-1 hover:border-[#0071E3]/30 hover:shadow-md">
					<div>
						<div class="text-[12px] text-[#42526E]">تلفن دفتر مرکزی</div>
						<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" dir="ltr" class="mt-1 block text-right text-[20px] font-bold text-[#071933] hover:text-[#0071E3]">
							<?php echo esc_html( $contact['phoneDisplay'] ); ?>
						</a>
					</div>
					<button type="button" data-copy-text="<?php echo esc_attr( $contact['phoneDisplay'] ); ?>" class="cursor-pointer rounded-xl bg-[#F4F8FF] px-3 py-2 text-[11px] font-bold text-[#0066CC] hover:bg-[#E5EFFD]">کپی</button>
				</div>

				<div data-reveal data-reveal-delay="70" class="ahv-reveal ahv-sheen-card flex items-center justify-between rounded-[24px] border border-[#071933]/[0.07] bg-white/90 p-6 shadow-xs backdrop-blur-sm hover:-translate-y-1 hover:border-[#0071E3]/30 hover:shadow-md">
					<div>
						<div class="text-[12px] text-[#42526E]">ایمیل مستقیم</div>
						<a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>" dir="ltr" class="mt-1 block text-right text-[16px] font-bold text-[#071933] hover:text-[#0066CC]">
							<?php echo esc_html( $contact['email'] ); ?>
						</a>
					</div>
					<button type="button" data-copy-text="<?php echo esc_attr( $contact['email'] ); ?>" class="cursor-pointer rounded-xl bg-[#F4F8FF] px-3 py-2 text-[11px] font-bold text-[#0066CC] hover:bg-[#E5EFFD]">کپی</button>
				</div>

				<div data-reveal data-reveal-delay="140" class="ahv-reveal ahv-sheen-card rounded-[24px] border border-[#071933]/[0.07] bg-white/90 p-6 shadow-xs backdrop-blur-sm hover:-translate-y-1 hover:border-[#0071E3]/30 hover:shadow-md">
					<div class="text-[12px] text-[#42526E]">نشانی دفتر مدیریت</div>
					<p class="mt-1 text-[14px] font-medium leading-[1.8] text-[#071933]"><?php echo esc_html( $contact['address'] ); ?></p>
					<a href="<?php echo esc_url( home_url( '/web-design-kianpars-ahvaz/' ) ); ?>" class="mt-2.5 inline-flex items-center text-[12px] font-bold text-[#0066CC] hover:underline">
						اطلاعات مشاوره حضوری طراحی سایت در کیانپارس ←
					</a>
				</div>

				<div data-reveal data-reveal-delay="210" class="ahv-reveal ahv-sheen-card rounded-[24px] border border-[#071933]/[0.07] bg-white/90 p-6 shadow-xs backdrop-blur-sm hover:-translate-y-1 hover:border-[#0071E3]/30 hover:shadow-md">
					<div class="text-[12px] text-[#42526E]">ساعات پاسخگویی</div>
					<p class="mt-1 text-[14px] font-medium text-[#071933]"><?php echo esc_html( $contact['workingHours'] ); ?></p>
				</div>
			</div>

			<div id="contact-form-section" class="lg:col-span-7">
				<?php
				get_template_part(
					'template-parts/inquiry-wizard',
					null,
					array(
						'compact'     => true,
						'card_class'  => 'rounded-[24px] border border-[#071933]/[0.08] bg-white/95 px-4 py-6 shadow-[0_24px_70px_rgba(7,25,51,0.08)] backdrop-blur-md sm:rounded-[28px] sm:p-10',
						'success_msg' => 'درخواست مشاوره شما ثبت شد؛ کارشناسان اهواز سایت در کوتاه‌ترین زمان با شما تماس می‌گیرند.',
					)
				);
				?>

				<div role="region" aria-label="تعهدات مشاوره و اجرای اهواز سایت" class="mt-5 grid grid-cols-1 gap-3 rounded-[22px] border border-[#071933]/[0.07] bg-white/90 p-5 shadow-xs sm:grid-cols-2 sm:gap-4 sm:p-6">
					<div class="flex items-start gap-2.5">
						<span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[11px] font-bold text-[#0066CC]" aria-hidden="true">✓</span>
						<div>
							<div class="text-[13px] font-bold text-[#071933]">۱۰+ سال سابقه در اهواز</div>
							<p class="mt-0.5 text-[12px] leading-[1.6] text-[#42526E]">تیم مستقر در کیانپارس با امکان جلسه حضوری</p>
						</div>
					</div>
					<div class="flex items-start gap-2.5">
						<span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[11px] font-bold text-[#0071E3]" aria-hidden="true">✓</span>
						<div>
							<div class="text-[13px] font-bold text-[#071933]">قرارداد مکتوب و برآورد شفاف</div>
							<p class="mt-0.5 text-[12px] leading-[1.6] text-[#42526E]">اعلام دقیق هزینه و زمان تحویل پیش از شروع</p>
						</div>
					</div>
					<div class="flex items-start gap-2.5">
						<span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[11px] font-bold text-[#0071E3]" aria-hidden="true">✓</span>
						<div>
							<div class="text-[13px] font-bold text-[#071933]">پشتیبانی واقعی پس از تحویل</div>
							<p class="mt-0.5 text-[12px] leading-[1.6] text-[#42526E]">آموزش کار با پنل و همراهی فنی مستمر</p>
						</div>
					</div>
					<div class="flex items-start gap-2.5">
						<span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#EBF3FE] text-[11px] font-bold text-[#0071E3]" aria-hidden="true">✓</span>
						<div>
							<div class="text-[13px] font-bold text-[#071933]">مالکیت کامل دامنه و سایت</div>
							<p class="mt-0.5 text-[12px] leading-[1.6] text-[#42526E]">تحویل دسترسی کامل هاست، دامنه و سورس پروژه</p>
						</div>
					</div>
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
					<div class="ahv-seo-prose mt-14 rounded-[24px] border border-[#071933]/[0.07] bg-white/90 p-8 leading-[1.9] text-[#42526E]">
						<?php the_content(); ?>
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
