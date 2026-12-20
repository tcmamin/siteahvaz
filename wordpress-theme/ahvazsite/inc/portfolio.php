<?php
/**
 * Custom Post Type: Portfolio (نمونه‌کارها), Taxonomy, and Metaboxes.
 *
 * @package ahvazsite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ahvazsite_register_portfolio_cpt() {
	$labels = array(
		'name'               => 'نمونه‌کارها',
		'singular_name'      => 'نمونه‌کار',
		'menu_name'          => 'نمونه‌کارها',
		'name_admin_bar'     => 'نمونه‌کار',
		'add_new'            => 'افزودن نمونه‌کار',
		'add_new_item'       => 'افزودن نمونه‌کار جدید',
		'new_item'           => 'نمونه‌کار جدید',
		'edit_item'          => 'ویرایش نمونه‌کار',
		'view_item'          => 'مشاهده نمونه‌کار',
		'all_items'          => 'همه نمونه‌کارها',
		'search_items'       => 'جستجوی نمونه‌کارها',
		'not_found'          => 'نمونه‌کاری یافت نشد.',
		'not_found_in_trash' => 'نمونه‌کاری در زباله‌دان نیست.',
	);

	register_post_type(
		'portfolio',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => array( 'slug' => 'portfolio', 'with_front' => false ),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 6,
			'menu_icon'          => 'dashicons-portfolio',
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
		)
	);

	register_taxonomy(
		'portfolio_cat',
		array( 'portfolio' ),
		array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'          => 'دسته‌بندی نمونه‌کارها',
				'singular_name' => 'دسته‌بندی نمونه‌کار',
				'search_items'  => 'جستجوی دسته‌بندی‌ها',
				'all_items'     => 'همه دسته‌بندی‌ها',
				'edit_item'     => 'ویرایش دسته‌بندی',
				'update_item'   => 'به‌روزرسانی دسته‌بندی',
				'add_new_item'  => 'افزودن دسته‌بندی جدید',
				'new_item_name' => 'نام دسته‌بندی جدید',
				'menu_name'     => 'دسته‌بندی‌ها',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'portfolio-cat', 'with_front' => false ),
			'show_in_rest'      => true,
		)
	);

	if ( get_option( 'ahvazsite_portfolio_flushed_v1' ) !== 'yes' ) {
		flush_rewrite_rules( false );
		update_option( 'ahvazsite_portfolio_flushed_v1', 'yes' );
	}
}
add_action( 'init', 'ahvazsite_register_portfolio_cpt' );

function ahvazsite_portfolio_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'portfolio' === $screen->post_type ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'ahvazsite_portfolio_admin_assets' );

function ahvazsite_add_portfolio_metaboxes() {
	add_meta_box(
		'ahv_portfolio_details',
		'جزئیات پروژه (نمونه‌کار)',
		'ahvazsite_render_portfolio_details_metabox',
		'portfolio',
		'normal',
		'high'
	);
	add_meta_box(
		'ahv_portfolio_case_study',
		'کیس‌استادی مهندسی پروژه (چالش، راهکار، دستاورد)',
		'ahvazsite_render_portfolio_case_study_metabox',
		'portfolio',
		'normal',
		'high'
	);
	add_meta_box(
		'ahv_portfolio_gallery',
		'گالری تصاویر پروژه',
		'ahvazsite_render_portfolio_gallery_metabox',
		'portfolio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'ahvazsite_add_portfolio_metaboxes' );

function ahvazsite_render_portfolio_details_metabox( $post ) {
	wp_nonce_field( 'ahv_portfolio_save', 'ahv_portfolio_nonce' );
	$details = get_post_meta( $post->ID, '_ahv_portfolio_details', true );
	if ( ! is_array( $details ) || empty( $details ) ) {
		$details = get_post_meta( $post->ID, '_aigenix_portfolio_details', true );
	}
	if ( ! is_array( $details ) || empty( $details ) ) {
		$details = array(
			array( 'icon' => 'dashicons-admin-users', 'label' => 'کارفرما / برند', 'value' => '' ),
			array( 'icon' => 'dashicons-calendar-alt', 'label' => 'تاریخ اجرا', 'value' => '' ),
			array( 'icon' => 'dashicons-admin-links', 'label' => 'لینک پروژه', 'value' => '' ),
			array( 'icon' => 'dashicons-welcome-learn-more', 'label' => 'خدمات ارائه‌شده', 'value' => '' ),
		);
	}
	$icons = array(
		'dashicons-admin-users'        => 'کارفرما',
		'dashicons-calendar-alt'       => 'تاریخ',
		'dashicons-admin-links'        => 'لینک',
		'dashicons-welcome-learn-more' => 'خدمات',
		'dashicons-awards'             => 'دستاورد',
		'dashicons-chart-line'         => 'رشد / سئو',
		'dashicons-smartphone'         => 'موبایل',
		'dashicons-cart'               => 'فروشگاه',
	);
	?>
	<div id="ahv-pf-details" style="direction:rtl;">
		<table class="widefat" style="border:none;background:transparent;">
			<thead>
				<tr>
					<th style="width:18%;">آیکن</th>
					<th style="width:32%;">عنوان (Label)</th>
					<th style="width:40%;">مقدار (Value)</th>
					<th style="width:10%;"></th>
				</tr>
			</thead>
			<tbody id="ahv-pf-rows">
				<?php foreach ( $details as $idx => $row ) : ?>
					<tr class="ahv-pf-row">
						<td>
							<select name="ahv_pf_details[<?php echo (int) $idx; ?>][icon]" style="width:100%;">
								<?php foreach ( $icons as $ic_key => $ic_lbl ) : ?>
									<option value="<?php echo esc_attr( $ic_key ); ?>" <?php selected( $row['icon'] ?? '', $ic_key ); ?>><?php echo esc_html( $ic_lbl ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
						<td><input type="text" name="ahv_pf_details[<?php echo (int) $idx; ?>][label]" value="<?php echo esc_attr( $row['label'] ?? '' ); ?>" class="widefat" /></td>
						<td><input type="text" name="ahv_pf_details[<?php echo (int) $idx; ?>][value]" value="<?php echo esc_attr( $row['value'] ?? '' ); ?>" class="widefat" /></td>
						<td style="text-align:center;"><button type="button" class="button ahv-pf-del" style="color:#b42318;">حذف</button></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p style="margin-top:12px;">
			<button type="button" class="button button-secondary" id="ahv-pf-add">+ افزودن ردیف جدید</button>
		</p>
	</div>
	<script>
	(function(){
		var tbody = document.getElementById('ahv-pf-rows');
		var addBtn = document.getElementById('ahv-pf-add');
		if (!tbody || !addBtn) return;
		addBtn.addEventListener('click', function(){
			var idx = Date.now();
			var tr = document.createElement('tr');
			tr.className = 'ahv-pf-row';
			tr.innerHTML = '<td><select name="ahv_pf_details['+idx+'][icon]" style="width:100%;"><option value="dashicons-admin-users">کارفرما</option><option value="dashicons-calendar-alt">تاریخ</option><option value="dashicons-admin-links">لینک</option><option value="dashicons-welcome-learn-more">خدمات</option><option value="dashicons-awards">دستاورد</option><option value="dashicons-chart-line">رشد / سئو</option><option value="dashicons-smartphone">موبایل</option><option value="dashicons-cart">فروشگاه</option></select></td><td><input type="text" name="ahv_pf_details['+idx+'][label]" value="" class="widefat" /></td><td><input type="text" name="ahv_pf_details['+idx+'][value]" value="" class="widefat" /></td><td style="text-align:center;"><button type="button" class="button ahv-pf-del" style="color:#b42318;">حذف</button></td>';
			tbody.appendChild(tr);
		});
		tbody.addEventListener('click', function(e){
			if (e.target.classList.contains('ahv-pf-del')) {
				var rows = tbody.querySelectorAll('.ahv-pf-row');
				if (rows.length > 1) e.target.closest('tr').remove();
			}
		});
	})();
	</script>
	<?php
}

function ahvazsite_render_portfolio_gallery_metabox( $post ) {
	$gallery_raw = get_post_meta( $post->ID, '_ahv_portfolio_gallery', true );
	if ( empty( $gallery_raw ) ) {
		$gallery_raw = get_post_meta( $post->ID, '_aigenix_portfolio_gallery', true );
	}
	$ids         = is_array( $gallery_raw ) ? array_filter( array_map( 'absint', $gallery_raw ) ) : array();
	?>
	<div id="ahv-pf-gallery-wrap" style="direction:rtl;">
		<input type="hidden" id="ahv-pf-gallery-ids" name="ahv_pf_gallery" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" />
		<div id="ahv-pf-gallery-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
			<?php foreach ( $ids as $img_id ) : ?>
				<?php $thumb = wp_get_attachment_image_url( $img_id, 'thumbnail' ); ?>
				<?php if ( $thumb ) : ?>
					<div class="ahv-pf-gal-item" data-id="<?php echo (int) $img_id; ?>" style="position:relative;width:88px;height:88px;border:1px solid #dcdcde;border-radius:8px;overflow:hidden;">
						<img src="<?php echo esc_url( $thumb ); ?>" style="width:100%;height:100%;object-fit:cover;" />
						<button type="button" class="ahv-pf-gal-rem" style="position:absolute;top:2px;left:2px;background:#b42318;color:#fff;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;line-height:1;">×</button>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button button-secondary" id="ahv-pf-gallery-add">+ انتخاب تصاویر گالری</button>
	</div>
	<script>
	(function(){
		var wrap = document.getElementById('ahv-pf-gallery-wrap');
		var input = document.getElementById('ahv-pf-gallery-ids');
		var prev = document.getElementById('ahv-pf-gallery-preview');
		var btn = document.getElementById('ahv-pf-gallery-add');
		if (!wrap || !input || !prev || !btn) return;
		function syncIds(){
			var ids = [];
			prev.querySelectorAll('.ahv-pf-gal-item').forEach(function(el){ ids.push(el.getAttribute('data-id')); });
			input.value = ids.join(',');
		}
		prev.addEventListener('click', function(e){
			if (e.target.classList.contains('ahv-pf-gal-rem')) {
				e.target.closest('.ahv-pf-gal-item').remove();
				syncIds();
			}
		});
		btn.addEventListener('click', function(){
			if (typeof wp === 'undefined' || !wp.media) return;
			var frame = wp.media({ title: 'انتخاب تصاویر گالری پروژه', button: { text: 'افزودن به گالری' }, multiple: true });
			frame.on('select', function(){
				frame.state().get('selection').forEach(function(att){
					var j = att.toJSON();
					var url = (j.sizes && j.sizes.thumbnail) ? j.sizes.thumbnail.url : j.url;
					var div = document.createElement('div');
					div.className = 'ahv-pf-gal-item';
					div.setAttribute('data-id', j.id);
					div.style.cssText = 'position:relative;width:88px;height:88px;border:1px solid #dcdcde;border-radius:8px;overflow:hidden;';
					div.innerHTML = '<img src="'+url+'" style="width:100%;height:100%;object-fit:cover;" /><button type="button" class="ahv-pf-gal-rem" style="position:absolute;top:2px;left:2px;background:#b42318;color:#fff;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;line-height:1;">×</button>';
					prev.appendChild(div);
				});
				syncIds();
			});
			frame.open();
		});
	})();
	</script>
	<?php
}

function ahvazsite_save_portfolio_metaboxes( $post_id ) {
	if ( ! isset( $_POST['ahv_portfolio_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ahv_portfolio_nonce'] ) ), 'ahv_portfolio_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['ahv_pf_details'] ) && is_array( $_POST['ahv_pf_details'] ) ) {
		$clean = array();
		foreach ( $_POST['ahv_pf_details'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$lbl = sanitize_text_field( wp_unslash( $row['label'] ?? '' ) );
			$val = sanitize_text_field( wp_unslash( $row['value'] ?? '' ) );
			$ic  = sanitize_key( wp_unslash( $row['icon'] ?? 'dashicons-admin-links' ) );
			if ( '' !== $lbl || '' !== $val ) {
				$clean[] = array( 'icon' => $ic, 'label' => $lbl, 'value' => $val );
			}
		}
		update_post_meta( $post_id, '_ahv_portfolio_details', $clean );
	}

	if ( isset( $_POST['ahv_pf_gallery'] ) ) {
		$raw_ids = sanitize_text_field( wp_unslash( $_POST['ahv_pf_gallery'] ) );
		$ids     = array_values( array_filter( array_map( 'absint', explode( ',', $raw_ids ) ) ) );
		update_post_meta( $post_id, '_ahv_portfolio_gallery', $ids );
	}

	if ( isset( $_POST['ahv_pf_case'] ) && is_array( $_POST['ahv_pf_case'] ) ) {
		$cs_in = wp_unslash( $_POST['ahv_pf_case'] );
		$clean_cs = array(
			'challenge'   => sanitize_textarea_field( trim( (string) ( $cs_in['challenge'] ?? '' ) ) ),
			'solution'    => sanitize_textarea_field( trim( (string) ( $cs_in['solution'] ?? '' ) ) ),
			'outcome'     => sanitize_textarea_field( trim( (string) ( $cs_in['outcome'] ?? '' ) ) ),
			'guide_label' => sanitize_text_field( trim( (string) ( $cs_in['guide_label'] ?? '' ) ) ),
			'guide_url'   => esc_url_raw( trim( (string) ( $cs_in['guide_url'] ?? '' ) ) ),
		);
		update_post_meta( $post_id, '_ahv_portfolio_case_study', $clean_cs );
	}
}
add_action( 'save_post_portfolio', 'ahvazsite_save_portfolio_metaboxes' );

function ahvazsite_portfolio_duplicate_link( $actions, $post ) {
	if ( current_user_can( 'edit_posts' ) && 'portfolio' === $post->post_type ) {
		$url = wp_nonce_url(
			admin_url( 'admin.php?action=ahv_duplicate_portfolio&post=' . $post->ID ),
			'ahv_dup_portfolio_' . $post->ID,
			'dup_nonce'
		);
		$actions['duplicate'] = '<a href="' . esc_url( $url ) . '">تکثیر</a>';
	}
	return $actions;
}
add_filter( 'post_row_actions', 'ahvazsite_portfolio_duplicate_link', 10, 2 );

function ahvazsite_handle_duplicate_portfolio() {
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	if ( ! $post_id || ! isset( $_GET['dup_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['dup_nonce'] ) ), 'ahv_dup_portfolio_' . $post_id ) ) {
		wp_die( 'درخواست نامعتبر است.' );
	}
	$post = get_post( $post_id );
	if ( ! $post || 'portfolio' !== $post->post_type || ! current_user_can( 'edit_posts' ) ) {
		wp_die( 'نمونه‌کار یافت نشد.' );
	}
	$new_id = wp_insert_post(
		array(
			'post_author'  => get_current_user_id(),
			'post_content' => $post->post_content,
			'post_excerpt' => $post->post_excerpt,
			'post_status'  => 'draft',
			'post_title'   => $post->post_title . ' (کپی)',
			'post_type'    => 'portfolio',
		)
	);
	if ( ! is_wp_error( $new_id ) ) {
		$terms = wp_get_object_terms( $post_id, 'portfolio_cat', array( 'fields' => 'slugs' ) );
		if ( ! is_wp_error( $terms ) ) {
			wp_set_object_terms( $new_id, $terms, 'portfolio_cat', false );
		}
		foreach ( array( '_ahv_portfolio_details', '_ahv_portfolio_gallery' ) as $mk ) {
			$mv = get_post_meta( $post_id, $mk, true );
			if ( ! empty( $mv ) ) {
				update_post_meta( $new_id, $mk, $mv );
			}
		}
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=portfolio' ) );
	exit;
}
add_action( 'admin_action_ahv_duplicate_portfolio', 'ahvazsite_handle_duplicate_portfolio' );

/**
 * Enable Rank Math XML Sitemap for Portfolio CPT (/portfolio-sitemap.xml) automatically.
 */
function ahvazsite_enable_portfolio_rankmath_sitemap() {
	if ( 'yes' === get_option( 'ahvazsite_portfolio_sitemap_v1' ) ) {
		return;
	}
	$rm_opts = get_option( 'rank-math-options-sitemap', array() );
	if ( is_array( $rm_opts ) ) {
		$rm_opts['pt_portfolio_sitemap'] = 'on';
		update_option( 'rank-math-options-sitemap', $rm_opts );
	}
	if ( class_exists( '\RankMath\Sitemap\Cache' ) && method_exists( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) {
		\RankMath\Sitemap\Cache::invalidate_storage();
	}
	flush_rewrite_rules( false );
	update_option( 'ahvazsite_portfolio_sitemap_v1', 'yes' );
}
add_action( 'init', 'ahvazsite_enable_portfolio_rankmath_sitemap', 25 );

add_filter(
	'rank_math/sitemap/exclude_post_type',
	function ( $exclude, $type ) {
		if ( 'portfolio' === $type ) {
			return false;
		}
		return $exclude;
	},
	20,
	2
);

/**
 * Output structured CreativeWork JSON-LD schema on single portfolio items.
 */
function ahvazsite_portfolio_creativework_schema() {
	if ( ! is_singular( 'portfolio' ) ) {
		return;
	}
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return;
	}
	$thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
	$cats      = get_the_terms( $post_id, 'portfolio_cat' );
	$genre     = ( ! empty( $cats ) && ! is_wp_error( $cats ) ) ? $cats[0]->name : 'طراحی سایت و نرم‌افزار';
	$excerpt   = get_the_excerpt( $post_id );
	if ( '' === trim( (string) $excerpt ) ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ), 30, '...' );
	}

	$schema = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'CreativeWork',
		'name'          => get_the_title( $post_id ),
		'url'           => get_permalink( $post_id ),
		'description'   => $excerpt,
		'genre'         => $genre,
		'inLanguage'    => 'fa-IR',
		'datePublished' => get_the_date( 'c', $post_id ),
		'dateModified'  => get_the_modified_date( 'c', $post_id ),
		'creator'       => array(
			'@type' => 'Organization',
			'name'  => 'اهواز سایت',
			'url'   => home_url( '/' ),
		),
	);
	if ( $thumb_url ) {
		$schema['image'] = $thumb_url;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
}
add_action( 'wp_head', 'ahvazsite_portfolio_creativework_schema', 30 );

/**
 * Default factual engineering case studies for published portfolios (editable anytime in WP Admin).
 */
function ahvazsite_get_portfolio_case_study( $post_id ) {
	$post_id = absint( $post_id );
	$saved   = get_post_meta( $post_id, '_ahv_portfolio_case_study', true );
	if ( is_array( $saved ) && ( ! empty( $saved['challenge'] ) || ! empty( $saved['solution'] ) || ! empty( $saved['outcome'] ) ) ) {
		return array(
			'challenge'   => (string) ( $saved['challenge'] ?? '' ),
			'solution'    => (string) ( $saved['solution'] ?? '' ),
			'outcome'     => (string) ( $saved['outcome'] ?? '' ),
			'guide_label' => (string) ( $saved['guide_label'] ?? '' ),
			'guide_url'   => (string) ( $saved['guide_url'] ?? '' ),
		);
	}

	$defaults = array(
		3007 => array(
			'challenge'   => 'مدیریت نوبت‌دهی تلفنی پرترافیک مطب، معرفی تخصصی خدمات دندانپزشکی و نیاز به دیده‌شدن نام پزشک در جستجوهای محلی اهواز.',
			'solution'    => 'طراحی رابط کاربری آرام و پزشکی با نوبت‌دهی آنلاین سریع، نمایش منظم خدمات و نمونه‌کارهای درمانی، بهینه‌سازی سرعت موبایل و ساختار سئوی محلی پزشکان.',
			'outcome'     => 'تسهیل رزرو نوبت ۲۴ ساعته برای بیماران، کاهش بار تماس‌های تکراری منشی و ایجاد پایگاه رسمی و قابل‌اعتماد برای برند پزشک در گوگل.',
			'guide_label' => 'راهنمای طراحی سایت پزشکی و کلینیک در اهواز',
			'guide_url'   => home_url( '/medical-clinic-website-design-ahvaz/' ),
		),
		2993 => array(
			'challenge'   => 'نیاز به فروش آنلاین دوره‌های تخصصی فنی‌مهندسی با پنل کاربری ساده، حفاظت از محتوای آموزشی و تجربه خرید بدون پیچیدگی در موبایل.',
			'solution'    => 'پیاده‌سازی پلتفرم آموزشی و فروش دوره با سبد خرید روان، اتصال مستقیم به درگاه بانکی، دسته‌بندی شفاف سرفصل‌ها و زیرساخت سئو برای جذب دانشپذیر.',
			'outcome'     => 'اتوماسیون کامل ثبت‌نام و تحویل دسترسی دوره‌ها، افزایش اعتماد هنرجویان و امکان رشد پایدار فروش در سراسر کشور.',
			'guide_label' => 'راهنمای طراحی سایت فروشگاهی و فروش آنلاین در اهواز',
			'guide_url'   => home_url( '/ecommerce-website-design-ahvaz/' ),
		),
		2975 => array(
			'challenge'   => 'نیاز مشتریان خرید طلا به پیگیری سریع قیمت لحظه‌ای و ثبت سفارش امن روی موبایل بدون وابستگی به پیام‌رسان‌ها.',
			'solution'    => 'طراحی و مهندسی اپلیکیشن موبایل بومی با رابط کاربری تمیز و خوانا، اتصال لحظه‌ای به سرویس نرخ طلا، احراز هویت سریع و فرآیند سفارش شفاف.',
			'outcome'     => 'دسترسی همیشگی مشتریان به خرید و پیگیری سفارش در موبایل با تجربه کاربری سریع و پایداری سرویس بالا.',
			'guide_label' => 'مشاهده تعرفه و خدمات طراحی سایت و اپلیکیشن',
			'guide_url'   => home_url( '/website-design-pricing/' ),
		),
		2974 => array(
			'challenge'   => 'پیچیدگی قیمت‌گذاری لحظه‌ای محصولات طلا بر اساس وزن، اجرت و نرخ روز و نیاز به جلب اعتماد خریداران آنلاین در مبالغ بالا.',
			'solution'    => 'توسعه پلتفرم اختصاصی خرید آنلاین طلا با محاسبه خودکار قیمت لحظه‌ای، چیدمان لوکس و مینیمال، اتصال مستقیم به درگاه بانکی و ساختار استاندارد اینماد و سئو.',
			'outcome'     => 'شکل‌گیری کانال فروش رسمی ۲۴ ساعته با شفافیت کامل فاکتور و تجربه خرید امن و سریع در دسکتاپ و موبایل.',
			'guide_label' => 'راهنمای طراحی سایت فروشگاهی، اینماد و درگاه پرداخت',
			'guide_url'   => home_url( '/ecommerce-website-design-ahvaz/' ),
		),
		2973 => array(
			'challenge'   => 'معرفی شفاف تعرفه خطوط، وب‌سرویس پیامک و امکانات پنل برای کسب‌وکارها و توسعه‌دهندگان در قالبی سریع و بدون شلوغی.',
			'solution'    => 'طراحی وب‌سایت خدماتی-فنی با معماری اطلاعات منظم، جدول شفاف تعرفه‌ها، مسیر سریع ثبت‌نام و مشاوره و کدنویسی سبک برای بارگذاری زیر یک ثانیه.',
			'outcome'     => 'افزایش نرخ تبدیل بازدیدکنندگان به درخواست پنل و ارائه تصویر یک سرویس مهندسی منظم و قابل اتکا.',
			'guide_label' => 'مشاهده تعرفه و پکیج‌های طراحی سایت شرکتی و خدماتی',
			'guide_url'   => home_url( '/website-design-pricing/' ),
		),
		2605 => array(
			'challenge'   => 'تنوع بالای اقلام صنعتی (پیچ و مهره) با مشخصات فنی دقیق و نیاز به فیلتر سریع محصولات و جذب خریداران عمده از طریق جستجوی گوگل.',
			'solution'    => 'طراحی فروشگاه اینترنتی تخصصی همراه با دسته‌بندی فنی دقیق، صفحات محصول سئومحور، بهینه‌سازی سرعت بارگذاری و مسیر مستقیم استعلام و خرید.',
			'outcome'     => 'تبدیل کاتالوگ گسترده صنعتی به یک فروشگاه آنلاین قابل جستجو در گوگل با تجربه سفارش سریع برای مشتریان اهواز و کشور.',
			'guide_label' => 'راهنمای طراحی سایت فروشگاهی و سئو در اهواز',
			'guide_url'   => home_url( '/ecommerce-website-design-ahvaz/' ),
		),
		2600 => array(
			'challenge'   => 'معرفی شایسته یک پروژه لوکس معماری و ساختمانی به‌گونه‌ای که کیفیت بصری، پلان‌ها و اعتبار سازنده در چند ثانیه اول به مخاطب منتقل شود.',
			'solution'    => 'طراحی اختصاصی با تایپوگرافی استاندارد فارسی، گالری پرکیفیت و بهینه، چیدمان واکنش‌گرای موبایل و فرم سریع هماهنگی بازدید و مشاوره.',
			'outcome'     => 'خلق یک ویترین دیجیتال متمایز و معتبر برای برند سازنده با سرعت بالا و مسیر واضح ارتباط با تیم فروش.',
			'guide_label' => 'راهنمای ساختار فنی و مراحل طراحی سایت استاندارد',
			'guide_url'   => home_url( '/ahvaz-web-design-complete-guide/' ),
		),
		1318 => array(
			'challenge'   => 'نیاز به یک پلتفرم آموزشی اشتراکی اختصاصی با مدیریت سطوح دسترسی، تجربه مطالعه روان و مقیاس‌پذیری فنی برای رشد تعداد کاربران.',
			'solution'    => 'طراحی UI/UX اختصاصی و توسعه پلتفرم اشتراکی با ساختار ماژولار، پنل کاربری شفاف، بهینه‌سازی کارایی سرور و معماری استاندارد سئو.',
			'outcome'     => 'راه‌اندازی یک محصول دیجیتال پایدار و توسعه‌پذیر با تجربه کاربری تمیز و مدیریت ساده محتوا و اشتراک‌ها.',
			'guide_label' => 'مشاهده تعرفه پروژه‌های اختصاصی و سازمانی اهواز سایت',
			'guide_url'   => home_url( '/website-design-pricing/' ),
		),
	);

	if ( isset( $defaults[ $post_id ] ) ) {
		return $defaults[ $post_id ];
	}

	return array(
		'challenge'   => 'نیاز کارفرما به حضور آنلاین سریع، اختصاصی و قابل‌اعتماد با ساختار استاندارد برای جذب مشتریان واقعی از گوگل و موبایل.',
		'solution'    => 'طراحی اختصاصی رابط کاربری متناسب با هویت برند، کدنویسی سبک و بهینه برای سرعت بالا و پیاده‌سازی اصول سئو تکنیکال و واکنش‌گرایی کامل.',
		'outcome'     => 'تحویل وب‌سایت استاندارد و آماده رشد با تجربه کاربری روان، پنل مدیریت فارسی ساده و پشتیبانی فنی مستمر.',
		'guide_label' => 'مشاهده تعرفه و خدمات طراحی سایت در اهواز',
		'guide_url'   => home_url( '/website-design-pricing/' ),
	);
}

/**
 * Render Case Study metabox in WP Admin for Portfolio CPT.
 */
function ahvazsite_render_portfolio_case_study_metabox( $post ) {
	$cs = ahvazsite_get_portfolio_case_study( $post->ID );
	?>
	<div style="direction:rtl;display:grid;gap:12px;">
		<p style="margin:0;color:#475569;font-size:12.5px;">این ۳ بخش به‌صورت منظم در صفحه نمونه‌کار نمایش داده می‌شوند تا حس یک کیس‌استادی مهندسی واقعی ایجاد شود.</p>
		<div>
			<label style="display:block;font-weight:700;margin-bottom:4px;">۰۱. چالش کارفرما پیش از شروع</label>
			<textarea name="ahv_pf_case[challenge]" rows="2" class="widefat"><?php echo esc_textarea( $cs['challenge'] ); ?></textarea>
		</div>
		<div>
			<label style="display:block;font-weight:700;margin-bottom:4px;">۰۲. راهکار فنی و اجرایی اهواز سایت</label>
			<textarea name="ahv_pf_case[solution]" rows="2" class="widefat"><?php echo esc_textarea( $cs['solution'] ); ?></textarea>
		</div>
		<div>
			<label style="display:block;font-weight:700;margin-bottom:4px;">۰۳. دستاورد و نتیجه عملی</label>
			<textarea name="ahv_pf_case[outcome]" rows="2" class="widefat"><?php echo esc_textarea( $cs['outcome'] ); ?></textarea>
		</div>
		<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
			<div>
				<label style="display:block;font-weight:700;margin-bottom:4px;">عنوان لینک راهنمای مرتبط (اختیاری)</label>
				<input type="text" name="ahv_pf_case[guide_label]" value="<?php echo esc_attr( $cs['guide_label'] ); ?>" class="widefat" />
			</div>
			<div>
				<label style="display:block;font-weight:700;margin-bottom:4px;">آدرس صفحه مرتبط (لینک‌سازی داخلی)</label>
				<input type="url" dir="ltr" name="ahv_pf_case[guide_url]" value="<?php echo esc_attr( $cs['guide_url'] ); ?>" class="widefat" />
			</div>
		</div>
	</div>
	<?php
}
