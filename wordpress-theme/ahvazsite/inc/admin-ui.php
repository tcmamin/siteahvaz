<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ahvazsite_enqueue_global_admin_ui() {
	$fonts_path = get_template_directory() . '/assets/fonts.css';
	if ( file_exists( $fonts_path ) ) {
		wp_enqueue_style(
			'ahvazsite-global-admin-fonts',
			get_template_directory_uri() . '/assets/fonts.css',
			array(),
			(string) filemtime( $fonts_path )
		);
	}

	$css = '
	body.wp-admin,
	body.wp-admin input,
	body.wp-admin textarea,
	body.wp-admin select,
	body.wp-admin button,
	#wpadminbar,
	#wpadminbar *:not(.ab-icon):not(.dashicons) {
		font-family: "IRANSansFaNum", Tahoma, sans-serif !important;
	}
	body.wp-admin .dashicons,
	body.wp-admin .dashicons-before:before,
	#wpadminbar .ab-icon:before,
	#wpadminbar .ab-item:before {
		font-family: dashicons !important;
	}
	body.wp-admin code,
	body.wp-admin pre,
	body.wp-admin .code {
		font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace !important;
	}
	body.wp-admin {
		background: #F4F7FC;
		color: #071933;
	}
	#wpadminbar {
		background: #071933;
		box-shadow: 0 2px 14px rgba(7, 25, 51, 0.14);
	}
	#wpadminbar .ab-top-menu > li.hover > .ab-item,
	#wpadminbar .ab-top-menu > li:hover > .ab-item,
	#wpadminbar .ab-sub-wrapper {
		background: #0B2547;
	}
	#adminmenu,
	#adminmenu .wp-submenu,
	#adminmenuback,
	#adminmenuwrap {
		background: #071933;
	}
	#adminmenu a {
		color: rgba(255, 255, 255, 0.82);
		transition: color 0.16s ease, background-color 0.16s ease;
	}
	#adminmenu li.menu-top:hover > a,
	#adminmenu li.opensub > a.menu-top,
	#adminmenu li > a.menu-top:focus {
		background: rgba(255, 255, 255, 0.08);
		color: #ffffff;
	}
	#adminmenu li.current a.menu-top,
	#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu {
		background: #0071E3;
		color: #ffffff;
		border-radius: 10px;
		margin: 2px 8px;
		box-shadow: 0 6px 16px rgba(0, 113, 227, 0.3);
	}
	#adminmenu li.current a.menu-top:after,
	#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu:after {
		display: none;
	}
	#adminmenu .wp-submenu {
		background: #0B2344;
		border-radius: 0 0 12px 12px;
	}
	#adminmenu .wp-submenu a:hover,
	#adminmenu .wp-submenu li.current a {
		color: #60A5FA;
	}
	.postbox,
	.stuffbox,
	.wp-list-table,
	.card,
	#dashboard-widgets .postbox {
		border: 1px solid #E2EAF6 !important;
		border-radius: 16px !important;
		box-shadow: 0 8px 24px rgba(7, 25, 51, 0.04) !important;
		overflow: hidden;
	}
	.postbox .postbox-header {
		border-bottom: 1px solid #EDF2FA;
		background: #FAFBFD;
		padding: 4px 10px;
	}
	.wp-core-ui .button-primary {
		background: #0071E3 !important;
		border-color: #0071E3 !important;
		border-radius: 10px !important;
		padding: 2px 16px !important;
		min-height: 36px !important;
		font-weight: 700 !important;
		box-shadow: 0 6px 16px rgba(0, 113, 227, 0.22);
		transition: background-color 0.16s ease, transform 0.12s ease;
	}
	.wp-core-ui .button-primary:hover {
		background: #005BB5 !important;
		border-color: #005BB5 !important;
	}
	.wp-core-ui .button-secondary,
	.wp-core-ui .button {
		border-radius: 10px !important;
		border-color: #D5E0F0;
		color: #071933;
	}
	.wrap input[type="text"],
	.wrap input[type="email"],
	.wrap input[type="url"],
	.wrap input[type="number"],
	.wrap input[type="search"],
	.wrap select,
	.wrap textarea {
		border-radius: 10px;
		border-color: #D5E0F0;
	}
	.wrap input:focus,
	.wrap select:focus,
	.wrap textarea:focus {
		border-color: #0071E3 !important;
		box-shadow: 0 0 0 2px rgba(0, 113, 227, 0.14) !important;
	}
	.notice {
		border-radius: 12px;
		border-left-width: 1px;
		box-shadow: 0 4px 14px rgba(7, 25, 51, 0.04);
	}
	#titlediv #title {
		border-radius: 12px;
		padding: 8px 14px;
		height: auto;
	}
	@keyframes ahvPulseDot {
		0%, 100% { opacity: 1; transform: scale(1); }
		50% { opacity: 0.45; transform: scale(1.2); }
	}
	.ahv-dot-pulse {
		animation: ahvPulseDot 1.6s ease-in-out infinite;
	}
	';
	wp_add_inline_style( 'wp-admin', $css );
}
add_action( 'admin_enqueue_scripts', 'ahvazsite_enqueue_global_admin_ui', 50 );

function ahvazsite_branded_login_styles() {
	$fonts_url = get_template_directory_uri() . '/assets/fonts.css';
	$logo_url  = get_template_directory_uri() . '/assets/images/logo.png';
	?>
	<link rel="stylesheet" href="<?php echo esc_url( $fonts_url ); ?>" />
	<style>
		body.login {
			background: radial-gradient(circle at top right, #E3EEFF 0%, #F4F7FC 48%, #EEF4FD 100%);
			font-family: 'IRANSansFaNum', Tahoma, sans-serif;
			direction: rtl;
			color: #071933;
		}
		body.login #login {
			width: 390px;
			max-width: 92vw;
			padding: 6% 0 0;
		}
		body.login h1 a {
			background-image: url('<?php echo esc_url( $logo_url ); ?>');
			background-size: contain;
			background-position: center;
			width: 170px;
			height: 56px;
			margin-bottom: 18px;
		}
		body.login form {
			background: rgba(255, 255, 255, 0.96);
			border: 1px solid #E2EAF6;
			border-radius: 22px;
			padding: 28px 28px 26px;
			box-shadow: 0 24px 60px rgba(7, 25, 51, 0.09);
		}
		body.login label {
			font-size: 12.5px;
			font-weight: 600;
			color: #071933;
		}
		body.login form .input {
			background: #F7FAFF;
			border: 1px solid #D5E0F0;
			border-radius: 12px;
			padding: 10px 14px;
			font-size: 14px;
			margin-top: 6px;
			box-shadow: none;
		}
		body.login form .input:focus {
			border-color: #0071E3;
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.14);
		}
		body.login .button-primary {
			background: #0071E3;
			border-color: #0071E3;
			border-radius: 12px;
			min-height: 44px;
			width: 100%;
			font-size: 14px;
			font-weight: 700;
			margin-top: 10px;
			box-shadow: 0 10px 24px rgba(0, 113, 227, 0.25);
			font-family: inherit;
		}
		body.login .button-primary:hover {
			background: #005BB5;
			border-color: #005BB5;
		}
		body.login #nav,
		body.login #backtoblog {
			text-align: center;
			font-size: 12.5px;
		}
		body.login #nav a,
		body.login #backtoblog a {
			color: #42526E;
		}
		body.login #nav a:hover,
		body.login #backtoblog a:hover {
			color: #0071E3;
		}
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'ahvazsite_branded_login_styles' );

add_filter(
	'login_headerurl',
	function () {
		return home_url( '/' );
	}
);
add_filter(
	'login_headertext',
	function () {
		return 'اهواز سایت';
	}
);

add_filter(
	'admin_footer_text',
	function () {
		return 'استودیوی طراحی و مهندسی دیجیتال <strong>اهواز سایت</strong>';
	}
);
