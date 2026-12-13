<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact  = ahvazsite_get_contact_info();
$services = ahvazsite_get_services();
?>
</main>

<footer class="bg-transparent pb-10 pt-8 text-[#071933]">
	<div class="mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
			<div class="rounded-[26px] border border-[#071933]/[0.08] bg-white/90 p-7 shadow-[0_18px_48px_rgba(7,25,51,0.05)] backdrop-blur-md sm:p-9 lg:col-span-7">
				<div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
					<div>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center">
							<img src="<?php echo ahvazsite_img( 'logo.png' ); ?>" alt="<?php echo esc_attr( $contact['brandFa'] ); ?>" width="130" height="32" loading="lazy" decoding="async" class="h-8 w-auto object-contain" />
						</a>
						<p class="mt-4 text-[13px] leading-[1.85] text-[#42526E]">
							استودیوی طراحی وب‌سایت، اپلیکیشن و سئو در اهواز با بیش از ۱۰ سال سابقه فعالیت کنار کسب‌وکارهای پیشرو.
						</p>
						<p class="mt-3 text-[13px] leading-[1.8] text-[#42526E]"><?php echo esc_html( $contact['address'] ); ?></p>
						<p class="mt-1 text-[12px] text-[#6E6E73]"><?php echo esc_html( $contact['workingHours'] ); ?></p>
					</div>
					<div>
						<div class="text-[12px] font-bold text-[#0071E3]">دسترسی سریع</div>
						<div class="mt-4 grid grid-cols-2 gap-2.5 text-[13px] font-medium text-[#42526E]">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#0071E3]">صفحه اصلی</a>
							<a href="<?php echo esc_url( home_url( '/website-design-pricing/' ) ); ?>" class="hover:text-[#0071E3]">تعرفه طراحی سایت</a>
							<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="hover:text-[#0071E3]">نمونه‌کارها</a>
							<a href="<?php echo esc_url( ahvazsite_posts_url() ); ?>" class="hover:text-[#0071E3]">مقالات و راهنما</a>
							<a href="<?php echo esc_url( home_url( '/#calculator' ) ); ?>" class="hover:text-[#0071E3]">محاسبه‌گر هزینه</a>
							<a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="hover:text-[#0071E3]">خدمات</a>
							<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="hover:text-[#0071E3]">درباره ما</a>
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="hover:text-[#0071E3]">تماس با ما</a>
						</div>
					</div>
				</div>
			</div>

			<div class="flex flex-col justify-between rounded-[26px] bg-gradient-to-br from-[#071933] via-[#0B2D5C] to-[#0071E3] p-7 text-white shadow-[0_20px_50px_rgba(0,113,227,0.18)] sm:p-9 lg:col-span-5">
				<div>
					<span class="inline-block rounded-full bg-white/15 px-3 py-1 text-[11px] font-medium">ارتباط مستقیم</span>
					<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" dir="ltr" class="mt-4 block text-right text-[26px] font-bold tracking-tight text-white hover:text-[#93C5FD]"><?php echo esc_html( $contact['phoneDisplay'] ); ?></a>
					<a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>" dir="ltr" class="mt-1 block text-right text-[14px] text-white/80 hover:text-white"><?php echo esc_html( $contact['email'] ); ?></a>
				</div>
				<div class="mt-6 flex flex-wrap items-center gap-2.5">
					<button type="button" data-open-consult class="ahv-btn-shimmer min-h-[44px] cursor-pointer rounded-full bg-white px-5 text-[13px] font-bold text-[#071933] hover:bg-[#F0F6FF]">درخواست مشاوره</button>
					<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" class="inline-flex min-h-[44px] items-center rounded-full border border-white/30 px-4 text-[13px] font-medium text-white hover:bg-white/15">تماس مستقیم ↗</a>
				</div>
			</div>
		</div>

		<div class="mt-4 flex flex-col items-center justify-between gap-2 rounded-2xl border border-[#071933]/[0.07] bg-white/80 px-6 py-3.5 text-[12px] text-[#6E6E73] backdrop-blur-sm sm:flex-row">
			<span>© ۱۴۰۴ استودیوی طراحی و مهندسی دیجیتال اهواز سایت</span>
			<span dir="ltr">AHVAZSITE · 10+ YEARS</span>
		</div>
	</div>
</footer>

<div dir="ltr" class="fixed bottom-4 left-4 z-40 flex flex-col items-start sm:bottom-6 sm:left-6">
	<div dir="rtl" data-fastcall-menu class="ahv-pop-menu absolute bottom-full left-0 mb-3 hidden w-64 rounded-2xl border border-[#071933]/10 bg-white/95 p-3 text-[#071933] shadow-[0_20px_50px_rgba(7,25,51,0.18)] backdrop-blur-xl">
		<div class="mb-2 flex items-center justify-between border-b border-[#071933]/[0.07] pb-2 text-[11px]">
			<span class="font-bold text-[#071933]">ارتباط فوری</span>
			<span data-studio-status class="font-medium text-[#0071E3]">آماده پاسخگویی</span>
		</div>
		<div class="space-y-1.5 text-[12px]">
			<a href="<?php echo esc_attr( $contact['phoneHref'] ); ?>" class="flex items-center justify-between rounded-xl bg-[#F4F8FF] px-3 py-2 font-bold text-[#071933] hover:bg-[#E5EFFD]">
				<span>تماس مستقیم</span>
				<span dir="ltr"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
			</a>
			<button type="button" data-open-consult class="flex w-full cursor-pointer items-center justify-between rounded-xl bg-[#0066CC] px-3 py-2 font-bold text-white hover:bg-[#005BB5]">
				<span>ثبت درخواست مشاوره</span>
				<span>←</span>
			</button>
		</div>
	</div>

	<button
		type="button"
		dir="rtl"
		data-fastcall-toggle
		aria-expanded="false"
		aria-label="تماس سریع با اهواز سایت"
		class="ahv-magnetic inline-flex min-h-[48px] cursor-pointer items-center gap-2.5 rounded-full bg-gradient-to-l from-[#071933] to-[#0071E3] px-4 py-2.5 text-[13px] font-bold text-white shadow-[0_14px_34px_rgba(0,113,227,0.38)] hover:-translate-y-0.5 sm:px-5"
	>
		<span class="flex h-7 w-7 items-center justify-center rounded-full bg-white/20">
			<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
			</svg>
		</span>
		<span>تماس سریع</span>
		<span dir="ltr" class="hidden border-r border-white/25 pr-2.5 sm:inline"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
	</button>
</div>

<div
	id="ahvazsite-consult-modal"
	role="dialog"
	aria-modal="true"
	aria-labelledby="consult-modal-title"
	class="ahv-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/60 p-3 backdrop-blur-sm sm:p-4"
>
	<div class="ahv-modal-card relative my-auto w-full max-w-lg max-h-[calc(100dvh-1.5rem)] overflow-y-auto rounded-[24px] bg-white p-5 text-[#071933] shadow-[0_32px_90px_rgba(0,0,0,0.35)] sm:max-h-[calc(100dvh-2rem)] sm:rounded-[28px] sm:p-8">
		<button
			type="button"
			data-close-consult
			aria-label="بستن پنجره مشاوره"
			class="absolute left-4 top-4 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#F4F8FF] text-[#071933] hover:bg-black/10 sm:left-5 sm:top-5"
		>
			✕
		</button>

		<div data-consult-form-wrap>
			<p class="text-[12px] font-bold text-[#0071E3]">شروع همکاری با اهواز سایت</p>
			<h2 id="consult-modal-title" class="mt-1 text-[22px] font-bold text-[#071933]">
				درخواست مشاوره رایگان پروژه
			</h2>
			<p class="mt-1.5 text-[13px] text-[#42526E]">
				اطلاعات تماس خود را وارد کنید تا در اولین فرصت با شما تماس بگیریم.
			</p>

			<form data-inquiry-form class="mt-6 space-y-4" novalidate>
				<div>
					<label for="modal-name" class="mb-1.5 block text-[12px] font-medium text-[#071933]">نام و نام خانوادگی *</label>
					<input id="modal-name" name="name" type="text" required placeholder="مثلاً: علی رضایی" class="min-h-[44px] w-full rounded-xl border border-[#071933]/10 bg-[#F7FAFF] px-4 text-[14px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none" />
				</div>
				<div>
					<label for="modal-contact" class="mb-1.5 block text-[12px] font-medium text-[#071933]">شماره تماس یا ایمیل *</label>
					<input id="modal-contact" name="contact" type="text" dir="ltr" required placeholder="09161234567" class="min-h-[44px] w-full rounded-xl border border-[#071933]/10 bg-[#F7FAFF] px-4 text-right text-[14px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none" />
				</div>
				<div>
					<label for="modal-service" class="mb-1.5 block text-[12px] font-medium text-[#071933]">حوزه پروژه</label>
					<select id="modal-service" name="service" class="min-h-[44px] w-full rounded-xl border border-[#071933]/10 bg-[#F7FAFF] px-4 py-2 text-[14px] leading-normal text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none">
						<?php foreach ( $services as $svc ) : ?>
							<option value="<?php echo esc_attr( $svc['shortTitle'] ); ?>"><?php echo esc_html( $svc['shortTitle'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="modal-brief" class="mb-1.5 block text-[12px] font-medium text-[#071933]">توضیح کوتاه پروژه *</label>
					<textarea id="modal-brief" name="brief" rows="3" required placeholder="طراحی سایت، فروشگاه اینترنتی، اپلیکیشن یا سئو..." class="w-full rounded-xl border border-[#071933]/10 bg-[#F7FAFF] p-4 text-[14px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none"></textarea>
				</div>
				<p data-form-error role="alert" class="hidden text-[13px] font-medium text-red-600"></p>
				<button type="submit" class="min-h-[48px] w-full cursor-pointer rounded-full bg-[#0066CC] px-6 text-[14px] font-bold text-white transition-colors hover:bg-[#005BB5]">
					ثبت درخواست مشاوره
				</button>
			</form>
		</div>

		<div data-consult-success class="hidden py-8 text-center">
			<div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#0071E3]/10 text-[#0071E3] text-[22px] font-bold">✓</div>
			<h3 class="mt-4 text-[20px] font-bold text-[#071933]">درخواست شما ثبت شد</h3>
			<p class="mt-2 text-[13px] text-[#42526E]">کارشناسان اهواز سایت در کوتاه‌ترین زمان با شما تماس می‌گیرند.</p>
			<button type="button" data-close-consult class="mt-6 min-h-[42px] cursor-pointer rounded-full bg-[#071933] px-6 text-[13px] font-medium text-white">بستن</button>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
