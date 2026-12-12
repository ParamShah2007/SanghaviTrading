<?php
/**
 * Sanghavi Trading theme setup.
 *
 * @package Industrial_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function industrial_pro_setup() {
	load_theme_textdomain( 'industrial-pro', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'industrial-pro' ) ) );
}
add_action( 'after_setup_theme', 'industrial_pro_setup' );

/** Use Sanghavi Trading's supplied logo mark as the site favicon. */
function industrial_pro_add_sanghavi_site_icon() {
	$icon_url = get_theme_file_uri( '/assets/images/sanghavi-favicon.png' );
	echo '<link rel="icon" type="image/png" sizes="512x512" href="' . esc_url( $icon_url ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="512x512" href="' . esc_url( $icon_url ) . '">' . "\n";
}

function industrial_pro_set_sanghavi_site_icon() {
	remove_action( 'wp_head', 'wp_site_icon', 99 );
	add_action( 'wp_head', 'industrial_pro_add_sanghavi_site_icon', 99 );
}
add_action( 'after_setup_theme', 'industrial_pro_set_sanghavi_site_icon', 20 );

/** Use each theme asset's modification time for reliable local cache busting. */
function industrial_pro_asset_version( $relative_path ) {
	$asset_path = get_theme_file_path( $relative_path );
	if ( is_readable( $asset_path ) ) {
		$modified = filemtime( $asset_path );
		if ( false !== $modified ) {
			return (string) $modified;
		}
	}
	return (string) wp_get_theme()->get( 'Version' );
}

function industrial_pro_assets() {
	$catalogue_css = '/assets/css/catalogue.css';
	$footer_css = '/assets/css/footer.css';
	$main_js = '/js/main.js';
	$about_css = '/assets/css/about.css';
	wp_enqueue_style(
		'industrial-pro-style',
		get_theme_file_uri( '/style.css' ),
		array(),
		industrial_pro_asset_version( '/style.css' )
	);
	wp_enqueue_style(
		'industrial-pro-catalogue',
		get_theme_file_uri( $catalogue_css ),
		array( 'industrial-pro-style' ),
		industrial_pro_asset_version( $catalogue_css )
	);
	wp_enqueue_style(
		'industrial-pro-footer',
		get_theme_file_uri( $footer_css ),
		array( 'industrial-pro-catalogue' ),
		industrial_pro_asset_version( $footer_css )
	);
	if ( is_page( 'about-us' ) ) {
		wp_enqueue_style(
			'industrial-pro-about',
			get_theme_file_uri( $about_css ),
			array( 'industrial-pro-footer' ),
			industrial_pro_asset_version( $about_css )
		);
	}
	wp_enqueue_script(
		'industrial-pro-main',
		get_theme_file_uri( $main_js ),
		array(),
		industrial_pro_asset_version( $main_js ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'industrial_pro_assets' );

function industrial_pro_page_description() {
	if ( is_admin() || is_feed() || is_404() ) {
		return;
	}

	if ( is_singular() ) {
		$post = get_queried_object();
		$content = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( $content, 28, '' );
		$is_scaffold_content = false !== strpos( $content, '[Add a verified introduction' ) || false !== strpos( $content, '[Add only the industries' ) || false !== strpos( $content, '[Describe your quality process' ) || false !== strpos( $content, 'Replace this introduction with a verified description' ) || false !== strpos( $content, 'Add confirmed phone and address details' ) || false !== strpos( $content, 'The enquiry form will be ready to send' ) || false !== strpos( $content, 'This is an example page.' ) || is_page( 'products' );
		if ( is_page( 'about-us' ) ) {
			$description = 'Learn about Sanghavi Trading Company, established in 1998, dealing in foundry minerals, refractories and alloys with a focus on quality products, reasonable prices and customer service.';
		} elseif ( $is_scaffold_content ) {
			$description = is_page( 'request-a-quote' ) ? 'Provide a product name, quantity and requirement details in the Sanghavi Trading quote enquiry form.' : 'Browse the Sanghavi Trading product catalogue by category or send an enquiry about a product requirement.';
		} elseif ( is_singular( 'st_product' ) && '' === trim( $description ) ) {
			$description = sprintf( 'Browse %s in the Sanghavi Trading product catalogue and send an enquiry about your requirement.', get_the_title( $post ) );
		}
	} else {
		$description = get_bloginfo( 'description' );
	}

	$description = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $description ) ) );
	if ( '' === $description ) {
		$description = 'Sanghavi Trading — industrial trading for business needs.';
	}
	$description = mb_substr( $description, 0, 160 );
	$url = is_singular() ? get_permalink() : home_url( '/' );
	$title = wp_get_document_title();

	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'st_product' ) ? 'product' : ( is_singular() ? 'article' : 'website' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( is_singular() && has_post_thumbnail() ) {
		echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'industrial_pro_page_description', 2 );

/** Use a descriptive, fixed SEO title for the established About Us page. */
function industrial_pro_about_document_title( $title ) {
	return is_page( 'about-us' ) ? 'About Sanghavi Trading Company | Established 1998' : $title;
}
add_filter( 'pre_get_document_title', 'industrial_pro_about_document_title' );

/** Return product categories in the editable Sanghavi display order. */
function industrial_pro_get_product_categories() {
	$categories = get_terms( array( 'taxonomy' => 'st_product_category', 'hide_empty' => false, 'parent' => 0 ) );
	if ( is_wp_error( $categories ) || ! is_array( $categories ) ) {
		return array();
	}
	usort(
		$categories,
		function ( $first, $second ) {
			$first_order = get_term_meta( $first->term_id, '_sanghavi_category_order', true );
			$second_order = get_term_meta( $second->term_id, '_sanghavi_category_order', true );
			$first_order = '' === $first_order ? PHP_INT_MAX : absint( $first_order );
			$second_order = '' === $second_order ? PHP_INT_MAX : absint( $second_order );
			if ( $first_order === $second_order ) {
				return $first->term_id <=> $second->term_id;
			}
			return $first_order <=> $second_order;
		}
	);
	return $categories;
}

/** Add the mega-menu class to the existing Products navigation item. */
function industrial_pro_mark_products_menu_item( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	$products_page = get_page_by_path( 'products', OBJECT, 'page' );
	foreach ( $items as $item ) {
		$is_products_page = $products_page && 'page' === $item->object && absint( $item->object_id ) === absint( $products_page->ID );
		$is_products_label = 'products' === sanitize_title( wp_strip_all_tags( $item->title ) );
		if ( $is_products_page || $is_products_label ) {
			$item->classes[] = 'menu-item-has-product-mega-menu';
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'industrial_pro_mark_products_menu_item', 10, 2 );

/** Add accessible toggle attributes to the existing Products link. */
function industrial_pro_products_menu_link_attributes( $atts, $item ) {
	if ( in_array( 'menu-item-has-product-mega-menu', (array) $item->classes, true ) ) {
		$panel_id = 'product-mega-menu-' . absint( $item->ID );
		$atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' product-mega-menu-link' : 'product-mega-menu-link';
		$atts['aria-haspopup'] = 'true';
		$atts['aria-expanded'] = 'false';
		$atts['aria-controls'] = $panel_id;
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'industrial_pro_products_menu_link_attributes', 10, 2 );

/** Build the Products mega menu from current WordPress categories and products. */
function industrial_pro_product_mega_menu_markup( $menu_item ) {
	$panel_id = 'product-mega-menu-' . absint( $menu_item->ID );
	$trigger_id = 'product-mega-trigger-' . absint( $menu_item->ID );
	$categories = industrial_pro_get_product_categories();
	$catalogue = new WP_Query(
		array(
			'post_type' => 'st_product',
			'post_status' => 'publish',
			'posts_per_page' => 120,
			'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'no_found_rows' => true,
			'update_post_term_cache' => true,
		)
	);

	$products_by_category = array();
	$uncategorized = array();
	if ( $catalogue->have_posts() ) {
		foreach ( $catalogue->posts as $product ) {
			$product_terms = get_the_terms( $product->ID, 'st_product_category' );
			if ( ! $product_terms || is_wp_error( $product_terms ) ) {
				if ( count( $uncategorized ) < 4 ) {
					$uncategorized[] = $product;
				}
				continue;
			}
			foreach ( $product_terms as $product_term ) {
				if ( ! isset( $products_by_category[ $product_term->term_id ] ) ) {
					$products_by_category[ $product_term->term_id ] = array();
				}
				if ( count( $products_by_category[ $product_term->term_id ] ) < 4 ) {
					$products_by_category[ $product_term->term_id ][] = $product;
				}
			}
		}
	}

	ob_start();
	?>
	<button id="<?php echo esc_attr( $trigger_id ); ?>" class="product-mega-trigger" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>" aria-label="<?php esc_attr_e( 'Open product categories', 'industrial-pro' ); ?>"><span class="product-mega-trigger__icon" aria-hidden="true"></span></button>
	<div id="<?php echo esc_attr( $panel_id ); ?>" class="product-mega-menu" aria-labelledby="<?php echo esc_attr( $trigger_id ); ?>" aria-hidden="true">
		<div class="product-mega-menu__inner">
			<div class="product-mega-menu__heading"><div><p class="eyebrow"><span></span> <?php esc_html_e( 'Product catalogue', 'industrial-pro' ); ?></p><h2><?php esc_html_e( 'Explore our products', 'industrial-pro' ); ?></h2></div><a class="product-mega-menu__all" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'View All Products', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a></div>
			<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
				<div class="product-mega-menu__grid" aria-label="<?php esc_attr_e( 'Product categories', 'industrial-pro' ); ?>">
					<?php foreach ( $categories as $category ) : $category_products = isset( $products_by_category[ $category->term_id ] ) ? $products_by_category[ $category->term_id ] : array(); ?>
						<section class="product-mega-category">
							<h3><a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><span><?php echo esc_html( $category->name ); ?></span><span class="product-mega-category__arrow" aria-hidden="true">↗</span></a></h3>
							<?php if ( $category_products ) : ?><ul><?php foreach ( $category_products as $product ) : ?><li><a href="<?php echo esc_url( get_permalink( $product ) ); ?>"><span><?php echo esc_html( get_the_title( $product ) ); ?></span></a></li><?php endforeach; ?></ul><?php endif; ?>
						</section>
					<?php endforeach; ?>
				</div>
			<?php elseif ( $uncategorized ) : ?>
				<div class="product-mega-menu__grid product-mega-menu__grid--uncategorized"><section class="product-mega-category"><h3><?php esc_html_e( 'Products', 'industrial-pro' ); ?></h3><ul><?php foreach ( $uncategorized as $product ) : ?><li><a href="<?php echo esc_url( get_permalink( $product ) ); ?>"><span><?php echo esc_html( get_the_title( $product ) ); ?></span></a></li><?php endforeach; ?></ul></section></div>
			<?php else : ?>
				<div class="product-mega-menu__empty"><span aria-hidden="true">＋</span><p><?php esc_html_e( 'Product categories will appear here once they are added in WordPress.', 'industrial-pro' ); ?></p></div>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/** Append the menu control and dynamic catalogue panel to Products only. */
function industrial_pro_append_product_mega_menu( $item_output, $item, $depth, $args ) {
	if ( 0 !== $depth || ! in_array( 'menu-item-has-product-mega-menu', (array) $item->classes, true ) || empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $item_output;
	}
	return $item_output . industrial_pro_product_mega_menu_markup( $item );
}
add_filter( 'walker_nav_menu_start_el', 'industrial_pro_append_product_mega_menu', 10, 4 );

/** Show complete product category catalogues; this catalogue is small and text-only. */
function industrial_pro_show_all_category_products( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_tax( 'st_product_category' ) ) {
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'industrial_pro_show_all_category_products' );
