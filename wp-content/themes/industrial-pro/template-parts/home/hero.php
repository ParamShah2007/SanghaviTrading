<?php
/** Industrial homepage hero with a live product spotlight. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	$args,
	array(
		'hero_image_id' => 0,
		'hero_product' => null,
		'hero_terms' => array(),
		'hero_copy' => '',
	)
);
$hero_image_id = absint( $args['hero_image_id'] );
$hero_product = $args['hero_product'];
$hero_terms = is_array( $args['hero_terms'] ) ? $args['hero_terms'] : array();
$hero_copy = is_string( $args['hero_copy'] ) ? $args['hero_copy'] : '';
$hero_copy = str_replace(
	'Welcome to Sanghavi Trading. Replace this introduction with a verified description of your company and the businesses you serve.',
	'Browse industrial chemicals and refractory products. Send a direct enquiry to discuss grade consistency and bulk-supply requirements.',
	$hero_copy
);
$hero_classes = array( 'hero', 'hero--home' );
if ( $hero_image_id ) {
	$hero_classes[] = 'hero--with-image';
}
if ( $hero_product instanceof WP_Post ) {
	$hero_classes[] = 'hero--has-spotlight';
}
?>
<section class="<?php echo esc_attr( implode( ' ', $hero_classes ) ); ?>" aria-label="<?php esc_attr_e( 'Sanghavi Trading introduction', 'industrial-pro' ); ?>">
	<?php if ( $hero_image_id ) : ?>
		<div class="hero__scene" aria-hidden="true">
			<?php
			echo wp_get_attachment_image(
				$hero_image_id,
				'full',
				false,
				array(
					'alt' => '',
					'class' => 'hero__background-image',
					'loading' => 'eager',
					'decoding' => 'async',
					'fetchpriority' => 'high',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="hero__shade" aria-hidden="true"></div>
	<div class="container hero__inner">
		<div class="hero__copy">
			<p class="eyebrow eyebrow--light"><span></span><?php esc_html_e( 'Sanghavi Trading', 'industrial-pro' ); ?></p>
			<div class="hero__editable"><?php echo apply_filters( 'the_content', $hero_copy ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="hero__actions">
				<a class="button button--primary" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Browse Products', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a>
				<a class="button button--light" href="<?php echo esc_url( home_url( '/request-a-quote/' ) ); ?>"><?php esc_html_e( 'Request a Quote', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a>
			</div>
		</div>

		<?php if ( $hero_product instanceof WP_Post && has_post_thumbnail( $hero_product ) ) : ?>
			<aside class="hero-product-feature" aria-label="<?php esc_attr_e( 'Featured product from the catalogue', 'industrial-pro' ); ?>">
				<p class="hero-product-feature__eyebrow"><?php esc_html_e( 'From the Product Catalogue', 'industrial-pro' ); ?></p>
				<a href="<?php echo esc_url( get_permalink( $hero_product ) ); ?>">
					<?php
					echo get_the_post_thumbnail(
						$hero_product,
						'large',
						array(
							'alt' => get_the_title( $hero_product ),
							'loading' => 'eager',
							'decoding' => 'async',
							'fetchpriority' => 'high',
						)
					);
					?>
					<span class="hero-product-feature__meta">
						<span><?php echo $hero_terms && ! is_wp_error( $hero_terms[0] ) ? esc_html( $hero_terms[0]->name ) : esc_html__( 'Product', 'industrial-pro' ); ?></span>
						<strong><?php echo esc_html( get_the_title( $hero_product ) ); ?></strong>
						<span class="hero-product-feature__link"><?php esc_html_e( 'View product', 'industrial-pro' ); ?><b aria-hidden="true">↗</b></span>
					</span>
				</a>
			</aside>
		<?php endif; ?>
	</div>
	<div class="container hero__caption"><span class="hero__caption-line" aria-hidden="true"></span><?php esc_html_e( 'Industrial trading for business needs', 'industrial-pro' ); ?></div>
</section>
