<?php
/** Shared product image and placeholder. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	$args,
	array(
		'class' => 'product-image',
		'size' => 'medium_large',
		'loading' => 'lazy',
		'fetchpriority' => 'auto',
	)
);
$image_class = sanitize_html_class( $args['class'] );
$image_size = sanitize_key( $args['size'] );
$loading = 'eager' === $args['loading'] ? 'eager' : 'lazy';
?>
<figure class="<?php echo esc_attr( $image_class ); ?>">
	<?php if ( has_post_thumbnail() ) : ?>
		<?php
		$attachment_id = get_post_thumbnail_id();
		$alt = get_the_title();
		echo wp_get_attachment_image(
			$attachment_id,
			$image_size,
			false,
			array(
				'alt' => $alt,
				'loading' => $loading,
				'decoding' => 'async',
				'fetchpriority' => sanitize_key( $args['fetchpriority'] ),
			)
		);
		?>
	<?php else : ?>
		<div class="product-image-placeholder">
			<img class="product-image-placeholder__logo" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/sanghavi-logo.png' ) ); ?>" alt="Sanghavi Trading Company logo" loading="<?php echo esc_attr( $loading ); ?>" decoding="async">
		</div>
	<?php endif; ?>
</figure>
