<?php
/**
 * Ahvaz Site Theme Functions and Definitions (Pure PHP, HTML, CSS, Vanilla JS)
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AHVAZSITE_VERSION', '2.1.0' );

require_once get_template_directory() . '/template-parts/studio-data.php';
require_once get_template_directory() . '/inc/admin-ui.php';
require_once get_template_directory() . '/inc/admin-panel.php';
require_once get_template_directory() . '/inc/landing-metaboxes.php';
require_once get_template_directory() . '/inc/portfolio.php';
require_once get_template_directory() . '/inc/team-lock.php';
require_once get_template_directory() . '/inc/roadmap.php';
require_once get_template_directory() . '/inc/keyword-sheet.php';
require_once get_template_directory() . '/inc/recaptcha.php';

add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );

/**
 * Configure theme defaults and register support for WordPress features.
 */
function ahvazsite_setup() {
	load_theme_textdomain( 'ahvazsite', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'ahvazsite' ),
		)
	);
}
add_action( 'after_setup_theme', 'ahvazsite_setup' );

/**
 * Lightweight CSS minifier for inline theme stylesheets (strips comments & excess whitespace).
 */
function ahvazsite_minify_css( $css ) {
	$css = preg_replace( '!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', (string) $css );
	$css = preg_replace( '/\s+/', ' ', (string) $css );
	$css = preg_replace( '/\s*([{};:,>~])\s*/', '$1', (string) $css );
	$css = str_replace( ';}', '}', (string) $css );
	return trim( (string) $css );
}

/**
 * Enqueue pure CSS and Vanilla JS theme assets with cache-busting.
 */
function ahvazsite_enqueue_assets() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	$fonts_path = $theme_dir . '/assets/fonts.css';
	if ( file_exists( $fonts_path ) ) {
		$fonts_raw = str_replace( './fonts/', $theme_uri . '/assets/fonts/', (string) file_get_contents( $fonts_path ) );
		$fonts_min = ahvazsite_minify_css( $fonts_raw );
		if ( '' !== $fonts_min ) {
			wp_register_style( 'ahvazsite-fonts-inline', false, array(), (string) filemtime( $fonts_path ) );
			wp_enqueue_style( 'ahvazsite-fonts-inline' );
			wp_add_inline_style( 'ahvazsite-fonts-inline', $fonts_min );
		}
	}

	$css_path = $theme_dir . '/assets/ahvazsite.css';
	if ( file_exists( $css_path ) ) {
		wp_enqueue_style(
			'ahvazsite-main-style',
			$theme_uri . '/assets/ahvazsite.css',
			array(),
			(string) filemtime( $css_path )
		);
	}

	$motion_path = $theme_dir . '/assets/motion.css';
	if ( file_exists( $motion_path ) ) {
		wp_enqueue_style(
			'ahvazsite-motion-style',
			$theme_uri . '/assets/motion.css',
			array( 'ahvazsite-main-style' ),
			(string) filemtime( $motion_path )
		);
	}

	$js_path = $theme_dir . '/assets/ahvazsite.js';
	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'ahvazsite-app-script',
			$theme_uri . '/assets/ahvazsite.js',
			array(),
			(string) filemtime( $js_path ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$rc_cfg = function_exists( 'ahvazsite_get_recaptcha_config' ) ? ahvazsite_get_recaptcha_config() : array();
		wp_localize_script(
			'ahvazsite-app-script',
			'AHVAZSITE_WP',
			array(
				'themeUrl'   => $theme_uri,
				'siteUrl'    => home_url( '/' ),
				'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
				'nonce'      => wp_create_nonce( 'ahvazsite_inquiry_nonce' ),
				'calcConfig' => ahvazsite_get_calculator_config(),
				'recaptcha'  => array(
					'enabled' => ! empty( $rc_cfg['forForms'] ),
					'version' => (string) ( $rc_cfg['version'] ?? 'v3' ),
					'siteKey' => ! empty( $rc_cfg['forForms'] ) ? (string) ( $rc_cfg['siteKey'] ?? '' ) : '',
				),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'ahvazsite_enqueue_assets' );

function ahvazsite_optimize_frontend() {
	if ( is_admin() ) {
		return;
	}
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
}
add_action( 'init', 'ahvazsite_optimize_frontend' );

/**
 * Exclude posts/pages explicitly marked `noindex` (via landing metabox `_ahv_landing_noindex`
 * or Rank Math `rank_math_robots`) from XML sitemaps so sitemaps never contradict robots directives.
 */
add_filter(
	'rank_math/sitemap/entry',
	function ( $url, $type, $object ) {
		if ( 'post' === $type && is_object( $object ) && ! empty( $object->ID ) ) {
			$pid = (int) $object->ID;
			$tpl = get_page_template_slug( $pid );
			if (
				'1' === (string) get_post_meta( $pid, '_ahv_landing_noindex', true )
				|| 'template-landing-web-design.php' === $tpl
				|| 'web-design' === (string) ( $object->post_name ?? '' )
			) {
				return false;
			}
			$robots = get_post_meta( $pid, 'rank_math_robots', true );
			if ( is_array( $robots ) && in_array( 'noindex', $robots, true ) ) {
				return false;
			}
		}
		return $url;
	},
	20,
	3
);

add_action(
	'init',
	function () {
		if ( 'yes' !== get_option( 'ahvazsite_sitemap_noindex_flush_v2' ) ) {
			if ( class_exists( '\RankMath\Sitemap\Cache' ) && method_exists( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) {
				\RankMath\Sitemap\Cache::invalidate_storage();
			}
			update_option( 'ahvazsite_sitemap_noindex_flush_v2', 'yes' );
		}
		if ( 'yes' !== get_option( 'ahvazsite_home_h1_seo_v1' ) ) {
			$saved = get_option( 'ahvazsite_options', array() );
			if ( is_array( $saved ) ) {
				$old_default = 'وب‌سایتی بسازید که از نگاه اول بفروشد و اعتماد بسازد.';
				if ( empty( $saved['heroTitle'] ) || trim( (string) $saved['heroTitle'] ) === $old_default ) {
					$saved['heroTitle'] = 'طراحی سایت در اهواز؛ وب‌سایتی که از نگاه اول اعتماد بسازد و بفروشد.';
					update_option( 'ahvazsite_options', $saved );
				}
			}
			update_option( 'ahvazsite_home_h1_seo_v1', 'yes' );
		}
	},
	30
);

function ahvazsite_dequeue_bloat() {
	if ( is_admin() ) {
		return;
	}
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_deregister_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );

	// Remove 330KB+ admin-only wp-i18n/Rank Math Persian JSON from public visitor HTML.
	if ( ! is_user_logged_in() ) {
		wp_dequeue_script( 'wp-i18n' );
		wp_deregister_script( 'wp-i18n' );
		wp_dequeue_script( 'wp-hooks' );
		wp_deregister_script( 'wp-hooks' );
	}
}
add_action( 'wp_enqueue_scripts', 'ahvazsite_dequeue_bloat', 999 );
add_action( 'wp_print_scripts', 'ahvazsite_dequeue_bloat', 999 );
add_action( 'wp_print_footer_scripts', 'ahvazsite_dequeue_bloat', 1 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );

/**
 * Ensure images inside article/page content use native lazy loading and async decoding.
 */
function ahvazsite_optimize_content_images( $content ) {
	if ( is_admin() || false === strpos( (string) $content, '<img' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $m ) {
			$tag = $m[0];
			if ( false === stripos( $tag, 'loading=' ) && false === stripos( $tag, 'fetchpriority=' ) ) {
				$tag = preg_replace( '/<img\b/i', '<img loading="lazy"', $tag, 1 );
			}
			if ( false === stripos( $tag, 'decoding=' ) ) {
				$tag = preg_replace( '/<img\b/i', '<img decoding="async"', $tag, 1 );
			}
			return $tag;
		},
		(string) $content
	);
}
add_filter( 'the_content', 'ahvazsite_optimize_content_images', 20 );

add_filter( 'rank_math/json_ld', '__return_empty_array', 99 );

function ahvazsite_is_blog_noindex() {
	$custom_noindex = is_page() && '1' === get_post_meta( get_queried_object_id(), '_ahv_landing_noindex', true );
	return $custom_noindex
		|| is_404()
		|| is_tag()
		|| is_search()
		|| is_page( 'web-design' )
		|| is_page_template( 'template-landing-web-design.php' );
}

function ahvazsite_force_indexable_robots( $robots ) {
	if ( is_array( $robots ) ) {
		if ( ahvazsite_is_blog_noindex() ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'follow';
			unset( $robots['nofollow'] );
		} else {
			$robots['index']  = 'index';
			$robots['follow'] = 'follow';
			unset( $robots['noindex'], $robots['nofollow'] );
		}
	}
	return $robots;
}
add_filter( 'rank_math/frontend/robots', 'ahvazsite_force_indexable_robots', 99 );

function ahvazsite_wp_robots_index( $robots ) {
	if ( ahvazsite_is_blog_noindex() ) {
		unset( $robots['index'], $robots['nofollow'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	} else {
		unset( $robots['noindex'], $robots['nofollow'] );
		$robots['index']  = true;
		$robots['follow'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'ahvazsite_wp_robots_index', 99 );

function ahvazsite_output_seo_schema() {
	$contact  = ahvazsite_get_contact_info();
	$site_url = home_url( '/' );
	$logo_url = ahvazsite_img( 'logo.png' );
	$graph    = array(
		array(
			'@type'       => array( 'LocalBusiness', 'ProfessionalService' ),
			'@id'         => $site_url . '#organization',
			'name'        => $contact['brandFa'],
			'url'         => $site_url,
			'logo'        => $logo_url,
			'image'       => $logo_url,
			'telephone'   => $contact['phoneDisplay'],
			'email'       => $contact['email'],
			'priceRange'  => '$$',
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $contact['address'],
				'addressLocality' => 'اهواز',
				'addressRegion'   => 'خوزستان',
				'addressCountry'  => 'IR',
			),
			'areaServed'  => array( 'اهواز', 'خوزستان', 'ایران' ),
		),
		array(
			'@type'       => 'WebSite',
			'@id'         => $site_url . '#website',
			'url'         => $site_url,
			'name'        => $contact['brandFa'],
			'inLanguage'  => 'fa-IR',
			'publisher'   => array( '@id' => $site_url . '#organization' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$post_id   = get_queried_object_id();
		$post_url  = get_permalink( $post_id );
		$thumb_url = get_the_post_thumbnail_url( $post_id, 'large' ) ?: $logo_url;
		$cats      = get_the_category( $post_id );
		$primary   = ! empty( $cats ) ? $cats[0] : null;
		$raw_html  = (string) get_post_field( 'post_content', $post_id );
		$desc      = trim( (string) get_post_meta( $post_id, 'rank_math_description', true ) );
		if ( '' === $desc ) {
			$desc = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post_id ) ?: $raw_html ), 28, '...' );
		}
		$words = count( preg_split( '/\s+/u', trim( wp_strip_all_tags( $raw_html ) ), -1, PREG_SPLIT_NO_EMPTY ) );

		$graph[] = array(
			'@type'            => 'BlogPosting',
			'@id'              => $post_url . '#article',
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => $post_url,
			),
			'headline'         => get_the_title( $post_id ),
			'description'      => $desc,
			'image'            => array( $thumb_url ),
			'datePublished'    => get_the_date( 'c', $post_id ),
			'dateModified'     => get_the_modified_date( 'c', $post_id ),
			'wordCount'        => $words,
			'inLanguage'       => 'fa-IR',
			'articleSection'   => $primary ? $primary->name : 'مقالات تخصصی',
			'author'           => array(
				'@type' => 'Organization',
				'name'  => $contact['brandFa'],
				'url'   => $site_url,
			),
			'publisher'        => array( '@id' => $site_url . '#organization' ),
		);

		$crumbs = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'صفحه اصلی',
				'item'     => $site_url,
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'مقالات',
				'item'     => ahvazsite_posts_url(),
			),
		);
		$pos    = 3;
		if ( $primary ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => $pos++,
				'name'     => $primary->name,
				'item'     => get_category_link( $primary->term_id ),
			);
		}
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'name'     => get_the_title( $post_id ),
			'item'     => $post_url,
		);
		$graph[]  = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $crumbs,
		);

		if ( preg_match_all( '/<h3[^>]*>([^<]*؟)<\/h3>\s*<p[^>]*>(.*?)<\/p>/su', $raw_html, $faq_matches, PREG_SET_ORDER ) ) {
			$faq_entities = array();
			foreach ( $faq_matches as $fm ) {
				$q_text = trim( wp_strip_all_tags( $fm[1] ) );
				$a_text = trim( wp_strip_all_tags( $fm[2] ) );
				if ( '' !== $q_text && '' !== $a_text ) {
					$faq_entities[] = array(
						'@type'          => 'Question',
						'name'           => $q_text,
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => $a_text,
						),
					);
				}
			}
			if ( ! empty( $faq_entities ) ) {
				$graph[] = array(
					'@type'      => 'FAQPage',
					'mainEntity' => $faq_entities,
				);
			}
		}
	}

	if ( is_page_template( 'template-pricing-services.php' ) || is_page( array( 'website-design-pricing', 'pricing', 'تعرفه-طراحی-سایت' ) ) ) {
		$page_id  = get_queried_object_id();
		$page_url = $page_id ? get_permalink( $page_id ) : home_url( '/website-design-pricing/' );
		$pdata    = ahvazsite_get_pricing_plans_data();
		$offers   = array();
		foreach ( $pdata['plans'] as $plan ) {
			$offers[] = array(
				'@type'       => 'Offer',
				'name'        => $plan['name'],
				'description' => $plan['summary'],
				'priceCurrency' => 'IRR',
				'price'       => (string) ( (int) round( $plan['price_million'] * 10000000 ) ),
				'url'         => $page_url . '#pricing-plans',
				'availability' => 'https://schema.org/InStock',
			);
		}
		$graph[] = array(
			'@type'           => 'Service',
			'@id'             => $page_url . '#service',
			'name'            => 'خدمات و تعرفه طراحی سایت در اهواز',
			'serviceType'     => 'طراحی وب‌سایت شرکتی، فروشگاهی و اختصاصی',
			'url'             => $page_url,
			'provider'        => array( '@id' => $site_url . '#organization' ),
			'areaServed'      => array( 'اهواز', 'خوزستان', 'ایران' ),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => 'تعرفه و پکیج‌های طراحی سایت اهواز سایت ۱۴۰۵',
				'itemListElement' => $offers,
			),
		);
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'صفحه اصلی',
					'item'     => $site_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'تعرفه و خدمات طراحی سایت در اهواز',
					'item'     => $page_url,
				),
			),
		);
		$pfaqs = ahvazsite_get_pricing_faqs();
		$qlist = array();
		foreach ( $pfaqs as $pf ) {
			$qlist[] = array(
				'@type'          => 'Question',
				'name'           => $pf['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $pf['a'],
				),
			);
		}
		if ( ! empty( $qlist ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $qlist,
			);
		}
	}

	if ( is_page_template( 'template-landing-dental.php' ) || is_page( 'dental-website-design-ahvaz' ) ) {
		$page_id  = get_queried_object_id();
		$page_url = $page_id ? get_permalink( $page_id ) : home_url( '/dental-website-design-ahvaz/' );
		$graph[]  = array(
			'@type'       => 'Service',
			'@id'         => $page_url . '#service',
			'name'        => 'طراحی سایت دندانپزشکی در اهواز',
			'serviceType' => 'طراحی وب‌سایت مطب و کلینیک دندانپزشکی، نوبت‌دهی آنلاین و سئو محلی',
			'url'         => $page_url,
			'provider'    => array( '@id' => $site_url . '#organization' ),
			'areaServed'  => array( 'اهواز', 'کیانپارس', 'خوزستان', 'ایران' ),
			'offers'      => array(
				array(
					'@type'         => 'Offer',
					'name'          => 'پکیج مطب تخصصی دندانپزشکی',
					'priceCurrency' => 'IRR',
					'price'         => '250000000',
					'url'           => $page_url . '#dental-plans',
					'availability'  => 'https://schema.org/InStock',
				),
				array(
					'@type'         => 'Offer',
					'name'          => 'پکیج کلینیک دندانپزشکی و زیبایی',
					'priceCurrency' => 'IRR',
					'price'         => '450000000',
					'url'           => $page_url . '#dental-plans',
					'availability'  => 'https://schema.org/InStock',
				),
			),
		);
		$graph[]  = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'صفحه اصلی',
					'item'     => $site_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'تعرفه و خدمات طراحی سایت',
					'item'     => home_url( '/website-design-pricing/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => 'طراحی سایت دندانپزشکی در اهواز',
					'item'     => $page_url,
				),
			),
		);
		$dfaqs = ahvazsite_get_dental_faqs();
		$dq    = array();
		foreach ( $dfaqs as $df ) {
			$dq[] = array(
				'@type'          => 'Question',
				'name'           => $df['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $df['a'],
				),
			);
		}
		if ( ! empty( $dq ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $dq,
			);
		}
	}

	if ( is_page_template( 'template-landing-kianpars.php' ) || is_page( 'web-design-kianpars-ahvaz' ) ) {
		$page_id  = get_queried_object_id();
		$page_url = $page_id ? get_permalink( $page_id ) : home_url( '/web-design-kianpars-ahvaz/' );
		$graph[]  = array(
			'@type'       => 'Service',
			'@id'         => $page_url . '#service',
			'name'        => 'طراحی سایت در کیانپارس اهواز',
			'serviceType' => 'طراحی وب‌سایت شرکتی، فروشگاهی، کلینیکی و مشاوره حضوری در کیانپارس اهواز',
			'url'         => $page_url,
			'provider'    => array( '@id' => $site_url . '#organization' ),
			'areaServed'  => array( 'کیانپارس اهواز', 'اهواز', 'خوزستان' ),
		);
		$graph[]  = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'صفحه اصلی',
					'item'     => $site_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'تماس با ما',
					'item'     => home_url( '/contact/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => 'طراحی سایت در کیانپارس اهواز',
					'item'     => $page_url,
				),
			),
		);
		$kfaqs = ahvazsite_get_kianpars_faqs();
		$kq    = array();
		foreach ( $kfaqs as $kf ) {
			$kq[] = array(
				'@type'          => 'Question',
				'name'           => $kf['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $kf['a'],
				),
			);
		}
		if ( ! empty( $kq ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $kq,
			);
		}
	}

	if ( is_page_template( 'template-landing-support.php' ) || is_page( 'wordpress-support-security-ahvaz' ) ) {
		$page_id  = get_queried_object_id();
		$page_url = $page_id ? get_permalink( $page_id ) : home_url( '/wordpress-support-security-ahvaz/' );
		$graph[]  = array(
			'@type'       => 'Service',
			'@id'         => $page_url . '#service',
			'name'        => 'پشتیبانی، افزایش سرعت و امنیت سایت وردپرس در اهواز',
			'serviceType' => 'پشتیبانی فنی وردپرس، افزایش سرعت Core Web Vitals، پاکسازی بدافزار و ایمن‌سازی سایت',
			'url'         => $page_url,
			'provider'    => array( '@id' => $site_url . '#organization' ),
			'areaServed'  => array( 'اهواز', 'خوزستان', 'ایران' ),
			'offers'      => array(
				array(
					'@type'         => 'Offer',
					'name'          => 'پکیج نگهداری پایه (فصلی)',
					'priceCurrency' => 'IRR',
					'price'         => '70000000',
					'url'           => $page_url . '#support-plans',
					'availability'  => 'https://schema.org/InStock',
				),
				array(
					'@type'         => 'Offer',
					'name'          => 'پکیج افزایش سرعت و امنیت پیشرفته',
					'priceCurrency' => 'IRR',
					'price'         => '120000000',
					'url'           => $page_url . '#support-plans',
					'availability'  => 'https://schema.org/InStock',
				),
				array(
					'@type'         => 'Offer',
					'name'          => 'پشتیبانی اختصاصی SLA (ماهانه)',
					'priceCurrency' => 'IRR',
					'price'         => '160000000',
					'url'           => $page_url . '#support-plans',
					'availability'  => 'https://schema.org/InStock',
				),
			),
		);
		$graph[]  = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'صفحه اصلی',
					'item'     => $site_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'تعرفه و خدمات طراحی سایت',
					'item'     => home_url( '/website-design-pricing/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => 'پشتیبانی و امنیت سایت وردپرس در اهواز',
					'item'     => $page_url,
				),
			),
		);
		$sfaqs = ahvazsite_get_support_faqs();
		$sq    = array();
		foreach ( $sfaqs as $sf ) {
			$sq[] = array(
				'@type'          => 'Question',
				'name'           => $sf['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $sf['a'],
				),
			);
		}
		if ( ! empty( $sq ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $sq,
			);
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . '</script>' . "\n";
}
add_action( 'wp_head', 'ahvazsite_output_seo_schema', 5 );

/**
 * Structured official AhvazSite pricing plans (25M / 45M / 99M) for page & OfferCatalog JSON-LD.
 */
function ahvazsite_get_pricing_plans_data() {
	return array(
		'plans' => array(
			array(
				'id'            => 'business',
				'badge'         => 'شرکتی و معرفی',
				'name'          => 'پلن تجاری',
				'summary'       => 'مناسب شرکت‌ها، کلینیک‌ها و کسب‌وکارهای خدماتی',
				'price_million' => 25,
				'price_label'   => '۲۵ میلیون تومان',
				'duration'      => '۷ تا ۱۰ روز کاری',
				'featured'      => false,
				'features'      => array(
					'طراحی مدرن و ریسپانسیو موبایل',
					'دامنه .ir یک‌ساله و گواهی SSL',
					'سئو فنی پایه و اتصال سرچ کنسول',
					'فرم مشاوره، واتساپ و نقشه',
					'آموزش پنل مدیریت + پشتیبانی فنی',
				),
			),
			array(
				'id'            => 'premium',
				'badge'         => 'پیشنهاد اهواز سایت',
				'name'          => 'پلن پریمیوم',
				'summary'       => 'مناسب فروشگاه‌ها و برندهای در حال رشد',
				'price_million' => 45,
				'price_label'   => '۴۵ میلیون تومان',
				'duration'      => '۱۰ تا ۳۰ روز کاری',
				'featured'      => true,
				'features'      => array(
					'طراحی رابط کاربری (UI) اختصاصی',
					'هاست پرسرعت NVMe + دامنه .ir',
					'درگاه پرداخت بانکی و پیامک OTP',
					'آماده‌سازی اینماد، ترب و ایمالز',
					'سئو پیشرفته + ۲ ماه پشتیبانی و مانیتورینگ',
				),
			),
			array(
				'id'            => 'enterprise',
				'badge'         => 'سازمانی و اختصاصی',
				'name'          => 'پلن اینترپرایز',
				'summary'       => 'توسعه اختصاصی برای سامانه‌ها و پروژه‌های بزرگ',
				'price_million' => 99,
				'price_label'   => '۹۹ میلیون تومان',
				'duration'      => '۴ تا ۸ هفته کاری',
				'featured'      => false,
				'features'      => array(
					'کدنویسی و معماری کاملاً اختصاصی',
					'سرور ابری + دامنه .com و .ir',
					'اتصال به API، حسابداری و چندزبانه',
					'فایروال WAF و امنیت چندلایه',
					'تحویل سورس‌کد + ۶ ماه پشتیبانی VIP',
				),
			),
		),
	);
}

/**
 * Concise, real-world pricing FAQs (shared between template-pricing-services.php and FAQPage JSON-LD).
 */
function ahvazsite_get_pricing_faqs() {
	return array(
		array(
			'q' => 'آیا پرداخت هزینه طراحی سایت به‌صورت مرحله‌ای است؟',
			'a' => 'بله؛ مبلغ قرارداد در ۳ قسط شفاف پرداخت می‌شود: پیش‌پرداخت شروع کار، تسویه میانی پس از تایید طراحی و زیرساخت، و قسط آخر پس از تست کامل و تحویل سایت روی دامنه اصلی.',
		),
		array(
			'q' => 'چرا بعضی شرکت‌ها طراحی سایت را خیلی ارزان‌تر پیشنهاد می‌دهند؟',
			'a' => 'پیشنهادهای خیلی ارزان معمولاً نصب یک قالب آماده و سنگین بدون بهینه‌سازی سرعت، امنیت و ساختار سئو است که در موبایل کند باز می‌شود و بعد از تحویل هم پشتیبانی ندارد. در اهواز سایت کل ساختار سبک، سریع و قابل توسعه تحویل داده می‌شود.',
		),
		array(
			'q' => 'مالکیت دامنه و هاست به نام چه کسی ثبت می‌شود؟',
			'a' => 'دامنه (.ir یا .com) و هاست به‌طور کامل به نام خودتان ثبت می‌شود تا مالکیت و کنترل ۱۰۰ درصدی دارایی سایت همیشه در اختیار خود شما باشد.',
		),
		array(
			'q' => 'آیا با طراحی سایت، همان ماه اول در صفحه اول گوگل دیده می‌شویم؟',
			'a' => 'ساختار فنی سئو (سرعت لود، تیتربندی درست، اسکیما، سایت‌مپ و اتصال سرچ کنسول) روی تمام پلن‌ها انجام می‌شود، اما گرفتن رتبه در کلمات پررقابت نیاز به تولید محتوا و سئوی مستمر دارد که برنامه جداگانه خودش را دارد.',
		),
		array(
			'q' => 'آیا بعد از تحویل می‌توانم خودم متن، قیمت و محصولات را تغییر دهم؟',
			'a' => 'بله؛ پنل مدیریت ساده و فارسی تحویل می‌گیرید و هنگام تحویل آموزش کامل کار با آن داده می‌شود تا برای ویرایش‌های روزمره وابسته به برنامه‌نویس نباشید.',
		),
		array(
			'q' => 'اگر الان با پلن تجاری شروع کنم، بعداً می‌توانم امکانات فروشگاه یا سئو اضافه کنم؟',
			'a' => 'بله؛ ساختار فنی سایت توسعه‌پذیر پیاده می‌شود و هر زمان کسب‌وکارتان رشد کرد می‌توانید فروشگاه، نوبت‌دهی آنلاین یا امکانات اختصاصی را بدون نیاز به ساخت مجدد اضافه کنید.',
		),
	);
}

/**
 * Dental-specific FAQs shared between template-landing-dental.php and FAQPage JSON-LD.
 */
function ahvazsite_get_dental_faqs() {
	return array(
		array(
			'q' => 'هزینه طراحی سایت دندانپزشکی در اهواز چقدر است؟',
			'a' => 'هزینه طراحی سایت مطب تخصصی دندانپزشکی از ۲۵ میلیون تومان (پلن تجاری) و برای کلینیک‌های دندانپزشکی و زیبایی با نوبت‌دهی آنلاین، پیامک یادآور و گالری قبل و بعد از ۴۵ میلیون تومان (پلن پریمیوم) شروع می‌شود و در ۳ قسط شفاف قابل پرداخت است.',
		),
		array(
			'q' => 'آیا امکان نوبت‌دهی آنلاین با پیامک یادآوری برای بیماران وجود دارد؟',
			'a' => 'بله؛ سیستم نوبت‌دهی آنلاین بر اساس نوع خدمت (ایمپلنت، لمینت، ارتودنسی یا معاینه) و روزهای حضور پزشک تنظیم می‌شود و پس از ثبت نوبت، پیامک تایید و یادآوری خودکار به موبایل بیمار ارسال می‌گردد.',
		),
		array(
			'q' => 'چگونه می‌توانم روی کلمات ایمپلنت و لمینت در اهواز در گوگل دیده شوم؟',
			'a' => 'در طراحی سایت دندانپزشکی اهواز سایت، صفحات مجزا و سئوشده برای هر خدمت درمانی (ایمپلنت، لمینت سرامیکی، کامپوزیت، ارتودنسی) به همراه سرعت زیر ۱ ثانیه، اسکیما استاندارد و اتصال دقیق به پروفایل گوگل مپ مطب پیاده‌سازی می‌شود.',
		),
		array(
			'q' => 'آیا منشی مطب بدون دانش فنی می‌تواند نمونه‌کار قبل و بعد یا ساعت کاری را تغییر دهد؟',
			'a' => 'بله؛ پنل مدیریت کاملاً فارسی و ساده است و هنگام تحویل سایت، آموزش کاربردی به منشی یا ادمین مطب داده می‌شود تا اضافه کردن عکس‌های قبل و بعد درمان، مقالات و تغییر ساعات پذیرش در چند دقیقه انجام شود.',
		),
		array(
			'q' => 'طراحی و راه‌اندازی سایت دندانپزشکی چقدر زمان می‌برد؟',
			'a' => 'برای مطب تک‌پزشکه ۷ تا ۱۰ روز کاری و برای کلینیک دندانپزشکی با نوبت‌دهی آنلاین پیشرفته و گالری تخصصی بین ۱۰ تا ۲۰ روز کاری زمان می‌برد.',
		),
		array(
			'q' => 'آیا امکان پرداخت آنلاین بیعانه نوبت یا نسخه عربی برای بیماران گردشگری سلامت هست؟',
			'a' => 'بله؛ در پکیج‌های کلینیکی و اختصاصی می‌توان درگاه پرداخت بانکی برای بیعانه نوبت (جهت جلوگیری از کنسلی لحظه آخری) و همچنین نسخه دو یا سه‌زبانه (فارسی/عربی/انگلیسی) برای مراجعین خارج از کشور اضافه کرد.',
		),
	);
}

/**
 * Kianpars hyper-local FAQs shared between template-landing-kianpars.php and FAQPage JSON-LD.
 */
function ahvazsite_get_kianpars_faqs() {
	return array(
		array(
			'q' => 'آیا امکان جلسه حضوری برای سفارش طراحی سایت در کیانپارس اهواز وجود دارد؟',
			'a' => 'بله؛ دفتر مرکزی اهواز سایت در اهواز، کیانپارس، نبش خیابان ۱ شرقی واقع شده است و می‌توانید در ساعات کاری (شنبه تا چهارشنبه ۹ تا ۱۷) با هماهنگی تلفنی 061-91012391 برای جلسه مشاوره حضوری تشریف بیاورید.',
		),
		array(
			'q' => 'تعرفه طراحی سایت برای کسب‌وکارهای کیانپارس چقدر است؟',
			'a' => 'تعرفه‌ها کاملاً شفاف و مکتوب هستند: پلن تجاری (شرکتی و مطب) ۲۵ میلیون تومان، پلن پریمیوم (فروشگاهی و کلینیکی) ۴۵ میلیون تومان و پلن اینترپرایز (سامانه اختصاصی) ۹۹ میلیون تومان که در ۳ مرحله شفاف پرداخت می‌شود.',
		),
		array(
			'q' => 'اگر دفتر یا فروشگاه ما خارج از کیانپارس (مثلاً زیتون، گلستان یا نادری) باشد همکاری می‌کنید؟',
			'a' => 'بله؛ دفتر ما در کیانپارس مستقر است اما خدمات طراحی سایت، فروشگاه اینترنتی، اپلیکیشن و سئو را برای تمام مناطق اهواز، استان خوزستان و سراسر ایران با جلسه حضوری یا آنلاین انجام می‌دهیم.',
		),
		array(
			'q' => 'آیا روی ثبت کسب‌وکار ما در گوگل مپ کیانپارس و سئوی محلی هم کار می‌کنید؟',
			'a' => 'بله؛ در کنار طراحی سایت پرسرعت، ساختار فنی سئو محلی (اسکیما LocalBusiness، هماهنگی دقیق آدرس و تلفن NAP و راهنمای بهینه‌سازی پروفایل گوگل مپ) پیاده‌سازی می‌شود تا مشتریان محلی کیانپارس راحت‌تر شما را پیدا کنند.',
		),
		array(
			'q' => 'قرارداد و مالکیت دامنه و هاست به چه صورت است؟',
			'a' => 'پیش از شروع پروژه، قرارداد مکتوب شامل زمان‌بندی تحویل و شرح امکانات تنظیم می‌شود و دامنه (.ir یا .com) و هاست ۱۰۰٪ به نام خود کارفرما ثبت و تحویل می‌گردد.',
		),
		array(
			'q' => 'پس از تحویل سایت، پشتیبانی و آموزش کار با پنل چگونه انجام می‌شود؟',
			'a' => 'هنگام تحویل سایت، آموزش کامل مدیریت محتوا، محصولات یا نوبت‌ها به‌صورت حضوری در دفتر کیانپارس یا آنلاین ارائه می‌شود و تیم فنی اهواز سایت برای پشتیبانی و توسعه در دسترس شماست.',
		),
	);
}

/**
 * WordPress Support, Speed & Security FAQs shared between template-landing-support.php and FAQPage JSON-LD.
 */
function ahvazsite_get_support_faqs() {
	return array(
		array(
			'q' => 'اگر سایت وردپرسی ما را شرکت دیگری طراحی کرده باشد، پشتیبانی آن را قبول می‌کنید؟',
			'a' => 'بله؛ پیش از شروع قرارداد یک بررسی فنی رایگان روی قالب، افزونه‌ها، هاست و خطاهای سایت شما انجام می‌دهیم و پس از تهیه بکاپ کامل، پشتیبانی، رفع باگ یا افزایش سرعت آن را بر عهده می‌گیریم.',
		),
		array(
			'q' => 'آیا برای افزایش سرعت، ظاهر یا امکانات فعلی سایت تغییر می‌کند؟',
			'a' => 'خیر؛ بهینه‌سازی سرعت به‌صورت مهندسی روی کدهای CSS/JS، تصاویر، دیتابیس، فونت‌ها و تنظیمات کش انجام می‌شود تا بدون تغییر ظاهر برند یا از کار افتادن سبد خرید، سرعت بارگذاری موبایل و امتیاز Core Web Vitals جهش کند.',
		),
		array(
			'q' => 'اگر سایت هک شده یا به صفحات تبلیغاتی ریدایرکت می‌شود چقدر زمان می‌برد پاکسازی شود؟',
			'a' => 'در موارد اضطراری امنیتی، بررسی و پاکسازی فایل‌های آلوده، بستن راه نفوذ (افزونه یا قالب آسیب‌پذیر) و بازگرداندن سایت سالم معمولاً ظرف ۲۴ تا ۴۸ ساعت کاری انجام می‌شود.',
		),
		array(
			'q' => 'هزینه پشتیبانی و افزایش سرعت سایت وردپرس در اهواز چقدر است؟',
			'a' => 'پکیج نگهداری پایه فصلی (۳ ماهه) ۷ میلیون تومان، پکیج کامل افزایش سرعت و ایمن‌سازی به همراه ۳ ماه پایش ۱۲ میلیون تومان و پشتیبانی اختصاصی ماهانه با SLA اولویت‌دار ۱۶ میلیون تومان است.',
		),
		array(
			'q' => 'آیا افزایش سرعت سایت واقعاً روی رتبه گوگل و فروش تاثیر دارد؟',
			'a' => 'بله؛ سرعت موبایل (LCP و INP) یکی از شاخص‌های مستقیم تجربه کاربری گوگل است. سایت‌هایی که زیر ۱ تا ۲ ثانیه باز می‌شوند هم نرخ پرش (Bounce Rate) بسیار کمتری دارند و هم در موبایل تبدیل تماس و خرید بالاتری می‌سازند.',
		),
		array(
			'q' => 'در طول قرارداد پشتیبانی چه گزارش‌هایی به ما تحویل داده می‌شود؟',
			'a' => 'گزارش قبل و بعد پیج‌اسپید (موبایل و دسکتاپ)، وضعیت بکاپ‌ها، لیست به‌روزرسانی‌های انجام‌شده و خطاهای برطرف‌شده به‌صورت شفاف و قابل پیگیری در اختیار شما قرار می‌گیرد.',
		),
	);
}

/**
 * Helper to return theme image URI.
 */
function ahvazsite_img( $filename ) {
	return esc_url( get_template_directory_uri() . '/assets/images/' . ltrim( $filename, '/' ) );
}

function ahvazsite_reading_time( $post_id = 0 ) {
	$content = get_post_field( 'post_content', $post_id ?: get_the_ID() );
	$words   = count( preg_split( '/\s+/u', trim( wp_strip_all_tags( (string) $content ) ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

function ahvazsite_jalali_date( $post_id = 0 ) {
	$ts = get_post_time( 'U', false, $post_id ?: get_the_ID() );
	if ( ! $ts ) {
		return get_the_date( '', $post_id );
	}
	if ( class_exists( 'IntlDateFormatter' ) ) {
		$fmt = new IntlDateFormatter(
			'fa_IR@calendar=persian',
			IntlDateFormatter::LONG,
			IntlDateFormatter::NONE,
			'Asia/Tehran',
			IntlDateFormatter::TRADITIONAL,
			'd MMMM y'
		);
		$res = $fmt->format( $ts );
		if ( $res ) {
			return $res;
		}
	}
	return get_the_date( '', $post_id );
}

function ahvazsite_posts_url() {
	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id > 0 ) {
		return get_permalink( $page_id );
	}
	$cats = get_categories( array( 'number' => 1, 'hide_empty' => true ) );
	if ( ! empty( $cats ) ) {
		return get_category_link( $cats[0]->term_id );
	}
	return home_url( '/' );
}

/**
 * Send Melipayamak pattern SMS notification to configured admin mobiles.
 */
function ahvazsite_notify_admins_sms( $name, $contact, $source_label ) {
	$opts       = ahvazsite_get_options();
	$enabled    = ! empty( $opts['smsEnabled'] ) && '1' === (string) $opts['smsEnabled'];
	$username   = trim( (string) ( $opts['smsUsername'] ?? '' ) );
	$password   = trim( (string) ( $opts['smsPassword'] ?? '' ) );
	$pattern_id = absint( $opts['smsPatternId'] ?? 0 );
	$mobiles    = trim( (string) ( $opts['smsAdminMobiles'] ?? '' ) );

	if ( ! $enabled || '' === $username || '' === $password || ! $pattern_id || '' === $mobiles ) {
		return;
	}

	$clean_arg = static function ( $val ) {
		return str_replace( array( ';', "\r", "\n" ), array( '،', ' ', ' ' ), trim( (string) $val ) );
	};

	$text_payload = implode(
		';',
		array(
			$clean_arg( $name ?: 'کاربر' ),
			$clean_arg( $contact ?: '—' ),
		)
	);

	$recipients = preg_split( '/[\s,،]+/u', $mobiles, -1, PREG_SPLIT_NO_EMPTY );
	foreach ( $recipients as $to ) {
		$to = preg_replace( '/[^0-9+]/', '', (string) $to );
		if ( strlen( $to ) < 10 ) {
			continue;
		}
		wp_remote_post(
			'https://rest.payamak-panel.com/api/SendSMS/BaseServiceNumber',
			array(
				'timeout' => 6,
				'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
				'body'    => wp_json_encode(
					array(
						'username' => $username,
						'password' => $password,
						'text'     => $text_payload,
						'to'       => $to,
						'bodyId'   => $pattern_id,
					)
				),
			)
		);
	}
}

/**
 * Handle consultation inquiry submissions via WordPress AJAX.
 */
function ahvazsite_handle_inquiry() {
	check_ajax_referer( 'ahvazsite_inquiry_nonce', 'nonce' );

	if ( function_exists( 'ahvazsite_verify_recaptcha_token' ) ) {
		$rc_token = isset( $_POST['recaptcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['recaptcha_token'] ) ) : '';
		$rc_check = ahvazsite_verify_recaptcha_token( $rc_token, 'forms' );
		if ( empty( $rc_check['ok'] ) ) {
			wp_send_json_error(
				array( 'message' => $rc_check['message'] ?? 'تایید امنیتی گوگل کپچا انجام نشد؛ لطفاً مجدداً تلاش کنید.' ),
				403
			);
		}
	}

	$name       = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$contact    = isset( $_POST['contact'] ) ? sanitize_text_field( wp_unslash( $_POST['contact'] ) ) : '';
	$service    = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$brief      = isset( $_POST['brief'] ) ? sanitize_textarea_field( wp_unslash( $_POST['brief'] ) ) : '';
	$page_url   = isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : '';
	$page_title = isset( $_POST['page_title'] ) ? sanitize_text_field( wp_unslash( $_POST['page_title'] ) ) : '';

	if ( empty( $name ) || empty( $contact ) || empty( $brief ) ) {
		wp_send_json_error( array( 'message' => 'لطفاً فیلدهای الزامی را تکمیل کنید.' ), 400 );
	}

	$lead_id = wp_insert_post(
		array(
			'post_title'   => $name,
			'post_content' => $brief,
			'post_status'  => 'publish',
			'post_type'    => 'ahvazsite_lead',
		)
	);
	if ( ! is_wp_error( $lead_id ) && $lead_id ) {
		update_post_meta( $lead_id, '_lead_contact', $contact );
		update_post_meta( $lead_id, '_lead_service', $service );
		update_post_meta( $lead_id, '_lead_status', 'new' );
		if ( '' !== $page_url ) {
			update_post_meta( $lead_id, '_lead_page_url', $page_url );
		}
		if ( '' !== $page_title ) {
			update_post_meta( $lead_id, '_lead_page_title', $page_title );
		}
	}

	if ( function_exists( 'ahvazsite_notify_admins_sms' ) ) {
		ahvazsite_notify_admins_sms( $name, $contact, $page_title ?: ( $service ?: 'سایت' ) );
	}

	if ( function_exists( 'mail' ) ) {
		$to      = get_option( 'admin_email' );
		$subject = 'درخواست مشاوره جدید — ' . $name;
		$body    = "نام و نام خانوادگی: {$name}\nاطلاعات تماس: {$contact}\nحوزه پروژه: {$service}\nتوضیحات:\n{$brief}\n";
		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		try {
			@wp_mail( $to, $subject, $body, $headers );
		} catch ( Throwable $e ) {
		}
	}

	wp_send_json_success( array( 'message' => 'درخواست شما با موفقیت ثبت شد.' ) );
}
add_action( 'wp_ajax_ahvazsite_inquiry', 'ahvazsite_handle_inquiry' );
add_action( 'wp_ajax_nopriv_ahvazsite_inquiry', 'ahvazsite_handle_inquiry' );

/**
 * Automatically create the 3 core pages (Home, About, Contact) when theme is activated.
 */
function ahvazsite_create_default_pages() {
	$pages = array(
		'home'    => array(
			'title' => 'صفحه اصلی',
			'slug'  => 'home',
		),
		'about'   => array(
			'title' => 'درباره ما',
			'slug'  => 'about',
		),
		'contact' => array(
			'title' => 'تماس با ما',
			'slug'  => 'contact',
		),
	);

	$created_ids = array();
	foreach ( $pages as $key => $page ) {
		$existing = get_page_by_path( $page['slug'] );
		if ( $existing ) {
			$created_ids[ $key ] = $existing->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $page['title'],
					'post_name'    => $page['slug'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
			if ( ! is_wp_error( $page_id ) ) {
				$created_ids[ $key ] = $page_id;
			}
		}
	}

	if ( ! empty( $created_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $created_ids['home'] );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ahvazsite_create_default_pages' );
