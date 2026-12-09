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
		$title = '<span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:9px;height:9px;border-radius:9999px;background:#F59E0B;display:inline-block;"></span><span>در حال ویرایش توسط ' . esc_html( $state['editor'] ) . '</span></span>';
	} else {
		$title = '<span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:9px;height:9px;border-radius:9999px;background:#22C55E;display:inline-block;"></span><span>تیم اهواز سایت: آزاد</span></span>';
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
		'وضعیت ویرایش تیم (امین / پیمان)',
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
	?>
	<div class="wrap" style="direction:rtl;max-width:920px;">
		<h1>وضعیت ویرایش تیم اهواز سایت (امین / پیمان)</h1>
		<div style="background:#fff;border:1px solid #dcdcde;border-radius:12px;padding:20px;margin-top:16px;">
			<?php if ( $state['active'] ) : ?>
				<p style="font-size:15px;font-weight:700;color:#b45309;margin:0 0 8px;">
					🟡 در حال ویرایش توسط: <?php echo esc_html( $state['editor'] ); ?>
				</p>
				<p style="margin:0 0 6px;color:#3c434a;">شروع جلسه: <code><?php echo esc_html( $state['started_at'] ); ?></code></p>
				<?php if ( ! empty( $state['note'] ) ) : ?>
					<p style="margin:0 0 14px;color:#3c434a;">توضیح کار: <?php echo esc_html( $state['note'] ); ?></p>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:12px;">
					<?php wp_nonce_field( 'ahv_team_admin_action', 'ahv_team_admin_nonce' ); ?>
					<input type="hidden" name="action" value="ahv_team_lock_toggle" />
					<input type="hidden" name="ahv_team_action" value="force_release" />
					<button type="submit" class="button button-secondary">پایان دستی و آزاد کردن قفل</button>
				</form>
			<?php else : ?>
				<p style="font-size:15px;font-weight:700;color:#15803d;margin:0 0 12px;">
					🟢 سایت آزاد است و آماده شروع جلسه ویرایش جدید می‌باشد.
				</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
					<?php wp_nonce_field( 'ahv_team_admin_action', 'ahv_team_admin_nonce' ); ?>
					<input type="hidden" name="action" value="ahv_team_lock_toggle" />
					<input type="hidden" name="ahv_team_action" value="start" />
					<select name="ahv_team_editor">
						<option value="امین">امین</option>
						<option value="پیمان">پیمان</option>
					</select>
					<input type="text" name="ahv_team_note" placeholder="توضیح کوتاه کار..." style="min-width:260px;" />
					<button type="submit" class="button button-primary">شروع جلسه ویرایش</button>
				</form>
			<?php endif; ?>
		</div>

		<div style="background:#fff;border:1px solid #dcdcde;border-radius:12px;padding:20px;margin-top:16px;">
			<h2 style="margin-top:0;">تاریخچه آخرین جلسات ویرایش</h2>
			<?php if ( empty( $state['history'] ) ) : ?>
				<p style="color:#646970;">هنوز جلسه‌ای ثبت نشده است.</p>
			<?php else : ?>
				<table class="widefat striped">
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
								<td><strong><?php echo esc_html( $row['editor'] ?? '' ); ?></strong></td>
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
		'وضعیت ویرایش تیم (امین / پیمان)',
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
