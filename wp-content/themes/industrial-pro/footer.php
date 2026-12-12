<?php
/** Premium Sanghavi Trading footer and optional contact rail. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$company = get_option( 'sanghavi_trading_settings', array() );
$company = is_array( $company ) ? $company : array();
$enquiry_email = isset( $company['enquiry_email'] ) && is_email( $company['enquiry_email'] ) ? sanitize_email( $company['enquiry_email'] ) : '';
$sales_email = isset( $company['sales_email'] ) && is_email( $company['sales_email'] ) ? sanitize_email( $company['sales_email'] ) : '';
$primary_email = $enquiry_email ? $enquiry_email : $sales_email;
$sales_email_display = $sales_email;
$phone = isset( $company['phone'] ) && trim( $company['phone'] ) ? trim( sanitize_text_field( $company['phone'] ) ) : '+91 98253 88352';
$phone_digits = preg_replace( '/\D+/', '', $phone );
$phone_is_valid = (bool) preg_match( '/^[+0-9().\s-]+$/', $phone ) && strlen( $phone_digits ) >= 7 && strlen( $phone_digits ) <= 15;
$phone_link = ( $phone_is_valid && 0 === strpos( $phone, '+' ) ? '+' : '' ) . $phone_digits;
$phone_secondary = isset( $company['phone_secondary'] ) ? trim( sanitize_text_field( $company['phone_secondary'] ) ) : '';
$phone_secondary_digits = preg_replace( '/\D+/', '', $phone_secondary );
$phone_secondary_is_valid = (bool) preg_match( '/^[+0-9().\s-]+$/', $phone_secondary ) && strlen( $phone_secondary_digits ) >= 7 && strlen( $phone_secondary_digits ) <= 15;
$phone_secondary_link = ( $phone_secondary_is_valid && 0 === strpos( $phone_secondary, '+' ) ? '+' : '' ) . $phone_secondary_digits;
$address = isset( $company['address'] ) && trim( $company['address'] ) ? trim( sanitize_textarea_field( $company['address'] ) ) : '1 & 2, Victoria Ind. Park, Nr. Kotak Mahindra Bank, Kathwada GIDC, Nr. Road No.-5, Kathwada, Ahmedabad-382430.';
$whatsapp_number = isset( $company['whatsapp_number'] ) ? preg_replace( '/\D+/', '', $company['whatsapp_number'] ) : '';
$whatsapp_is_valid = strlen( $whatsapp_number ) >= 7 && strlen( $whatsapp_number ) <= 15;
$whatsapp_contact_number = $whatsapp_is_valid ? $whatsapp_number : ( $phone_is_valid ? $phone_digits : '' );
$whatsapp_contact_is_valid = strlen( $whatsapp_contact_number ) >= 7 && strlen( $whatsapp_contact_number ) <= 15;
$map_url = $address ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address ) : '';

$social_fields = array(
	'social_facebook' => array( 'Facebook', 'facebook' ),
	'social_linkedin' => array( 'LinkedIn', 'linkedin' ),
	'social_x' => array( 'Twitter/X', 'x' ),
	'social_youtube' => array( 'YouTube', 'youtube' ),
	'social_instagram' => array( 'Instagram', 'instagram' ),
);
$socials = array();
foreach ( $social_fields as $key => $social ) {
	$url = isset( $company[ $key ] ) ? esc_url( $company[ $key ], array( 'https' ) ) : '';
	if ( $url && wp_http_validate_url( $url ) ) {
		$socials[ $key ] = array( 'label' => $social[0], 'url' => $url );
	}
}

$footer_navigation = array(
	'ABOUT US' => array( 'slug' => 'about-us' ),
	'PRODUCTS' => array( 'slug' => 'products' ),
	'INDUSTRIES' => array( 'slug' => 'industries' ),
	'QUALITY & CAPABILITIES' => array( 'slug' => 'quality-capabilities' ),
	'CONTACT US' => array( 'slug' => 'contact-us' ),
	'REQUEST A QUOTE' => array( 'slug' => 'request-a-quote' ),
);
$footer_links = array();
foreach ( $footer_navigation as $label => $destination ) {
	$custom_url = isset( $destination['setting'], $company[ $destination['setting'] ] ) && function_exists( 'sanghavi_sanitize_footer_url' )
		? sanghavi_sanitize_footer_url( $company[ $destination['setting'] ] )
		: '';
	$page_url = '';
	if ( ! $custom_url && ! empty( $destination['posts_page'] ) ) {
		$posts_page = absint( get_option( 'page_for_posts' ) );
		$posts_post = $posts_page ? get_post( $posts_page ) : null;
		if ( $posts_post && 'page' === $posts_post->post_type && 'publish' === $posts_post->post_status ) {
			$page_url = get_permalink( $posts_post );
		}
	}
	if ( ! $custom_url && ! $page_url ) {
		$page = get_page_by_path( $destination['slug'], OBJECT, 'page' );
		if ( $page && 'publish' === get_post_status( $page ) ) {
			$page_url = get_permalink( $page );
		}
	}
	$url = $custom_url ? $custom_url : $page_url;
	if ( $url ) {
		$footer_links[] = array( 'label' => $label, 'url' => $url );
	}
}

$footer_link_target = static function ( $url ) {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	$home_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
	return $host && strtolower( (string) $host ) !== strtolower( (string) $home_host ) ? ' target="_blank" rel="noopener noreferrer"' : '';
};

$privacy_id = array_key_exists( 'privacy_page', $company ) ? absint( $company['privacy_page'] ) : absint( get_option( 'wp_page_for_privacy_policy' ) );
$privacy_post = $privacy_id ? get_post( $privacy_id ) : null;
$privacy_url = $privacy_post && 'page' === $privacy_post->post_type && 'publish' === $privacy_post->post_status ? get_permalink( $privacy_post ) : '';
$has_terms_setting = array_key_exists( 'terms_page', $company );
$terms_id = $has_terms_setting ? absint( $company['terms_page'] ) : 0;
if ( ! $has_terms_setting ) {
	$terms_post = get_page_by_path( 'terms-and-conditions' );
	if ( ! $terms_post ) {
		$terms_post = get_page_by_path( 'terms' );
	}
	$terms_id = $terms_post ? absint( $terms_post->ID ) : 0;
}
$terms_post = $terms_id ? get_post( $terms_id ) : null;
$terms_url = $terms_post && 'page' === $terms_post->post_type && 'publish' === $terms_post->post_status ? get_permalink( $terms_post ) : '';

$live_chat_url = isset( $company['live_chat_url'] ) && function_exists( 'sanghavi_sanitize_footer_url' ) ? sanghavi_sanitize_footer_url( $company['live_chat_url'] ) : '';
$support_chat_url = isset( $company['support_chat_url'] ) && function_exists( 'sanghavi_sanitize_footer_url' ) ? sanghavi_sanitize_footer_url( $company['support_chat_url'] ) : '';
$has_contact_actions = $primary_email || $live_chat_url || $whatsapp_is_valid || $phone_is_valid || $support_chat_url;
$contact_rail_classes = $has_contact_actions ? 'st-footer-contact-rail' : 'st-footer-contact-rail st-footer-contact-rail--top-only';
?>
	<footer class="st-footer">
	<div class="container st-footer__inner">
		<div class="st-footer__top">
			<section class="st-footer-contact" aria-labelledby="footer-talk-title">
				<h2 class="st-footer__kicker" id="footer-talk-title"><?php esc_html_e( "Let's Talk", 'industrial-pro' ); ?></h2>
				<?php if ( $primary_email ) : ?>
					<a class="st-footer__email" href="<?php echo esc_url( 'mailto:' . $primary_email ); ?>"><?php echo esc_html( $primary_email ); ?></a>
				<?php endif; ?>
				<div class="st-footer-contact__details">
					<?php if ( $sales_email_display ) : ?><div class="st-footer-contact__item"><h3><?php esc_html_e( 'Sales', 'industrial-pro' ); ?></h3><a href="<?php echo esc_url( 'mailto:' . $sales_email_display ); ?>"><?php echo esc_html( $sales_email_display ); ?></a></div><?php endif; ?>
					<?php if ( $phone_is_valid || $phone_secondary_is_valid ) : ?>
						<div class="st-footer-contact__item">
							<h3><?php esc_html_e( 'Phone Number', 'industrial-pro' ); ?></h3>
							<?php if ( $phone_is_valid ) : ?>
								<a class="st-footer-contact__phone" href="<?php echo esc_url( 'tel:' . $phone_link ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'industrial-pro' ), $phone ) ); ?>">
									<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 3.5h3l1.4 4-2 1.6a15 15 0 0 0 5.5 5.5l1.6-2 4 1.4v3c0 1-.8 1.8-1.8 1.8A15.2 15.2 0 0 1 5.2 5.3c0-1 .8-1.8 1.8-1.8Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span><?php echo esc_html( $phone ); ?></span>
								</a>
							<?php endif; ?>
							<?php if ( $phone_secondary_is_valid ) : ?><a class="st-footer-contact__phone" href="<?php echo esc_url( 'tel:' . $phone_secondary_link ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'industrial-pro' ), $phone_secondary ) ); ?>"><span><?php echo esc_html( $phone_secondary ); ?></span></a><?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( $address ) : ?><div class="st-footer-contact__item"><h3><?php esc_html_e( 'Address', 'industrial-pro' ); ?></h3><div class="st-footer-contact__address"><a class="st-footer-contact__map-link st-footer-contact__icon-link" href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'View Sanghavi Trading location on Google Maps', 'industrial-pro' ); ?>" title="<?php esc_attr_e( 'View location', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 10.2c0 5.1-7 11-7 11s-7-5.9-7-11a7 7 0 1 1 14 0Z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.4" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></a><address><?php echo nl2br( esc_html( $address ) ); ?></address></div></div><?php endif; ?>
				</div>
			</section>

			<div class="st-footer__right">
				<?php if ( $socials ) : ?>
					<nav class="st-footer-social" aria-label="<?php esc_attr_e( 'Social media', 'industrial-pro' ); ?>">
						<ul class="st-footer-social__list">
							<?php foreach ( $socials as $key => $social ) : ?>
								<li><a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( 'Sanghavi Trading on %s', 'industrial-pro' ), $social['label'] ) ); ?>" title="<?php echo esc_attr( $social['label'] ); ?>">
									<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
										<?php if ( 'social_facebook' === $key ) : ?><path d="M13.4 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.4-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13H10v8z"/>
										<?php elseif ( 'social_linkedin' === $key ) : ?><path d="M5.3 8.2a2.1 2.1 0 1 0 0-4.2 2.1 2.1 0 0 0 0 4.2M3.5 9.8h3.6V21H3.5zM9.2 9.8h3.4v1.5h.1c.5-.9 1.6-1.9 3.4-1.9 3.6 0 4.3 2.4 4.3 5.4V21h-3.6v-5.5c0-1.3 0-3.1-1.9-3.1s-2.1 1.5-2.1 3V21H9.2z"/>
										<?php elseif ( 'social_x' === $key ) : ?><path d="M18.9 3h2.8l-6.2 7.1 7.3 10h-5.7l-4.5-6.2L7.2 20H4.4l6.6-7.6L4.1 3h5.8l4.1 5.7zm-1 15.4h1.5L9 4.6H7.4z"/>
										<?php elseif ( 'social_youtube' === $key ) : ?><path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12s0 3.3.5 4.8a3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1c.5-1.5.5-4.8.5-4.8s0-3.3-.5-4.8M9.7 15.5v-7l6.1 3.5z"/>
										<?php else : ?><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.6" cy="6.6" r="1.2"/><?php endif; ?>
									</svg>
								</a></li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>

				<nav class="st-footer-navigation" aria-label="<?php esc_attr_e( 'Footer navigation', 'industrial-pro' ); ?>">
				<ul class="st-footer-navigation__list">
					<?php foreach ( $footer_links as $link ) : ?>
						<li><a href="<?php echo esc_url( $link['url'] ); ?>"<?php echo $footer_link_target( $link['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><span><?php echo esc_html( $link['label'] ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
			</div>
		</div>

		<div class="st-footer__bottom">
			<p class="st-footer__wordmark" aria-label="Sanghavi Trading">SANGHAVI TRADING</p>
			<div class="st-footer__meta">
				<p class="st-footer__copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Sanghavi Trading Co. <?php esc_html_e( 'All rights reserved.', 'industrial-pro' ); ?></p>
				<?php if ( $privacy_url || $terms_url ) : ?><nav class="st-footer__legal" aria-label="<?php esc_attr_e( 'Legal information', 'industrial-pro' ); ?>">
				<?php if ( $privacy_url ) : ?><a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Privacy Policy', 'industrial-pro' ); ?></a><?php endif; ?>
				<?php if ( $terms_url ) : ?><a href="<?php echo esc_url( $terms_url ); ?>"><?php esc_html_e( 'Terms & Conditions', 'industrial-pro' ); ?></a><?php endif; ?>
				</nav><?php endif; ?>
			</div>
		</div>
	</div>
</footer>

<aside id="site-contact-rail" class="<?php echo esc_attr( $contact_rail_classes ); ?>" data-expanded="false" aria-label="<?php esc_attr_e( 'Quick contact', 'industrial-pro' ); ?>">
	<?php if ( $has_contact_actions ) : ?><button class="st-footer-contact-rail__link st-footer-contact-rail__toggle" type="button" data-contact-rail-toggle aria-expanded="false" aria-controls="site-contact-rail-actions" aria-label="<?php esc_attr_e( 'Open contact options', 'industrial-pro' ); ?>" data-tooltip="<?php esc_attr_e( 'Contact', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 5.5h16v11H11l-5 3v-3H4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8 10h8M8 13h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></button><?php endif; ?>
	<div id="site-contact-rail-actions" class="st-footer-contact-rail__actions">
		<?php if ( $primary_email ) : ?><a class="st-footer-contact-rail__link" href="<?php echo esc_url( 'mailto:' . $primary_email ); ?>" aria-label="<?php esc_attr_e( 'Email Sanghavi Trading', 'industrial-pro' ); ?>" data-tooltip="<?php esc_attr_e( 'Email', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a><?php endif; ?>
		<?php if ( $live_chat_url ) : ?><a class="st-footer-contact-rail__link" href="<?php echo esc_url( $live_chat_url ); ?>"<?php echo $footer_link_target( $live_chat_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php esc_attr_e( 'Open live chat', 'industrial-pro' ); ?>" data-tooltip="<?php esc_attr_e( 'Live Chat', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 5.5h16v11H11l-5 3v-3H4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="8" cy="11" r=".9"/><circle cx="12" cy="11" r=".9"/><circle cx="16" cy="11" r=".9"/></svg></a><?php endif; ?>
		<?php if ( $phone_is_valid ) : ?><a class="st-footer-contact-rail__link" href="<?php echo esc_url( 'tel:' . $phone_link ); ?>" aria-label="<?php esc_attr_e( 'Call Sanghavi Trading', 'industrial-pro' ); ?>" data-tooltip="<?php esc_attr_e( 'Call', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 3.5h3l1.4 4-2 1.6a15 15 0 0 0 5.5 5.5l1.6-2 4 1.4v3c0 1-.8 1.8-1.8 1.8A15.2 15.2 0 0 1 5.2 5.3c0-1 .8-1.8 1.8-1.8Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a><?php endif; ?>
		<?php if ( $whatsapp_contact_is_valid ) : ?><a class="st-footer-contact-rail__link" href="<?php echo esc_url( 'https://wa.me/' . $whatsapp_contact_number ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'WhatsApp Sanghavi Trading', 'industrial-pro' ); ?>" data-tooltip="<?php esc_attr_e( 'WhatsApp', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 11.7a8 8 0 0 1-11.8 7L4 20l1.4-4A8 8 0 1 1 20 11.7Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8.4c.2-.5.4-.5.7-.5h.5c.2 0 .3.1.4.4l.7 1.6c.1.2.1.4-.1.6l-.5.6c-.2.2-.2.4 0 .6.5.8 1.2 1.5 2 1.9.2.1.4.1.6-.1l.7-.8c.2-.2.4-.2.6-.1l1.5.7c.2.1.3.3.3.5 0 .4-.2 1.1-.7 1.5-.5.4-1.2.6-1.8.4-1.1-.3-2.4-.8-3.8-2.1-1.2-1.1-2-2.5-2.2-3.5-.2-.7.1-1.3.5-1.7Z" fill="currentColor"/></svg></a><?php endif; ?>
		<?php if ( $map_url ) : ?><a class="st-footer-contact-rail__link" href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'View Sanghavi Trading location on Google Maps', 'industrial-pro' ); ?>" data-tooltip="<?php esc_attr_e( 'Location', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 10.2c0 5.1-7 11-7 11s-7-5.9-7-11a7 7 0 1 1 14 0Z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.4" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></a><?php endif; ?>
		<button class="st-footer-contact-rail__link st-footer-contact-rail__top" type="button" data-scroll-to-top aria-label="<?php esc_attr_e( 'Back to top', 'industrial-pro' ); ?>" data-tooltip="<?php esc_attr_e( 'Back to Top', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 19V5m-6 6 6-6 6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
		<?php if ( $support_chat_url ) : ?><a class="st-footer-contact-rail__link" href="<?php echo esc_url( $support_chat_url ); ?>"<?php echo $footer_link_target( $support_chat_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php esc_attr_e( 'Open customer support chat', 'industrial-pro' ); ?>" data-tooltip="<?php esc_attr_e( 'Customer Support', 'industrial-pro' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 5.5h16v11H11l-5 3v-3H4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8 10h8M8 13h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></a><?php endif; ?>
	</div>
</aside>

<?php wp_footer(); ?>
</body>
</html>
