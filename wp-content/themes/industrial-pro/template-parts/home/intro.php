<?php
/** Company introduction written for B2B catalogue visitors. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args( $args, array( 'company_intro' => '' ) );
$company_intro = is_string( $args['company_intro'] ) ? trim( $args['company_intro'] ) : '';
$placeholder_copy = '' !== $company_intro && ( false !== stripos( $company_intro, 'add a verified introduction' ) || false !== stripos( $company_intro, 'replace this introduction' ) );
if ( '' === $company_intro || $placeholder_copy ) {
	$company_intro = __( 'Browse industrial chemical and refractory products, then contact Sanghavi Trading directly to discuss grade consistency and bulk-supply requirements.', 'industrial-pro' );
}
?>
<section class="section section--intro" aria-labelledby="home-intro-title">
	<div class="container intro-grid">
		<div>
			<p class="eyebrow"><span></span><?php esc_html_e( 'Company profile', 'industrial-pro' ); ?></p>
			<h2 id="home-intro-title"><?php esc_html_e( 'Sanghavi Trading', 'industrial-pro' ); ?></h2>
		</div>
		<div class="intro-copy">
			<p><?php echo esc_html( $company_intro ); ?></p>
			<a class="text-link" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a>
		</div>
	</div>
</section>
