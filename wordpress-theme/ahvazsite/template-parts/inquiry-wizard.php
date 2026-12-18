<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wiz_args    = isset( $args ) && is_array( $args ) ? $args : array();
$is_compact  = ! empty( $wiz_args['compact'] );
$is_simple   = ! empty( $wiz_args['simple'] );
$success_msg = ! empty( $wiz_args['success_msg'] ) ? $wiz_args['success_msg'] : 'درخواست شما ثبت شد؛ به‌زودی با شما تماس می‌گیریم.';
$card_class  = ! empty( $wiz_args['card_class'] ) ? $wiz_args['card_class'] : 'mt-6 rounded-[24px] border border-[#071933]/10 bg-white/95 p-6 shadow-[0_14px_40px_rgba(7,25,51,0.04)] sm:p-8';
$grid_cols_1 = $is_compact ? 'grid grid-cols-1 gap-3 sm:grid-cols-2' : 'grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4';
$page_title  = get_the_title() ?: 'لندینگ';
$page_url    = get_permalink() ?: home_url( '/' );
$contact     = function_exists( 'ahvazsite_get_contact_info' ) ? ahvazsite_get_contact_info() : array(
	'phoneDisplay' => '061-91012391',
	'phoneHref'    => 'tel:06191012391',
	'workingHours' => 'شنبه تا چهارشنبه، ۹ تا ۱۷',
);
?>
<div id="inline-contact-box" class="<?php echo esc_attr( $card_class ); ?>">
	<?php if ( $is_simple ) : ?>
		<div data-consult-form-wrap>
			<form data-inquiry-form novalidate>
				<input type="hidden" id="inline-service" name="service" value="<?php echo esc_attr( $page_title ); ?>" />
				<input type="hidden" id="inline-brief" name="brief" value="<?php echo esc_attr( 'درخواست مشاوره از صفحه: ' . $page_title ); ?>" />
				<input type="hidden" name="page_url" value="<?php echo esc_url( $page_url ); ?>" />
				<input type="hidden" name="page_title" value="<?php echo esc_attr( $page_title ); ?>" />

				<div class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end">
					<div class="sm:col-span-4">
						<label for="inline-name" class="mb-1.5 block text-[12px] font-semibold text-[#071933]">نام و نام خانوادگی *</label>
						<input id="inline-name" name="name" type="text" required placeholder="نام یا نام مجموعه" class="min-h-[48px] w-full rounded-xl border border-[#071933]/12 bg-[#F7FAFF] px-4 text-[13px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none" />
					</div>
					<div class="sm:col-span-4">
						<label for="inline-contact" class="mb-1.5 block text-[12px] font-semibold text-[#071933]">شماره تماس *</label>
						<input id="inline-contact" name="contact" type="text" dir="ltr" required placeholder="0916..." class="min-h-[48px] w-full rounded-xl border border-[#071933]/12 bg-[#F7FAFF] px-4 text-right text-[13px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none" />
					</div>
					<div class="sm:col-span-4">
						<button type="submit" class="min-h-[48px] w-full cursor-pointer rounded-xl bg-[#0071E3] px-5 text-[13.5px] font-bold text-white transition-colors hover:bg-[#005BB5]">
							درخواست مشاوره رایگان
						</button>
					</div>
				</div>

				<p data-form-error class="mt-3 hidden rounded-xl bg-red-50 px-3 py-2 text-[12px] font-medium text-red-700"></p>
			</form>
		</div>
	<?php else : ?>
	<div data-consult-form-wrap data-lp-wizard>
		<div class="mb-6">
			<div class="flex items-center justify-between gap-2 text-[12px] font-semibold text-[#6E6E73]">
				<div class="flex items-center gap-4">
					<button type="button" data-wizard-nav="1" class="cursor-pointer font-bold text-[#0071E3]">۱. نوع پروژه</button>
					<button type="button" data-wizard-nav="2" class="cursor-pointer text-[#6E6E73] transition-colors hover:text-[#071933]">۲. بودجه و زمان</button>
					<button type="button" data-wizard-nav="3" class="cursor-pointer text-[#6E6E73] transition-colors hover:text-[#071933]">۳. تماس</button>
				</div>
				<span data-wizard-counter class="tabular-persian">گام ۱ از ۳</span>
			</div>
			<div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-[#EBF3FE]">
				<div data-wizard-bar class="h-full w-1/3 rounded-full bg-[#0071E3] transition-all duration-300"></div>
			</div>
		</div>

		<form data-inquiry-form novalidate>
			<input type="hidden" id="inline-service" name="service" value="طراحی سایت" />
			<input type="hidden" id="inline-brief" name="brief" value="سایت شرکتی" />

			<div data-wizard-pane="1">
				<div class="<?php echo esc_attr( $grid_cols_1 ); ?>">
					<button type="button" data-wizard-type="سایت شرکتی" class="ahv-lp-wizard-opt is-active cursor-pointer rounded-2xl border border-[#0071E3] bg-[#F4F8FF] p-4 text-right transition-all hover:border-[#0071E3]">
						<span class="block text-[14px] font-bold text-[#071933]">سایت شرکتی</span>
						<span class="mt-1 block text-[12px] text-[#6E6E73]">معرفی برند و خدمات</span>
					</button>
					<button type="button" data-wizard-type="فروشگاه اینترنتی" class="ahv-lp-wizard-opt cursor-pointer rounded-2xl border border-[#071933]/10 bg-[#F7FAFF] p-4 text-right transition-all hover:border-[#0071E3]">
						<span class="block text-[14px] font-bold text-[#071933]">فروشگاه اینترنتی</span>
						<span class="mt-1 block text-[12px] text-[#6E6E73]">فروش آنلاین و درگاه</span>
					</button>
					<button type="button" data-wizard-type="خدماتی و نوبت‌دهی" class="ahv-lp-wizard-opt cursor-pointer rounded-2xl border border-[#071933]/10 bg-[#F7FAFF] p-4 text-right transition-all hover:border-[#0071E3]">
						<span class="block text-[14px] font-bold text-[#071933]">خدماتی و نوبت‌دهی</span>
						<span class="mt-1 block text-[12px] text-[#6E6E73]">رزرو وقت و جذب لید</span>
					</button>
					<button type="button" data-wizard-type="اپلیکیشن یا سئو" class="ahv-lp-wizard-opt cursor-pointer rounded-2xl border border-[#071933]/10 bg-[#F7FAFF] p-4 text-right transition-all hover:border-[#0071E3]">
						<span class="block text-[14px] font-bold text-[#071933]">اپلیکیشن، سئو یا اختصاصی</span>
						<span class="mt-1 block text-[12px] text-[#6E6E73]">رشد ترافیک و امکانات ویژه</span>
					</button>
				</div>
			</div>

			<div data-wizard-pane="2" class="hidden">
				<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
					<div>
						<div class="mb-2 text-[12.5px] font-semibold text-[#071933]">بودجه تقریبی</div>
						<div class="flex flex-wrap gap-2">
							<button type="button" data-wizard-budget="تا ۲۰ میلیون" class="ahv-lp-matcher-pill is-active">تا ۲۰ میلیون</button>
							<button type="button" data-wizard-budget="۲۰ تا ۴۰ میلیون" class="ahv-lp-matcher-pill">۲۰ تا ۴۰ میلیون</button>
							<button type="button" data-wizard-budget="بالای ۴۰ میلیون" class="ahv-lp-matcher-pill">بالای ۴۰ میلیون</button>
							<button type="button" data-wizard-budget="نیاز به مشاوره" class="ahv-lp-matcher-pill">نیاز به مشاوره</button>
						</div>
					</div>
					<div>
						<div class="mb-2 text-[12.5px] font-semibold text-[#071933]">زمان تحویل</div>
						<div class="flex flex-wrap gap-2">
							<button type="button" data-wizard-time="فوری (زیر ۲ هفته)" class="ahv-lp-matcher-pill">فوری (زیر ۲ هفته)</button>
							<button type="button" data-wizard-time="عادی (۳ تا ۵ هفته)" class="ahv-lp-matcher-pill is-active">عادی (۳ تا ۵ هفته)</button>
							<button type="button" data-wizard-time="انعطاف‌پذیر" class="ahv-lp-matcher-pill">انعطاف‌پذیر</button>
						</div>
					</div>
				</div>
				<div class="mt-6 flex items-center justify-between gap-3">
					<button type="button" data-wizard-prev="1" class="cursor-pointer rounded-xl border border-[#071933]/15 px-4 py-2.5 text-[13px] font-semibold text-[#42526E] hover:border-[#071933]/40">
						مرحله قبل
					</button>
					<button type="button" data-wizard-next="3" class="cursor-pointer rounded-xl bg-[#0071E3] px-6 py-2.5 text-[13px] font-bold text-white hover:bg-[#005BB5]">
						ادامه ←
					</button>
				</div>
			</div>

			<div data-wizard-pane="3" class="hidden">
				<div class="mb-4 inline-flex items-center gap-2 rounded-full bg-[#F4F8FF] px-3.5 py-1.5 text-[12px] font-semibold text-[#071933]">
					<span class="ahv-lp-dot-green"></span>
					<span data-wizard-summary>سایت شرکتی · تا ۲۰ میلیون · عادی (۳ تا ۵ هفته)</span>
				</div>

				<?php if ( $is_compact ) : ?>
					<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
						<div>
							<label for="inline-name" class="mb-1.5 block text-[12px] font-semibold text-[#071933]">نام یا برند *</label>
							<input id="inline-name" name="name" type="text" required placeholder="نام و نام خانوادگی" class="min-h-[48px] w-full rounded-xl border border-[#071933]/12 bg-[#F7FAFF] px-4 text-[13px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none" />
						</div>
						<div>
							<label for="inline-contact" class="mb-1.5 block text-[12px] font-semibold text-[#071933]">شماره تماس *</label>
							<input id="inline-contact" name="contact" type="text" dir="ltr" required placeholder="0916..." class="min-h-[48px] w-full rounded-xl border border-[#071933]/12 bg-[#F7FAFF] px-4 text-right text-[13px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none" />
						</div>
						<div class="flex gap-2 sm:col-span-2">
							<button type="button" data-wizard-prev="2" class="min-h-[48px] cursor-pointer rounded-xl border border-[#071933]/15 px-5 text-[13px] font-semibold text-[#42526E] hover:border-[#071933]/40">
								قبلی
							</button>
							<button type="submit" class="min-h-[48px] flex-1 cursor-pointer rounded-xl bg-[#0071E3] px-5 text-[13.5px] font-bold text-white transition-colors hover:bg-[#005BB5]">
								ثبت درخواست
							</button>
						</div>
					</div>
				<?php else : ?>
					<div class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end">
						<div class="sm:col-span-4">
							<label for="inline-name" class="mb-1.5 block text-[12px] font-semibold text-[#071933]">نام یا برند *</label>
							<input id="inline-name" name="name" type="text" required placeholder="نام و نام خانوادگی" class="min-h-[48px] w-full rounded-xl border border-[#071933]/12 bg-[#F7FAFF] px-4 text-[13px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none" />
						</div>
						<div class="sm:col-span-4">
							<label for="inline-contact" class="mb-1.5 block text-[12px] font-semibold text-[#071933]">شماره تماس *</label>
							<input id="inline-contact" name="contact" type="text" dir="ltr" required placeholder="0916..." class="min-h-[48px] w-full rounded-xl border border-[#071933]/12 bg-[#F7FAFF] px-4 text-right text-[13px] text-[#071933] focus:border-[#0071E3] focus:bg-white focus:outline-none" />
						</div>
						<div class="flex gap-2 sm:col-span-4">
							<button type="button" data-wizard-prev="2" class="min-h-[48px] cursor-pointer rounded-xl border border-[#071933]/15 px-4 text-[13px] font-semibold text-[#42526E] hover:border-[#071933]/40">
								قبلی
							</button>
							<button type="submit" class="min-h-[48px] flex-1 cursor-pointer rounded-xl bg-[#0071E3] px-5 text-[13.5px] font-bold text-white transition-colors hover:bg-[#005BB5]">
								ثبت درخواست
							</button>
						</div>
					</div>
				<?php endif; ?>
				<p data-form-error role="alert" class="mt-2 hidden text-[12px] font-medium text-red-600"></p>
			</div>
		</form>
	</div>
	<?php endif; ?>

	<div data-consult-success class="hidden py-5 text-center">
		<div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#ECFDF5] text-[#146C3E]">
			<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="ahv-check-path" d="M5 13l4 4L19 7"/></svg>
		</div>
		<div class="mt-3 text-[16px] font-bold text-[#071933]">درخواست شما با موفقیت ثبت شد</div>
		<p class="mx-auto mt-1.5 max-w-md text-[13px] leading-[1.8] text-[#42526E]">
			<?php echo esc_html( $success_msg ); ?>
		</p>
		<div class="mt-3 inline-flex flex-wrap items-center justify-center gap-2 rounded-full border border-[#0071E3]/15 bg-[#F4F8FF] px-4 py-1.5 text-[12px] font-semibold text-[#0B2D5C]">
			<span class="h-2 w-2 rounded-full bg-[#146C3E]" aria-hidden="true"></span>
			<span>پاسخگویی معمولاً زیر ۲ ساعت در ساعات کاری (<?php echo esc_html( $contact['workingHours'] ); ?>)</span>
		</div>
		<div class="mt-5 flex flex-col items-center justify-center gap-2.5 sm:flex-row">
			<a
				href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
				class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-full bg-[#0071E3] px-5 text-[13px] font-bold text-white transition-colors hover:bg-[#005BB5] sm:w-auto"
			>
				<span>تماس مستقیم:</span>
				<span dir="ltr"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
			</a>
			<button
				type="button"
				data-reset-inquiry
				class="inline-flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-full border border-[#071933]/15 bg-white px-5 text-[12.5px] font-bold text-[#42526E] transition-colors hover:border-[#071933]/35 hover:text-[#071933] sm:w-auto"
			>
				ثبت درخواست جدید
			</button>
		</div>
	</div>
</div>
