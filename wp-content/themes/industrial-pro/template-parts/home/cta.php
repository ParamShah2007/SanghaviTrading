<?php
/** Homepage enquiry call to action. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="cta-band" aria-labelledby="home-cta-title">
	<div class="container cta-band__inner">
		<div>
			<p class="eyebrow eyebrow--light"><span></span><?php esc_html_e( 'Product enquiries', 'industrial-pro' ); ?></p>
			<h2 id="home-cta-title"><?php esc_html_e( 'Tell us what your business needs.', 'industrial-pro' ); ?></h2>
			<p><?php esc_html_e( 'Share the product, grade and quantity you are looking for with our team.', 'industrial-pro' ); ?></p>
		</div>
		<div class="cta-band__actions">
			<a class="button button--primary" href="<?php echo esc_url( home_url( '/request-a-quote/' ) ); ?>"><?php esc_html_e( 'Request a Quote', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a>
		</div>
	</div>
</section>
