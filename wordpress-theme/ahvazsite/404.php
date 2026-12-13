<?php
/**
 * 404 Not Found Template
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact = ahvazsite_get_contact_info();
?>

<section class="ahv-hero-pattern relative bg-transparent pb-20 pt-32 text-[#071933] sm:pb-28 sm:pt-40">
	<div class="relative z-10 mx-auto max-w-[1240px] px-4 sm:px-6">
		<div class="mx-auto max-w-2xl rounded-[28px] border border-[#071933]/[0.08] bg-white/95 p-8 text-center shadow-[0_24px_60px_rgba(7,25,51,0.06)] backdrop-blur-sm sm:p-12">
			<span class="inline-flex items-center rounded-full bg-[#EBF3FE] px-4 py-1.5 text-[12px] font-bold text-[#0071E3]">
				خطای ۴۰۴
			</span>

			<div class="mt-5 text-[64px] font-extrabold leading-none tracking-tight text-[#071933] tabular-persian sm:text-[84px]">
				۴۰۴
			</div>

			<h1 class="mt-4 text-[22px] font-bold leading-snug text-[#071933] sm:text-[28px]">
				صفحه مورد نظر پیدا نشد
			</h1>

			<p class="mx-auto mt-3 max-w-md text-[14.5px] leading-[1.9] text-[#42526E]">
				ممکن است نشانی صفحه تغییر کرده باشد، حذف شده باشد یا آدرس را اشتباه وارد کرده باشید.
			</p>

			<div class="mt-8 flex flex-wrap items-center justify-center gap-3">
				<a
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					class="ahv-magnetic inline-flex min-h-[48px] items-center justify-center gap-2 rounded-full bg-[#0071E3] px-6 text-[13.5px] font-bold text-white shadow-[0_12px_28px_rgba(0,113,227,0.25)] transition-colors hover:bg-[#071933]"
				>
					<span>بازگشت به صفحه اصلی</span>
					<span aria-hidden="true">←</span>
				</a>
				<button
					type="button"
					data-open-consult
					class="inline-flex min-h-[48px] cursor-pointer items-center justify-center rounded-full border border-[#071933]/15 bg-white px-5 text-[13.5px] font-semibold text-[#071933] transition-colors hover:border-[#071933]/40"
				>
					درخواست مشاوره
				</button>
				<a
					href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
					class="inline-flex min-h-[48px] items-center justify-center gap-1.5 rounded-full border border-[#071933]/15 bg-[#F7FAFF] px-5 text-[13.5px] font-semibold text-[#071933] transition-colors hover:border-[#0071E3]/40"
				>
					<span dir="ltr"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
