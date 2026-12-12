<?php
/** Site header. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$company = get_option( 'sanghavi_trading_settings', array() );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'industrial-pro' ); ?></a>
<div class="topbar">
	<div class="container topbar__inner">
		<span class="topbar__label">SANGHAVI TRADING <span aria-hidden="true">/</span> INDUSTRIAL SUPPLY</span>
		<div class="topbar__contact">
			<?php if ( ! empty( $company['phone'] ) ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $company['phone'] ) ); ?>"><?php echo esc_html( $company['phone'] ); ?></a><?php endif; ?>
			<?php if ( ! empty( $company['enquiry_email'] ) && is_email( $company['enquiry_email'] ) ) : ?><a href="mailto:<?php echo esc_attr( antispambot( $company['enquiry_email'] ) ); ?>"><?php echo esc_html( antispambot( $company['enquiry_email'] ) ); ?></a><?php endif; ?>
		</div>
	</div>
</div>
<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'Home', 'industrial-pro' ) ); ?>">
			<img class="brand__image" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/sanghavi-logo.png' ) ); ?>" alt="Sanghavi Trading Company">
		</a>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e( 'Open menu', 'industrial-pro' ); ?>"><span></span><span></span></button>
		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'industrial-pro' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container' => false,
					'menu_id' => 'primary-menu',
					'menu_class' => 'nav-menu',
					'fallback_cb' => false,
				)
			);
			?>
		</nav>
		<a class="button button--small header-quote" href="<?php echo esc_url( home_url( '/request-a-quote/' ) ); ?>"><?php esc_html_e( 'Request a Quote', 'industrial-pro' ); ?><span aria-hidden="true">↗</span></a>
	</div>
</header>
