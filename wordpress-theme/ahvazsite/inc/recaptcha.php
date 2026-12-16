<?php
/**
 * Google reCAPTCHA (v3 Invisible & v2 Checkbox) Protection
 * for WordPress Login (wp-login.php) and All Site Consultation Forms.
 *
 * Designed for zero PageSpeed impact (lazy-loaded on form interaction only)
 * and zero admin-lockout risk (inactive until both keys are saved, plus optional
 * fail-open protection if Google's verification API is unreachable).
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return normalized reCAPTCHA configuration from ahvazsite_options.
 */
function ahvazsite_get_recaptcha_config() {
	$opts       = function_exists( 'ahvazsite_get_options' ) ? ahvazsite_get_options() : array();
	$enabled    = ! empty( $opts['recaptchaEnabled'] ) && '1' === (string) $opts['recaptchaEnabled'];
	$version    = in_array( ( $opts['recaptchaVersion'] ?? 'v3' ), array( 'v3', 'v2' ), true ) ? $opts['recaptchaVersion'] : 'v3';
	$site_key   = trim( (string) ( $opts['recaptchaSiteKey'] ?? '' ) );
	$secret_key = trim( (string) ( $opts['recaptchaSecretKey'] ?? '' ) );
	$for_forms  = ! isset( $opts['recaptchaEnableForms'] ) || '1' === (string) $opts['recaptchaEnableForms'];
	$for_login  = ! isset( $opts['recaptchaEnableLogin'] ) || '1' === (string) $opts['recaptchaEnableLogin'];
	$min_score  = floatval( $opts['recaptchaMinScore'] ?? 0.5 );
	if ( $min_score < 0.1 || $min_score > 0.9 ) {
		$min_score = 0.5;
	}
	$fail_open = ! isset( $opts['recaptchaFailOpen'] ) || '1' === (string) $opts['recaptchaFailOpen'];
	$ready     = ( $enabled && '' !== $site_key && '' !== $secret_key );

	return array(
		'enabled'    => $enabled,
		'ready'      => $ready,
		'version'    => $version,
		'siteKey'    => $site_key,
		'secretKey'  => $secret_key,
		'forForms'   => $ready && $for_forms,
		'forLogin'   => $ready && $for_login,
		'minScore'   => $min_score,
		'failOpen'   => $fail_open,
	);
}

/**
 * Verify a Google reCAPTCHA token server-side against Google's siteverify endpoint.
 *
 * @param string $token   Token from g-recaptcha-response or grecaptcha.execute().
 * @param string $context 'forms' or 'login'.
 * @return array{ok:bool,message?:string,score?:float,skipped?:bool}
 */
function ahvazsite_verify_recaptcha_token( $token, $context = 'forms' ) {
	$cfg = ahvazsite_get_recaptcha_config();
	if ( 'login' === $context && ! $cfg['forLogin'] ) {
		return array( 'ok' => true, 'skipped' => true );
	}
	if ( 'forms' === $context && ! $cfg['forForms'] ) {
		return array( 'ok' => true, 'skipped' => true );
	}

	$token = trim( (string) $token );
	if ( '' === $token ) {
		return array(
			'ok'      => false,
			'message' => 'لطفاً تایید امنیتی گوگل کپچا را تکمیل کنید و مجدداً تلاش نمایید.',
		);
	}

	$remote_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$resp      = wp_remote_post(
		'https://www.google.com/recaptcha/api/siteverify',
		array(
			'timeout' => 6,
			'body'    => array(
				'secret'   => $cfg['secretKey'],
				'response' => $token,
				'remoteip' => $remote_ip,
			),
		)
	);

	if ( is_wp_error( $resp ) ) {
		if ( 'login' === $context && $cfg['failOpen'] ) {
			return array( 'ok' => true, 'skipped' => true );
		}
		return array(
			'ok'      => false,
			'message' => 'ارتباط با سرویس تایید امنیتی برقرار نشد؛ لطفاً لحظاتی دیگر تلاش کنید.',
		);
	}

	$body = json_decode( (string) wp_remote_retrieve_body( $resp ), true );
	if ( ! is_array( $body ) || empty( $body['success'] ) ) {
		return array(
			'ok'      => false,
			'message' => 'تایید امنیتی گوگل کپچا معتبر نیست؛ لطفاً صفحه را رفرش کرده و مجدداً ارسال کنید.',
		);
	}

	if ( 'v3' === $cfg['version'] ) {
		$score = isset( $body['score'] ) ? floatval( $body['score'] ) : 0.0;
		if ( $score < $cfg['minScore'] ) {
			return array(
				'ok'      => false,
				'score'   => $score,
				'message' => 'درخواست شما توسط سیستم ضداسپم تایید نشد؛ لطفاً مجدداً تلاش کنید یا مستقیم تماس بگیرید.',
			);
		}
		return array( 'ok' => true, 'score' => $score );
	}

	return array( 'ok' => true );
}

/**
 * Enqueue Google reCAPTCHA script on wp-login.php only when enabled and configured.
 */
function ahvazsite_login_recaptcha_scripts() {
	$cfg = ahvazsite_get_recaptcha_config();
	if ( ! $cfg['forLogin'] ) {
		return;
	}
	if ( 'v3' === $cfg['version'] ) {
		wp_enqueue_script(
			'ahvazsite-google-recaptcha',
			'https://www.google.com/recaptcha/api.js?render=' . rawurlencode( $cfg['siteKey'] ),
			array(),
			null,
			true
		);
	} else {
		wp_enqueue_script(
			'ahvazsite-google-recaptcha',
			'https://www.google.com/recaptcha/api.js?hl=fa',
			array(),
			null,
			true
		);
	}
}
add_action( 'login_enqueue_scripts', 'ahvazsite_login_recaptcha_scripts' );

/**
 * Render reCAPTCHA field inside wp-login.php form.
 */
function ahvazsite_login_recaptcha_field() {
	$cfg = ahvazsite_get_recaptcha_config();
	if ( ! $cfg['forLogin'] ) {
		return;
	}
	if ( 'v2' === $cfg['version'] ) {
		echo '<div style="margin:12px 0 16px;display:flex;justify-content:center;"><div class="g-recaptcha" data-sitekey="' . esc_attr( $cfg['siteKey'] ) . '"></div></div>';
		return;
	}

	// v3 invisible token binding on login submit.
	echo '<input type="hidden" name="ahv_recaptcha_token" id="ahv_login_recaptcha_token" value="" />';
	?>
	<p style="margin:6px 0 12px;font-size:11px;color:#64748B;text-align:center;">
		محافظت‌شده با Google reCAPTCHA
	</p>
	<script>
	(function(){
		var form = document.getElementById('loginform');
		var tokenInput = document.getElementById('ahv_login_recaptcha_token');
		var siteKey = <?php echo wp_json_encode( $cfg['siteKey'] ); ?>;
		if (!form || !tokenInput || !siteKey) return;
		var submitted = false;
		form.addEventListener('submit', function(e){
			if (submitted || typeof grecaptcha === 'undefined' || !grecaptcha.ready) return;
			e.preventDefault();
			grecaptcha.ready(function(){
				grecaptcha.execute(siteKey, { action: 'wp_login' }).then(function(token){
					tokenInput.value = token || '';
					submitted = true;
					form.submit();
				}).catch(function(){
					submitted = true;
					form.submit();
				});
			});
		});
	})();
	</script>
	<?php
}
add_action( 'login_form', 'ahvazsite_login_recaptcha_field' );

/**
 * Verify reCAPTCHA on wp-login.php authentication POST requests.
 */
function ahvazsite_verify_login_recaptcha( $user, $username, $password ) {
	if ( '' === trim( (string) $username ) || '' === (string) $password ) {
		return $user;
	}
	if ( is_wp_error( $user ) ) {
		return $user;
	}
	// Only enforce on standard browser wp-login.php POST submissions (not XML-RPC / REST / programmatic calls).
	if ( ! isset( $_POST['wp-submit'] ) && ! isset( $_POST['log'] ) ) {
		return $user;
	}
	$cfg = ahvazsite_get_recaptcha_config();
	if ( ! $cfg['forLogin'] ) {
		return $user;
	}

	$token = '';
	if ( 'v2' === $cfg['version'] && isset( $_POST['g-recaptcha-response'] ) ) {
		$token = sanitize_text_field( wp_unslash( $_POST['g-recaptcha-response'] ) );
	} elseif ( isset( $_POST['ahv_recaptcha_token'] ) ) {
		$token = sanitize_text_field( wp_unslash( $_POST['ahv_recaptcha_token'] ) );
	}

	$check = ahvazsite_verify_recaptcha_token( $token, 'login' );
	if ( empty( $check['ok'] ) ) {
		return new WP_Error( 'ahv_recaptcha_failed', '<strong>خطای امنیتی:</strong> ' . esc_html( $check['message'] ?? 'تایید کپچا ناموفق بود.' ) );
	}

	return $user;
}
add_filter( 'authenticate', 'ahvazsite_verify_login_recaptcha', 30, 3 );
