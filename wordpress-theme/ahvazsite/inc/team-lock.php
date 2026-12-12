<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AHV_TEAM_KEY_HASH', '68268ae33e49c9773d8f9b018fa6a53b82e2d82906e5d1f431eaf39d607449c3' );
define( 'AHV_TEAM_LOCK_OPTION', 'ahvazsite_team_lock_state' );
define( 'AHV_TEAM_GITHUB_REPO', 'https://github.com/tcmamin/siteahvaz' );

function ahvazsite_to_persian_digits( $str ) {
	$en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	return str_replace( $en, $fa, (string) $str );
}

function ahvazsite_gregorian_to_jalali( $gy, $gm, $gd ) {
	$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$gy2   = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
	$days  = 355666 + ( 365 * $gy ) + (int) ( ( $gy2 + 3 ) / 4 ) - (int) ( ( $gy2 + 99 ) / 100 ) + (int) ( ( $gy2 + 399 ) / 400 ) + $gd + $g_d_m[ $gm - 1 ];
	$jy    = -1595 + ( 33 * (int) ( $days / 12053 ) );
	$days %= 12053;
	$jy   += 4 * (int) ( $days / 1461 );
	$days %= 1461;
	if ( $days > 365 ) {
		$jy   += (int) ( ( $days - 1 ) / 365 );
		$days  = ( $days - 1 ) % 365;
	}
	if ( $days < 186 ) {
		$jm = 1 + (int) ( $days / 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + (int) ( ( $days - 186 ) / 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}
	return array( $jy, $jm, $jd );
}

function ahvazsite_parse_wp_datetime( $datetime_str ) {
	$datetime_str = trim( (string) $datetime_str );
	if ( '' === $datetime_str ) {
		return null;
	}
	try {
		$tz = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'Asia/Tehran' );
		$dt = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $datetime_str, $tz );
		if ( ! $dt ) {
			$dt = new DateTimeImmutable( $datetime_str, $tz );
		}
		return $dt;
	} catch ( Exception $e ) {
		return null;
	}
}

function ahvazsite_format_jalali_datetime( $datetime_str, $with_time = true ) {
	$dt = ahvazsite_parse_wp_datetime( $datetime_str );
	if ( ! $dt ) {
		return ahvazsite_to_persian_digits( $datetime_str ?: '—' );
	}
	$months = array(
		1  => 'فروردین',
		2  => 'اردیبهشت',
		3  => 'خرداد',
		4  => 'تیر',
		5  => 'مرداد',
		6  => 'شهریور',
		7  => 'مهر',
		8  => 'آبان',
		9  => 'آذر',
		10 => 'دی',
		11 => 'بهمن',
		12 => 'اسفند',
	);
	list( $jy, $jm, $jd ) = ahvazsite_gregorian_to_jalali( (int) $dt->format( 'Y' ), (int) $dt->format( 'n' ), (int) $dt->format( 'j' ) );
	$date_fa = $jd . ' ' . ( $months[ $jm ] ?? $jm ) . ' ' . $jy;
	if ( ! $with_time ) {
		return ahvazsite_to_persian_digits( $date_fa );
	}
	$time_fa = $dt->format( 'H:i' );
	return ahvazsite_to_persian_digits( $date_fa . ' · ساعت ' . $time_fa );
}

function ahvazsite_format_jalali_time_only( $datetime_str ) {
	$dt = ahvazsite_parse_wp_datetime( $datetime_str );
	if ( ! $dt ) {
		return ahvazsite_to_persian_digits( $datetime_str ?: '—' );
	}
	return ahvazsite_to_persian_digits( $dt->format( 'H:i' ) );
}

function ahvazsite_format_duration_fa( $start_str, $end_str ) {
	$s = ahvazsite_parse_wp_datetime( $start_str );
	$e = ahvazsite_parse_wp_datetime( $end_str );
	if ( ! $s || ! $e ) {
		return '';
	}
	$diff = max( 0, $e->getTimestamp() - $s->getTimestamp() );
	if ( $diff < 60 ) {
		return ahvazsite_to_persian_digits( $diff . ' ثانیه' );
	}
	$mins = (int) floor( $diff / 60 );
	if ( $mins < 60 ) {
		return ahvazsite_to_persian_digits( $mins . ' دقیقه' );
	}
	$hours = (int) floor( $mins / 60 );
	$rem   = $mins % 60;
	if ( $rem > 0 ) {
		return ahvazsite_to_persian_digits( $hours . ' ساعت و ' . $rem . ' دقیقه' );
	}
	return ahvazsite_to_persian_digits( $hours . ' ساعت' );
}

function ahvazsite_sanitize_string_list( $items, $limit = 30 ) {
	if ( is_string( $items ) ) {
		$items = preg_split( '/\r\n|\r|\n/', $items );
	}
	if ( ! is_array( $items ) ) {
		return array();
	}
	$clean = array();
	foreach ( $items as $item ) {
		$val = sanitize_text_field( (string) $item );
		if ( '' !== $val && ! in_array( $val, $clean, true ) ) {
			$clean[] = $val;
		}
		if ( count( $clean ) >= $limit ) {
			break;
		}
	}
	return $clean;
}

function ahvazsite_get_team_lock() {
	$default = array(
		'active'     => false,
		'editor'     => '',
		'note'       => '',
		'started_at' => '',
		'activities' => array(),
		'history'    => array(),
	);
	$state = get_option( AHV_TEAM_LOCK_OPTION, array() );
	if ( ! is_array( $state ) ) {
		return $default;
	}
	$merged = wp_parse_args( $state, $default );
	if ( ! is_array( $merged['activities'] ) ) {
		$merged['activities'] = array();
	}
	if ( ! is_array( $merged['history'] ) ) {
		$merged['history'] = array();
	}
	return $merged;
}

function ahvazsite_update_team_lock( $action, $editor = '', $note = '', $extra = array() ) {
	$state = ahvazsite_get_team_lock();
	$now   = wp_date( 'Y-m-d H:i:s' );

	if ( 'start' === $action ) {
		$state['active']     = true;
		$state['editor']     = sanitize_text_field( $editor ?: 'تیم اهواز سایت' );
		$state['note']       = sanitize_text_field( $note );
		$state['started_at'] = $now;
		$state['activities'] = array();
	} elseif ( 'log' === $action ) {
		$summary = sanitize_text_field( $note );
		$files   = ahvazsite_sanitize_string_list( $extra['files'] ?? array(), 40 );
		if ( '' !== $summary || ! empty( $files ) ) {
			$activities   = is_array( $state['activities'] ) ? $state['activities'] : array();
			$activities[] = array(
				'time'    => $now,
				'summary' => $summary ?: 'به‌روزرسانی فایل‌ها روی سرور',
				'files'   => $files,
			);
			$state['activities'] = array_slice( $activities, -40 );
		}
	} elseif ( 'finish' === $action || 'force_release' === $action ) {
		$prev_editor = ! empty( $editor ) ? sanitize_text_field( $editor ) : ( $state['editor'] ?: 'تیم اهواز سایت' );
		$changes     = ahvazsite_sanitize_string_list( $extra['changes'] ?? array(), 30 );
		$files       = ahvazsite_sanitize_string_list( $extra['files'] ?? array(), 50 );
		$activities  = is_array( $state['activities'] ) ? $state['activities'] : array();

		foreach ( $activities as $act ) {
			if ( ! empty( $act['files'] ) && is_array( $act['files'] ) ) {
				foreach ( $act['files'] as $af ) {
					$af = sanitize_text_field( (string) $af );
					if ( '' !== $af && ! in_array( $af, $files, true ) ) {
						$files[] = $af;
					}
				}
			}
		}

		$commit_sha = preg_replace( '/[^a-fA-F0-9]/', '', (string) ( $extra['commit_sha'] ?? '' ) );
		$commit_url = '';
		if ( ! empty( $extra['commit_url'] ) ) {
			$commit_url = esc_url_raw( (string) $extra['commit_url'] );
		} elseif ( strlen( $commit_sha ) >= 7 ) {
			$commit_url = AHV_TEAM_GITHUB_REPO . '/commit/' . $commit_sha;
		}

		$entry = array(
			'editor'      => $prev_editor,
			'note'        => sanitize_text_field( $note ?: $state['note'] ),
			'changes'     => $changes,
			'files'       => array_slice( $files, 0, 50 ),
			'activities'  => $activities,
			'started_at'  => $state['started_at'] ?: $now,
			'finished_at' => $now,
			'commit_sha'  => $commit_sha,
			'commit_url'  => $commit_url,
			'forced'      => ( 'force_release' === $action ),
		);
		$history             = is_array( $state['history'] ) ? $state['history'] : array();
		array_unshift( $history, $entry );
		$state['history']    = array_slice( $history, 0, 50 );
		$state['active']     = false;
		$state['editor']     = '';
		$state['note']       = '';
		$state['started_at'] = '';
		$state['activities'] = array();
	}

	update_option( AHV_TEAM_LOCK_OPTION, $state, false );
	return $state;
}

function ahvazsite_register_team_lock_routes() {
	register_rest_route(
		'ahvazsite/v1',
		'/team-lock',
		array(
			array(
				'methods'             => 'GET',
				'callback'            => function () {
					$res = new WP_REST_Response( ahvazsite_get_team_lock(), 200 );
					$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
					return $res;
				},
				'permission_callback' => '__return_true',
			),
			array(
				'methods'             => 'POST',
				'callback'            => function ( WP_REST_Request $request ) {
					$key = (string) $request->get_header( 'x-ahv-team-key' );
					if ( '' === $key || ! hash_equals( AHV_TEAM_KEY_HASH, hash( 'sha256', $key ) ) ) {
						return new WP_REST_Response( array( 'error' => 'Unauthorized team key.' ), 403 );
					}

					$params = $request->get_json_params();
					if ( ! is_array( $params ) ) {
						$params = $request->get_body_params();
					}
					$action = sanitize_key( $params['action'] ?? '' );
					$editor = sanitize_text_field( $params['editor'] ?? '' );
					$note   = sanitize_text_field( $params['note'] ?? ( $params['summary'] ?? '' ) );
					$force  = ! empty( $params['force'] );

					$current = ahvazsite_get_team_lock();
					if ( 'start' === $action && $current['active'] && ! $force && $current['editor'] !== $editor ) {
						return new WP_REST_Response(
							array(
								'error'   => 'LOCKED_BY_OTHER',
								'message' => 'سایت در حال حاضر توسط ' . $current['editor'] . ' در حال ویرایش است.',
								'state'   => $current,
							),
							409
						);
					}

					if ( ! in_array( $action, array( 'start', 'log', 'finish', 'force_release' ), true ) ) {
						return new WP_REST_Response( array( 'error' => 'Invalid action.' ), 400 );
					}

					$extra = array(
						'changes'    => $params['changes'] ?? array(),
						'files'      => $params['files'] ?? array(),
						'commit_sha' => $params['commit_sha'] ?? '',
						'commit_url' => $params['commit_url'] ?? '',
					);

					$updated = ahvazsite_update_team_lock( $action, $editor, $note, $extra );
					$res     = new WP_REST_Response( $updated, 200 );
					$res->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
					return $res;
				},
				'permission_callback' => '__return_true',
			),
		)
	);
}
add_action( 'rest_api_init', 'ahvazsite_register_team_lock_routes' );

function ahvazsite_team_lock_admin_bar( $wp_admin_bar ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$state = ahvazsite_get_team_lock();
	if ( $state['active'] ) {
		$title = '<span style="display:inline-flex;align-items:center;gap:6px;background:rgba(245,158,11,0.18);padding:0 10px;border-radius:999px;"><span class="ahv-dot-pulse" style="width:8px;height:8px;border-radius:9999px;background:#F59E0B;display:inline-block;"></span><span style="color:#FDE68A;font-weight:700;">در حال ویرایش: ' . esc_html( $state['editor'] ) . '</span></span>';
	} else {
		$title = '<span style="display:inline-flex;align-items:center;gap:6px;background:rgba(34,197,94,0.14);padding:0 10px;border-radius:999px;"><span style="width:8px;height:8px;border-radius:9999px;background:#22C55E;display:inline-block;"></span><span style="color:#DCFCE7;font-weight:600;">تیم اهواز سایت: آزاد</span></span>';
	}
	$wp_admin_bar->add_node(
		array(
			'id'    => 'ahvazsite-team-lock',
			'title' => $title,
			'href'  => admin_url( 'admin.php?page=ahvazsite-team-sync' ),
		)
	);
	$wp_admin_bar->add_node(
		array(
			'id'     => 'ahvazsite-roadmap-link',
			'parent' => 'ahvazsite-team-lock',
			'title'  => 'رودمپ ۷ روزه اهواز سایت',
			'href'   => admin_url( 'admin.php?page=ahvazsite-roadmap' ),
		)
	);
}
add_action( 'admin_bar_menu', 'ahvazsite_team_lock_admin_bar', 90 );

function ahvazsite_team_lock_menu() {
	add_submenu_page(
		'ahvazsite-settings',
		'وضعیت ویرایش و لاگ تغییرات تیم (امین / امین پرتابل / پیمان)',
		'لاگ تیم و گیت‌هاب',
		'manage_options',
		'ahvazsite-team-sync',
		'ahvazsite_render_team_sync_page'
	);
}
add_action( 'admin_menu', 'ahvazsite_team_lock_menu', 20 );

function ahvazsite_team_lock_handle_admin_post() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_POST['ahv_team_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ahv_team_admin_nonce'] ) ), 'ahv_team_admin_action' ) ) {
		return;
	}
	$action = sanitize_key( $_POST['ahv_team_action'] ?? '' );
	$editor = sanitize_text_field( wp_unslash( $_POST['ahv_team_editor'] ?? '' ) );
	$note   = sanitize_text_field( wp_unslash( $_POST['ahv_team_note'] ?? '' ) );
	if ( in_array( $action, array( 'start', 'log', 'finish', 'force_release' ), true ) ) {
		ahvazsite_update_team_lock( $action, $editor, $note );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=ahvazsite-team-sync&updated=1' ) );
	exit;
}
add_action( 'admin_post_ahv_team_lock_toggle', 'ahvazsite_team_lock_handle_admin_post' );

function ahvazsite_render_team_sync_page() {
	$state = ahvazsite_get_team_lock();
	if ( function_exists( 'ahvazsite_render_admin_styles' ) ) {
		ahvazsite_render_admin_styles();
	}
	?>
	<style>
		.ahv-log-list { display: flex; flex-direction: column; gap: 14px; }
		.ahv-log-item { border: 1px solid #E2EAF6; border-radius: 16px; padding: 18px 20px; background: #FAFBFD; transition: border-color .16s ease, box-shadow .16s ease; }
		.ahv-log-item:hover { border-color: #BFD7F7; box-shadow: 0 10px 26px rgba(7, 25, 51, 0.05); }
		.ahv-log-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
		.ahv-log-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 12.5px; color: #42526E; }
		.ahv-pill-time { background: #EEF4FD; color: #0B2D5C; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 600; }
		.ahv-pill-dur { background: #E8F5EE; color: #146C3E; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
		.ahv-pill-gh { display: inline-flex; align-items: center; gap: 6px; background: #071933; color: #fff !important; padding: 6px 13px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; }
		.ahv-pill-gh:hover { background: #0071E3; color: #fff !important; }
		.ahv-log-title { margin: 12px 0 0; font-size: 14.5px; font-weight: 700; color: #071933; }
		.ahv-log-bullets { margin: 10px 0 0; padding: 0 18px 0 0; list-style: disc; color: #2B394F; font-size: 13px; line-height: 1.9; }
		.ahv-log-files { margin-top: 12px; display: flex; flex-wrap: wrap; gap: 6px; }
		.ahv-file-chip { background: #fff; border: 1px solid #D5E0F0; color: #334155; padding: 3px 9px; border-radius: 8px; font-size: 11.5px; direction: ltr; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace !important; }
		.ahv-live-acts { margin-top: 14px; border-top: 1px dashed #F5D08A; padding-top: 12px; }
		.ahv-live-acts ul { margin: 6px 0 0; padding: 0 18px 0 0; list-style: disc; font-size: 12.5px; color: #78350F; line-height: 1.85; }
	</style>
	<div class="ahv-admin-wrap">
		<div class="ahv-header">
			<div>
				<h1>لاگ فعالیت‌ها و وضعیت ویرایش تیم (امین / امین پرتابل / پیمان)</h1>
				<p>ثبت دقیق تاریخ شمسی، بازه زمانی هر اجرا، لیست تغییرات انجام‌شده و لینک مستقیم کامیت‌های GitHub</p>
			</div>
			<div style="display:flex;flex-wrap:wrap;gap:8px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=ahvazsite-roadmap' ) ); ?>" class="ahv-btn-light" style="background:#fff;color:#071933;">رودمپ ۷ روزه اهواز سایت</a>
				<a href="<?php echo esc_url( AHV_TEAM_GITHUB_REPO . '/commits/main' ); ?>" target="_blank" rel="noopener" class="ahv-btn-light" style="background:rgba(255,255,255,0.18);color:#fff;">تاریخچه کامیت‌های GitHub ↖</a>
				<a href="<?php echo esc_url( AHV_TEAM_GITHUB_REPO ); ?>" target="_blank" rel="noopener" class="ahv-btn-light" style="background:rgba(255,255,255,0.12);color:#fff;">مخزن GitHub ↖</a>
			</div>
		</div>

		<div class="ahv-card" style="margin-top:20px;">
			<?php if ( $state['active'] ) : ?>
				<div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:16px;padding:18px 20px;">
					<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
						<div>
							<div style="display:inline-flex;align-items:center;gap:8px;font-size:15px;font-weight:700;color:#B45309;">
								<span class="ahv-dot-pulse" style="width:10px;height:10px;border-radius:999px;background:#F59E0B;display:inline-block;"></span>
								<span>در حال ویرایش توسط <?php echo esc_html( $state['editor'] ); ?></span>
							</div>
							<p style="margin:8px 0 0;font-size:13px;color:#78350F;">
								شروع جلسه: <strong><?php echo esc_html( ahvazsite_format_jalali_datetime( $state['started_at'] ) ); ?></strong>
								<?php if ( ! empty( $state['note'] ) ) : ?>
									&nbsp;·&nbsp; موضوع: <strong><?php echo esc_html( $state['note'] ); ?></strong>
								<?php endif; ?>
							</p>
						</div>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<?php wp_nonce_field( 'ahv_team_admin_action', 'ahv_team_admin_nonce' ); ?>
							<input type="hidden" name="action" value="ahv_team_lock_toggle" />
							<input type="hidden" name="ahv_team_action" value="force_release" />
							<button type="submit" class="ahv-btn-light" style="background:#FEE2E2;color:#B91C1C;">پایان دستی و آزاد کردن قفل</button>
						</form>
					</div>
					<?php if ( ! empty( $state['activities'] ) ) : ?>
						<div class="ahv-live-acts">
							<strong style="font-size:12.5px;color:#92400E;">کارهای ثبت‌شده در این جلسه تا این لحظه:</strong>
							<ul>
								<?php foreach ( $state['activities'] as $act ) : ?>
									<li>
										<strong>ساعت <?php echo esc_html( ahvazsite_format_jalali_time_only( $act['time'] ?? '' ) ); ?>:</strong>
										<?php echo esc_html( $act['summary'] ?? '' ); ?>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;background:#F0FDF4;border:1px solid #BBF7D0;border-radius:16px;padding:18px 20px;">
					<div style="display:inline-flex;align-items:center;gap:8px;font-size:15px;font-weight:700;color:#15803D;">
						<span style="width:10px;height:10px;border-radius:999px;background:#22C55E;display:inline-block;"></span>
						<span>سایت آزاد است — آماده شروع جلسه جدید</span>
					</div>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
						<?php wp_nonce_field( 'ahv_team_admin_action', 'ahv_team_admin_nonce' ); ?>
						<input type="hidden" name="action" value="ahv_team_lock_toggle" />
						<input type="hidden" name="ahv_team_action" value="start" />
						<select name="ahv_team_editor" style="min-height:38px;border-radius:10px;border:1px solid #D5E0F0;padding:0 12px;">
							<option value="امین">امین</option>
							<option value="امین پرتابل">امین پرتابل</option>
							<option value="پیمان">پیمان</option>
						</select>
						<input type="text" name="ahv_team_note" placeholder="توضیح کوتاه کار..." style="min-width:220px;min-height:38px;border-radius:10px;border:1px solid #D5E0F0;padding:0 12px;" />
						<button type="submit" class="ahv-btn-primary" style="padding:8px 18px;font-size:13px;">شروع جلسه دستی</button>
					</form>
				</div>
			<?php endif; ?>
		</div>

		<div class="ahv-card">
			<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:16px;">
				<h2 style="margin:0;">تاریخچه کامل لاگ جلسات و تغییرات (<?php echo esc_html( ahvazsite_to_persian_digits( count( $state['history'] ) ) ); ?> اجرا)</h2>
				<a href="<?php echo esc_url( AHV_TEAM_GITHUB_REPO . '/commits/main' ); ?>" target="_blank" rel="noopener" style="font-size:12.5px;font-weight:700;color:#0071E3;text-decoration:none;">مشاهده کل لاگ‌ها در گیت‌هاب ←</a>
			</div>
			<?php if ( empty( $state['history'] ) ) : ?>
				<p style="color:#6E6E73;font-size:13px;">هنوز جلسه‌ای ثبت نشده است.</p>
			<?php else : ?>
				<div class="ahv-log-list">
					<?php foreach ( $state['history'] as $row ) : ?>
						<?php
						$start_date = ahvazsite_format_jalali_datetime( $row['started_at'] ?? '', false );
						$start_time = ahvazsite_format_jalali_time_only( $row['started_at'] ?? '' );
						$end_time   = ahvazsite_format_jalali_time_only( $row['finished_at'] ?? '' );
						$duration   = ahvazsite_format_duration_fa( $row['started_at'] ?? '', $row['finished_at'] ?? '' );
						$sha        = (string) ( $row['commit_sha'] ?? '' );
						$short_sha  = strlen( $sha ) >= 7 ? substr( $sha, 0, 7 ) : '';
						$commit_url = ! empty( $row['commit_url'] ) ? $row['commit_url'] : ( $short_sha ? AHV_TEAM_GITHUB_REPO . '/commit/' . $sha : '' );
						$changes    = ! empty( $row['changes'] ) && is_array( $row['changes'] ) ? $row['changes'] : array();
						$activities = ! empty( $row['activities'] ) && is_array( $row['activities'] ) ? $row['activities'] : array();
						$files      = ! empty( $row['files'] ) && is_array( $row['files'] ) ? $row['files'] : array();
						?>
						<div class="ahv-log-item">
							<div class="ahv-log-top">
								<div class="ahv-log-meta">
									<span class="ahv-badge-new"><?php echo esc_html( $row['editor'] ?? 'تیم' ); ?></span>
									<span class="ahv-pill-time">
										<?php echo esc_html( $start_date ); ?> · از ساعت <?php echo esc_html( $start_time ); ?> تا <?php echo esc_html( $end_time ); ?>
									</span>
									<?php if ( '' !== $duration ) : ?>
										<span class="ahv-pill-dur">مدت: <?php echo esc_html( $duration ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $row['forced'] ) ) : ?>
										<span style="background:#FEE2E2;color:#B91C1C;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:700;">آزادسازی دستی</span>
									<?php endif; ?>
								</div>
								<div>
									<?php if ( $commit_url ) : ?>
										<a href="<?php echo esc_url( $commit_url ); ?>" target="_blank" rel="noopener" class="ahv-pill-gh">
											<span>مشاهده در گیت‌هاب</span>
											<?php if ( $short_sha ) : ?>
												<span style="opacity:.8;font-family:ui-monospace,monospace !important;direction:ltr;">#<?php echo esc_html( $short_sha ); ?></span>
											<?php endif; ?>
											<span>↖</span>
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( AHV_TEAM_GITHUB_REPO . '/commits/main' ); ?>" target="_blank" rel="noopener" class="ahv-btn-light">لاگ گیت‌هاب ↖</a>
									<?php endif; ?>
								</div>
							</div>

							<div class="ahv-log-title"><?php echo esc_html( ! empty( $row['note'] ) ? $row['note'] : 'به‌روزرسانی سایت' ); ?></div>

							<?php if ( ! empty( $changes ) ) : ?>
								<ul class="ahv-log-bullets">
									<?php foreach ( $changes as $ch ) : ?>
										<li><?php echo esc_html( $ch ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php elseif ( ! empty( $activities ) ) : ?>
								<ul class="ahv-log-bullets">
									<?php foreach ( $activities as $act ) : ?>
										<li>
											<strong>ساعت <?php echo esc_html( ahvazsite_format_jalali_time_only( $act['time'] ?? '' ) ); ?>:</strong>
											<?php echo esc_html( $act['summary'] ?? '' ); ?>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<?php if ( ! empty( $files ) ) : ?>
								<div class="ahv-log-files">
									<?php foreach ( $files as $f ) : ?>
										<span class="ahv-file-chip"><?php echo esc_html( $f ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

function ahvazsite_team_dashboard_widget() {
	wp_add_dashboard_widget(
		'ahvazsite_team_status_widget',
		'وضعیت و لاگ فعالیت تیم (امین / امین پرتابل / پیمان)',
		function () {
			$state = ahvazsite_get_team_lock();
			if ( $state['active'] ) {
				echo '<p style="font-weight:700;color:#b45309;margin-top:0;">🟡 در حال ویرایش توسط ' . esc_html( $state['editor'] ) . '</p>';
				echo '<p style="font-size:12.5px;margin:4px 0;">شروع: <strong>' . esc_html( ahvazsite_format_jalali_datetime( $state['started_at'] ) ) . '</strong></p>';
				if ( ! empty( $state['note'] ) ) {
					echo '<p style="font-size:12.5px;margin:4px 0;">موضوع: ' . esc_html( $state['note'] ) . '</p>';
				}
			} else {
				echo '<p style="font-weight:700;color:#15803d;margin-top:0;">🟢 آزاد — هیچ‌کس در حال ویرایش نیست.</p>';
			}

			if ( ! empty( $state['history'] ) ) {
				$recent = array_slice( $state['history'], 0, 3 );
				echo '<div style="margin-top:12px;border-top:1px solid #EDF2FA;padding-top:10px;">';
				echo '<div style="font-size:12px;font-weight:700;color:#42526E;margin-bottom:6px;">آخرین اجراها:</div>';
				foreach ( $recent as $item ) {
					$d    = ahvazsite_format_jalali_datetime( $item['started_at'] ?? '', false );
					$t1   = ahvazsite_format_jalali_time_only( $item['started_at'] ?? '' );
					$t2   = ahvazsite_format_jalali_time_only( $item['finished_at'] ?? '' );
					$url  = ! empty( $item['commit_url'] ) ? $item['commit_url'] : ( AHV_TEAM_GITHUB_REPO . '/commits/main' );
					echo '<div style="background:#F7FAFF;border:1px solid #E2EAF6;border-radius:10px;padding:8px 10px;margin-bottom:6px;font-size:12px;">';
					echo '<div style="display:flex;justify-content:space-between;gap:8px;align-items:center;">';
					echo '<strong>' . esc_html( $item['editor'] ?? '' ) . '</strong>';
					echo '<span style="color:#42526E;">' . esc_html( $d . ' · ' . $t1 . ' تا ' . $t2 ) . '</span>';
					echo '</div>';
					echo '<div style="margin-top:4px;color:#071933;">' . esc_html( $item['note'] ?? 'به‌روزرسانی سایت' ) . '</div>';
					echo '<div style="margin-top:4px;"><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" style="font-size:11.5px;font-weight:700;color:#0071E3;text-decoration:none;">مشاهده در گیت‌هاب ↖</a></div>';
					echo '</div>';
				}
				echo '</div>';
			}

			echo '<p style="display:flex;gap:8px;flex-wrap:wrap;margin:12px 0 0;">';
			echo '<a href="' . esc_url( admin_url( 'admin.php?page=ahvazsite-team-sync' ) ) . '" class="button button-primary">مشاهده تمام لاگ‌ها</a>';
			echo '<a href="' . esc_url( AHV_TEAM_GITHUB_REPO . '/commits/main' ) . '" target="_blank" rel="noopener" class="button">لاگ گیت‌هاب ↖</a>';
			echo '</p>';
		}
	);
}
add_action( 'wp_dashboard_setup', 'ahvazsite_team_dashboard_widget' );
