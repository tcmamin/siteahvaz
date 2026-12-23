<?php
/**
 * AhvazSite SEO Keyword Map & Anti-Cannibalization Sheet
 *
 * Lives inside "رودمپ اهواز سایت" (?page=ahvazsite-roadmap&tab=keywords)
 * and provides:
 * - Pre-researched 18-row Ahvaz/Khuzestan Master Keyword & Content Sheet
 * - Live duplicate keyword / URL cannibalization detector
 * - Instant search, status filtering, inline add/edit/delete, and 1-click Excel (UTF-8 BOM CSV) export
 * - Authenticated REST API (/wp-json/ahvazsite/v1/keywords) for Antigravity pre-checks & safe Rank Math SEO audits
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AHV_KEYWORD_SHEET_OPTION', 'ahvazsite_keyword_sheet_v1' );

/**
 * Default researched Ahvaz & Iran Master Keyword Ownership Sheet (Zero Cannibalization).
 */
function ahvazsite_default_keyword_sheet() {
	return array(
		array(
			'id'         => 1,
			'keyword'    => 'طراحی سایت در اهواز',
			'secondary'  => 'طراحی سایت اهواز، شرکت طراحی سایت اهواز، طراحی وبسایت اهواز',
			'page_type'  => 'صفحه اصلی (Pillar)',
			'intent'     => 'تجاری (Transactional)',
			'url'        => '/',
			'priority'   => 'خیلی بالا',
			'status'     => 'published',
			'rule'       => 'مالک انحصاری کلمه مادر «طراحی سایت اهواز». هیچ مقاله یا لندینگ دیگری نباید روی این کلمه اصلی هدف‌گذاری شود.',
		),
		array(
			'id'         => 2,
			'keyword'    => 'تعرفه طراحی سایت در اهواز',
			'secondary'  => 'قیمت طراحی سایت اهواز، هزینه ساخت سایت ۱۴۰۵، پکیج طراحی سایت',
			'page_type'  => 'لندینگ تعرفه',
			'intent'     => 'استعلام قیمت (Commercial)',
			'url'        => '/website-design-pricing/',
			'priority'   => 'خیلی بالا',
			'status'     => 'published',
			'rule'       => 'مالک انحصاری کلمات قیمت/تعرفه/هزینه. مقالات فقط بازه تقریبی بدهند و با انکر شفاف به این صفحه لینک دهند.',
		),
		array(
			'id'         => 3,
			'keyword'    => 'طراحی سایت فروشگاهی در اهواز',
			'secondary'  => 'ساخت فروشگاه اینترنتی اهواز، سایت فروش آنلاین خوزستان، هزینه فروشگاه آنلاین',
			'page_type'  => 'مقاله پیلار / راهنما',
			'intent'     => 'تجاری-اطلاعاتی',
			'url'        => '/ecommerce-website-design-ahvaz/',
			'priority'   => 'خیلی بالا',
			'status'     => 'published',
			'rule'       => 'اگر در آینده لندینگ تجاری مستقل فروشگاهی ساخته شد، این مقاله به راهنمای اینماد/درگاه تفکیک شود تا رقابت ایجاد نشود.',
		),
		array(
			'id'         => 4,
			'keyword'    => 'سئو سایت در اهواز',
			'secondary'  => 'خدمات سئو اهواز، شرکت سئو خوزستان، بهینه‌سازی سایت اهواز',
			'page_type'  => 'مقاله پیلار / خدمات',
			'intent'     => 'تجاری-اطلاعاتی',
			'url'        => '/local-seo-ahvaz-business-growth/',
			'priority'   => 'خیلی بالا',
			'status'     => 'published',
			'rule'       => 'مالک فعلی «سئو سایت در اهواز». مقاله گوگل مپ (روز ۵) کاملاً متمایز و صرفاً روی نقشه گوگل بسته می‌شود.',
		),
		array(
			'id'         => 5,
			'keyword'    => 'طراحی سایت پزشکی و کلینیک در اهواز',
			'secondary'  => 'طراحی سایت پزشکان اهواز، نوبت‌دهی آنلاین کلینیک، سئو اسم پزشک',
			'page_type'  => 'مقاله پیلار صنفی',
			'intent'     => 'تجاری-صنفی',
			'url'        => '/medical-clinic-website-design-ahvaz/',
			'priority'   => 'بالا',
			'status'     => 'published',
			'rule'       => 'مالک حوزه کلینیک و پزشکی. برای زیرشاخه دندانپزشکی فقط با کلمه مستقل «دندانپزشکی» صفحه جدا ساخته شود.',
		),
		array(
			'id'         => 6,
			'keyword'    => 'بهترین شرکت طراحی سایت در اهواز',
			'secondary'  => 'چک‌لیست قرارداد طراحی سایت، انتخاب طراح سایت اهواز، مقایسه شرکت‌های طراحی وب',
			'page_type'  => 'مقاله مقایسه‌ای',
			'intent'     => 'تحقیقی (Investigation)',
			'url'        => '/best-web-design-company-ahvaz-checklist/',
			'priority'   => 'بالا',
			'status'     => 'published',
			'rule'       => 'هدف کاملاً متمایز (معیار انتخاب شرکت و قرارداد). لینک داخلی به صفحه اصلی و تعرفه‌ها می‌دهد.',
		),
		array(
			'id'         => 7,
			'keyword'    => 'مراحل ساخت سایت استاندارد',
			'secondary'  => 'ساختار فنی وب‌سایت، راهنمای شروع طراحی وب، نکات فنی سایت حرفه‌ای',
			'page_type'  => 'مقاله آموزشی (Supporting)',
			'intent'     => 'آموزشی (Informational)',
			'url'        => '/ahvaz-web-design-complete-guide/',
			'priority'   => 'متوسط',
			'status'     => 'published',
			'rule'       => 'ممیزی و تفکیک‌شده از صفحه اصلی: صرفاً آموزشی برای مراحل فنی و لینک‌دهی تقویتی به صفحه اصلی و تعرفه‌ها.',
		),
		array(
			'id'         => 8,
			'keyword'    => 'نمونه‌کار طراحی سایت اهواز',
			'secondary'  => 'پورتفولیو طراحی وب اهواز، نمونه‌کار فروشگاه اینترنتی و کلینیک',
			'page_type'  => 'آرشیو نمونه‌کار (CPT)',
			'intent'     => 'بررسی کیفیت (Commercial)',
			'url'        => '/portfolio/',
			'priority'   => 'بالا',
			'status'     => 'published',
			'rule'       => 'هر پروژه تکی با اسلاگ مستقل و اسکیما CreativeWork منتشر و به صفحه تعرفه لینک داده می‌شود.',
		),
		array(
			'id'         => 9,
			'keyword'    => 'طراحی سایت طلا و جواهر در اهواز',
			'secondary'  => 'طراحی سایت طلافروشی، نمایش نرخ لحظه‌ای طلا، فروشگاه آنلاین طلا',
			'page_type'  => 'لندینگ صنفی (Noindex فعلی)',
			'intent'     => 'تجاری-صنفی',
			'url'        => '/gold-webdesign/',
			'priority'   => 'متوسط',
			'status'     => 'review',
			'rule'       => 'فعلاً noindex است؛ پس از تکمیل محتوای اختصاصی و اتصال به نمونه‌کار خلیلاوی گلد ایندکس شود.',
		),
		array(
			'id'         => 10,
			'keyword'    => 'ثبت کسب‌وکار در گوگل مپ اهواز',
			'secondary'  => 'سئو گوگل مپ اهواز، Google Business Profile خوزستان، رتبه اول نقشه گوگل',
			'page_type'  => 'مقاله تخصصی (روز ۵ رودمپ)',
			'intent'     => 'آموزشی-محلی (Local)',
			'url'        => '/google-maps-local-seo-ahvaz/',
			'priority'   => 'خیلی بالا',
			'status'     => 'planned',
			'rule'       => 'بدون تداخل با «سئو سایت در اهواز»؛ تمرکز اختصاصی روی ثبت، تایید و سئوی نقشه گوگل و لینک به صفحه سئو.',
		),
		array(
			'id'         => 11,
			'keyword'    => 'طراحی سایت شرکتی و صنعتی در اهواز',
			'secondary'  => 'طراحی سایت شرکت نفتی و پیمانکاری، سایت بازرگانی خوزستان، سایت دو زبانه شرکتی',
			'page_type'  => 'مقاله / لندینگ صنفی (روز ۹)',
			'intent'     => 'تجاری-صنفی (B2B)',
			'url'        => '/corporate-industrial-website-design-ahvaz/',
			'priority'   => 'خیلی بالا',
			'status'     => 'planned',
			'rule'       => 'بازار B2B پرسود اهواز (نفت، حفاری، پیمانکاری، بازرگانی). کاملاً متمایز از صفحه اصلی.',
		),
		array(
			'id'         => 12,
			'keyword'    => 'طراحی سایت در کیانپارس اهواز',
			'secondary'  => 'شرکت طراحی سایت کیانپارس، مشاوره حضوری طراحی وب کیانپارس',
			'page_type'  => 'لندینگ محلی (Geo)',
			'intent'     => 'محلی-تجاری (Local)',
			'url'        => '/web-design-kianpars-ahvaz/',
			'priority'   => 'بالا',
			'status'     => 'opportunity',
			'rule'       => 'بورس پزشکان، برندها و دفاتر کیانپارس؛ هدف جغرافیایی مستقل با تاکید بر جلسه حضوری دفتر کیانپارس.',
		),
		array(
			'id'         => 13,
			'keyword'    => 'طراحی سایت دندانپزشکی در اهواز',
			'secondary'  => 'سایت کلینیک دندانپزشکی، نوبت‌دهی آنلاین دندانپزشک اهواز، سئو دندانپزشک',
			'page_type'  => 'لندینگ صنفی اختصاصی',
			'intent'     => 'تجاری-صنفی',
			'url'        => '/dental-website-design-ahvaz/',
			'priority'   => 'بالا',
			'status'     => 'opportunity',
			'rule'       => 'متمرکز صرفاً روی دندانپزشکی و ایمپلنت/لمینت (با نمونه‌کار دکتر نادر کاظم‌زاده)؛ لینک متقابل با مقاله پزشکی.',
		),
		array(
			'id'         => 14,
			'keyword'    => 'طراحی سایت املاک در اهواز',
			'secondary'  => 'سایت مشاور املاک اهواز، ثبت آگهی ملک روی نقشه، پنل املاک خوزستان',
			'page_type'  => 'لندینگ صنفی',
			'intent'     => 'تجاری-صنفی',
			'url'        => '/real-estate-website-design-ahvaz/',
			'priority'   => 'بالا',
			'status'     => 'opportunity',
			'rule'       => 'رقابت سئو پایین و سودآوری بالا در بازار املاک کیانپارس، گلستان و زیتون.',
		),
		array(
			'id'         => 15,
			'keyword'    => 'طراحی سایت رستوران و منوی دیجیتال اهواز',
			'secondary'  => 'منوی QR کافه و رستوران اهواز، سیستم سفارش آنلاین غذا، سایت فست‌فود',
			'page_type'  => 'لندینگ / مقاله صنفی',
			'intent'     => 'تجاری-صنفی',
			'url'        => '/restaurant-cafe-digital-menu-ahvaz/',
			'priority'   => 'متوسط',
			'status'     => 'opportunity',
			'rule'       => 'جذب مستقیم کافه‌ها و رستوران‌های کیانپارس و زیتون با هدف مشخص منوی دیجیتال و سفارش بدون کمیسیون.',
		),
		array(
			'id'         => 16,
			'keyword'    => 'طراحی اپلیکیشن موبایل در اهواز',
			'secondary'  => 'ساخت اپلیکیشن اندروید و iOS اهواز، هزینه طراحی اپلیکیشن، اپ فروشگاهی',
			'page_type'  => 'لندینگ خدماتی',
			'intent'     => 'تجاری (Transactional)',
			'url'        => '/mobile-app-development-ahvaz/',
			'priority'   => 'بالا',
			'status'     => 'opportunity',
			'rule'       => 'خدمت مستقل از طراحی وب با تکیه بر نمونه‌کار اپلیکیشن خلیلاوی گلد.',
		),
		array(
			'id'         => 17,
			'keyword'    => 'پشتیبانی و امنیت سایت وردپرس در اهواز',
			'secondary'  => 'نگهداری سایت وردپرس، رفع کندی سایت، افزایش سرعت پیج‌اسپید، رفع هک سایت',
			'page_type'  => 'لندینگ خدماتی',
			'intent'     => 'تجاری (Retention)',
			'url'        => '/wordpress-support-security-ahvaz/',
			'priority'   => 'بالا',
			'status'     => 'opportunity',
			'rule'       => 'جذب مشتریانی که هم‌اکنون سایت دارند ولی کند یا آسیب‌پذیر است (درآمد ماهانه پایدار).',
		),
		array(
			'id'         => 18,
			'keyword'    => 'دریافت اینماد و درگاه پرداخت فروشگاه اینترنتی',
			'secondary'  => 'مدارک اینماد ۱۴۰۵، اتصال زرین‌پال و زیبال، مراحل گرفتن درگاه بانکی',
			'page_type'  => 'مقاله آموزشی (Supporting)',
			'intent'     => 'آموزشی (Informational)',
			'url'        => '/enamad-payment-gateway-guide/',
			'priority'   => 'متوسط',
			'status'     => 'opportunity',
			'rule'       => 'مقاله پشتیبان دم‌بلند برای جذب خریداران اولیه فروشگاه؛ لینک داخلی مستقیم به صفحه طراحی سایت فروشگاهی.',
		),
	);
}

/**
 * Normalize Persian text for duplicate/cannibalization detection.
 */
function ahvazsite_keyword_normalize_key( $str ) {
	$str = trim( mb_strtolower( (string) $str, 'UTF-8' ) );
	$str = str_replace( array( 'ي', 'ك', '‌', 'ـ' ), array( 'ی', 'ک', ' ', '' ), $str );
	$str = preg_replace( '/\s+/u', ' ', $str );
	return trim( (string) $str );
}

/**
 * Normalize a relative URL path for duplicate detection.
 */
function ahvazsite_keyword_normalize_url( $url ) {
	$u = trim( (string) $url );
	if ( '' === $u ) {
		return '';
	}
	$parsed = wp_parse_url( $u );
	$path   = isset( $parsed['path'] ) ? $parsed['path'] : $u;
	$path   = '/' . trim( (string) $path, '/' );
	return ( '/' === $path ) ? '/' : $path . '/';
}

/**
 * Retrieve and auto-initialize the Keyword Sheet option.
 */
function ahvazsite_get_keyword_sheet() {
	$rows = get_option( AHV_KEYWORD_SHEET_OPTION, null );
	if ( ! is_array( $rows ) || empty( $rows ) ) {
		$rows = ahvazsite_default_keyword_sheet();
		update_option( AHV_KEYWORD_SHEET_OPTION, $rows, false );
	}
	return array_values( $rows );
}

/**
 * Detect potential keyword or canonical URL cannibalization conflicts inside the sheet.
 *
 * @return array{conflicts:array,conflict_ids:array}
 */
function ahvazsite_keyword_sheet_detect_conflicts( $rows ) {
	$kw_map       = array();
	$url_map      = array();
	$conflicts    = array();
	$conflict_ids = array();

	foreach ( $rows as $row ) {
		$id  = absint( $row['id'] ?? 0 );
		$kw  = ahvazsite_keyword_normalize_key( $row['keyword'] ?? '' );
		$url = ahvazsite_keyword_normalize_url( $row['url'] ?? '' );

		if ( '' !== $kw ) {
			if ( isset( $kw_map[ $kw ] ) ) {
				$conflicts[]                 = sprintf( 'تداخل کلمه کلیدی «%s» بین ردیف #%d و #%d', $row['keyword'], $kw_map[ $kw ], $id );
				$conflict_ids[ $id ]         = true;
				$conflict_ids[ $kw_map[ $kw ] ] = true;
			} else {
				$kw_map[ $kw ] = $id;
			}
		}

		if ( '' !== $url ) {
			if ( isset( $url_map[ $url ] ) ) {
				$conflicts[]                  = sprintf( 'تداخل آدرس هدف «%s» بین ردیف #%d و #%d', $url, $url_map[ $url ], $id );
				$conflict_ids[ $id ]          = true;
				$conflict_ids[ $url_map[ $url ] ] = true;
			} else {
				$url_map[ $url ] = $id;
			}
		}
	}

	return array(
		'conflicts'    => $conflicts,
		'conflict_ids' => $conflict_ids,
	);
}

/**
 * Add or update a row in the keyword sheet.
 */
function ahvazsite_keyword_sheet_upsert( $input ) {
	$rows   = ahvazsite_get_keyword_sheet();
	$id     = absint( $input['id'] ?? 0 );
	$status = sanitize_key( (string) ( $input['status'] ?? 'opportunity' ) );
	if ( ! in_array( $status, array( 'published', 'planned', 'opportunity', 'review' ), true ) ) {
		$status = 'opportunity';
	}

	$clean = array(
		'id'        => $id,
		'keyword'   => sanitize_text_field( trim( (string) ( $input['keyword'] ?? '' ) ) ),
		'secondary' => sanitize_text_field( trim( (string) ( $input['secondary'] ?? '' ) ) ),
		'page_type' => sanitize_text_field( trim( (string) ( $input['page_type'] ?? 'مقاله تخصصی' ) ) ),
		'intent'    => sanitize_text_field( trim( (string) ( $input['intent'] ?? 'تجاری-اطلاعاتی' ) ) ),
		'url'       => ahvazsite_keyword_normalize_url( (string) ( $input['url'] ?? '' ) ),
		'priority'  => sanitize_text_field( trim( (string) ( $input['priority'] ?? 'بالا' ) ) ),
		'status'    => $status,
		'rule'      => sanitize_textarea_field( trim( (string) ( $input['rule'] ?? '' ) ) ),
	);

	if ( '' === $clean['keyword'] ) {
		return array( 'ok' => false, 'error' => 'EMPTY_KEYWORD' );
	}

	$updated = false;
	if ( $id > 0 ) {
		foreach ( $rows as $i => $r ) {
			if ( absint( $r['id'] ?? 0 ) === $id ) {
				$rows[ $i ] = $clean;
				$updated    = true;
				break;
			}
		}
	}

	if ( ! $updated ) {
		$max_id = 0;
		foreach ( $rows as $r ) {
			$max_id = max( $max_id, absint( $r['id'] ?? 0 ) );
		}
		$clean['id'] = $max_id + 1;
		$rows[]      = $clean;
	}

	update_option( AHV_KEYWORD_SHEET_OPTION, array_values( $rows ), false );
	return array(
		'ok'   => true,
		'row'  => $clean,
		'rows' => array_values( $rows ),
	);
}

/**
 * Handle WP Admin POST actions for the Keyword Sheet.
 */
function ahvazsite_keyword_handle_admin_post() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Unauthorized' );
	}
	check_admin_referer( 'ahv_keyword_admin_action', 'ahv_keyword_nonce' );

	$op     = sanitize_key( $_POST['ahv_kw_op'] ?? '' );
	$row_id = absint( $_POST['ahv_kw_id'] ?? 0 );
	$notice = 'kw_saved';

	if ( 'add' === $op ) {
		ahvazsite_keyword_sheet_upsert(
			array(
				'keyword'   => wp_unslash( $_POST['ahv_kw_keyword'] ?? '' ),
				'secondary' => wp_unslash( $_POST['ahv_kw_secondary'] ?? '' ),
				'page_type' => wp_unslash( $_POST['ahv_kw_page_type'] ?? '' ),
				'intent'    => wp_unslash( $_POST['ahv_kw_intent'] ?? '' ),
				'url'       => wp_unslash( $_POST['ahv_kw_url'] ?? '' ),
				'priority'  => wp_unslash( $_POST['ahv_kw_priority'] ?? 'بالا' ),
				'status'    => wp_unslash( $_POST['ahv_kw_status'] ?? 'opportunity' ),
				'rule'      => wp_unslash( $_POST['ahv_kw_rule'] ?? '' ),
			)
		);
		$notice = 'kw_added';
	} elseif ( 'status' === $op && $row_id > 0 ) {
		$new_status = sanitize_key( $_POST['ahv_kw_status'] ?? 'opportunity' );
		if ( in_array( $new_status, array( 'published', 'planned', 'opportunity', 'review' ), true ) ) {
			$rows = ahvazsite_get_keyword_sheet();
			foreach ( $rows as $i => $r ) {
				if ( absint( $r['id'] ?? 0 ) === $row_id ) {
					$rows[ $i ]['status'] = $new_status;
					break;
				}
			}
			update_option( AHV_KEYWORD_SHEET_OPTION, array_values( $rows ), false );
		}
		$notice = 'kw_updated';
	} elseif ( 'delete' === $op && $row_id > 0 ) {
		$rows = ahvazsite_get_keyword_sheet();
		$rows = array_values(
			array_filter(
				$rows,
				function ( $r ) use ( $row_id ) {
					return absint( $r['id'] ?? 0 ) !== $row_id;
				}
			)
		);
		update_option( AHV_KEYWORD_SHEET_OPTION, $rows, false );
		$notice = 'kw_deleted';
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'   => 'ahvazsite-roadmap',
				'tab'    => 'keywords',
				'notice' => $notice,
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_ahv_keyword_manage', 'ahvazsite_keyword_handle_admin_post' );

/**
 * 1-click Excel-friendly UTF-8 BOM CSV export of the Keyword Sheet.
 */
function ahvazsite_keyword_handle_csv_export() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Unauthorized' );
	}
	check_admin_referer( 'ahv_keyword_export_action', 'ahv_export_nonce' );

	$rows          = ahvazsite_get_keyword_sheet();
	$status_labels = array(
		'published'   => 'منتشر شده (مالک قطعی)',
		'planned'     => 'در صف رودمپ',
		'opportunity' => 'فرصت پیشنهادی آینده',
		'review'      => 'نیاز به بررسی / Noindex',
	);

	$filename = 'ahvazsite-keyword-sheet-' . wp_date( 'Y-m-d' ) . '.csv';
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

	$out = fopen( 'php://output', 'w' );
	// UTF-8 BOM so Microsoft Excel displays Persian RTL columns cleanly.
	fwrite( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, array( 'ردیف', 'کلمه کلیدی اصلی', 'کلمات فرعی و LSI', 'نوع صفحه', 'هدف جستجو (Intent)', 'آدرس هدف (URL)', 'اولویت', 'وضعیت', 'قانون ضدکنیبالیزیشن و لینک‌سازی' ) );

	foreach ( $rows as $r ) {
		$st = $status_labels[ $r['status'] ?? '' ] ?? ( $r['status'] ?? '' );
		fputcsv(
			$out,
			array(
				$r['id'] ?? '',
				$r['keyword'] ?? '',
				$r['secondary'] ?? '',
				$r['page_type'] ?? '',
				$r['intent'] ?? '',
				$r['url'] ?? '',
				$r['priority'] ?? '',
				$st,
				$r['rule'] ?? '',
			)
		);
	}
	fclose( $out );
	exit;
}
add_action( 'admin_post_ahv_keyword_export', 'ahvazsite_keyword_handle_csv_export' );

/**
 * Register private team REST API routes for `/wp-json/ahvazsite/v1/keywords`.
 */
function ahvazsite_register_keyword_sheet_routes() {
	register_rest_route(
		'ahvazsite/v1',
		'/keywords',
		array(
			array(
				'methods'             => 'GET',
				'callback'            => function ( WP_REST_Request $request ) {
					if ( ! function_exists( 'ahvazsite_roadmap_is_authorized' ) || ! ahvazsite_roadmap_is_authorized( $request ) ) {
						return new WP_REST_Response( array( 'error' => 'Unauthorized team key.' ), 403 );
					}
					$rows = ahvazsite_get_keyword_sheet();
					$chk  = ahvazsite_keyword_sheet_detect_conflicts( $rows );
					$res  = new WP_REST_Response(
						array(
							'count'     => count( $rows ),
							'conflicts' => $chk['conflicts'],
							'rows'      => $rows,
						),
						200
					);
					$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
					return $res;
				},
				'permission_callback' => '__return_true',
			),
			array(
				'methods'             => 'POST',
				'callback'            => function ( WP_REST_Request $request ) {
					if ( ! function_exists( 'ahvazsite_roadmap_is_authorized' ) || ! ahvazsite_roadmap_is_authorized( $request ) ) {
						return new WP_REST_Response( array( 'error' => 'Unauthorized team key.' ), 403 );
					}
					$params = $request->get_json_params();
					if ( ! is_array( $params ) ) {
						$params = $request->get_body_params();
					}
					$action = sanitize_key( (string) ( $params['action'] ?? '' ) );

					if ( 'upsert' === $action ) {
						$row = isset( $params['row'] ) && is_array( $params['row'] ) ? $params['row'] : $params;
						$out = ahvazsite_keyword_sheet_upsert( $row );
						if ( empty( $out['ok'] ) ) {
							return new WP_REST_Response( $out, 400 );
						}
						$chk              = ahvazsite_keyword_sheet_detect_conflicts( $out['rows'] );
						$out['conflicts'] = $chk['conflicts'];
						return new WP_REST_Response( $out, 200 );
					}

					if ( 'audit_seo_meta' === $action ) {
						$post_id = absint( $params['post_id'] ?? 0 );
						$post    = $post_id > 0 ? get_post( $post_id ) : null;
						if ( ! $post ) {
							return new WP_REST_Response( array( 'error' => 'POST_NOT_FOUND' ), 404 );
						}
						$updated_fields = array();
						if ( isset( $params['post_title'] ) && '' !== trim( (string) $params['post_title'] ) ) {
							// Update post title ONLY; never change post_name (slug) to protect URL equity.
							wp_update_post(
								array(
									'ID'         => $post_id,
									'post_title' => sanitize_text_field( (string) $params['post_title'] ),
								)
							);
							$updated_fields[] = 'post_title';
						}
						if ( isset( $params['rank_math_title'] ) && '' !== trim( (string) $params['rank_math_title'] ) ) {
							update_post_meta( $post_id, 'rank_math_title', sanitize_text_field( (string) $params['rank_math_title'] ) );
							$updated_fields[] = 'rank_math_title';
						}
						if ( isset( $params['rank_math_focus_keyword'] ) && '' !== trim( (string) $params['rank_math_focus_keyword'] ) ) {
							update_post_meta( $post_id, 'rank_math_focus_keyword', sanitize_text_field( (string) $params['rank_math_focus_keyword'] ) );
							$updated_fields[] = 'rank_math_focus_keyword';
						}
						if ( isset( $params['rank_math_description'] ) && '' !== trim( (string) $params['rank_math_description'] ) ) {
							update_post_meta( $post_id, 'rank_math_description', sanitize_textarea_field( (string) $params['rank_math_description'] ) );
							$updated_fields[] = 'rank_math_description';
						}
						return new WP_REST_Response(
							array(
								'ok'             => true,
								'post_id'        => $post_id,
								'permalink'      => get_permalink( $post_id ),
								'updated_fields' => $updated_fields,
							),
							200
						);
					}

					if ( 'publish_article' === $action ) {
						$slug        = sanitize_title( (string) ( $params['slug'] ?? '' ) );
						$title       = sanitize_text_field( trim( (string) ( $params['title'] ?? '' ) ) );
						$raw_content = $params['content'] ?? '';
						if ( is_array( $raw_content ) && isset( $raw_content['value'] ) ) {
							$raw_content = $raw_content['value'];
						}
						$content = is_string( $raw_content ) ? $raw_content : '';
						if ( '' === $slug || '' === $title || '' === trim( $content ) ) {
							return new WP_REST_Response( array( 'error' => 'MISSING_REQUIRED_FIELDS' ), 400 );
						}

						$excerpt  = sanitize_textarea_field( (string) ( $params['excerpt'] ?? '' ) );
						$cat_ids  = isset( $params['categories'] ) && is_array( $params['categories'] )
							? array_values( array_filter( array_map( 'absint', $params['categories'] ) ) )
							: array( 14 );
						$existing = get_page_by_path( $slug, OBJECT, 'post' );

						$post_arr = array(
							'post_title'    => $title,
							'post_name'     => $slug,
							'post_content'  => wp_kses_post( $content ),
							'post_excerpt'  => $excerpt,
							'post_status'   => 'publish',
							'post_type'     => 'post',
							'post_category' => $cat_ids,
						);

						if ( $existing && ! empty( $existing->ID ) ) {
							$post_arr['ID'] = absint( $existing->ID );
							$post_id        = wp_update_post( $post_arr, true );
						} else {
							$post_id = wp_insert_post( $post_arr, true );
						}

						if ( is_wp_error( $post_id ) || ! $post_id ) {
							return new WP_REST_Response( array( 'error' => 'POST_SAVE_FAILED' ), 500 );
						}

						if ( ! empty( $params['rank_math_title'] ) ) {
							update_post_meta( $post_id, 'rank_math_title', sanitize_text_field( (string) $params['rank_math_title'] ) );
						}
						if ( ! empty( $params['rank_math_description'] ) ) {
							update_post_meta( $post_id, 'rank_math_description', sanitize_textarea_field( (string) $params['rank_math_description'] ) );
						}
						if ( ! empty( $params['rank_math_focus_keyword'] ) ) {
							update_post_meta( $post_id, 'rank_math_focus_keyword', sanitize_text_field( (string) $params['rank_math_focus_keyword'] ) );
						}

						// Optional FAQPage schema array: [{ q, a }, ...].
						if ( isset( $params['faq_items'] ) && is_array( $params['faq_items'] ) ) {
							$clean_faq = array();
							foreach ( $params['faq_items'] as $fi ) {
								if ( ! is_array( $fi ) ) {
									continue;
								}
								$q = sanitize_text_field( trim( (string) ( $fi['q'] ?? '' ) ) );
								$a = sanitize_textarea_field( trim( (string) ( $fi['a'] ?? '' ) ) );
								if ( '' !== $q && '' !== $a ) {
									$clean_faq[] = array( 'q' => $q, 'a' => $a );
								}
							}
							if ( ! empty( $clean_faq ) ) {
								update_post_meta( $post_id, '_ahv_post_faq_schema', $clean_faq );
							}
						}

						// Optional featured cover image upload into Media Library.
						$thumb_id = 0;
						if ( ! empty( $params['cover_base64'] ) ) {
							$raw_b64 = trim( (string) $params['cover_base64'] );
							if ( preg_match( '/^data:image\/[a-z0-9.+-]+;base64,/i', $raw_b64 ) ) {
								$raw_b64 = preg_replace( '/^data:image\/[a-z0-9.+-]+;base64,/i', '', $raw_b64 );
							}
							$binary = base64_decode( $raw_b64, true );
							if ( false !== $binary && strlen( $binary ) > 0 && strlen( $binary ) <= 5 * 1024 * 1024 ) {
								$ext  = '';
								$mime = '';
								if ( 0 === strncmp( $binary, "\xFF\xD8\xFF", 3 ) ) {
									$ext  = 'jpg';
									$mime = 'image/jpeg';
								} elseif ( 0 === strncmp( $binary, "\x89PNG\r\n\x1a\n", 8 ) ) {
									$ext  = 'png';
									$mime = 'image/png';
								} elseif ( strlen( $binary ) >= 12 && 'RIFF' === substr( $binary, 0, 4 ) && 'WEBP' === substr( $binary, 8, 4 ) ) {
									$ext  = 'webp';
									$mime = 'image/webp';
								}
								if ( '' !== $ext ) {
									$fname  = sanitize_file_name( pathinfo( (string) ( $params['cover_filename'] ?? $slug ), PATHINFO_FILENAME ) ) . '.' . $ext;
									$upload = wp_upload_bits( $fname, null, $binary );
									if ( empty( $upload['error'] ) && ! empty( $upload['file'] ) ) {
										$attach_id = wp_insert_attachment(
											array(
												'post_mime_type' => $mime,
												'post_title'     => sanitize_text_field( (string) ( $params['cover_alt'] ?? $title ) ),
												'post_content'   => '',
												'post_status'    => 'inherit',
											),
											$upload['file'],
											$post_id
										);
										if ( ! is_wp_error( $attach_id ) && $attach_id ) {
											require_once ABSPATH . 'wp-admin/includes/image.php';
											$meta = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
											if ( ! is_wp_error( $meta ) && is_array( $meta ) ) {
												wp_update_attachment_metadata( $attach_id, $meta );
											}
											update_post_meta( $attach_id, '_wp_attachment_image_alt', sanitize_text_field( (string) ( $params['cover_alt'] ?? $title ) ) );
											set_post_thumbnail( $post_id, $attach_id );
											$thumb_id = $attach_id;
										}
									}
								}
							}
						}

						// Optional auto-update of Keyword Sheet row status -> published.
						$kw_row_id = absint( $params['keyword_row_id'] ?? 0 );
						if ( $kw_row_id > 0 ) {
							$rows = ahvazsite_get_keyword_sheet();
							foreach ( $rows as $i => $r ) {
								if ( absint( $r['id'] ?? 0 ) === $kw_row_id ) {
									$rows[ $i ]['status'] = 'published';
									$rows[ $i ]['url']    = '/' . $slug . '/';
									break;
								}
							}
							update_option( AHV_KEYWORD_SHEET_OPTION, array_values( $rows ), false );
						}

						if ( class_exists( '\RankMath\Sitemap\Cache' ) && method_exists( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) {
							\RankMath\Sitemap\Cache::invalidate_storage();
						}

						return new WP_REST_Response(
							array(
								'ok'        => true,
								'post_id'   => $post_id,
								'permalink' => get_permalink( $post_id ),
								'thumb_id'  => $thumb_id,
							),
							200
						);
					}

					if ( 'append_internal_link' === $action ) {
						$post_id = absint( $params['post_id'] ?? 0 );
						$needle  = trim( (string) ( $params['needle'] ?? '' ) );
						$html    = trim( (string) ( $params['html'] ?? '' ) );
						$post    = $post_id > 0 ? get_post( $post_id ) : null;
						if ( ! $post || '' === $html ) {
							return new WP_REST_Response( array( 'error' => 'INVALID_PARAMS' ), 400 );
						}
						if ( '' !== $needle && false !== strpos( (string) $post->post_content, $needle ) ) {
							return new WP_REST_Response(
								array(
									'ok'      => true,
									'post_id' => $post_id,
									'skipped' => true,
								),
								200
							);
						}
						$updated_content = rtrim( (string) $post->post_content ) . "\n\n" . wp_kses_post( $html );
						$res_id          = wp_update_post(
							array(
								'ID'           => $post_id,
								'post_content' => $updated_content,
							),
							true
						);
						if ( is_wp_error( $res_id ) ) {
							return new WP_REST_Response( array( 'error' => 'UPDATE_FAILED' ), 500 );
						}
						if ( class_exists( '\RankMath\Sitemap\Cache' ) && method_exists( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) {
							\RankMath\Sitemap\Cache::invalidate_storage();
						}
						return new WP_REST_Response(
							array(
								'ok'        => true,
								'post_id'   => $post_id,
								'skipped'   => false,
								'permalink' => get_permalink( $post_id ),
							),
							200
						);
					}

					if ( 'publish_page' === $action ) {
						$slug     = sanitize_title( (string) ( $params['slug'] ?? '' ) );
						$title    = sanitize_text_field( trim( (string) ( $params['title'] ?? '' ) ) );
						$template = sanitize_file_name( (string) ( $params['template'] ?? '' ) );
						if ( '' === $slug || '' === $title ) {
							return new WP_REST_Response( array( 'error' => 'MISSING_REQUIRED_FIELDS' ), 400 );
						}
						$raw_content = $params['content'] ?? '';
						if ( is_array( $raw_content ) && isset( $raw_content['value'] ) ) {
							$raw_content = $raw_content['value'];
						}
						$content  = is_string( $raw_content ) ? $raw_content : '';
						$existing = get_page_by_path( $slug, OBJECT, 'page' );
						$page_arr = array(
							'post_title'   => $title,
							'post_name'    => $slug,
							'post_content' => wp_kses_post( $content ),
							'post_status'  => 'publish',
							'post_type'    => 'page',
						);
						if ( $existing && ! empty( $existing->ID ) ) {
							$page_arr['ID'] = absint( $existing->ID );
							$page_id        = wp_update_post( $page_arr, true );
						} else {
							$page_id = wp_insert_post( $page_arr, true );
						}
						if ( is_wp_error( $page_id ) || ! $page_id ) {
							return new WP_REST_Response( array( 'error' => 'PAGE_SAVE_FAILED' ), 500 );
						}
						if ( '' !== $template ) {
							update_post_meta( $page_id, '_wp_page_template', $template );
						}
						if ( ! empty( $params['rank_math_title'] ) ) {
							update_post_meta( $page_id, 'rank_math_title', sanitize_text_field( (string) $params['rank_math_title'] ) );
						}
						if ( ! empty( $params['rank_math_description'] ) ) {
							update_post_meta( $page_id, 'rank_math_description', sanitize_textarea_field( (string) $params['rank_math_description'] ) );
						}
						if ( ! empty( $params['rank_math_focus_keyword'] ) ) {
							update_post_meta( $page_id, 'rank_math_focus_keyword', sanitize_text_field( (string) $params['rank_math_focus_keyword'] ) );
						}
						$kw_row_id = absint( $params['keyword_row_id'] ?? 0 );
						if ( $kw_row_id > 0 ) {
							$rows = ahvazsite_get_keyword_sheet();
							foreach ( $rows as $i => $r ) {
								if ( absint( $r['id'] ?? 0 ) === $kw_row_id ) {
									$rows[ $i ]['status'] = 'published';
									$rows[ $i ]['url']    = '/' . $slug . '/';
									break;
								}
							}
							update_option( AHV_KEYWORD_SHEET_OPTION, array_values( $rows ), false );
						}
						if ( class_exists( '\RankMath\Sitemap\Cache' ) && method_exists( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) {
							\RankMath\Sitemap\Cache::invalidate_storage();
						}
						return new WP_REST_Response(
							array(
								'ok'        => true,
								'page_id'   => $page_id,
								'template'  => $template,
								'permalink' => get_permalink( $page_id ),
							),
							200
						);
					}

					return new WP_REST_Response( array( 'error' => 'INVALID_ACTION' ), 400 );
				},
				'permission_callback' => '__return_true',
			),
		)
	);
}
add_action( 'rest_api_init', 'ahvazsite_register_keyword_sheet_routes' );

/**
 * Output clean FAQPage JSON-LD schema for articles that store `_ahv_post_faq_schema`.
 */
function ahvazsite_output_post_faq_schema() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$items = get_post_meta( get_the_ID(), '_ahv_post_faq_schema', true );
	if ( ! is_array( $items ) || empty( $items ) ) {
		return;
	}
	$entities = array();
	foreach ( $items as $it ) {
		if ( empty( $it['q'] ) || empty( $it['a'] ) ) {
			continue;
		}
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $it['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $it['a'],
			),
		);
	}
	if ( empty( $entities ) ) {
		return;
	}
	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
}
add_action( 'wp_head', 'ahvazsite_output_post_faq_schema', 31 );

/**
 * Render the interactive Keyword & Anti-Cannibalization Sheet tab inside "رودمپ اهواز سایت".
 */
function ahvazsite_render_keyword_sheet_panel() {
	$rows       = ahvazsite_get_keyword_sheet();
	$chk        = ahvazsite_keyword_sheet_detect_conflicts( $rows );
	$conflicts  = $chk['conflicts'];
	$conf_ids   = $chk['conflict_ids'];
	$counts     = array(
		'all'         => count( $rows ),
		'published'   => 0,
		'planned'     => 0,
		'opportunity' => 0,
		'review'      => 0,
	);
	foreach ( $rows as $r ) {
		$st = $r['status'] ?? 'opportunity';
		if ( isset( $counts[ $st ] ) ) {
			$counts[ $st ]++;
		}
	}

	$export_url = wp_nonce_url(
		admin_url( 'admin-post.php?action=ahv_keyword_export' ),
		'ahv_keyword_export_action',
		'ahv_export_nonce'
	);

	$status_meta = array(
		'published'   => array( 'label' => 'منتشر شده ✓', 'bg' => '#E8F5EE', 'color' => '#146C3E' ),
		'planned'     => array( 'label' => 'در صف رودمپ', 'bg' => '#EBF3FE', 'color' => '#0071E3' ),
		'opportunity' => array( 'label' => 'فرصت پیشنهادی', 'bg' => '#F3F0FF', 'color' => '#6D28D9' ),
		'review'      => array( 'label' => 'نیاز به بررسی', 'bg' => '#FFF6E5', 'color' => '#B45309' ),
	);
	?>
	<style>
		.ahv-kw-rules { background: linear-gradient(135deg, #071933 0%, #0E3160 100%); color: #fff; border-radius: 20px; padding: 20px 24px; margin-top: 18px; }
		.ahv-kw-rules h3 { margin: 0 0 10px; font-size: 15.5px; font-weight: 800; color: #fff; }
		.ahv-kw-rules-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; }
		.ahv-kw-rule-item { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.14); border-radius: 13px; padding: 11px 14px; font-size: 12.2px; line-height: 1.75; color: #E2EEFF; }
		.ahv-kw-rule-item strong { display: block; color: #fff; font-size: 12.8px; margin-bottom: 3px; }
		.ahv-kw-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
		.ahv-kw-filters { display: flex; flex-wrap: wrap; gap: 6px; }
		.ahv-kw-chip { border: 1px solid #D5E2F2; background: #fff; color: #334155; border-radius: 999px; padding: 6px 13px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all .15s; }
		.ahv-kw-chip.is-active, .ahv-kw-chip:hover { background: #0071E3; border-color: #0071E3; color: #fff; }
		.ahv-kw-search { min-width: 240px; padding: 7px 13px; border: 1px solid #CBD5E1; border-radius: 11px; font-size: 12.5px; }
		.ahv-kw-table-wrap { overflow-x: auto; border: 1px solid #E2EAF6; border-radius: 16px; background: #fff; }
		.ahv-kw-table { width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: right; }
		.ahv-kw-table th { background: #F5F9FF; color: #071933; font-weight: 800; padding: 12px 12px; border-bottom: 1px solid #E2EAF6; white-space: nowrap; }
		.ahv-kw-table td { padding: 11px 12px; border-bottom: 1px solid #EEF3FA; vertical-align: top; color: #1E293B; line-height: 1.7; }
		.ahv-kw-table tr:last-child td { border-bottom: 0; }
		.ahv-kw-table tr:hover td { background: #FAFDFE; }
		.ahv-kw-table tr.is-conflict td { background: #FEF2F2; }
		.ahv-kw-main { font-weight: 800; color: #071933; font-size: 13px; }
		.ahv-kw-sub { font-size: 11.2px; color: #64748B; margin-top: 3px; }
		.ahv-kw-url { direction: ltr; display: inline-block; font-family: ui-monospace, SFMono-Regular, monospace; font-size: 11.5px; background: #F1F5F9; color: #0B2D5C; padding: 2px 8px; border-radius: 7px; text-decoration: none; }
		.ahv-kw-url:hover { background: #E0EEFF; color: #0071E3; }
		.ahv-kw-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; }
		.ahv-kw-alert-ok { margin-top: 14px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; border-radius: 14px; padding: 11px 16px; font-size: 12.8px; font-weight: 700; }
		.ahv-kw-alert-err { margin-top: 14px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; border-radius: 14px; padding: 12px 16px; font-size: 12.8px; font-weight: 700; }
	</style>

	<div class="ahv-rm-stats">
		<div class="ahv-rm-stat">
			<div class="k">کل کلمات کلیدی نقشه</div>
			<div class="v"><?php echo esc_html( ahvazsite_to_persian_digits( $counts['all'] ) ); ?> کلمه</div>
		</div>
		<div class="ahv-rm-stat">
			<div class="k">منتشر شده (مالک قطعی)</div>
			<div class="v" style="color:#146C3E;"><?php echo esc_html( ahvazsite_to_persian_digits( $counts['published'] ) ); ?> صفحه</div>
		</div>
		<div class="ahv-rm-stat">
			<div class="k">در صف رودمپ ۷ روزه</div>
			<div class="v" style="color:#0071E3;"><?php echo esc_html( ahvazsite_to_persian_digits( $counts['planned'] ) ); ?> صفحه</div>
		</div>
		<div class="ahv-rm-stat">
			<div class="k">فرصت‌های طلایی آینده</div>
			<div class="v" style="color:#6D28D9;"><?php echo esc_html( ahvazsite_to_persian_digits( $counts['opportunity'] ) ); ?> صفحه</div>
		</div>
		<div class="ahv-rm-stat">
			<div class="k">وضعیت کنیبالیزیشن</div>
			<?php if ( empty( $conflicts ) ) : ?>
				<div class="v" style="color:#146C3E;">۰ تداخل ✓</div>
			<?php else : ?>
				<div class="v" style="color:#DC2626;"><?php echo esc_html( ahvazsite_to_persian_digits( count( $conflicts ) ) ); ?> هشدار!</div>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( empty( $conflicts ) ) : ?>
		<div class="ahv-kw-alert-ok">✓ بررسی خودکار کنیبالیزیشن: هیچ کلمه کلیدی اصلی یا آدرس تکراری در نقشه سئو وجود ندارد — هر هدف جستجو دقیقاً یک URL اختصاصی دارد.</div>
	<?php else : ?>
		<div class="ahv-kw-alert-err">
			⚠ هشدار کنیبالیزیشن تشخیص داده شد:
			<ul style="margin:6px 0 0;padding-right:18px;">
				<?php foreach ( $conflicts as $c ) : ?>
					<li><?php echo esc_html( $c ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<div class="ahv-kw-rules">
		<h3>قوانین طلایی سئو و منع کنیبالیزیشن اهواز سایت (اجباری برای کل تیم و آنتی‌گرویتی)</h3>
		<div class="ahv-kw-rules-grid">
			<div class="ahv-kw-rule-item">
				<strong>۱. یک هدف جستجو = یک URL قطعی</strong>
				هیچ‌وقت هم‌زمان یک لندینگ و یک مقاله برای یک کلمه کلیدی یکسان (مثلاً طراحی سایت دندانپزشکی اهواز) نمی‌سازیم.
			</div>
			<div class="ahv-kw-rule-item">
				<strong>۲. تفکیک تجاری از آموزشی (Hub &amp; Spoke)</strong>
				صفحات خدماتی/تعرفه هدف تجاری دارند؛ مقالات آموزشی روی کلمات دم‌بلند (چک‌لیست، مراحل، اینماد، گوگل مپ) بسته می‌شوند و به صفحه اصلی لینک می‌دهند.
			</div>
			<div class="ahv-kw-rule-item">
				<strong>۳. استعلام قبل از هر انتشار جدید</strong>
				پیش از ساخت هر مقاله، لندینگ یا روز جدید رودمپ، این شیت و صفحات زنده سایت چک می‌شود تا تداخل صفر بماند.
			</div>
			<div class="ahv-kw-rule-item">
				<strong>۴. حفظ آدرس‌های منتشرشده (صفر ۴۰۴)</strong>
				هنگام ممیزی، URL/اسلاگ صفحات قدیمی را بی‌دلیل تغییر نمی‌دهیم؛ فقط تایتل، تمرکز سئو و لینک‌سازی داخلی اصلاح می‌شود.
			</div>
		</div>
	</div>

	<div class="ahv-card" style="margin-top:20px;">
		<div class="ahv-kw-toolbar">
			<div class="ahv-kw-filters" id="ahv-kw-filters">
				<button type="button" class="ahv-kw-chip is-active" data-kw-filter="all">همه (<?php echo esc_html( ahvazsite_to_persian_digits( $counts['all'] ) ); ?>)</button>
				<button type="button" class="ahv-kw-chip" data-kw-filter="published">منتشر شده (<?php echo esc_html( ahvazsite_to_persian_digits( $counts['published'] ) ); ?>)</button>
				<button type="button" class="ahv-kw-chip" data-kw-filter="planned">در صف رودمپ (<?php echo esc_html( ahvazsite_to_persian_digits( $counts['planned'] ) ); ?>)</button>
				<button type="button" class="ahv-kw-chip" data-kw-filter="opportunity">فرصت پیشنهادی (<?php echo esc_html( ahvazsite_to_persian_digits( $counts['opportunity'] ) ); ?>)</button>
				<button type="button" class="ahv-kw-chip" data-kw-filter="review">نیاز به بررسی (<?php echo esc_html( ahvazsite_to_persian_digits( $counts['review'] ) ); ?>)</button>
			</div>
			<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
				<input type="search" id="ahv-kw-search" class="ahv-kw-search" placeholder="جستجو در کلمات کلیدی، آدرس یا صنف..." />
				<a href="<?php echo esc_url( $export_url ); ?>" class="ahv-btn-primary" style="padding:8px 16px;font-size:12.2px;text-decoration:none;">⬇ دانلود اکسل (CSV)</a>
			</div>
		</div>

		<div class="ahv-kw-table-wrap">
			<table class="ahv-kw-table" id="ahv-kw-table">
				<thead>
					<tr>
						<th>#</th>
						<th>کلمه کلیدی اصلی و فرعی (LSI)</th>
						<th>نوع صفحه</th>
						<th>هدف جستجو</th>
						<th>آدرس هدف (URL)</th>
						<th>اولویت</th>
						<th>وضعیت</th>
						<th>قانون ضدکنیبالیزیشن و لینک‌سازی</th>
						<th>عملیات</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $row ) : ?>
						<?php
						$rid     = absint( $row['id'] ?? 0 );
						$st      = $row['status'] ?? 'opportunity';
						$st_info = $status_meta[ $st ] ?? $status_meta['opportunity'];
						$is_conf = ! empty( $conf_ids[ $rid ] );
						$url_val = (string) ( $row['url'] ?? '' );
						$full_u  = ( '' !== $url_val ) ? home_url( $url_val ) : '';
						$search_haystack = mb_strtolower( implode( ' ', array( $row['keyword'] ?? '', $row['secondary'] ?? '', $row['page_type'] ?? '', $row['intent'] ?? '', $url_val, $row['rule'] ?? '' ) ), 'UTF-8' );
						?>
						<tr class="<?php echo $is_conf ? 'is-conflict' : ''; ?>" data-kw-status="<?php echo esc_attr( $st ); ?>" data-kw-search="<?php echo esc_attr( $search_haystack ); ?>">
							<td style="font-weight:700;color:#64748B;"><?php echo esc_html( ahvazsite_to_persian_digits( $rid ) ); ?></td>
							<td style="min-width:210px;">
								<div class="ahv-kw-main"><?php echo esc_html( $row['keyword'] ?? '' ); ?></div>
								<?php if ( ! empty( $row['secondary'] ) ) : ?>
									<div class="ahv-kw-sub"><?php echo esc_html( $row['secondary'] ); ?></div>
								<?php endif; ?>
							</td>
							<td style="white-space:nowrap;font-weight:600;"><?php echo esc_html( $row['page_type'] ?? '' ); ?></td>
							<td style="white-space:nowrap;">
								<span class="ahv-kw-badge" style="background:#F1F5F9;color:#334155;"><?php echo esc_html( $row['intent'] ?? '' ); ?></span>
							</td>
							<td>
								<?php if ( 'published' === $st && '' !== $full_u ) : ?>
									<a href="<?php echo esc_url( $full_u ); ?>" target="_blank" rel="noopener" class="ahv-kw-url"><?php echo esc_html( $url_val ); ?> ↗</a>
								<?php else : ?>
									<span class="ahv-kw-url"><?php echo esc_html( $url_val ?: '—' ); ?></span>
								<?php endif; ?>
							</td>
							<td style="white-space:nowrap;font-weight:700;color:#0B2D5C;"><?php echo esc_html( $row['priority'] ?? 'بالا' ); ?></td>
							<td>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:0;">
									<?php wp_nonce_field( 'ahv_keyword_admin_action', 'ahv_keyword_nonce' ); ?>
									<input type="hidden" name="action" value="ahv_keyword_manage" />
									<input type="hidden" name="ahv_kw_op" value="status" />
									<input type="hidden" name="ahv_kw_id" value="<?php echo esc_attr( $rid ); ?>" />
									<select name="ahv_kw_status" onchange="this.form.submit()" style="font-size:11.5px;font-weight:700;border-radius:999px;border:1px solid transparent;padding:3px 8px;background:<?php echo esc_attr( $st_info['bg'] ); ?>;color:<?php echo esc_attr( $st_info['color'] ); ?>;cursor:pointer;">
										<?php foreach ( $status_meta as $k => $m ) : ?>
											<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $st, $k ); ?>><?php echo esc_html( $m['label'] ); ?></option>
										<?php endforeach; ?>
									</select>
								</form>
							</td>
							<td style="min-width:230px;font-size:12px;color:#334155;"><?php echo esc_html( $row['rule'] ?? '' ); ?></td>
							<td>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:0;" onsubmit="return confirm('این ردیف از شیت کلمات کلیدی حذف شود؟');">
									<?php wp_nonce_field( 'ahv_keyword_admin_action', 'ahv_keyword_nonce' ); ?>
									<input type="hidden" name="action" value="ahv_keyword_manage" />
									<input type="hidden" name="ahv_kw_op" value="delete" />
									<input type="hidden" name="ahv_kw_id" value="<?php echo esc_attr( $rid ); ?>" />
									<button type="submit" class="ahv-btn-light" style="background:#FEE2E2;color:#991B1B;padding:4px 9px;font-size:11px;">حذف</button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="ahv-card" style="margin-top:18px;">
		<details class="ahv-rm-details">
			<summary style="font-size:14px;">+ افزودن کلمه کلیدی و صفحه جدید به شیت (با بررسی خودکار کنیبالیزیشن)</summary>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:14px;">
				<?php wp_nonce_field( 'ahv_keyword_admin_action', 'ahv_keyword_nonce' ); ?>
				<input type="hidden" name="action" value="ahv_keyword_manage" />
				<input type="hidden" name="ahv_kw_op" value="add" />
				<div class="ahv-grid">
					<div class="ahv-field">
						<label>کلمه کلیدی اصلی *</label>
						<input type="text" name="ahv_kw_keyword" placeholder="مثلاً: طراحی سایت کلینیک زیبایی در اهواز" required />
					</div>
					<div class="ahv-field">
						<label>کلمات فرعی و LSI</label>
						<input type="text" name="ahv_kw_secondary" placeholder="با ویرگول جدا کنید..." />
					</div>
					<div class="ahv-field">
						<label>نوع صفحه</label>
						<input type="text" name="ahv_kw_page_type" value="لندینگ صنفی" />
					</div>
					<div class="ahv-field">
						<label>هدف جستجو (Search Intent)</label>
						<select name="ahv_kw_intent">
							<option value="تجاری (Transactional)">تجاری (Transactional)</option>
							<option value="تجاری-صنفی">تجاری-صنفی</option>
							<option value="استعلام قیمت (Commercial)">استعلام قیمت (Commercial)</option>
							<option value="آموزشی (Informational)">آموزشی (Informational)</option>
							<option value="محلی-تجاری (Local)">محلی-تجاری (Local)</option>
						</select>
					</div>
					<div class="ahv-field">
						<label>آدرس هدف (اسلاگ انگلیسی)</label>
						<input type="text" dir="ltr" name="ahv_kw_url" placeholder="/beauty-clinic-web-design-ahvaz/" />
					</div>
					<div class="ahv-field">
						<label>اولویت</label>
						<select name="ahv_kw_priority">
							<option value="خیلی بالا">خیلی بالا</option>
							<option value="بالا" selected>بالا</option>
							<option value="متوسط">متوسط</option>
						</select>
					</div>
					<div class="ahv-field">
						<label>وضعیت</label>
						<select name="ahv_kw_status">
							<option value="opportunity">فرصت پیشنهادی</option>
							<option value="planned">در صف رودمپ</option>
							<option value="published">منتشر شده</option>
							<option value="review">نیاز به بررسی</option>
						</select>
					</div>
				</div>
				<div class="ahv-field" style="margin-top:12px;">
					<label>قانون ضدکنیبالیزیشن و استراتژی لینک‌سازی داخلی</label>
					<textarea rows="2" name="ahv_kw_rule" placeholder="توضیح دهید این صفحه چه تمایزی با صفحات موجود دارد و به کدام صفحه اصلی لینک می‌دهد..."></textarea>
				</div>
				<div style="margin-top:12px;">
					<button type="submit" class="ahv-btn-primary" style="padding:9px 22px;font-size:13px;">افزودن به شیت کلمات کلیدی</button>
				</div>
			</form>
		</details>
	</div>

	<script>
	(function(){
		var currentFilter = 'all';
		var searchInput = document.getElementById('ahv-kw-search');
		var rows = document.querySelectorAll('#ahv-kw-table tbody tr');
		function applyFilter() {
			var q = (searchInput && searchInput.value ? searchInput.value.trim().toLowerCase() : '');
			rows.forEach(function(tr){
				var st = tr.getAttribute('data-kw-status') || '';
				var hay = tr.getAttribute('data-kw-search') || '';
				var matchStatus = (currentFilter === 'all' || st === currentFilter);
				var matchQuery = (!q || hay.indexOf(q) !== -1);
				tr.style.display = (matchStatus && matchQuery) ? '' : 'none';
			});
		}
		document.querySelectorAll('[data-kw-filter]').forEach(function(btn){
			btn.addEventListener('click', function(){
				currentFilter = btn.getAttribute('data-kw-filter') || 'all';
				document.querySelectorAll('[data-kw-filter]').forEach(function(b){ b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				applyFilter();
			});
		});
		if (searchInput) {
			searchInput.addEventListener('input', applyFilter);
		}
	})();
	</script>
	<?php
}
