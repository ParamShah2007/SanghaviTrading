<?php
/** Homepage orchestration for the editable Sanghavi sections. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$home_content = get_option( 'sanghavi_trading_settings', array() );
$home_content = is_array( $home_content ) ? $home_content : array();
$hero_image_id = isset( $home_content['hero_image'] ) ? absint( $home_content['hero_image'] ) : 0;
$hero_product = get_posts(
	array(
		'post_type' => 'st_product',
		'post_status' => 'publish',
		'posts_per_page' => 1,
		'orderby' => 'title',
		'order' => 'ASC',
		'meta_query' => array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ),
	)
);
$hero_product = $hero_product ? $hero_product[0] : null;
$home_values = array_filter(
	array(
		'Product quality' => isset( $home_content['home_quality'] ) ? trim( $home_content['home_quality'] ) : '',
		'Supply' => isset( $home_content['home_supply'] ) ? trim( $home_content['home_supply'] ) : '',
		'Customer support' => isset( $home_content['home_support'] ) ? trim( $home_content['home_support'] ) : '',
		'Business relationships' => isset( $home_content['home_relationships'] ) ? trim( $home_content['home_relationships'] ) : '',
	)
);
?>
<main id="main-content" class="home-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$hero_copy = get_the_content();
		$starter_copy = 'Welcome to Sanghavi Trading. Replace this introduction with a verified description of your company and the businesses you serve.';
		if ( false !== strpos( $hero_copy, $starter_copy ) ) {
			$hero_copy = str_replace( $starter_copy, 'Browse industrial chemicals and refractory products. Send a direct enquiry to discuss grade consistency and bulk-supply requirements.', $hero_copy );
		}
		$hero_terms = $hero_product ? get_the_terms( $hero_product->ID, 'st_product_category' ) : array();
		get_template_part(
			'template-parts/home/hero',
			null,
			array(
				'hero_image_id' => $hero_image_id,
				'hero_product' => $hero_product,
				'hero_terms' => $hero_terms,
				'hero_copy' => $hero_copy,
			)
		);
		?>
	<?php endwhile; ?>

	<?php
	get_template_part(
		'template-parts/home/intro',
		null,
		array( 'company_intro' => isset( $home_content['company_intro'] ) ? $home_content['company_intro'] : '' )
	);
	get_template_part( 'template-parts/home/catalogue' );
	if ( $home_values ) {
		get_template_part( 'template-parts/home/values', null, array( 'values' => $home_values ) );
	}
	get_template_part( 'template-parts/home/cta' );
	?>
</main>
<?php get_footer(); ?>
