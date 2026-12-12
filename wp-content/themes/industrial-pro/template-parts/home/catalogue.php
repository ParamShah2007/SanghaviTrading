<?php
/** Homepage category overview and selected live products. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = industrial_pro_get_product_categories();
$featured_products = new WP_Query(
	array(
		'post_type' => 'st_product',
		'post_status' => 'publish',
		'posts_per_page' => 6,
		'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	'no_found_rows' => true,
		'update_post_term_cache' => true,
	)
);
?>
<section class="section section--tint home-category-section" aria-labelledby="home-categories-title">
	<div class="container">
		<div class="section-heading section-heading--narrow">
			<div>
				<p class="eyebrow"><span></span><?php esc_html_e( 'Product catalogue', 'industrial-pro' ); ?></p>
				<h2 id="home-categories-title"><?php esc_html_e( 'Browse by category', 'industrial-pro' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'View all categories', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a>
		</div>
		<?php if ( $categories ) : ?>
			<div class="category-grid">
				<?php $category_index = 0; ?>
				<?php foreach ( $categories as $category ) : ?>
					<?php if ( 0 === (int) $category->count ) { continue; } ?>
					<?php ++$category_index; ?>
					<?php $category_url = get_term_link( $category ); ?>
					<?php if ( ! is_wp_error( $category_url ) ) : ?>
						<a class="category-tile" href="<?php echo esc_url( $category_url ); ?>">
							<span class="category-tile__index"><?php echo esc_html( sprintf( '%02d', $category_index ) ); ?></span>
							<span class="category-tile__name"><?php echo esc_html( $category->name ); ?></span>
							<span class="category-tile__count"><?php echo esc_html( sprintf( _n( '%s product', '%s products', (int) $category->count, 'industrial-pro' ), number_format_i18n( (int) $category->count ) ) ); ?></span>
							<span class="category-tile__arrow" aria-hidden="true">↗</span>
						</a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="empty-state empty-state--wide"><span class="empty-state__mark" aria-hidden="true">+</span><div><strong><?php esc_html_e( 'Product categories are being prepared.', 'industrial-pro' ); ?></strong><p><?php esc_html_e( 'Browse the full product catalogue for currently available items.', 'industrial-pro' ); ?></p></div></div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $featured_products->have_posts() ) : ?>
	<section class="section home-featured-products" aria-labelledby="home-products-title">
		<div class="container">
			<div class="section-heading section-heading--narrow">
				<div>
					<p class="eyebrow"><span></span><?php esc_html_e( 'Product range', 'industrial-pro' ); ?></p>
					<h2 id="home-products-title"><?php esc_html_e( 'Explore the range', 'industrial-pro' ); ?></h2>
				</div>
				<p class="section-heading__aside"><?php esc_html_e( 'Explore products by name and category, or send a direct enquiry about a specific requirement.', 'industrial-pro' ); ?></p>
			</div>
			<div class="product-grid product-grid--featured">
				<?php while ( $featured_products->have_posts() ) : $featured_products->the_post(); ?>
					<?php get_template_part( 'template-parts/product-card' ); ?>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php wp_reset_postdata(); ?>
<?php endif; ?>
