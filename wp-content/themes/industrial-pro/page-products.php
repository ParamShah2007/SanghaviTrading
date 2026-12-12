<?php
/** Dynamic product catalogue for Sanghavi Trading. */
get_header();
$categories = industrial_pro_get_product_categories();
$products = new WP_Query(
	array(
		'post_type' => 'st_product',
		'post_status' => 'publish',
		'posts_per_page' => -1,
		'orderby' => array( 'title' => 'ASC', 'menu_order' => 'ASC' ),
		'no_found_rows' => true,
		'update_post_term_cache' => true,
	)
);
$products_by_category = array();
$uncategorized = array();
foreach ( $products->posts as $product ) {
	$product_terms = get_the_terms( $product->ID, 'st_product_category' );
	if ( ! $product_terms || is_wp_error( $product_terms ) ) {
		$uncategorized[] = $product;
		continue;
	}
	foreach ( $product_terms as $product_term ) {
		if ( ! isset( $products_by_category[ $product_term->term_id ] ) ) {
			$products_by_category[ $product_term->term_id ] = array();
		}
		$products_by_category[ $product_term->term_id ][] = $product;
	}
}
$product_count = count( $products->posts );
?>
<main id="main-content" class="catalogue-page">
	<section class="catalogue-intro">
		<div class="container">
			<nav class="breadcrumbs" aria-label="Breadcrumb"><ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li aria-current="page">Products</li></ol></nav>
			<div class="catalogue-intro__heading">
				<p class="eyebrow"><span></span> Sanghavi Trading Co. Product catalogue</p>
				<h1>Products</h1>
				<p>Browse the catalogue by category or search for a product by name.</p>
			</div>
		</div>
	</section>
	<section class="catalogue-section" aria-label="Product catalogue">
		<div class="container catalogue-layout">
			<aside class="catalogue-sidebar" aria-label="Product categories">
				<details class="product-center" open>
					<summary><span class="product-center__title">Product Center</span><span class="product-center__toggle" aria-hidden="true"></span></summary>
					<div class="product-center__body">
						<button class="product-center__filter is-active" type="button" data-category-filter="all" aria-pressed="true"><span>All products</span><span class="product-center__count"><?php echo esc_html( number_format_i18n( $product_count ) ); ?></span></button>
						<?php foreach ( $categories as $category ) : $category_products = isset( $products_by_category[ $category->term_id ] ) ? $products_by_category[ $category->term_id ] : array(); ?>
							<section class="product-center__group">
								<button class="product-center__filter" type="button" data-category-filter="<?php echo esc_attr( $category->slug ); ?>" aria-pressed="false"><span><?php echo esc_html( $category->name ); ?></span><span class="product-center__count"><?php echo esc_html( number_format_i18n( count( $category_products ) ) ); ?></span></button>
								<?php if ( $category_products ) : ?><ul class="product-center__products"><?php foreach ( $category_products as $product ) : ?><li><a href="<?php echo esc_url( get_permalink( $product ) ); ?>"><?php echo esc_html( get_the_title( $product ) ); ?></a></li><?php endforeach; ?></ul><?php endif; ?>
							</section>
						<?php endforeach; ?>
						<?php if ( $uncategorized ) : ?><section class="product-center__group"><button class="product-center__filter" type="button" data-category-filter="uncategorized" aria-pressed="false"><span>Other products</span><span class="product-center__count"><?php echo esc_html( number_format_i18n( count( $uncategorized ) ) ); ?></span></button><ul class="product-center__products"><?php foreach ( $uncategorized as $product ) : ?><li><a href="<?php echo esc_url( get_permalink( $product ) ); ?>"><?php echo esc_html( get_the_title( $product ) ); ?></a></li><?php endforeach; ?></ul></section><?php endif; ?>
					</div>
				</details>
			</aside>
			<section class="catalogue-results" aria-label="Products">
				<div class="catalogue-toolbar">
					<div class="catalogue-search-field"><label for="product-search">Search products</label><div class="catalogue-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.3 4.3"/></svg><input type="search" id="product-search" placeholder="Search by product name" autocomplete="off"></div></div>
					<div class="catalogue-sort"><label for="product-sort">Sort by</label><select id="product-sort"><option value="az">Name: A to Z</option><option value="za">Name: Z to A</option></select></div>
					<button class="catalogue-clear" type="button" id="catalogue-clear" hidden>Clear filters</button>
				</div>
				<p class="catalogue-count" id="catalogue-results" aria-live="polite" aria-atomic="true"><?php echo esc_html( sprintf( _n( '%s product', '%s products', $product_count, 'industrial-pro' ), number_format_i18n( $product_count ) ) ); ?></p>
				<div class="product-grid product-grid--catalogue" id="product-grid" data-page-size="12">
					<?php foreach ( $products->posts as $product ) : $GLOBALS['post'] = $product; setup_postdata( $product ); get_template_part( 'template-parts/product-card' ); endforeach; wp_reset_postdata(); ?>
				</div>
				<div class="catalogue-empty" id="catalogue-empty" hidden><span class="catalogue-empty__mark" aria-hidden="true">⌕</span><h2>No products match that search</h2><p>Try a different product name or clear the active filters.</p><button class="button button--outline" type="button" data-clear-catalogue>Clear filters</button></div>
				<div class="catalogue-load-more-wrap"><button class="button button--outline" type="button" id="catalogue-load-more" hidden>Load more products</button></div>
			</section>
		</div>
	</section>
	<section class="catalogue-contact"><div class="container catalogue-contact__inner"><div><p class="eyebrow"><span></span> Product enquiries</p><h2>Looking for something specific?</h2><p>Send us your requirement and product details through the quote form.</p></div><a class="button button--primary" href="<?php echo esc_url( home_url( '/request-a-quote/' ) ); ?>">Request a Quote <span aria-hidden="true">↗</span></a></div></section>
</main>
<?php get_footer(); ?>
