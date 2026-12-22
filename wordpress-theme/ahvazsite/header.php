<?php
/**
 * Pure PHP/HTML Header template for Ahvaz Site theme.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact    = ahvazsite_get_contact_info();
$is_home    = is_front_page();
$is_blog    = ( is_home() && ! is_front_page() ) || is_singular( 'post' ) || is_category();
$is_about   = is_page( array( 'about', 'درباره-ما' ) );
$is_contact = is_page( array( 'contact', 'تماس-با-ما' ) );

$nav_items = array();
$locations = get_nav_menu_locations();
if ( ! empty( $locations['primary'] ) ) {
	$menu_obj = wp_get_nav_menu_object( $locations['primary'] );
	$raw_menu = $menu_obj ? wp_get_nav_menu_items( $menu_obj->term_id ) : array();
	if ( ! empty( $raw_menu ) && ! is_wp_error( $raw_menu ) ) {
		$req_path = trailingslashit( strtok( home_url( add_query_arg( array() ) ), '?' ) );
		foreach ( $raw_menu as $m_item ) {
			if ( 0 !== (int) $m_item->menu_item_parent ) {
				continue;
			}
			$item_url  = (string) $m_item->url;
			$item_path = trailingslashit( strtok( $item_url, '?' ) );
			$is_act    = ( $item_path === $req_path )
				|| ( (int) $m_item->object_id > 0 && (int) $m_item->object_id === get_queried_object_id() );
			$nav_items[] = array(
				'label'  => $m_item->title,
				'url'    => $item_url,
				'active' => $is_act,
			);
		}
	}
}

if ( empty( $nav_items ) ) {
	$nav_items = array(
		array(
			'label'  => 'صفحه اصلی',
			'url'    => home_url( '/' ),
			'active' => $is_home,
		),
		array(
			'label'  => 'بلاگ',
			'url'    => ahvazsite_posts_url(),
			'active' => $is_blog,
		),
		array(
			'label'  => 'درباره ما',
			'url'    => home_url( '/about/' ),
			'active' => $is_about,
		),
		array(
			'label'  => 'تماس با ما',
			'url'    => home_url( '/contact/' ),
			'active' => $is_contact,
		),
	);
}
?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php
	$rm_desc = defined( 'RANK_MATH_VERSION' ) ? trim( (string) get_post_meta( get_queried_object_id(), 'rank_math_description', true ) ) : '';
	if ( '' === $rm_desc ) :
		$meta_desc = 'طراحی سایت اهواز با اهواز سایت؛ استودیوی طراحی وب‌سایت اختصاصی، فروشگاه اینترنتی، اپلیکیشن و سئو با بیش از ۱۰ سال تجربه.';
		if ( $is_about ) {
			$meta_desc = 'درباره استودیوی طراحی و مهندسی دیجیتال اهواز سایت؛ بیش از ۱۰ سال تجربه در ساخت وب‌سایت‌ها و سامانه‌های اختصاصی در اهواز.';
		} elseif ( $is_contact ) {
			$meta_desc = 'تماس با استودیوی اهواز سایت در کیانپارس اهواز؛ دریافت مشاوره رایگان طراحی سایت اهواز، فروشگاه اینترنتی و سئو.';
		} elseif ( is_post_type_archive( 'portfolio' ) ) {
			$meta_desc = 'نمونه‌کارهای طراحی سایت، فروشگاه اینترنتی، کلینیک پزشکی و اپلیکیشن موبایل اجراشده توسط استودیو اهواز سایت برای کسب‌وکارهای اهواز و ایران.';
		} elseif ( is_singular( 'portfolio' ) ) {
			$pf_id      = get_queried_object_id();
			$pf_title   = get_the_title( $pf_id );
			$pf_excerpt = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $pf_id ) ) );
			if ( '' !== $pf_excerpt ) {
				$meta_desc = wp_trim_words( $pf_excerpt, 24, '...' );
			} else {
				$meta_desc = sprintf( 'مشاهده جزئیات فنی، طراحی رابط کاربری و تصاویر پروژه «%s» اجراشده توسط استودیو اهواز سایت در اهواز.', $pf_title );
			}
		} elseif ( $is_blog ) {
			$meta_desc = 'مقالات تخصصی طراحی سایت، سئو محلی، فروشگاه اینترنتی و گوگل مپ در اهواز؛ راهنماهای کاربردی و شفاف از تیم فنی اهواز سایت.';
		}
		?>
		<meta name="description" content="<?php echo esc_attr( $meta_desc ); ?>">
	<?php endif; ?>
	<link rel="icon" href="<?php echo ahvazsite_img( 'logo.png' ); ?>" type="image/png">
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/IRANSansWeb-FaNum.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/IRANSansWeb-FaNum-Medium.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/IRANSansWeb-FaNum-Bold.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<?php
	$lcp_preload_url = '';
	if ( $is_home ) {
		$lcp_preload_url = ahvazsite_img( 'hero_showcase.jpg' ) . '?v=2';
	} elseif ( $is_contact ) {
		$lcp_preload_url = ahvazsite_img( 'contact_studio.jpg' );
	} elseif ( $is_about && function_exists( 'ahvazsite_get_about_images' ) ) {
		$about_imgs      = ahvazsite_get_about_images();
		$lcp_preload_url = ! empty( $about_imgs['main'] ) ? $about_imgs['main'] : '';
	} elseif ( is_singular( array( 'post', 'portfolio' ) ) ) {
		$lcp_size        = is_singular( 'portfolio' ) ? 'full' : 'large';
		$lcp_preload_url = (string) get_the_post_thumbnail_url( get_queried_object_id(), $lcp_size );
	}
	if ( '' !== $lcp_preload_url ) :
		?>
		<link rel="preload" href="<?php echo esc_url( $lcp_preload_url ); ?>" as="image" fetchpriority="high">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ahv-live-canvas min-h-screen text-[#1D1D1F] antialiased' ); ?>>
<?php wp_body_open(); ?>
<div data-scroll-progress class="ahv-scroll-progress" aria-hidden="true"></div>

<header class="fixed inset-x-0 top-3 z-50 mx-auto max-w-[1240px] px-3 sm:top-4 sm:px-6">
	<div class="relative flex h-14 w-full items-center justify-between gap-2 rounded-full border border-black/[0.06] bg-white/75 px-2 shadow-[0_10px_32px_rgba(0,0,0,0.12)] backdrop-blur-xl sm:h-[62px] sm:gap-6 sm:px-6 md:gap-8">
		<a
			href="<?php echo esc_url( home_url( '/' ) ); ?>"
			class="absolute left-1/2 -translate-x-1/2 inline-flex shrink-0 items-center transition-opacity duration-200 hover:opacity-85 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0066CC] md:static md:order-1 md:translate-x-0 md:border-l md:border-black/[0.08] md:pl-7"
		>
			<img
				src="<?php echo ahvazsite_img( 'logo.png' ); ?>"
				alt="<?php echo esc_attr( $contact['brandFa'] ); ?>"
				width="146"
				height="36"
				decoding="async"
				class="h-[22px] w-auto object-contain sm:h-9"
			/>
		</a>

		<nav aria-label="منوی اصلی" class="hidden items-center gap-7 md:order-2 md:flex">
			<?php foreach ( $nav_items as $item ) : ?>
				<a
					href="<?php echo esc_url( $item['url'] ); ?>"
					<?php echo $item['active'] ? 'aria-current="page"' : ''; ?>
					class="shrink-0 whitespace-nowrap text-[13px] font-medium transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0066CC] <?php echo $item['active'] ? 'font-bold text-[#0066CC]' : 'text-[#1D1D1F]/90 hover:text-[#0066CC]'; ?>"
				>
					<?php echo esc_html( $item['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div class="order-3 flex shrink-0 items-center">
			<div class="flex w-[94px] shrink-0 items-center justify-end sm:w-[152px]">
				<a
					href="<?php echo esc_attr( $contact['phoneHref'] ); ?>"
					data-morph-cta
					aria-label="شروع همکاری و تماس با اهواز سایت"
					class="ahv-morph-btn inline-flex h-[34px] shrink-0 cursor-pointer items-center justify-center overflow-hidden whitespace-nowrap rounded-full bg-[#0066CC] px-2 pl-1 text-[10px] font-bold text-white shadow-[0_8px_22px_rgba(0,102,204,0.28)] active:scale-[0.96] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0066CC] sm:h-10 sm:px-3.5 sm:pl-1.5 sm:text-[13px]"
				>
					<span class="ahv-morph-track" data-morph-track>
						<span class="ahv-morph-slide is-active" data-morph-slide="cta">
							<span>شروع همکاری</span>
							<span class="ahv-cta-arrow-circle" aria-hidden="true">
								<svg class="ahv-cta-arrow-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round">
									<line x1="17" y1="17" x2="7" y2="7" />
									<polyline points="7 16 7 7 16 7" />
								</svg>
							</span>
						</span>
						<span class="ahv-morph-slide" data-morph-slide="icon" aria-hidden="true">
							<svg class="ahv-morph-phone-ico h-4 w-4 shrink-0 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
							</svg>
						</span>
						<span class="ahv-morph-slide" data-morph-slide="phone">
							<svg class="ahv-morph-phone-ico h-3.5 w-3.5 shrink-0 text-white sm:h-4 sm:w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
							</svg>
							<span dir="ltr" class="tabular-persian tracking-tight"><?php echo esc_html( $contact['phoneDisplay'] ); ?></span>
						</span>
					</span>
				</a>
			</div>
		</div>

		<button
			type="button"
			data-mobile-menu-toggle
			aria-label="باز کردن منو"
			aria-expanded="false"
			class="order-1 inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#1D1D1F] transition-colors duration-200 hover:bg-black/[0.06] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0066CC] sm:h-10 sm:w-10 md:hidden"
		>
			<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<line x1="4" y1="6" x2="20" y2="6" />
				<line x1="4" y1="12" x2="20" y2="12" />
				<line x1="4" y1="18" x2="20" y2="18" />
			</svg>
		</button>
	</div>

	<div data-mobile-menu class="ahv-drawer hidden mx-auto mt-2 max-w-[1240px] rounded-3xl border border-black/[0.08] bg-white/95 p-4 shadow-[0_20px_50px_rgba(0,0,0,0.18)] backdrop-blur-2xl md:hidden">
		<nav aria-label="منوی موبایل" class="flex flex-col gap-1">
			<?php foreach ( $nav_items as $item ) : ?>
				<a
					href="<?php echo esc_url( $item['url'] ); ?>"
					<?php echo $item['active'] ? 'aria-current="page"' : ''; ?>
					class="flex min-h-[44px] items-center rounded-2xl px-4 text-[15px] font-medium transition-colors hover:bg-[#F5F5F7] <?php echo $item['active'] ? 'bg-[#F5F5F7] font-bold text-[#0066CC]' : 'text-[#1D1D1F]'; ?>"
				>
					<?php echo esc_html( $item['label'] ); ?>
				</a>
			<?php endforeach; ?>
			<button
				type="button"
				data-open-consult
				class="mt-2 flex min-h-[44px] w-full cursor-pointer items-center justify-center rounded-2xl bg-[#0066CC] px-4 text-[14px] font-bold text-white transition-colors hover:bg-[#005BB5] min-[420px]:hidden"
			>
				شروع همکاری
			</button>
		</nav>
	</div>
</header>
<main>
