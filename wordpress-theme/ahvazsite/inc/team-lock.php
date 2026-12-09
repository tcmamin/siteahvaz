<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AHV_TEAM_KEY_HASH', '68268ae33e49c9773d8f9b018fa6a53b82e2d82906e5d1f431eaf39d607449c3' );
define( 'AHV_TEAM_LOCK_OPTION', 'ahvazsite_team_lock_state' );

function ahvazsite_get_team_lock() {
	$default = array(
		'active'     => false,
		'editor'     => '',
		'note'       => '',
		'started_at' => '',
		'history'    => array(),
	);
	$state = get_option( AHV_TEAM_LOCK_OPTION, array() );
	if ( ! is_array( $state ) ) {
		return $default;
	}
	return wp_parse_args( $state, $default );
}

function ahvazsite_update_team_lock( $action, $editor = '', $note = '' ) {
	$state = ahvazsite_get_team_lock();
	$now   = wp_date( 'Y-m-d H:i:s' );

	if ( 'start' === $action ) {
		$state['active']     = true;
		$state['editor']     = sanitize_text_field( $editor ?: 'تیم اهواز سایت' );
		$state['note']       = sanitize_text_field( $note );
		$state['started_at'] = $now;
	} elseif ( 'finish' === $action || 'force_release' === $action ) {
		$prev_editor = ! empty( $editor ) ? sanitize_text_field( $editor ) : ( $state['editor'] ?: 'تیم اهواز سایت' );
		$entry       = array(
			'editor'      => $prev_editor,
			'note'        => sanitize_text_field( $note ?: $state['note'] ),
			'started_at'  => $state['started_at'] ?: $now,
			'finished_at' => $now,
			'forced'      => ( 'force_release' === $action ),
		);
		$history = is_array( $state['history'] ) ? $state['history'] : array();
		array_unshift( $history, $entry );
		$state['history']    = array_slice( $history, 0, 20 );
		$state['active']     = false;
		$state['editor']     = '';
		$state['note']       = '';
		$state['started_at'] = '';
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

					if ( ! in_array( $action, array( 'start', 'finish', 'force_release' ), true ) ) {
						return new WP_REST_Response( array( 'error' => 'Invalid action.' ), 400 );
					}

					$updated = ahvazsite_update_team_lock( $action, $editor, $note );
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
}
add_action( 'admin_bar_menu', 'ahvazsite_team_lock_admin_bar', 90 );

function ahvazsite_team_lock_menu() {
	add_submenu_page(
		'ahvazsite-settings',
		'وضعیت ویرایش تیم (امین / امین پرتابل / پیمان)',
		'وضعیت تیم (Git)',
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
	if ( in_array( $action, array( 'start', 'finish', 'force_release' ), true ) ) {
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
	<div class="ahv-admin-wrap">
		<div class="ahv-header">
			<div>
				<h1>وضعیت ویرایش تیم (امین / امین پرتابل / پیمان)</h1>
				<p>هماهنگی زنده برای جلوگیری از تداخل تغییرات و ثبت تاریخچه جلسات GitHub</p>
			</div>
			<a href="https://github.com/tcmamin/siteahvaz" target="_blank" class="ahv-btn-light" style="background:#fff;color:#071933;">مخزن GitHub ↖</a>
		</div>

		<div class="ahv-card" style="margin-top:20px;">
			<?php if ( $state['active'] ) : ?>
				<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;background:#FFFBEB;border:1px solid #FDE68A;border-radius:16px;padding:18px 20px;">
					<div>
						<div style="display:inline-flex;align-items:center;gap:8px;font-size:15px;font-weight:700;color:#B45309;">
							<span class="ahv-dot-pulse" style="width:10px;height:10px;border-radius:999px;background:#F59E0B;display:inline-block;"></span>
							<span>در حال ویرایش توسط <?php echo esc_html( $state['editor'] ); ?></span>
						</div>
						<p style="margin:6px 0 0;font-size:13px;color:#78350F;">
							شروع جلسه: <code><?php echo esc_html( $state['started_at'] ); ?></code>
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
			<h2>تاریخچه آخرین جلسات ویرایش</h2>
			<?php if ( empty( $state['history'] ) ) : ?>
				<p style="color:#6E6E73;font-size:13px;">هنوز جلسه‌ای ثبت نشده است.</p>
			<?php else : ?>
				<table class="ahv-table">
					<thead>
						<tr>
							<th>ویرایشگر</th>
							<th>شرح تغییرات</th>
							<th>شروع</th>
							<th>پایان</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $state['history'] as $row ) : ?>
							<tr>
								<td><span class="ahv-badge-new"><?php echo esc_html( $row['editor'] ?? '' ); ?></span></td>
								<td><?php echo esc_html( $row['note'] ?? '—' ); ?></td>
								<td><code><?php echo esc_html( $row['started_at'] ?? '' ); ?></code></td>
								<td><code><?php echo esc_html( $row['finished_at'] ?? '' ); ?></code></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

function ahvazsite_team_dashboard_widget() {
	wp_add_dashboard_widget(
		'ahvazsite_team_status_widget',
		'وضعیت ویرایش تیم (امین / امین پرتابل / پیمان)',
		function () {
			$state = ahvazsite_get_team_lock();
			if ( $state['active'] ) {
				echo '<p style="font-weight:700;color:#b45309;">🟡 در حال ویرایش توسط ' . esc_html( $state['editor'] ) . '</p>';
				echo '<p>شروع: <code>' . esc_html( $state['started_at'] ) . '</code></p>';
				if ( ! empty( $state['note'] ) ) {
					echo '<p>موضوع: ' . esc_html( $state['note'] ) . '</p>';
				}
			} else {
				echo '<p style="font-weight:700;color:#15803d;">🟢 آزاد — هیچ‌کس در حال ویرایش نیست.</p>';
			}
			echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=ahvazsite-team-sync' ) ) . '" class="button">مدیریت و تاریخچه جلسات</a></p>';
		}
	);
}
add_action( 'wp_dashboard_setup', 'ahvazsite_team_dashboard_widget' );
