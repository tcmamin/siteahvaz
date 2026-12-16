<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ahvazsite_register_lead_cpt() {
	register_post_type(
		'ahvazsite_lead',
		array(
			'labels'       => array(
				'name'          => 'درخواست‌های مشاوره',
				'singular_name' => 'درخواست مشاوره',
			),
			'public'       => false,
			'show_ui'      => false,
			'supports'     => array( 'title', 'editor' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'ahvazsite_register_lead_cpt' );

function ahvazsite_admin_menu() {
	$new_count = count(
		get_posts(
			array(
				'post_type'      => 'ahvazsite_lead',
				'posts_per_page' => 99,
				'fields'         => 'ids',
				'meta_key'       => '_lead_status',
				'meta_value'     => 'new',
			)
		)
	);

	$badge = $new_count > 0
		? ' <span class="awaiting-mod">' . esc_html( (string) $new_count ) . '</span>'
		: '';

	add_menu_page(
		'تنظیمات اهواز سایت',
		'اهواز سایت' . $badge,
		'manage_options',
		'ahvazsite-settings',
		'ahvazsite_render_settings_page',
		'dashicons-layout',
		3
	);

	add_submenu_page(
		'ahvazsite-settings',
		'تنظیمات قالب',
		'تنظیمات قالب',
		'manage_options',
		'ahvazsite-settings',
		'ahvazsite_render_settings_page'
	);

	add_submenu_page(
		'ahvazsite-settings',
		'درخواست‌های مشاوره',
		'درخواست‌ها' . $badge,
		'manage_options',
		'ahvazsite-leads',
		'ahvazsite_render_leads_page'
	);
}
add_action( 'admin_menu', 'ahvazsite_admin_menu' );

function ahvazsite_admin_assets( $hook ) {
	if ( strpos( $hook, 'ahvazsite' ) === false ) {
		return;
	}
	wp_enqueue_media();
	$fonts_path = get_template_directory() . '/assets/fonts.css';
	if ( file_exists( $fonts_path ) ) {
		wp_enqueue_style(
			'ahvazsite-admin-fonts',
			get_template_directory_uri() . '/assets/fonts.css',
			array(),
			(string) filemtime( $fonts_path )
		);
	}
}
add_action( 'admin_enqueue_scripts', 'ahvazsite_admin_assets' );

function ahvazsite_save_settings_handler() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Unauthorized' );
	}
	check_admin_referer( 'ahvazsite_save_settings_action', 'ahvazsite_settings_nonce' );

	$raw = isset( $_POST['ahvazsite'] ) && is_array( $_POST['ahvazsite'] ) ? wp_unslash( $_POST['ahvazsite'] ) : array();

	$clean = array(
		'brandFa'         => sanitize_text_field( $raw['brandFa'] ?? 'اهواز سایت' ),
		'phoneDisplay'    => sanitize_text_field( $raw['phoneDisplay'] ?? '061-91012391' ),
		'email'           => sanitize_email( $raw['email'] ?? 'info@ahvazsite.ir' ),
		'address'         => sanitize_text_field( $raw['address'] ?? 'اهواز، کیانپارس، نبش خیابان ۱ شرقی' ),
		'workingHours'    => sanitize_text_field( $raw['workingHours'] ?? 'شنبه تا چهارشنبه، ۹ تا ۱۷' ),
		'heroBadge'       => sanitize_text_field( $raw['heroBadge'] ?? '' ),
		'heroTitle'       => sanitize_text_field( $raw['heroTitle'] ?? '' ),
		'heroSubtitle'    => sanitize_textarea_field( $raw['heroSubtitle'] ?? '' ),
		'ctaBannerTitle'  => sanitize_text_field( $raw['ctaBannerTitle'] ?? '' ),
		'ctaBannerDesc'   => sanitize_textarea_field( $raw['ctaBannerDesc'] ?? '' ),
		'aboutImageMain'  => esc_url_raw( $raw['aboutImageMain'] ?? '' ),
		'aboutImageDetail'=> esc_url_raw( $raw['aboutImageDetail'] ?? '' ),
		'calcWebBase'      => max( 1, floatval( $raw['calcWebBase'] ?? 10 ) ),
		'calcSeoBase'      => max( 1, floatval( $raw['calcSeoBase'] ?? 8 ) ),
		'calcMobileBase'   => max( 1, floatval( $raw['calcMobileBase'] ?? 22 ) ),
		'calcSupportBase'  => max( 1, floatval( $raw['calcSupportBase'] ?? 4 ) ),
		'seoBoxEnabled'    => ! empty( $raw['seoBoxEnabled'] ) ? '1' : '0',
		'seoBoxHeadingTag' => in_array( ( $raw['seoBoxHeadingTag'] ?? 'h2' ), array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $raw['seoBoxHeadingTag'] : 'h2',
		'seoBoxTitle'      => sanitize_text_field( $raw['seoBoxTitle'] ?? '' ),
		'seoBoxContent'    => wp_kses_post( $raw['seoBoxContent'] ?? '' ),
		'smsEnabled'       => ! empty( $raw['smsEnabled'] ) ? '1' : '0',
		'smsUsername'      => sanitize_text_field( $raw['smsUsername'] ?? '' ),
		'smsPassword'      => sanitize_text_field( $raw['smsPassword'] ?? '' ),
		'smsPatternId'        => sanitize_text_field( $raw['smsPatternId'] ?? '' ),
		'smsAdminMobiles'     => sanitize_textarea_field( $raw['smsAdminMobiles'] ?? '' ),
		'recaptchaEnabled'    => ! empty( $raw['recaptchaEnabled'] ) ? '1' : '0',
		'recaptchaVersion'    => in_array( ( $raw['recaptchaVersion'] ?? 'v3' ), array( 'v3', 'v2' ), true ) ? $raw['recaptchaVersion'] : 'v3',
		'recaptchaSiteKey'    => sanitize_text_field( $raw['recaptchaSiteKey'] ?? '' ),
		'recaptchaSecretKey'  => sanitize_text_field( $raw['recaptchaSecretKey'] ?? '' ),
		'recaptchaEnableForms'=> ! empty( $raw['recaptchaEnableForms'] ) ? '1' : '0',
		'recaptchaEnableLogin'=> ! empty( $raw['recaptchaEnableLogin'] ) ? '1' : '0',
		'recaptchaMinScore'   => in_array( (string) ( $raw['recaptchaMinScore'] ?? '0.5' ), array( '0.3', '0.5', '0.7' ), true ) ? (string) $raw['recaptchaMinScore'] : '0.5',
		'recaptchaFailOpen'   => ! empty( $raw['recaptchaFailOpen'] ) ? '1' : '0',
	);

	if ( isset( $raw['services'] ) && is_array( $raw['services'] ) ) {
		$clean['services'] = array();
		foreach ( $raw['services'] as $sid => $sdata ) {
			$clean['services'][ sanitize_key( $sid ) ] = array(
				'shortTitle'  => sanitize_text_field( $sdata['shortTitle'] ?? '' ),
				'description' => sanitize_textarea_field( $sdata['description'] ?? '' ),
			);
		}
	}

	if ( isset( $raw['faqs'] ) && is_array( $raw['faqs'] ) ) {
		$clean['faqs'] = array();
		foreach ( $raw['faqs'] as $f ) {
			$q = sanitize_text_field( $f['q'] ?? '' );
			$a = sanitize_textarea_field( $f['a'] ?? '' );
			if ( ! empty( $q ) && ! empty( $a ) ) {
				$clean['faqs'][] = array( 'q' => $q, 'a' => $a );
			}
		}
	}

	update_option( 'ahvazsite_options', $clean );
	wp_safe_redirect( add_query_arg( array( 'page' => 'ahvazsite-settings', 'saved' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_ahvazsite_save_settings', 'ahvazsite_save_settings_handler' );

function ahvazsite_lead_action_handler() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Unauthorized' );
	}
	check_admin_referer( 'ahvazsite_lead_action' );

	$lead_id = isset( $_GET['lead_id'] ) ? absint( $_GET['lead_id'] ) : 0;
	$op      = isset( $_GET['op'] ) ? sanitize_key( $_GET['op'] ) : '';

	if ( $lead_id && get_post_type( $lead_id ) === 'ahvazsite_lead' ) {
		if ( 'done' === $op ) {
			update_post_meta( $lead_id, '_lead_status', 'done' );
		} elseif ( 'new' === $op ) {
			update_post_meta( $lead_id, '_lead_status', 'new' );
		} elseif ( 'delete' === $op ) {
			wp_delete_post( $lead_id, true );
		}
	}

	wp_safe_redirect( admin_url( 'admin.php?page=ahvazsite-leads' ) );
	exit;
}
add_action( 'admin_post_ahvazsite_lead_action', 'ahvazsite_lead_action_handler' );

function ahvazsite_render_admin_styles() {
	?>
	<style>
		.ahv-admin-wrap { font-family: 'IRANSansFaNum', Tahoma, sans-serif; max-width: 1120px; margin: 24px auto; direction: rtl; color: #071933; }
		.ahv-header { background: linear-gradient(135deg, #071933 0%, #0B2D5C 55%, #0071E3 100%); color: #fff; border-radius: 22px; padding: 26px 30px; display: flex; align-items: center; justify-content: space-between; gap: 16px; box-shadow: 0 18px 40px rgba(7,25,51,0.14); }
		.ahv-header h1 { color: #fff; margin: 0; font-size: 22px; font-weight: 700; }
		.ahv-header p { margin: 6px 0 0; color: rgba(255,255,255,0.82); font-size: 13px; }
		.ahv-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin: 20px 0; background: #fff; padding: 8px; border-radius: 16px; border: 1px solid #e2eaf6; }
		.ahv-tab-btn { border: 0; background: transparent; padding: 10px 16px; border-radius: 12px; cursor: pointer; font-family: inherit; font-size: 13px; font-weight: 600; color: #42526E; transition: all .2s; }
		.ahv-tab-btn.active { background: #0071E3; color: #fff; box-shadow: 0 6px 16px rgba(0,113,227,0.28); }
		.ahv-card { background: #fff; border: 1px solid #e2eaf6; border-radius: 20px; padding: 24px; margin-bottom: 18px; box-shadow: 0 8px 24px rgba(7,25,51,0.04); }
		.ahv-card h2 { margin: 0 0 16px; font-size: 16px; font-weight: 700; color: #071933; }
		.ahv-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
		.ahv-field label { display: block; font-size: 12px; font-weight: 600; color: #071933; margin-bottom: 6px; }
		.ahv-field input, .ahv-field textarea, .ahv-field select { width: 100%; border: 1px solid #d5e0f0; background: #f7faff; border-radius: 12px; padding: 10px 14px; font-family: inherit; font-size: 13px; color: #071933; box-sizing: border-box; }
		.ahv-field input:focus, .ahv-field textarea:focus { outline: none; border-color: #0071E3; background: #fff; }
		.ahv-btn-primary { background: #0071E3; color: #fff; border: 0; border-radius: 999px; padding: 12px 28px; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 24px rgba(0,113,227,0.25); }
		.ahv-btn-primary:hover { background: #0062c8; }
		.ahv-btn-light { background: #ebf3fe; color: #0071E3; border: 0; border-radius: 10px; padding: 8px 14px; font-family: inherit; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
		.ahv-toast { background: #e8f5ee; border: 1px solid #9bd8b6; color: #146c3e; padding: 12px 18px; border-radius: 14px; margin-top: 16px; font-size: 13px; font-weight: 600; }
		.ahv-panel { display: none; }
		.ahv-panel.active { display: block; }
		.ahv-table { width: 100%; border-collapse: collapse; }
		.ahv-table th, .ahv-table td { text-align: right; padding: 14px 12px; border-bottom: 1px solid #edf2fa; font-size: 13px; vertical-align: top; }
		.ahv-table th { color: #42526E; font-weight: 700; background: #f7faff; }
		.ahv-badge-new { background: #ebf3fe; color: #0071E3; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
		.ahv-badge-done { background: #e8f5ee; color: #146c3e; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
	</style>
	<?php
}

function ahvazsite_render_settings_page() {
	$opts     = ahvazsite_get_options();
	$services = ahvazsite_get_services();
	$faqs     = ahvazsite_get_faqs();
	$imgs     = ahvazsite_get_about_images();
	ahvazsite_render_admin_styles();
	?>
	<div class="ahv-admin-wrap">
		<div class="ahv-header">
			<div>
				<h1>پنل مدیریت و تنظیمات اهواز سایت</h1>
				<p>ویرایش لحظه‌ای اطلاعات تماس، متن‌ها، قیمت‌های محاسبه‌گر، سوالات متداول و تصاویر</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="ahv-btn-light" style="background:#fff;color:#071933;">مشاهده سایت ↖</a>
		</div>

		<?php if ( isset( $_GET['saved'] ) ) : ?>
			<div class="ahv-toast">✓ تنظیمات با موفقیت ذخیره و روی سایت اعمال شد.</div>
		<?php endif; ?>

		<div class="ahv-tabs" role="tablist">
			<button type="button" class="ahv-tab-btn active" data-ahv-tab="general">اطلاعات تماس و هیرو</button>
			<button type="button" class="ahv-tab-btn" data-ahv-tab="services">خدمات و محاسبه‌گر</button>
			<button type="button" class="ahv-tab-btn" data-ahv-tab="faqs">سوالات متداول</button>
			<button type="button" class="ahv-tab-btn" data-ahv-tab="seobox">متن سئو صفحه اصلی</button>
			<button type="button" class="ahv-tab-btn" data-ahv-tab="media">تصاویر استودیو</button>
			<button type="button" class="ahv-tab-btn" data-ahv-tab="sms">پیامک ملی‌پیامک</button>
			<button type="button" class="ahv-tab-btn" data-ahv-tab="recaptcha">امنیت و کپچا (reCAPTCHA)</button>
		</div>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="ahvazsite_save_settings" />
			<?php wp_nonce_field( 'ahvazsite_save_settings_action', 'ahvazsite_settings_nonce' ); ?>

			<div class="ahv-panel active" data-ahv-panel="general">
				<div class="ahv-card">
					<h2>اطلاعات تماس و برند</h2>
					<div class="ahv-grid">
						<div class="ahv-field">
							<label>نام برند</label>
							<input type="text" name="ahvazsite[brandFa]" value="<?php echo esc_attr( $opts['brandFa'] ); ?>" />
						</div>
						<div class="ahv-field">
							<label>شماره تماس (فست‌کال و فوتر)</label>
							<input type="text" dir="ltr" name="ahvazsite[phoneDisplay]" value="<?php echo esc_attr( $opts['phoneDisplay'] ); ?>" />
						</div>
						<div class="ahv-field">
							<label>ایمیل رسمی</label>
							<input type="email" dir="ltr" name="ahvazsite[email]" value="<?php echo esc_attr( $opts['email'] ); ?>" />
						</div>
						<div class="ahv-field">
							<label>ساعات پاسخگویی</label>
							<input type="text" name="ahvazsite[workingHours]" value="<?php echo esc_attr( $opts['workingHours'] ); ?>" />
						</div>
					</div>
					<div class="ahv-field" style="margin-top:16px;">
						<label>نشانی دفتر مدیریت</label>
						<input type="text" name="ahvazsite[address]" value="<?php echo esc_attr( $opts['address'] ); ?>" />
					</div>
				</div>

				<div class="ahv-card">
					<h2>محتوای هیرو و بنر تماس</h2>
					<div class="ahv-grid">
						<div class="ahv-field">
							<label>برچسب بالای هیرو</label>
							<input type="text" name="ahvazsite[heroBadge]" value="<?php echo esc_attr( $opts['heroBadge'] ); ?>" />
						</div>
						<div class="ahv-field">
							<label>تیتر اصلی هیرو</label>
							<input type="text" name="ahvazsite[heroTitle]" value="<?php echo esc_attr( $opts['heroTitle'] ); ?>" />
						</div>
					</div>
					<div class="ahv-field" style="margin-top:16px;">
						<label>توضیح کوتاه هیرو</label>
						<textarea rows="2" name="ahvazsite[heroSubtitle]"><?php echo esc_textarea( $opts['heroSubtitle'] ); ?></textarea>
					</div>
					<div class="ahv-grid" style="margin-top:16px;">
						<div class="ahv-field">
							<label>تیتر بنر تماس آبی</label>
							<input type="text" name="ahvazsite[ctaBannerTitle]" value="<?php echo esc_attr( $opts['ctaBannerTitle'] ); ?>" />
						</div>
						<div class="ahv-field">
							<label>توضیح بنر تماس آبی</label>
							<input type="text" name="ahvazsite[ctaBannerDesc]" value="<?php echo esc_attr( $opts['ctaBannerDesc'] ); ?>" />
						</div>
					</div>
				</div>
			</div>

			<div class="ahv-panel" data-ahv-panel="services">
				<div class="ahv-card">
					<h2>قیمت پایه محاسبه‌گر هزینه (میلیون تومان)</h2>
					<div class="ahv-grid">
						<div class="ahv-field">
							<label>طراحی سایت</label>
							<input type="number" step="0.5" dir="ltr" name="ahvazsite[calcWebBase]" value="<?php echo esc_attr( (string) $opts['calcWebBase'] ); ?>" />
						</div>
						<div class="ahv-field">
							<label>سئو و بهینه‌سازی</label>
							<input type="number" step="0.5" dir="ltr" name="ahvazsite[calcSeoBase]" value="<?php echo esc_attr( (string) $opts['calcSeoBase'] ); ?>" />
						</div>
						<div class="ahv-field">
							<label>اپلیکیشن موبایل</label>
							<input type="number" step="0.5" dir="ltr" name="ahvazsite[calcMobileBase]" value="<?php echo esc_attr( (string) $opts['calcMobileBase'] ); ?>" />
						</div>
						<div class="ahv-field">
							<label>پشتیبانی و نگهداری</label>
							<input type="number" step="0.5" dir="ltr" name="ahvazsite[calcSupportBase]" value="<?php echo esc_attr( (string) $opts['calcSupportBase'] ); ?>" />
						</div>
					</div>
				</div>

				<div class="ahv-card">
					<h2>۴ خدمت اصلی صفحه نخست</h2>
					<div class="ahv-grid">
						<?php foreach ( $services as $svc ) : ?>
							<div style="background:#f7faff;border:1px solid #e2eaf6;border-radius:14px;padding:14px;">
								<div class="ahv-field">
									<label>عنوان خدمت (<?php echo esc_html( $svc['index'] ); ?>)</label>
									<input type="text" name="ahvazsite[services][<?php echo esc_attr( $svc['id'] ); ?>][shortTitle]" value="<?php echo esc_attr( $svc['shortTitle'] ); ?>" />
								</div>
								<div class="ahv-field" style="margin-top:10px;">
									<label>توضیح کوتاه</label>
									<textarea rows="2" name="ahvazsite[services][<?php echo esc_attr( $svc['id'] ); ?>][description]"><?php echo esc_textarea( $svc['description'] ); ?></textarea>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<div class="ahv-panel" data-ahv-panel="faqs">
				<div class="ahv-card">
					<h2>مدیریت سوالات متداول</h2>
					<div id="ahv-faq-list" style="display:flex;flex-direction:column;gap:14px;">
						<?php foreach ( $faqs as $idx => $faq ) : ?>
							<div class="ahv-faq-row" style="background:#f7faff;border:1px solid #e2eaf6;border-radius:14px;padding:14px;">
								<div class="ahv-field">
									<label>پرسش</label>
									<input type="text" name="ahvazsite[faqs][<?php echo esc_attr( (string) $idx ); ?>][q]" value="<?php echo esc_attr( $faq['q'] ); ?>" />
								</div>
								<div class="ahv-field" style="margin-top:10px;">
									<label>پاسخ</label>
									<textarea rows="2" name="ahvazsite[faqs][<?php echo esc_attr( (string) $idx ); ?>][a]"><?php echo esc_textarea( $faq['a'] ); ?></textarea>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<div class="ahv-panel" data-ahv-panel="seobox">
				<div class="ahv-card">
					<h2>باکس جمع‌شونده متن سئو در صفحه اصلی</h2>
					<div style="margin-bottom:16px;">
						<label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer;">
							<input type="checkbox" name="ahvazsite[seoBoxEnabled]" value="1" <?php checked( ( $opts['seoBoxEnabled'] ?? '1' ), '1' ); ?> />
							<span>نمایش باکس متن سئو در صفحه اصلی</span>
						</label>
					</div>
					<div class="ahv-grid" style="margin-bottom:16px;">
						<div class="ahv-field">
							<label>عنوان باکس سئو</label>
							<input type="text" name="ahvazsite[seoBoxTitle]" value="<?php echo esc_attr( $opts['seoBoxTitle'] ?? '' ); ?>" />
						</div>
						<div class="ahv-field">
							<label>تگ HTML عنوان (برای سئو)</label>
							<select name="ahvazsite[seoBoxHeadingTag]">
								<?php foreach ( array( 'h2' => 'H2 (پیشنهادی)', 'h3' => 'H3', 'h4' => 'H4', 'h1' => 'H1' ) as $tag_val => $tag_lbl ) : ?>
									<option value="<?php echo esc_attr( $tag_val ); ?>" <?php selected( ( $opts['seoBoxHeadingTag'] ?? 'h2' ), $tag_val ); ?>><?php echo esc_html( $tag_lbl ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="ahv-field">
						<label>محتوای سئو (پشتیبانی از تگ‌های H2، H3، پاراگراف، لینک و لیست)</label>
						<?php
						wp_editor(
							$opts['seoBoxContent'] ?? '',
							'ahvazsite_seo_box_editor',
							array(
								'textarea_name' => 'ahvazsite[seoBoxContent]',
								'textarea_rows' => 10,
								'media_buttons' => false,
							)
						);
						?>
					</div>
				</div>
			</div>

			<div class="ahv-panel" data-ahv-panel="media">
				<div class="ahv-card">
					<h2>تصاویر صفحه درباره ما</h2>
					<div class="ahv-grid">
						<div class="ahv-field">
							<label>تصویر اصلی استودیو</label>
							<input type="text" dir="ltr" id="ahv-img-main" name="ahvazsite[aboutImageMain]" value="<?php echo esc_attr( $imgs['main'] ); ?>" />
							<button type="button" class="ahv-btn-light ahv-media-pick" data-target="#ahv-img-main" style="margin-top:8px;">انتخاب از رسانه وردپرس</button>
						</div>
						<div class="ahv-field">
							<label>تصویر جزئیات طراحی</label>
							<input type="text" dir="ltr" id="ahv-img-detail" name="ahvazsite[aboutImageDetail]" value="<?php echo esc_attr( $imgs['detail'] ); ?>" />
							<button type="button" class="ahv-btn-light ahv-media-pick" data-target="#ahv-img-detail" style="margin-top:8px;">انتخاب از رسانه وردپرس</button>
						</div>
					</div>
				</div>
			</div>

			<div class="ahv-panel" data-ahv-panel="sms">
				<div class="ahv-card">
					<h2>تنظیمات اطلاع‌رسانی پیامکی مدیران (ملی‌پیامک - پترن خدماتی)</h2>
					<div style="margin-bottom:16px;">
						<label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer;">
							<input type="checkbox" name="ahvazsite[smsEnabled]" value="1" <?php checked( ( $opts['smsEnabled'] ?? '0' ), '1' ); ?> />
							<span>ارسال پیامک خودکار به مدیران هنگام ثبت هر فرم (تماس با ما، صفحه اصلی، لندینگ‌ها و پاپ‌آپ)</span>
						</label>
					</div>
					<div class="ahv-grid">
						<div class="ahv-field">
							<label>نام کاربری ملی‌پیامک</label>
							<input type="text" dir="ltr" name="ahvazsite[smsUsername]" value="<?php echo esc_attr( $opts['smsUsername'] ?? '' ); ?>" />
						</div>
						<div class="ahv-field">
							<label>رمز عبور / API Key ملی‌پیامک</label>
							<input type="password" dir="ltr" name="ahvazsite[smsPassword]" value="<?php echo esc_attr( $opts['smsPassword'] ?? '' ); ?>" autocomplete="new-password" />
						</div>
						<div class="ahv-field">
							<label>کد پترن (BodyId) تاییدشده در ملی‌پیامک</label>
							<input type="text" dir="ltr" name="ahvazsite[smsPatternId]" value="<?php echo esc_attr( $opts['smsPatternId'] ?? '' ); ?>" placeholder="مثلاً: 123456" />
						</div>
						<div class="ahv-field">
							<label>شماره موبایل مدیران (با کاما یا خط جدید جدا کنید)</label>
							<textarea rows="3" dir="ltr" name="ahvazsite[smsAdminMobiles]" placeholder="09161234567&#10;09121234567"><?php echo esc_textarea( $opts['smsAdminMobiles'] ?? '' ); ?></textarea>
						</div>
					</div>
					<div style="margin-top:16px;background:#F4F8FF;border:1px solid rgba(0,113,227,0.2);border-radius:12px;padding:14px 16px;font-size:13px;line-height:1.9;color:#071933;">
						<strong style="display:block;margin-bottom:6px;color:#0071E3;">متن پیشنهادی برای ثبت پترن در پنل ملی‌پیامک:</strong>
						<pre style="margin:0;background:#fff;border:1px solid rgba(7,25,51,0.1);border-radius:8px;padding:10px 12px;font-family:inherit;white-space:pre-wrap;">درخواست مشاوره جدید در اهواز سایت ثبت شد:
نام: {0}
شماره تماس: {1}</pre>
						<div style="margin-top:6px;font-size:12px;color:#42526E;">متغیرها به ترتیب: <code>{0}</code> نام کاربر، <code>{1}</code> شماره تماس.</div>
					</div>
				</div>
			</div>

			<div class="ahv-panel" data-ahv-panel="recaptcha">
				<div class="ahv-card">
					<h2>تنظیمات امنیتی Google reCAPTCHA (ورود وردپرس و تمام فرم‌های سایت)</h2>
					<?php
					$rc_ready = ( ( $opts['recaptchaEnabled'] ?? '0' ) === '1' && '' !== trim( (string) ( $opts['recaptchaSiteKey'] ?? '' ) ) && '' !== trim( (string) ( $opts['recaptchaSecretKey'] ?? '' ) ) );
					?>
					<div style="margin-bottom:16px;padding:12px 16px;border-radius:12px;font-size:13px;font-weight:700;<?php echo $rc_ready ? 'background:#E8F5EE;color:#146C3E;border:1px solid #9BD8B6;' : 'background:#FFFBEB;color:#92400E;border:1px solid #FDE68A;'; ?>">
						<?php if ( $rc_ready ) : ?>
							✓ Google reCAPTCHA فعال است (نسخه <?php echo esc_html( strtoupper( $opts['recaptchaVersion'] ?? 'v3' ) ); ?>) — فرم‌ها و ورود بدون کاهش سرعت PageSpeed محافظت می‌شوند.
						<?php else : ?>
							⚠ در حال انتظار برای کلیدها: تا زمانی که هر دو کلید (Site Key و Secret Key) را وارد و تیک فعال‌سازی را نزنید، هیچ محدودیتی روی ورود و فرم‌ها اعمال نمی‌شود.
						<?php endif; ?>
					</div>

					<div style="display:flex;flex-direction:column;gap:10px;margin-bottom:18px;">
						<label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:700;cursor:pointer;">
							<input type="checkbox" name="ahvazsite[recaptchaEnabled]" value="1" <?php checked( ( $opts['recaptchaEnabled'] ?? '0' ), '1' ); ?> />
							<span>فعال‌سازی Google reCAPTCHA روی سایت</span>
						</label>
						<label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer;">
							<input type="checkbox" name="ahvazsite[recaptchaEnableForms]" value="1" <?php checked( ( $opts['recaptchaEnableForms'] ?? '1' ), '1' ); ?> />
							<span>محافظت از همه فرم‌های مشاوره و تماس (قبل از ذخیره لید و ارسال پیامک ملی‌پیامک — لود تنبل بدون افت امتیاز ۱۰۰ سرعت)</span>
						</label>
						<label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer;">
							<input type="checkbox" name="ahvazsite[recaptchaEnableLogin]" value="1" <?php checked( ( $opts['recaptchaEnableLogin'] ?? '1' ), '1' ); ?> />
							<span>محافظت از صفحه ورود مدیریت وردپرس (<code>wp-login.php</code>)</span>
						</label>
						<label style="display:inline-flex;align-items:center;gap:8px;font-size:12.5px;font-weight:600;color:#42526E;cursor:pointer;">
							<input type="checkbox" name="ahvazsite[recaptchaFailOpen]" value="1" <?php checked( ( $opts['recaptchaFailOpen'] ?? '1' ), '1' ); ?> />
							<span>حالت ایمن ضدقفل‌شدن روی صفحه ورود: اگر ارتباط سرور با گوگل موقتاً قطع شد، جلوی ورود مدیران گرفته نشود (پیشنهادی)</span>
						</label>
					</div>

					<div class="ahv-grid">
						<div class="ahv-field">
							<label>نسخه Google reCAPTCHA</label>
							<select name="ahvazsite[recaptchaVersion]">
								<option value="v3" <?php selected( ( $opts['recaptchaVersion'] ?? 'v3' ), 'v3' ); ?>>reCAPTCHA v3 — نامرئی و هوشمند (پیشنهادی)</option>
								<option value="v2" <?php selected( ( $opts['recaptchaVersion'] ?? 'v3' ), 'v2' ); ?>>reCAPTCHA v2 — چک‌باکس «من ربات نیستم»</option>
							</select>
						</div>
						<div class="ahv-field">
							<label>حداقل امتیاز مجاز (مخصوص v3)</label>
							<select name="ahvazsite[recaptchaMinScore]">
								<option value="0.3" <?php selected( (string) ( $opts['recaptchaMinScore'] ?? '0.5' ), '0.3' ); ?>>۰.۳ (آسان‌گیر)</option>
								<option value="0.5" <?php selected( (string) ( $opts['recaptchaMinScore'] ?? '0.5' ), '0.5' ); ?>>۰.۵ (متعادل — پیشنهادی)</option>
								<option value="0.7" <?php selected( (string) ( $opts['recaptchaMinScore'] ?? '0.5' ), '0.7' ); ?>>۰.۷ (سخت‌گیرانه)</option>
							</select>
						</div>
						<div class="ahv-field">
							<label>کلید سایت (Site Key)</label>
							<input type="text" dir="ltr" name="ahvazsite[recaptchaSiteKey]" value="<?php echo esc_attr( $opts['recaptchaSiteKey'] ?? '' ); ?>" placeholder="6Lc..." />
						</div>
						<div class="ahv-field">
							<label>کلید محرمانه (Secret Key)</label>
							<input type="password" dir="ltr" name="ahvazsite[recaptchaSecretKey]" value="<?php echo esc_attr( $opts['recaptchaSecretKey'] ?? '' ); ?>" placeholder="6Lc..." autocomplete="new-password" />
						</div>
					</div>

					<div style="margin-top:16px;background:#F4F8FF;border:1px solid rgba(0,113,227,0.2);border-radius:12px;padding:14px 16px;font-size:12.5px;line-height:1.95;color:#071933;">
						<strong style="display:block;margin-bottom:6px;color:#0071E3;">راهنمای سریع ساخت کلید Google reCAPTCHA با اکانت اهواز سایت:</strong>
						<ol style="margin:0;padding:0 18px 0 0;">
							<li>با اکانت گوگل اهواز سایت وارد <a href="https://www.google.com/recaptcha/admin/create" target="_blank" rel="noopener" style="color:#0071E3;font-weight:700;">google.com/recaptcha/admin/create ↖</a> شوید.</li>
							<li>در بخش <strong>Label</strong> بنویسید: <code>siteahvaz.ir</code></li>
							<li>در بخش <strong>reCAPTCHA type</strong> گزینه <strong>Score based (v3)</strong> (پیشنهادی، نامرئی) یا <strong>Challenge (v2) ← I'm not a robot</strong> را انتخاب کنید (با انتخاب بالا هماهنگ باشد).</li>
							<li>در بخش <strong>Domains</strong> دامنه <code>siteahvaz.ir</code> (و در صورت نیاز <code>www.siteahvaz.ir</code>) را اضافه کنید و <strong>Submit</strong> بزنید.</li>
							<li>کلیدهای <strong>Site Key</strong> و <strong>Secret Key</strong> نمایش داده‌شده را همین‌جا وارد کرده، تیک فعال‌سازی را بزنید و <strong>ذخیره تغییرات</strong> را کلیک کنید.</li>
						</ol>
					</div>
				</div>
			</div>

			<div style="margin-top:18px;">
				<button type="submit" class="ahv-btn-primary">ذخیره تغییرات</button>
			</div>
		</form>
	</div>

	<script>
	(function(){
		var btns = document.querySelectorAll('[data-ahv-tab]');
		var panels = document.querySelectorAll('[data-ahv-panel]');
		btns.forEach(function(b){
			b.addEventListener('click', function(){
				var t = b.getAttribute('data-ahv-tab');
				btns.forEach(function(x){ x.classList.toggle('active', x === b); });
				panels.forEach(function(p){ p.classList.toggle('active', p.getAttribute('data-ahv-panel') === t); });
			});
		});
		document.querySelectorAll('.ahv-media-pick').forEach(function(btn){
			btn.addEventListener('click', function(e){
				e.preventDefault();
				var target = document.querySelector(btn.getAttribute('data-target'));
				if (!target || typeof wp === 'undefined' || !wp.media) return;
				var frame = wp.media({ title: 'انتخاب تصویر', multiple: false });
				frame.on('select', function(){
					var att = frame.state().get('selection').first().toJSON();
					target.value = att.url;
				});
				frame.open();
			});
		});
	})();
	</script>
	<?php
}

function ahvazsite_render_leads_page() {
	$lead_id = isset( $_GET['lead_id'] ) ? absint( $_GET['lead_id'] ) : 0;
	if ( $lead_id ) {
		$lead = get_post( $lead_id );
		ahvazsite_render_admin_styles();
		$back_url = admin_url( 'admin.php?page=ahvazsite-leads' );
		if ( ! $lead || 'ahvazsite_lead' !== $lead->post_type ) {
			?>
			<div class="ahv-admin-wrap">
				<div class="ahv-card" style="padding:32px;text-align:center;">
					<p style="margin-bottom:14px;color:#b42318;font-weight:700;">درخواست مورد نظر یافت نشد.</p>
					<a href="<?php echo esc_url( $back_url ); ?>" class="ahv-btn-light">بازگشت به لیست درخواست‌ها</a>
				</div>
			</div>
			<?php
			return;
		}
		$contact    = get_post_meta( $lead->ID, '_lead_contact', true );
		$service    = get_post_meta( $lead->ID, '_lead_service', true );
		$page_url   = get_post_meta( $lead->ID, '_lead_page_url', true );
		$page_title = get_post_meta( $lead->ID, '_lead_page_title', true );
		$status     = get_post_meta( $lead->ID, '_lead_status', true ) ?: 'new';
		$done_url   = wp_nonce_url( admin_url( 'admin-post.php?action=ahvazsite_lead_action&op=done&lead_id=' . $lead->ID ), 'ahvazsite_lead_action' );
		$del_url    = wp_nonce_url( admin_url( 'admin-post.php?action=ahvazsite_lead_action&op=delete&lead_id=' . $lead->ID ), 'ahvazsite_lead_action' );
		$date_str   = function_exists( 'ahvazsite_jalali_date' ) ? ahvazsite_jalali_date( $lead->ID ) : get_the_date( 'Y/m/d', $lead->ID );
		$time_str   = get_the_time( 'H:i', $lead->ID );
		?>
		<div class="ahv-admin-wrap">
			<div class="ahv-header">
				<div>
					<h1>جزئیات درخواست #<?php echo (int) $lead->ID; ?></h1>
					<p>ثبت‌شده در <?php echo esc_html( $date_str . ( $time_str ? ' · ساعت ' . $time_str : '' ) ); ?></p>
				</div>
				<a href="<?php echo esc_url( $back_url ); ?>" class="ahv-btn-light" style="background:#fff;color:#071933;">← بازگشت به لیست</a>
			</div>

			<div class="ahv-card" style="margin-top:20px;padding:24px;">
				<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:20px;">
					<div style="background:#F7FAFF;border:1px solid rgba(7,25,51,0.08);border-radius:12px;padding:14px;">
						<div style="font-size:12px;color:#6E6E73;margin-bottom:4px;">نام و نام خانوادگی</div>
						<div style="font-size:15px;font-weight:700;color:#071933;"><?php echo esc_html( $lead->post_title ); ?></div>
					</div>
					<div style="background:#F7FAFF;border:1px solid rgba(7,25,51,0.08);border-radius:12px;padding:14px;">
						<div style="font-size:12px;color:#6E6E73;margin-bottom:4px;">شماره تماس / ایمیل</div>
						<div dir="ltr" style="font-size:15px;font-weight:700;color:#071933;text-align:right;"><?php echo esc_html( $contact ?: '—' ); ?></div>
					</div>
					<div style="background:#F7FAFF;border:1px solid rgba(7,25,51,0.08);border-radius:12px;padding:14px;">
						<div style="font-size:12px;color:#6E6E73;margin-bottom:4px;">وضعیت پیگیری</div>
						<div>
							<?php if ( 'done' === $status ) : ?>
								<span class="ahv-badge-done">پیگیری شده</span>
							<?php else : ?>
								<span class="ahv-badge-new">جدید</span>
							<?php endif; ?>
						</div>
					</div>
					<div style="background:#F7FAFF;border:1px solid rgba(7,25,51,0.08);border-radius:12px;padding:14px;">
						<div style="font-size:12px;color:#6E6E73;margin-bottom:4px;">حوزه پروژه</div>
						<div style="font-size:14px;font-weight:600;color:#071933;"><?php echo esc_html( $service ?: '—' ); ?></div>
					</div>
				</div>

				<div style="background:#F7FAFF;border:1px solid rgba(7,25,51,0.08);border-radius:12px;padding:14px;margin-bottom:16px;">
					<div style="font-size:12px;color:#6E6E73;margin-bottom:4px;">صفحه مبدا</div>
					<?php if ( $page_url ) : ?>
						<a href="<?php echo esc_url( $page_url ); ?>" target="_blank" rel="noopener" style="color:#0071E3;font-weight:600;text-decoration:underline;"><?php echo esc_html( $page_title ?: $page_url ); ?></a>
						<div dir="ltr" style="font-size:12px;color:#6E6E73;margin-top:4px;text-align:right;"><?php echo esc_html( $page_url ); ?></div>
					<?php else : ?>
						<span style="color:#6E6E73;">—</span>
					<?php endif; ?>
				</div>

				<div style="background:#F7FAFF;border:1px solid rgba(7,25,51,0.08);border-radius:12px;padding:14px;margin-bottom:20px;">
					<div style="font-size:12px;color:#6E6E73;margin-bottom:6px;">توضیحات درخواست</div>
					<div style="font-size:14px;line-height:1.9;color:#071933;"><?php echo $lead->post_content ? nl2br( esc_html( $lead->post_content ) ) : '—'; ?></div>
				</div>

				<div style="display:flex;gap:10px;flex-wrap:wrap;">
					<?php if ( 'done' !== $status ) : ?>
						<a href="<?php echo esc_url( $done_url ); ?>" class="ahv-btn-light" style="background:#0071E3;color:#fff;">تایید پیگیری</a>
					<?php endif; ?>
					<a href="<?php echo esc_url( $del_url ); ?>" class="ahv-btn-light" style="background:#feecec;color:#b42318;" onclick="return confirm('حذف شود؟');">حذف درخواست</a>
				</div>
			</div>
		</div>
		<?php
		return;
	}

	$leads = get_posts(
		array(
			'post_type'      => 'ahvazsite_lead',
			'posts_per_page' => 100,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	ahvazsite_render_admin_styles();
	?>
	<div class="ahv-admin-wrap">
		<div class="ahv-header">
			<div>
				<h1>درخواست‌های مشاوره و سفارش</h1>
				<p>برای دیدن جزئیات کامل هر درخواست، روی دکمه «مشاهده» کلیک کنید.</p>
			</div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=ahvazsite-settings' ) ); ?>" class="ahv-btn-light" style="background:#fff;color:#071933;">تنظیمات قالب</a>
		</div>

		<div class="ahv-card" style="margin-top:20px;padding:0;overflow:hidden;">
			<?php if ( empty( $leads ) ) : ?>
				<div style="padding:40px;text-align:center;color:#42526E;">هنوز درخواستی ثبت نشده است.</div>
			<?php else : ?>
				<table class="ahv-table">
					<thead>
						<tr>
							<th>نام و نام خانوادگی</th>
							<th>شماره تماس</th>
							<th>تاریخ ثبت</th>
							<th>وضعیت</th>
							<th>عملیات</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $leads as $lead ) : ?>
							<?php
							$contact  = get_post_meta( $lead->ID, '_lead_contact', true );
							$status   = get_post_meta( $lead->ID, '_lead_status', true ) ?: 'new';
							$view_url = admin_url( 'admin.php?page=ahvazsite-leads&lead_id=' . $lead->ID );
							$done_url = wp_nonce_url( admin_url( 'admin-post.php?action=ahvazsite_lead_action&op=done&lead_id=' . $lead->ID ), 'ahvazsite_lead_action' );
							$del_url  = wp_nonce_url( admin_url( 'admin-post.php?action=ahvazsite_lead_action&op=delete&lead_id=' . $lead->ID ), 'ahvazsite_lead_action' );
							$date_str = function_exists( 'ahvazsite_jalali_date' ) ? ahvazsite_jalali_date( $lead->ID ) : get_the_date( 'Y/m/d', $lead->ID );
							?>
							<tr>
								<td><strong><?php echo esc_html( $lead->post_title ); ?></strong></td>
								<td dir="ltr" style="text-align:right;"><?php echo esc_html( $contact ); ?></td>
								<td style="color:#42526E;font-size:12.5px;"><?php echo esc_html( $date_str ); ?></td>
								<td>
									<?php if ( 'done' === $status ) : ?>
										<span class="ahv-badge-done">پیگیری شده</span>
									<?php else : ?>
										<span class="ahv-badge-new">جدید</span>
									<?php endif; ?>
								</td>
								<td style="white-space:nowrap;">
									<a href="<?php echo esc_url( $view_url ); ?>" class="ahv-btn-light" style="background:#EBF3FE;color:#0071E3;">مشاهده</a>
									<?php if ( 'done' !== $status ) : ?>
										<a href="<?php echo esc_url( $done_url ); ?>" class="ahv-btn-light">تایید پیگیری</a>
									<?php endif; ?>
									<a href="<?php echo esc_url( $del_url ); ?>" class="ahv-btn-light" style="background:#feecec;color:#b42318;" onclick="return confirm('حذف شود؟');">حذف</a>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
