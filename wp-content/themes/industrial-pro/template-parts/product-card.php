<?php
/** Product card for catalogue views. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$terms = get_the_terms( get_the_ID(), 'st_product_category' );
$category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
$category_slugs = ( $terms && ! is_wp_error( $terms ) ) ? wp_list_pluck( $terms, 'slug' ) : array();
$description = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_the_ID() ) ) ), 24, '…' );
$search_text = implode( ' ', array_filter( array( get_the_title(), $category, $description ) ) );
?>
<article <?php post_class( 'product-card' ); ?> data-product-card data-title="<?php echo esc_attr( get_the_title() ); ?>" data-search="<?php echo esc_attr( $search_text ); ?>" data-categories="<?php echo esc_attr( implode( ' ', $category_slugs ) ); ?>">
	<?php get_template_part( 'template-parts/product-image', null, array( 'class' => 'product-card__image', 'size' => 'medium_large', 'loading' => 'lazy' ) ); ?>
	<div class="product-card__content">
		<?php if ( $category ) : ?><p class="product-card__category"><?php echo esc_html( $category ); ?></p><?php endif; ?>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<?php if ( $description ) : ?><p class="product-card__description"><?php echo esc_html( $description ); ?></p><?php endif; ?>
		<div class="product-card__actions"><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View details', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a><a class="button button--primary button--small" href="<?php echo esc_url( add_query_arg( 'product', get_the_title(), home_url( '/request-a-quote/' ) ) ); ?>"><?php esc_html_e( 'Request a Quote', 'industrial-pro' ); ?></a></div>
	</div>
</article>
