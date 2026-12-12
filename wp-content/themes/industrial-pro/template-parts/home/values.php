<?php
/** Optional business values maintained through WordPress settings. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args( $args, array( 'values' => array() ) );
$values = is_array( $args['values'] ) ? array_values( array_filter( $args['values'] ) ) : array();
if ( ! $values ) {
	return;
}
?>
<section class="section section--values" aria-labelledby="home-values-title">
	<div class="container">
		<div class="section-heading section-heading--narrow">
			<div><p class="eyebrow"><span></span><?php esc_html_e( 'Working with Sanghavi', 'industrial-pro' ); ?></p><h2 id="home-values-title"><?php esc_html_e( 'A direct route to your requirement', 'industrial-pro' ); ?></h2></div>
		</div>
		<div class="values-grid">
			<?php foreach ( $values as $index => $value ) : ?>
				<article class="value-card"><span class="value-card__number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><h3><?php echo esc_html( $value[0] ); ?></h3><p><?php echo esc_html( $value[1] ); ?></p></article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
