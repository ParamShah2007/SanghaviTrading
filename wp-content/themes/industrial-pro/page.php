<?php
/** Standard editable content page. */
get_header();
?>
<main id="main-content">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php if ( is_page( 'about-us' ) ) :
			$company = get_option( 'sanghavi_trading_settings', array() );
			$company = is_array( $company ) ? $company : array();
			$about_heading = isset( $company['about_page_heading'] ) && trim( $company['about_page_heading'] ) ? $company['about_page_heading'] : __( 'About Sanghavi Trading Company', 'industrial-pro' );
			$about_tagline = isset( $company['about_tagline'] ) && trim( $company['about_tagline'] ) ? $company['about_tagline'] : __( 'Dealer in Foundry Minerals and Alloys', 'industrial-pro' );
			$about_intro = isset( $company['about_intro'] ) && trim( $company['about_intro'] ) ? $company['about_intro'] : __( 'Sanghavi Trading Company has been a trading company in the market since 1998. We deal in a wide variety of foundry minerals, refractories, and alloys. Our main goal is to provide excellent customer service and high-quality products at a reasonable price.', 'industrial-pro' );
			$about_areas = isset( $company['about_areas'] ) && trim( $company['about_areas'] ) ? array_values( array_filter( array_map( 'trim', preg_split( '/\\r\\n|\\r|\\n/', $company['about_areas'] ) ) ) ) : array( 'Foundry Minerals', 'Refractories', 'Alloys' );
			$about_commitments = isset( $company['about_commitments'] ) && trim( $company['about_commitments'] ) ? array_values( array_filter( array_map( 'trim', preg_split( '/\\r\\n|\\r|\\n/', $company['about_commitments'] ) ) ) ) : array( 'High-Quality Product', 'Reasonable Prices', 'Excellent Customer Service' );
			$about_cta_heading = isset( $company['about_cta_heading'] ) && trim( $company['about_cta_heading'] ) ? $company['about_cta_heading'] : __( 'Looking for Foundry Minerals and Alloys?', 'industrial-pro' );
			$about_cta_text = isset( $company['about_cta_text'] ) && trim( $company['about_cta_text'] ) ? $company['about_cta_text'] : __( 'Get in touch with Sanghavi Trading Company to discuss your product requirements.', 'industrial-pro' );
			$email_values = array(
				isset( $company['enquiry_email'] ) && is_email( $company['enquiry_email'] ) ? sanitize_email( $company['enquiry_email'] ) : 'nipulsanghvi3@gmail.com',
				isset( $company['sales_email'] ) && is_email( $company['sales_email'] ) ? sanitize_email( $company['sales_email'] ) : 'sanghavitrading3@gmail.com',
			);
			$phone_values = array();
			$phone_candidates = array(
				isset( $company['phone'] ) && trim( $company['phone'] ) ? trim( sanitize_text_field( $company['phone'] ) ) : '+91 98253 88352',
				isset( $company['phone_secondary'] ) && trim( $company['phone_secondary'] ) ? trim( sanitize_text_field( $company['phone_secondary'] ) ) : '+91 94092 02086',
			);
			foreach ( $phone_candidates as $phone_candidate ) {
				$phone_digits = preg_replace( '/\\D+/', '', $phone_candidate );
				if ( preg_match( '/^[+0-9().\\s-]+$/', $phone_candidate ) && strlen( $phone_digits ) >= 7 && strlen( $phone_digits ) <= 15 ) {
					$phone_values[] = array( 'display' => $phone_candidate, 'link' => ( 0 === strpos( $phone_candidate, '+' ) ? '+' : '' ) . $phone_digits );
				}
			}
			$company_address = isset( $company['address'] ) && trim( $company['address'] ) ? trim( sanitize_textarea_field( $company['address'] ) ) : "1 & 2, Victoria Ind. Park,\nNr. Kotak Mahindra Bank,\nKathwada GIDC, Nr. Road No.-5,\nKathwada, Ahmedabad-382430.";
			$about_hero_image_url = content_url( '/uploads/2026/12/ferro-silicon-lumps.webp' );
			if ( has_custom_logo() ) {
				$about_visual = get_custom_logo();
			} else {
				$about_visual = '<img src="' . esc_url( content_url( '/uploads/2026/12/white-dolomite-powder.webp' ) ) . '" alt="White dolomite powder from the Sanghavi Trading product catalogue" loading="lazy" decoding="async">';
			}
		?>
			<div class="about-page">
				<section class="about-hero" aria-labelledby="about-page-title"><div class="container about-hero__grid"><div class="about-hero__copy"><p class="eyebrow"><span></span><?php esc_html_e( 'About Our Company', 'industrial-pro' ); ?></p><h1 id="about-page-title"><?php echo esc_html( $about_heading ); ?></h1><p class="about-hero__tagline"><?php echo esc_html( $about_tagline ); ?></p></div><figure class="about-hero__visual"><img src="<?php echo esc_url( $about_hero_image_url ); ?>" alt="Ferro-silicon alloy product from the Sanghavi Trading catalogue" fetchpriority="high" decoding="async"><figcaption><?php esc_html_e( 'Foundry minerals, refractories and alloys', 'industrial-pro' ); ?></figcaption></figure></div></section>
				<section class="about-section about-introduction" aria-labelledby="about-who-title"><div class="container about-introduction__grid"><div class="about-introduction__copy"><p class="eyebrow"><span></span><?php esc_html_e( 'Established 1998', 'industrial-pro' ); ?></p><h2 id="about-who-title"><?php esc_html_e( 'Who We Are', 'industrial-pro' ); ?></h2><p><?php echo esc_html( $about_intro ); ?></p><p class="about-introduction__tagline"><?php echo esc_html( $about_tagline ); ?></p></div><div class="about-introduction__visual" aria-label="<?php esc_attr_e( 'Sanghavi Trading Company', 'industrial-pro' ); ?>"><?php echo wp_kses_post( $about_visual ); ?></div></div></section>
				<section class="about-section about-business" aria-labelledby="about-business-title"><div class="container"><div class="about-section__heading"><p class="eyebrow"><span></span><?php esc_html_e( 'Our Business', 'industrial-pro' ); ?></p><h2 id="about-business-title"><?php esc_html_e( 'What We Deal In', 'industrial-pro' ); ?></h2></div><div class="about-business__grid">
					<?php foreach ( $about_areas as $area_index => $area ) : ?><article class="about-business-card"><span class="about-business-card__icon" aria-hidden="true"><svg viewBox="0 0 48 48"><?php if ( 0 === $area_index % 3 ) : ?><path d="m8 34 10-19 7 12 5-8 10 15H8Z"/><path d="M8 39h32M15 34l5-9m7 9 4-7"/><?php elseif ( 1 === $area_index % 3 ) : ?><path d="M13 8h22v32H13zM18 14h12v8H18zM18 27h12M18 33h12"/><path d="M9 40h30"/><?php else : ?><path d="m24 7 16 9v17l-16 9-16-9V16l16-9Z"/><path d="m8 16 16 9 16-9M24 25v17M16 11l16 9"/><?php endif; ?></svg></span><h3><?php echo esc_html( $area ); ?></h3></article><?php endforeach; ?>
				</div></div></section>
				<section class="about-section about-beliefs" aria-labelledby="about-beliefs-title"><div class="container"><div class="about-section__heading"><p class="eyebrow"><span></span><?php esc_html_e( 'Our Commitments', 'industrial-pro' ); ?></p><h2 id="about-beliefs-title"><?php esc_html_e( 'What We Believe In', 'industrial-pro' ); ?></h2></div><div class="about-beliefs__grid"><?php foreach ( $about_commitments as $commitment_index => $commitment ) : ?><article class="about-belief"><span><?php echo esc_html( sprintf( '%02d', $commitment_index + 1 ) ); ?></span><h3><?php echo esc_html( $commitment ); ?></h3></article><?php endforeach; ?></div></div></section>
				<section class="about-section about-company" aria-labelledby="about-company-title"><div class="container about-company__grid"><div><p class="eyebrow eyebrow--light"><span></span><?php esc_html_e( 'Company Information', 'industrial-pro' ); ?></p><h2 id="about-company-title"><?php esc_html_e( 'Sanghavi Trading Company', 'industrial-pro' ); ?></h2><p><?php esc_html_e( 'Established in 1998', 'industrial-pro' ); ?></p><p class="about-company__tagline"><?php echo esc_html( $about_tagline ); ?></p></div><div class="about-company__contact"><h3><?php esc_html_e( 'Contact Details', 'industrial-pro' ); ?></h3><ul class="about-contact-list">
					<?php foreach ( $email_values as $email_value ) : ?><li><span><?php esc_html_e( 'Email', 'industrial-pro' ); ?></span><a href="<?php echo esc_url( 'mailto:' . antispambot( $email_value ) ); ?>"><?php echo esc_html( antispambot( $email_value ) ); ?></a></li><?php endforeach; ?>
					<?php foreach ( $phone_values as $phone_value ) : ?><li><span><?php esc_html_e( 'Phone', 'industrial-pro' ); ?></span><a href="<?php echo esc_url( 'tel:' . $phone_value['link'] ); ?>"><?php echo esc_html( $phone_value['display'] ); ?></a></li><?php endforeach; ?>
					<li><span><?php esc_html_e( 'Address', 'industrial-pro' ); ?></span><address><?php echo nl2br( esc_html( $company_address ) ); ?></address></li>
				</ul></div></div></section>
				<section class="about-cta" aria-labelledby="about-cta-title"><div class="container about-cta__inner"><div><p class="eyebrow eyebrow--light"><span></span><?php esc_html_e( 'Product Enquiries', 'industrial-pro' ); ?></p><h2 id="about-cta-title"><?php echo esc_html( $about_cta_heading ); ?></h2><p><?php echo esc_html( $about_cta_text ); ?></p></div><div class="about-cta__actions"><a class="button button--light" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Explore Products', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a><a class="button button--primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a></div></div></section>
			</div>
		<?php elseif ( is_page( 'contact-us' ) ) : $company = get_option( 'sanghavi_trading_settings', array() ); ?>
			<section class="page-hero page-hero--compact"><div class="container"><p class="eyebrow eyebrow--light"><span></span> <?php esc_html_e( 'Sanghavi Trading', 'industrial-pro' ); ?></p><h1><?php the_title(); ?></h1></div></section>
			<section class="section"><div class="container contact-layout"><div class="page-copy contact-copy">
				<?php
				$contact_content = get_the_content();
				if ( false !== strpos( $contact_content, 'Add confirmed phone and address details' ) ) {
					$contact_content = preg_replace( '/Use the form to share a business enquiry\.[^<]*/', 'Use the enquiry form to share a product or business requirement.', $contact_content, 1 );
				}
				echo apply_filters( 'the_content', $contact_content );
				?>
				<div class="contact-details"><h2><?php esc_html_e( 'Business contact', 'industrial-pro' ); ?></h2>
				<?php if ( ! empty( $company['enquiry_email'] ) && is_email( $company['enquiry_email'] ) ) : ?><p><strong><?php esc_html_e( 'Email', 'industrial-pro' ); ?></strong><br><a href="mailto:<?php echo esc_attr( antispambot( $company['enquiry_email'] ) ); ?>"><?php echo esc_html( antispambot( $company['enquiry_email'] ) ); ?></a></p><?php endif; ?>
				<?php if ( ! empty( $company['phone'] ) ) : ?><p><strong><?php esc_html_e( 'Phone', 'industrial-pro' ); ?></strong><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $company['phone'] ) ); ?>"><?php echo esc_html( $company['phone'] ); ?></a></p><?php endif; ?>
				<?php if ( ! empty( $company['address'] ) ) : ?><p><strong><?php esc_html_e( 'Address', 'industrial-pro' ); ?></strong><br><?php echo nl2br( esc_html( $company['address'] ) ); ?></p><?php endif; ?>
				<?php if ( empty( $company['enquiry_email'] ) && empty( $company['phone'] ) && empty( $company['address'] ) ) : ?><p><?php esc_html_e( 'Business contact details are not available here yet.', 'industrial-pro' ); ?></p><?php endif; ?>
			</div></div><div class="contact-form-panel"><p class="eyebrow"><span></span> <?php esc_html_e( 'Contact form', 'industrial-pro' ); ?></p><h2><?php esc_html_e( 'Send an enquiry', 'industrial-pro' ); ?></h2><?php echo do_shortcode( '[sanghavi_quote_form]' ); ?></div></div></section>
		<?php elseif ( is_page( 'request-a-quote' ) ) : ?>
			<section class="page-hero page-hero--compact"><div class="container"><p class="eyebrow eyebrow--light"><span></span> Sanghavi Trading</p><h1><?php the_title(); ?></h1><p class="page-hero__intro">Share the product, quantity and details you need us to review.</p></div></section>
			<section class="section quote-page-section"><div class="container quote-page-layout"><div class="quote-page-intro"><p class="eyebrow"><span></span> Product enquiry</p><h2>Tell us what you’re looking for.</h2><p>Use the form to include a product name, quantity and any details that will help us understand your requirement.</p><p class="quote-page-intro__note">Fields marked with an asterisk are required.</p></div><div class="quote-form-panel">
				<?php
				$quote_content = get_the_content();
				if ( false !== strpos( $quote_content, 'The enquiry form will be ready to send' ) ) {
					$quote_content = preg_replace( '/The enquiry form will be ready to send[^<]*/', 'Include the product name, quantity and relevant enquiry details.', $quote_content, 1 );
				}
				echo apply_filters( 'the_content', $quote_content );
				?>
			</div></div></section>
		<?php else : ?>
			<section class="page-hero"><div class="container"><p class="eyebrow eyebrow--light"><span></span> <?php esc_html_e( 'Sanghavi Trading', 'industrial-pro' ); ?></p><h1><?php the_title(); ?></h1></div></section>
			<section class="section"><article class="container page-copy">
				<?php
				$page_content = get_post_field( 'post_content', get_the_ID() );
				$is_scaffold_content = false !== strpos( $page_content, '[Add a verified introduction' ) || false !== strpos( $page_content, '[Add only the industries' ) || false !== strpos( $page_content, '[Describe your quality process' ) || false !== strpos( $page_content, 'This is an example page.' );
				?>
				<?php if ( has_post_thumbnail() ) : ?><figure class="page-featured-image"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></figure><?php endif; ?>
				<?php if ( $is_scaffold_content ) : ?>
					<div class="page-information-pending"><p class="eyebrow"><span></span> <?php esc_html_e( 'Company information', 'industrial-pro' ); ?></p><p><?php esc_html_e( 'Details for this page will appear here once they are confirmed.', 'industrial-pro' ); ?></p><div class="page-information-pending__actions"><a class="button button--outline" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Browse Products', 'industrial-pro' ); ?></a><a class="button button--primary" href="<?php echo esc_url( home_url( '/request-a-quote/' ) ); ?>"><?php esc_html_e( 'Request a Quote', 'industrial-pro' ); ?></a></div></div>
				<?php else : ?>
					<?php the_content(); ?>
				<?php endif; ?>
			</article></section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
