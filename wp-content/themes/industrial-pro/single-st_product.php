<?php
/** Product detail template. */
get_header();
?>
<main id="main-content" class="single-product-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$product_id = get_the_ID();
		$terms = get_the_terms( $product_id, 'st_product_category' );
		$terms = ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
		$specifications = get_post_meta( $product_id, '_sanghavi_specifications', true );
		$detail_fields = array(
			'grade_variants' => __( 'Grades and variants', 'industrial-pro' ),
			'packaging' => __( 'Packaging', 'industrial-pro' ),
			'minimum_order' => __( 'Minimum order quantity', 'industrial-pro' ),
			'price' => __( 'Price', 'industrial-pro' ),
			'applications' => __( 'Applications', 'industrial-pro' ),
		);
		$product_content = trim( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ) );
		$has_verified_description = has_excerpt() || '' !== $product_content;
		?>
		<section class="product-heading">
			<div class="container">
				<nav class="breadcrumbs" aria-label="Breadcrumb"><ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a></li><?php if ( $terms ) : ?><li><a href="<?php echo esc_url( get_term_link( $terms[0] ) ); ?>"><?php echo esc_html( $terms[0]->name ); ?></a></li><?php endif; ?><li aria-current="page"><?php the_title(); ?></li></ol></nav>
				<p class="eyebrow"><span></span> Product details</p>
				<h1><?php the_title(); ?></h1>
				<?php if ( $terms ) : ?><p class="product-heading__category"><?php echo esc_html( implode( ' · ', wp_list_pluck( $terms, 'name' ) ) ); ?></p><?php endif; ?>
			</div>
		</section>
		<section class="section product-detail-section">
			<article class="container product-detail">
				<?php get_template_part( 'template-parts/product-image', null, array( 'class' => 'product-detail__visual', 'size' => 'large', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
				<div class="product-detail__copy">
					<?php if ( $has_verified_description ) : ?>
						<?php if ( has_excerpt() ) : ?><p class="product-detail__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
						<div class="page-copy"><?php the_content(); ?></div>
					<?php endif; ?>
					<?php if ( $specifications ) : ?><section class="specifications" aria-labelledby="product-specifications-title"><h2 id="product-specifications-title">Specifications</h2><ul><?php foreach ( preg_split( '/\r\n|\r|\n/', $specifications ) as $specification ) : if ( '' !== trim( $specification ) ) : ?><li><?php echo esc_html( $specification ); ?></li><?php endif; endforeach; ?></ul></section><?php endif; ?>
					<?php
					$has_details = false;
					foreach ( $detail_fields as $key => $label ) {
						if ( '' !== trim( (string) get_post_meta( $product_id, '_sanghavi_' . $key, true ) ) ) {
							$has_details = true;
							break;
						}
					}
					if ( $has_details ) :
						?>
						<dl class="product-detail__facts">
							<?php foreach ( $detail_fields as $key => $label ) : $value = get_post_meta( $product_id, '_sanghavi_' . $key, true ); if ( '' !== trim( (string) $value ) ) : ?><div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div><?php endif; endforeach; ?>
						</dl>
					<?php endif; ?>
					<a class="button button--primary" href="<?php echo esc_url( add_query_arg( 'product', get_the_title(), home_url( '/request-a-quote/' ) ) ); ?>">Request a Quote <span aria-hidden="true">↗</span></a>
				</div>
			</article>
		</section>
		<?php
		$related_args = array(
			'post_type' => 'st_product',
			'post_status' => 'publish',
			'posts_per_page' => 3,
			'post__not_in' => array( $product_id ),
			'orderby' => 'title',
			'order' => 'ASC',
			'no_found_rows' => true,
		);
		if ( $terms ) {
			$related_args['tax_query'] = array( array( 'taxonomy' => 'st_product_category', 'field' => 'term_id', 'terms' => wp_list_pluck( $terms, 'term_id' ) ) );
		}
		$related = new WP_Query( $related_args );
		if ( $related->have_posts() ) :
			?>
			<section class="section section--tint related-products" aria-labelledby="related-products-title"><div class="container"><div class="section-heading"><div><p class="eyebrow"><span></span> Catalogue</p><h2 id="related-products-title">Related products</h2></div><a class="text-link" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">View all products <span aria-hidden="true">↗</span></a></div><div class="product-grid"><?php while ( $related->have_posts() ) : $related->the_post(); get_template_part( 'template-parts/product-card' ); endwhile; ?></div></div></section>
			<?php
			wp_reset_postdata();
		endif;
		?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
