<?php
/**
 * Sanghavi Trading catalogue and enquiry functionality.
 * Loaded automatically as a must-use plugin; no third-party plugin is needed.
 *
 * @package Sanghavi_Trading
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sanghavi_register_product_content() {
	register_post_type(
		'st_product',
		array(
			'labels' => array(
				'name' => __( 'Products', 'sanghavi-trading' ),
				'singular_name' => __( 'Product', 'sanghavi-trading' ),
				'add_new_item' => __( 'Add New Product', 'sanghavi-trading' ),
				'edit_item' => __( 'Edit Product', 'sanghavi-trading' ),
				'featured_image' => __( 'Product Image', 'sanghavi-trading' ),
				'set_featured_image' => __( 'Set product image', 'sanghavi-trading' ),
			),
			'public' => true,
			'publicly_queryable' => true,
			'show_in_rest' => true,
			'menu_icon' => 'dashicons-products',
			'menu_position' => 21,
			'has_archive' => false,
			'rewrite' => array( 'slug' => 'product', 'with_front' => false ),
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);

	register_taxonomy(
		'st_product_category',
		array( 'st_product' ),
		array(
			'labels' => array(
				'name' => __( 'Product Categories', 'sanghavi-trading' ),
				'singular_name' => __( 'Product Category', 'sanghavi-trading' ),
				'add_new_item' => __( 'Add Product Category', 'sanghavi-trading' ),
			),
			'public' => true,
			'show_in_rest' => true,
			'hierarchical' => true,
			'rewrite' => array( 'slug' => 'product-category', 'with_front' => false ),
		)
	);
	add_action( 'st_product_category_add_form_fields', 'sanghavi_category_image_add_field' );
	add_action( 'st_product_category_edit_form_fields', 'sanghavi_category_image_edit_field' );
	add_action( 'created_st_product_category', 'sanghavi_save_category_image' );
	add_action( 'edited_st_product_category', 'sanghavi_save_category_image' );
}
add_action( 'init', 'sanghavi_register_product_content' );

function sanghavi_add_product_specifications_box() {
	add_meta_box(
		'sanghavi-product-specifications',
		__( 'Product Specifications', 'sanghavi-trading' ),
		'sanghavi_render_product_specifications_box',
		'st_product',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes_st_product', 'sanghavi_add_product_specifications_box' );

function sanghavi_render_product_specifications_box( $post ) {
	wp_nonce_field( 'sanghavi_save_product_specifications', 'sanghavi_product_nonce' );
	$value = get_post_meta( $post->ID, '_sanghavi_specifications', true );
	echo '<p><label for="sanghavi-specifications">' . esc_html__( 'Add one verified specification per line. Leave blank until details are confirmed.', 'sanghavi-trading' ) . '</label></p>';
	echo '<textarea id="sanghavi-specifications" name="sanghavi_specifications" rows="6" class="widefat">' . esc_textarea( $value ) . '</textarea>';
}

function sanghavi_save_product_specifications( $post_id ) {
	if ( ! isset( $_POST['sanghavi_product_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sanghavi_product_nonce'] ) ), 'sanghavi_save_product_specifications' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['sanghavi_specifications'] ) ) {
		$specifications = sanitize_textarea_field( wp_unslash( $_POST['sanghavi_specifications'] ) );
		if ( '' === trim( $specifications ) ) {
			delete_post_meta( $post_id, '_sanghavi_specifications' );
		} else {
			update_post_meta( $post_id, '_sanghavi_specifications', $specifications );
		}
	}
}
add_action( 'save_post_st_product', 'sanghavi_save_product_specifications' );

/** Editable text fields shown only when supplied on product pages. */
function sanghavi_add_product_details_box() {
	add_meta_box( 'sanghavi-product-details', __( 'Product Details', 'sanghavi-trading' ), 'sanghavi_render_product_details_box', 'st_product', 'normal', 'default' );
}
add_action( 'add_meta_boxes_st_product', 'sanghavi_add_product_details_box' );

function sanghavi_product_detail_fields() {
	return array(
		'grade_variants' => __( 'Grades and variants', 'sanghavi-trading' ),
		'packaging' => __( 'Packaging', 'sanghavi-trading' ),
		'minimum_order' => __( 'Minimum order quantity', 'sanghavi-trading' ),
		'price' => __( 'Price', 'sanghavi-trading' ),
		'applications' => __( 'Applications', 'sanghavi-trading' ),
		'indiamart_url' => __( 'Original IndiaMART product URL', 'sanghavi-trading' ),
	);
}

function sanghavi_render_product_details_box( $post ) {
	wp_nonce_field( 'sanghavi_save_product_details', 'sanghavi_product_details_nonce' );
	echo '<p>' . esc_html__( 'Enter only verified information. Leave fields blank when details have not been confirmed.', 'sanghavi-trading' ) . '</p>';
	foreach ( sanghavi_product_detail_fields() as $key => $label ) {
		$value = get_post_meta( $post->ID, '_sanghavi_' . $key, true );
		echo '<p><label for="sanghavi-' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label>';
		if ( 'indiamart_url' === $key ) {
			echo '<input class="widefat" type="url" id="sanghavi-' . esc_attr( $key ) . '" name="sanghavi_product_details[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '" placeholder="https://www.indiamart.com/proddetail/…">';
		} else {
			echo '<textarea class="widefat" rows="2" id="sanghavi-' . esc_attr( $key ) . '" name="sanghavi_product_details[' . esc_attr( $key ) . ']">' . esc_textarea( $value ) . '</textarea>';
		}
		echo '</p>';
	}
}

function sanghavi_save_product_details( $post_id ) {
	if ( ! isset( $_POST['sanghavi_product_details_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sanghavi_product_details_nonce'] ) ), 'sanghavi_save_product_details' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$submitted = isset( $_POST['sanghavi_product_details'] ) && is_array( $_POST['sanghavi_product_details'] ) ? wp_unslash( $_POST['sanghavi_product_details'] ) : array();
	foreach ( sanghavi_product_detail_fields() as $key => $label ) {
		$value = isset( $submitted[ $key ] ) ? sanitize_textarea_field( $submitted[ $key ] ) : '';
		if ( 'indiamart_url' === $key && '' !== $value ) {
			$value = esc_url_raw( $value );
		}
		if ( '' === trim( $value ) ) {
			delete_post_meta( $post_id, '_sanghavi_' . $key );
		} else {
			update_post_meta( $post_id, '_sanghavi_' . $key, $value );
		}
	}
}
add_action( 'save_post_st_product', 'sanghavi_save_product_details' );

function sanghavi_category_image_add_field() {
	?>
	<div class="form-field term-group">
		<label for="sanghavi-category-image"><?php esc_html_e( 'Category image', 'sanghavi-trading' ); ?></label>
		<input type="hidden" id="sanghavi-category-image" name="sanghavi_category_image" value="">
		<div id="sanghavi-category-image-preview"></div>
		<button type="button" class="button sanghavi-category-image-select"><?php esc_html_e( 'Choose image', 'sanghavi-trading' ); ?></button>
		<p class="description"><?php esc_html_e( 'Optional. Use an image that represents this product category.', 'sanghavi-trading' ); ?></p>
	</div>
	<?php
}

function sanghavi_category_image_edit_field( $term ) {
	$image_id = absint( get_term_meta( $term->term_id, '_sanghavi_category_image', true ) );
	?>
	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="sanghavi-category-image"><?php esc_html_e( 'Category image', 'sanghavi-trading' ); ?></label></th>
		<td>
			<input type="hidden" id="sanghavi-category-image" name="sanghavi_category_image" value="<?php echo esc_attr( $image_id ); ?>">
			<div id="sanghavi-category-image-preview"><?php if ( $image_id ) { echo wp_get_attachment_image( $image_id, 'medium', false, array( 'style' => 'max-width:240px;height:auto' ) ); } ?></div>
			<button type="button" class="button sanghavi-category-image-select"><?php esc_html_e( 'Choose image', 'sanghavi-trading' ); ?></button>
			<?php if ( $image_id ) : ?><button type="button" class="button sanghavi-category-image-remove"><?php esc_html_e( 'Remove image', 'sanghavi-trading' ); ?></button><?php endif; ?>
			<p class="description"><?php esc_html_e( 'Optional. Use an image that represents this product category.', 'sanghavi-trading' ); ?></p>
		</td>
	</tr>
	<?php
}

function sanghavi_save_category_image( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) || ! isset( $_POST['sanghavi_category_image'] ) ) {
		return;
	}
	$image_id = absint( wp_unslash( $_POST['sanghavi_category_image'] ) );
	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		update_term_meta( $term_id, '_sanghavi_category_image', $image_id );
	} else {
		delete_term_meta( $term_id, '_sanghavi_category_image' );
	}
}

function sanghavi_category_media_assets( $hook ) {
	$is_settings_page = 'options-general.php' === $hook && isset( $_GET['page'] ) && 'sanghavi-trading' === sanitize_key( wp_unslash( $_GET['page'] ) );
	$is_category_page = in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) && isset( $_GET['taxonomy'] ) && 'st_product_category' === sanitize_key( wp_unslash( $_GET['taxonomy'] ) );
	if ( ! $is_settings_page && ! $is_category_page ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'sanghavi-admin-media', plugin_dir_url( __FILE__ ) . 'sanghavi-admin.js', array( 'jquery', 'media-editor' ), '1.0.0', true );
}
add_action( 'admin_enqueue_scripts', 'sanghavi_category_media_assets' );

function sanghavi_register_settings_page() {
	add_options_page( __( 'Sanghavi Trading', 'sanghavi-trading' ), __( 'Sanghavi Trading', 'sanghavi-trading' ), 'manage_options', 'sanghavi-trading', 'sanghavi_render_settings_page' );
}
add_action( 'admin_menu', 'sanghavi_register_settings_page' );

function sanghavi_register_settings() {
	register_setting( 'sanghavi_trading', 'sanghavi_trading_settings', array( 'sanitize_callback' => 'sanghavi_sanitize_settings' ) );
	add_settings_section( 'sanghavi_contact_settings', __( 'Business contact details', 'sanghavi-trading' ), '__return_false', 'sanghavi-trading' );
	$fields = array(
		'enquiry_email' => __( 'Enquiry email', 'sanghavi-trading' ),
		'sales_email' => __( 'Sales email', 'sanghavi-trading' ),
		'phone' => __( 'Phone number', 'sanghavi-trading' ),
		'phone_secondary' => __( 'Second phone number', 'sanghavi-trading' ),
		'whatsapp_number' => __( 'WhatsApp number', 'sanghavi-trading' ),
		'address' => __( 'Business address', 'sanghavi-trading' ),
	);
	foreach ( $fields as $key => $label ) {
		add_settings_field( 'sanghavi_' . $key, $label, 'sanghavi_render_settings_field', 'sanghavi-trading', 'sanghavi_contact_settings', array( 'key' => $key ) );
	}
	add_settings_section( 'sanghavi_social_settings', __( 'Social profiles', 'sanghavi-trading' ), '__return_false', 'sanghavi-trading' );
	$social_fields = array(
		'social_facebook' => __( 'Facebook URL', 'sanghavi-trading' ),
		'social_linkedin' => __( 'LinkedIn URL', 'sanghavi-trading' ),
		'social_instagram' => __( 'Instagram URL', 'sanghavi-trading' ),
		'social_youtube' => __( 'YouTube URL', 'sanghavi-trading' ),
		'social_x' => __( 'X URL', 'sanghavi-trading' ),
	);
	foreach ( $social_fields as $key => $label ) {
		add_settings_field( 'sanghavi_' . $key, $label, 'sanghavi_render_settings_field', 'sanghavi-trading', 'sanghavi_social_settings', array( 'key' => $key ) );
	}
	add_settings_section( 'sanghavi_legal_settings', __( 'Footer policy pages', 'sanghavi-trading' ), '__return_false', 'sanghavi-trading' );
	$legal_fields = array(
		'privacy_page' => __( 'Privacy Policy page', 'sanghavi-trading' ),
		'terms_page' => __( 'Terms & Conditions page', 'sanghavi-trading' ),
	);
	foreach ( $legal_fields as $key => $label ) {
		add_settings_field( 'sanghavi_' . $key, $label, 'sanghavi_render_settings_field', 'sanghavi-trading', 'sanghavi_legal_settings', array( 'key' => $key ) );
	}
	add_settings_section( 'sanghavi_footer_link_settings', __( 'Optional footer destinations and chat services', 'sanghavi-trading' ), '__return_false', 'sanghavi-trading' );
	$footer_link_fields = array(
		'footer_application_url' => __( 'Application destination URL', 'sanghavi-trading' ),
		'footer_blog_url' => __( 'Blog destination URL', 'sanghavi-trading' ),
		'footer_language_url' => __( 'Language destination URL', 'sanghavi-trading' ),
		'footer_business_card_url' => __( 'Business Card destination URL', 'sanghavi-trading' ),
		'live_chat_url' => __( 'Live chat service URL', 'sanghavi-trading' ),
		'support_chat_url' => __( 'Customer support chat URL', 'sanghavi-trading' ),
	);
	foreach ( $footer_link_fields as $key => $label ) {
		add_settings_field( 'sanghavi_' . $key, $label, 'sanghavi_render_settings_field', 'sanghavi-trading', 'sanghavi_footer_link_settings', array( 'key' => $key ) );
	}
	add_settings_section( 'sanghavi_home_settings', __( 'Home page content', 'sanghavi-trading' ), '__return_false', 'sanghavi-trading' );
	$home_fields = array(
		'company_intro' => __( 'Company introduction', 'sanghavi-trading' ),
		'home_quality' => __( 'Product quality prompt', 'sanghavi-trading' ),
		'home_supply' => __( 'Supply prompt', 'sanghavi-trading' ),
		'home_support' => __( 'Customer support prompt', 'sanghavi-trading' ),
		'home_relationships' => __( 'Business relationships prompt', 'sanghavi-trading' ),
	);
	foreach ( $home_fields as $key => $label ) {
		add_settings_field( 'sanghavi_' . $key, $label, 'sanghavi_render_settings_field', 'sanghavi-trading', 'sanghavi_home_settings', array( 'key' => $key ) );
	}
	add_settings_section( 'sanghavi_about_settings', __( 'About Us page', 'sanghavi-trading' ), '__return_false', 'sanghavi-trading' );
	$about_fields = array(
		'about_page_heading' => __( 'Page heading', 'sanghavi-trading' ),
		'about_tagline' => __( 'Business tagline', 'sanghavi-trading' ),
		'about_intro' => __( 'Company introduction', 'sanghavi-trading' ),
		'about_areas' => __( 'Business areas (one per line)', 'sanghavi-trading' ),
		'about_commitments' => __( 'Company commitments (one per line)', 'sanghavi-trading' ),
		'about_cta_heading' => __( 'Contact section heading', 'sanghavi-trading' ),
		'about_cta_text' => __( 'Contact section description', 'sanghavi-trading' ),
	);
	foreach ( $about_fields as $key => $label ) {
		add_settings_field( 'sanghavi_' . $key, $label, 'sanghavi_render_settings_field', 'sanghavi-trading', 'sanghavi_about_settings', array( 'key' => $key ) );
	}
	add_settings_section( 'sanghavi_images_settings', __( 'Homepage image', 'sanghavi-trading' ), '__return_false', 'sanghavi-trading' );
	add_settings_field( 'sanghavi_hero_image', __( 'Hero image', 'sanghavi-trading' ), 'sanghavi_render_settings_field', 'sanghavi-trading', 'sanghavi_images_settings', array( 'key' => 'hero_image' ) );
}
add_action( 'admin_init', 'sanghavi_register_settings' );

function sanghavi_sanitize_settings( $settings ) {
	$settings = is_array( $settings ) ? $settings : array();
	$whatsapp_number = isset( $settings['whatsapp_number'] ) ? preg_replace( '/\D+/', '', sanitize_text_field( $settings['whatsapp_number'] ) ) : '';
	if ( strlen( $whatsapp_number ) < 7 || strlen( $whatsapp_number ) > 15 ) {
		$whatsapp_number = '';
	}
	return array(
		'enquiry_email' => isset( $settings['enquiry_email'] ) ? sanitize_email( $settings['enquiry_email'] ) : '',
		'sales_email' => isset( $settings['sales_email'] ) ? sanitize_email( $settings['sales_email'] ) : '',
		'phone' => isset( $settings['phone'] ) ? sanitize_text_field( $settings['phone'] ) : '',
		'phone_secondary' => isset( $settings['phone_secondary'] ) ? sanitize_text_field( $settings['phone_secondary'] ) : '',
		'whatsapp_number' => $whatsapp_number,
		'address' => isset( $settings['address'] ) ? sanitize_textarea_field( $settings['address'] ) : '',
		'social_facebook' => isset( $settings['social_facebook'] ) ? sanghavi_sanitize_social_url( $settings['social_facebook'] ) : '',
		'social_linkedin' => isset( $settings['social_linkedin'] ) ? sanghavi_sanitize_social_url( $settings['social_linkedin'] ) : '',
		'social_instagram' => isset( $settings['social_instagram'] ) ? sanghavi_sanitize_social_url( $settings['social_instagram'] ) : '',
		'social_youtube' => isset( $settings['social_youtube'] ) ? sanghavi_sanitize_social_url( $settings['social_youtube'] ) : '',
		'social_x' => isset( $settings['social_x'] ) ? sanghavi_sanitize_social_url( $settings['social_x'] ) : '',
		'footer_application_url' => isset( $settings['footer_application_url'] ) ? sanghavi_sanitize_footer_url( $settings['footer_application_url'] ) : '',
		'footer_blog_url' => isset( $settings['footer_blog_url'] ) ? sanghavi_sanitize_footer_url( $settings['footer_blog_url'] ) : '',
		'footer_language_url' => isset( $settings['footer_language_url'] ) ? sanghavi_sanitize_footer_url( $settings['footer_language_url'] ) : '',
		'footer_business_card_url' => isset( $settings['footer_business_card_url'] ) ? sanghavi_sanitize_footer_url( $settings['footer_business_card_url'] ) : '',
		'live_chat_url' => isset( $settings['live_chat_url'] ) ? sanghavi_sanitize_footer_url( $settings['live_chat_url'] ) : '',
		'support_chat_url' => isset( $settings['support_chat_url'] ) ? sanghavi_sanitize_footer_url( $settings['support_chat_url'] ) : '',
		'privacy_page' => isset( $settings['privacy_page'] ) ? sanghavi_sanitize_published_page_id( $settings['privacy_page'] ) : 0,
		'terms_page' => isset( $settings['terms_page'] ) ? sanghavi_sanitize_published_page_id( $settings['terms_page'] ) : 0,
		'company_intro' => isset( $settings['company_intro'] ) ? sanitize_textarea_field( $settings['company_intro'] ) : '',
		'about_intro' => isset( $settings['about_intro'] ) ? sanitize_textarea_field( $settings['about_intro'] ) : '',
		'about_page_heading' => isset( $settings['about_page_heading'] ) ? sanitize_text_field( $settings['about_page_heading'] ) : '',
		'about_tagline' => isset( $settings['about_tagline'] ) ? sanitize_text_field( $settings['about_tagline'] ) : '',
		'about_areas' => isset( $settings['about_areas'] ) ? sanitize_textarea_field( $settings['about_areas'] ) : '',
		'about_commitments' => isset( $settings['about_commitments'] ) ? sanitize_textarea_field( $settings['about_commitments'] ) : '',
		'about_cta_heading' => isset( $settings['about_cta_heading'] ) ? sanitize_text_field( $settings['about_cta_heading'] ) : '',
		'about_cta_text' => isset( $settings['about_cta_text'] ) ? sanitize_textarea_field( $settings['about_cta_text'] ) : '',
		'home_quality' => isset( $settings['home_quality'] ) ? sanitize_textarea_field( $settings['home_quality'] ) : '',
		'home_supply' => isset( $settings['home_supply'] ) ? sanitize_textarea_field( $settings['home_supply'] ) : '',
		'home_support' => isset( $settings['home_support'] ) ? sanitize_textarea_field( $settings['home_support'] ) : '',
		'home_relationships' => isset( $settings['home_relationships'] ) ? sanitize_textarea_field( $settings['home_relationships'] ) : '',
		'hero_image' => isset( $settings['hero_image'] ) && wp_attachment_is_image( absint( $settings['hero_image'] ) ) ? absint( $settings['hero_image'] ) : 0,
	);
}

function sanghavi_sanitize_social_url( $url ) {
	$url = is_string( $url ) ? esc_url_raw( trim( $url ), array( 'https' ) ) : '';
	return $url && wp_http_validate_url( $url ) ? $url : '';
}

/** Sanitize an optional same-site path or a secure, valid destination URL. */
function sanghavi_sanitize_footer_url( $url ) {
	$url = is_string( $url ) ? trim( $url ) : '';
	if ( '' === $url ) {
		return '';
	}
	if ( '/' === substr( $url, 0, 1 ) && '//' !== substr( $url, 0, 2 ) ) {
		return esc_url_raw( home_url( $url ) );
	}
	$url = esc_url_raw( $url, array( 'http', 'https' ) );
	$host = $url ? wp_parse_url( $url, PHP_URL_HOST ) : '';
	$home_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
	$scheme = $url ? wp_parse_url( $url, PHP_URL_SCHEME ) : '';
	if ( ! $host || ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
		return '';
	}
	if ( strtolower( $host ) === strtolower( (string) $home_host ) ) {
		return $url;
	}
	return 'https' === $scheme && wp_http_validate_url( $url ) ? $url : '';
}

function sanghavi_sanitize_published_page_id( $page_id ) {
	$page_id = absint( $page_id );
	return $page_id && 'page' === get_post_type( $page_id ) && 'publish' === get_post_status( $page_id ) ? $page_id : 0;
}

function sanghavi_render_settings_field( $args ) {
	$settings = get_option( 'sanghavi_trading_settings', array() );
	$key = $args['key'];
	$value = isset( $settings[ $key ] ) ? $settings[ $key ] : '';
	$name = 'sanghavi_trading_settings[' . $key . ']';
	if ( 'hero_image' === $key ) {
		$image_id = absint( $value );
		echo '<input type="hidden" id="sanghavi-hero-image" name="' . esc_attr( $name ) . '" value="' . esc_attr( $image_id ) . '">';
		echo '<div id="sanghavi-hero-image-preview">' . ( $image_id ? wp_get_attachment_image( $image_id, 'medium', false, array( 'style' => 'max-width:360px;height:auto' ) ) : '' ) . '</div>';
		echo '<p><button type="button" class="button sanghavi-hero-image-select">' . esc_html__( 'Choose image', 'sanghavi-trading' ) . '</button> <button type="button" class="button sanghavi-hero-image-remove">' . esc_html__( 'Use illustration placeholder', 'sanghavi-trading' ) . '</button></p>';
		echo '<p class="description">' . esc_html__( 'Choose a company or industrial image from your media library. Set its alternative text in the media details.', 'sanghavi-trading' ) . '</p>';
	} elseif ( 'privacy_page' === $key || 'terms_page' === $key ) {
		$pages = get_pages( array( 'post_status' => 'publish', 'sort_column' => 'post_title', 'sort_order' => 'ASC' ) );
		echo '<select id="sanghavi-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '"><option value="0">' . esc_html__( 'Do not display a link', 'sanghavi-trading' ) . '</option>';
		foreach ( $pages as $page ) {
			echo '<option value="' . esc_attr( $page->ID ) . '" ' . selected( absint( $value ), $page->ID, false ) . '>' . esc_html( $page->post_title ) . '</option>';
		}
		echo '</select><p class="description">' . esc_html__( 'Choose a published page containing your approved policy text.', 'sanghavi-trading' ) . '</p>';
	} elseif ( in_array( $key, array( 'social_facebook', 'social_linkedin', 'social_instagram', 'social_youtube', 'social_x' ), true ) ) {
		echo '<input class="regular-text" type="url" inputmode="url" placeholder="https://" id="sanghavi-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"><p class="description">' . esc_html__( 'Leave blank to hide this social icon. Only secure HTTPS links are accepted.', 'sanghavi-trading' ) . '</p>';
	} elseif ( in_array( $key, array( 'footer_application_url', 'footer_blog_url', 'footer_language_url', 'footer_business_card_url' ), true ) ) {
		echo '<input class="regular-text" type="text" inputmode="url" autocomplete="url" placeholder="https:// or /page/" id="sanghavi-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"><p class="description">' . esc_html__( 'Leave blank to use a matching published page when available; otherwise this navigation item stays hidden. Same-site paths and secure HTTPS links are accepted.', 'sanghavi-trading' ) . '</p>';
	} elseif ( in_array( $key, array( 'live_chat_url', 'support_chat_url' ), true ) ) {
		echo '<input class="regular-text" type="text" inputmode="url" autocomplete="url" placeholder="https:// or /chat/" id="sanghavi-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"><p class="description">' . esc_html__( 'Enter a real configured chat service URL. Leave blank to hide this button. Same-site paths and secure HTTPS links are accepted.', 'sanghavi-trading' ) . '</p>';
	} elseif ( 'address' === $key || str_starts_with( $key, 'home_' ) || in_array( $key, array( 'company_intro', 'about_intro', 'about_areas', 'about_commitments', 'about_cta_text' ), true ) ) {
		echo '<textarea class="large-text" rows="3" id="sanghavi-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( $value ) . '</textarea>';
		if ( in_array( $key, array( 'about_areas', 'about_commitments' ), true ) ) {
			echo '<p class="description">' . esc_html__( 'Enter one approved item per line. Leave blank to use the current company information.', 'sanghavi-trading' ) . '</p>';
		}
		if ( 'address' === $key ) {
			echo '<p class="description">' . esc_html__( 'Enter the verified public business address. It appears in the footer when provided.', 'sanghavi-trading' ) . '</p>';
		}
	} else {
		$type = in_array( $key, array( 'enquiry_email', 'sales_email' ), true ) ? 'email' : ( in_array( $key, array( 'about_cta_heading', 'about_page_heading', 'about_tagline' ), true ) ? 'text' : 'tel' );
		$placeholder = 'sales_email' === $key ? 'sales@sanghavitrading.com' : '';
		echo '<input class="regular-text" type="' . esc_attr( $type ) . '" id="sanghavi-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $placeholder ) . '">';
		if ( 'phone' === $key ) {
			echo '<p class="description">' . esc_html__( 'Enter the verified public company phone number. The footer number and call icon use this value.', 'sanghavi-trading' ) . '</p>';
		}
		if ( in_array( $key, array( 'enquiry_email', 'sales_email' ), true ) ) {
			echo '<p class="description">' . esc_html__( 'Enter the verified company email. The sample sales address is shown in the footer until you replace it.', 'sanghavi-trading' ) . '</p>';
		}
		if ( 'whatsapp_number' === $key ) {
			echo '<p class="description">' . esc_html__( 'Enter the dedicated WhatsApp number in international format, including the country calling code. The footer WhatsApp link appears when this is configured.', 'sanghavi-trading' ) . '</p>';
		}
	}
}

function sanghavi_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Sanghavi Trading', 'sanghavi-trading' ); ?></h1>
		<p><?php esc_html_e( 'Add verified business contact details, optional social profile URLs, footer destinations, real chat service URLs and published privacy or terms pages. Blank footer details and unconfigured optional links stay hidden. Quote enquiries will not be sent until you enter the correct enquiry email.', 'sanghavi-trading' ); ?></p>
		<form action="options.php" method="post">
			<?php settings_fields( 'sanghavi_trading' ); ?>
			<?php do_settings_sections( 'sanghavi-trading' ); ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function sanghavi_quote_form_shortcode() {
	$status = isset( $_GET['quote'] ) ? sanitize_key( wp_unslash( $_GET['quote'] ) ) : '';
	$messages = array(
		'sent' => array( 'success', __( 'Thank you. Your enquiry has been sent.', 'sanghavi-trading' ) ),
		'not-sent' => array( 'error', __( 'We could not send your enquiry. Please try again later.', 'sanghavi-trading' ) ),
	'not-configured' => array( 'error', __( 'Enquiries are not configured yet. Please contact the site administrator.', 'sanghavi-trading' ) ),
		'rate-limited' => array( 'error', __( 'Please wait a few minutes before sending another enquiry.', 'sanghavi-trading' ) ),
	);
	$settings = get_option( 'sanghavi_trading_settings', array() );
	$has_recipient = ! empty( $settings['enquiry_email'] ) && is_email( $settings['enquiry_email'] );
	ob_start();
	if ( isset( $messages[ $status ] ) ) :
		$notice_role = 'error' === $messages[ $status ][0] ? 'alert' : 'status';
		?><p class="form-notice form-notice--<?php echo esc_attr( $messages[ $status ][0] ); ?>" role="<?php echo esc_attr( $notice_role ); ?>" aria-live="<?php echo 'alert' === $notice_role ? 'assertive' : 'polite'; ?>"><?php echo esc_html( $messages[ $status ][1] ); ?></p><?php
	endif;
	if ( ! $has_recipient ) :
		?><p class="form-notice form-notice--info"><?php esc_html_e( 'The enquiry form is temporarily unavailable. Please try again later.', 'sanghavi-trading' ); ?></p><?php
	endif;
	?>
	<form id="quote-form" class="enquiry-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="sanghavi_submit_quote">
		<?php wp_nonce_field( 'sanghavi_submit_quote', 'sanghavi_quote_nonce' ); ?>
		<div class="form-grid">
			<p><label for="quote-name"><?php esc_html_e( 'Name', 'sanghavi-trading' ); ?> <span aria-hidden="true">*</span></label><input id="quote-name" name="quote_name" type="text" autocomplete="name" maxlength="120" required></p>
			<p><label for="quote-company"><?php esc_html_e( 'Company Name', 'sanghavi-trading' ); ?></label><input id="quote-company" name="quote_company" type="text" autocomplete="organization" maxlength="160"></p>
			<p><label for="quote-email"><?php esc_html_e( 'Email', 'sanghavi-trading' ); ?> <span aria-hidden="true">*</span></label><input id="quote-email" name="quote_email" type="email" autocomplete="email" maxlength="180" required></p>
			<p><label for="quote-phone"><?php esc_html_e( 'Phone Number', 'sanghavi-trading' ); ?> <span aria-hidden="true">*</span></label><input id="quote-phone" name="quote_phone" type="tel" autocomplete="tel" maxlength="50" required></p>
			<p><label for="quote-product"><?php esc_html_e( 'Product Name', 'sanghavi-trading' ); ?></label><input id="quote-product" name="quote_product" type="text" value="<?php echo isset( $_GET['product'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['product'] ) ) ) : ( isset( $_GET['category'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['category'] ) ) ) : '' ); ?>" maxlength="180"></p>
			<p><label for="quote-quantity"><?php esc_html_e( 'Quantity', 'sanghavi-trading' ); ?></label><input id="quote-quantity" name="quote_quantity" type="text" maxlength="80"></p>
			<p class="form-field--full"><label for="quote-message"><?php esc_html_e( 'Message', 'sanghavi-trading' ); ?> <span aria-hidden="true">*</span></label><textarea id="quote-message" name="quote_message" rows="5" maxlength="5000" required></textarea></p>
			<p class="form-trap" aria-hidden="true"><label for="quote-website">Website</label><input id="quote-website" name="quote_website" type="text" tabindex="-1" autocomplete="off"></p>
		</div>
		<p class="form-privacy"><?php esc_html_e( 'Please do not include sensitive personal information.', 'sanghavi-trading' ); ?></p>
		<p class="form-submission-status" data-quote-status role="status" aria-live="polite" hidden></p>
		<button class="button button--primary" type="submit" <?php disabled( ! $has_recipient ); ?>><?php esc_html_e( 'Send Enquiry', 'sanghavi-trading' ); ?><span aria-hidden="true">↗</span></button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sanghavi_quote_form', 'sanghavi_quote_form_shortcode' );

function sanghavi_quote_redirect( $status ) {
	$referer = wp_get_referer();
	$url = $referer ? $referer : home_url( '/request-a-quote/' );
	$url = remove_query_arg( 'quote', $url );
	wp_safe_redirect( add_query_arg( 'quote', $status, $url ) . '#quote-form' );
	exit;
}

function sanghavi_handle_quote_submission() {
	if ( ! isset( $_POST['sanghavi_quote_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sanghavi_quote_nonce'] ) ), 'sanghavi_submit_quote' ) ) {
		sanghavi_quote_redirect( 'not-sent' );
	}
	if ( ! empty( $_POST['quote_website'] ) ) {
		sanghavi_quote_redirect( 'not-sent' );
	}
	$settings = get_option( 'sanghavi_trading_settings', array() );
	$recipient = isset( $settings['enquiry_email'] ) ? $settings['enquiry_email'] : '';
	if ( ! is_email( $recipient ) ) {
		sanghavi_quote_redirect( 'not-configured' );
	}
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key = 'sanghavi_quote_' . hash( 'sha256', $ip . wp_salt( 'nonce' ) );
	if ( get_transient( $rate_key ) ) {
		sanghavi_quote_redirect( 'rate-limited' );
	}

	$name = isset( $_POST['quote_name'] ) ? sanitize_text_field( wp_unslash( $_POST['quote_name'] ) ) : '';
	$company = isset( $_POST['quote_company'] ) ? sanitize_text_field( wp_unslash( $_POST['quote_company'] ) ) : '';
	$email = isset( $_POST['quote_email'] ) ? sanitize_email( wp_unslash( $_POST['quote_email'] ) ) : '';
	$phone = isset( $_POST['quote_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['quote_phone'] ) ) : '';
	$product = isset( $_POST['quote_product'] ) ? sanitize_text_field( wp_unslash( $_POST['quote_product'] ) ) : '';
	$quantity = isset( $_POST['quote_quantity'] ) ? sanitize_text_field( wp_unslash( $_POST['quote_quantity'] ) ) : '';
	$message = isset( $_POST['quote_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['quote_message'] ) ) : '';
	if ( '' === $name || ! is_email( $email ) || '' === $phone || '' === $message ) {
		sanghavi_quote_redirect( 'not-sent' );
	}

	$subject = sprintf( '[Sanghavi Trading] Website enquiry from %s', $name );
	$body = implode( "\n", array(
		'Name: ' . $name,
		'Company: ' . ( $company ? $company : 'Not provided' ),
		'Email: ' . $email,
		'Phone: ' . $phone,
		'Product or category: ' . ( $product ? $product : 'Not provided' ),
		'Quantity: ' . ( $quantity ? $quantity : 'Not provided' ),
		'',
		'Message:',
		$message,
	) );
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' );
	if ( wp_mail( $recipient, $subject, $body, $headers ) ) {
		set_transient( $rate_key, 1, 5 * MINUTE_IN_SECONDS );
		sanghavi_quote_redirect( 'sent' );
	}
	sanghavi_quote_redirect( 'not-sent' );
}
add_action( 'admin_post_nopriv_sanghavi_submit_quote', 'sanghavi_handle_quote_submission' );
add_action( 'admin_post_sanghavi_submit_quote', 'sanghavi_handle_quote_submission' );

function sanghavi_seed_editable_pages() {
	if ( get_option( 'sanghavi_starter_pages_seeded' ) ) {
		return;
	}

	$pages = array(
		'home' => array(
			'title' => 'Home',
			'content' => '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Industrial trading for business needs.</h1><!-- /wp:heading --><!-- wp:paragraph --><p>Welcome to Sanghavi Trading. Replace this introduction with a verified description of your company and the businesses you serve.</p><!-- /wp:paragraph -->',
		),
		'about-us' => array(
			'title' => 'About Us',
			'content' => '<!-- wp:heading --><h2 class="wp-block-heading">Company profile</h2><!-- /wp:heading --><!-- wp:paragraph --><p>[Add a verified introduction to Sanghavi Trading, including your background and what the business does.]</p><!-- /wp:paragraph --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Our vision</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Add your company vision.]</p><!-- /wp:paragraph --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Our mission</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Add your company mission.]</p><!-- /wp:paragraph --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Business capabilities</h3><!-- /wp:heading --><!-- wp:paragraph --><p>[Add capabilities that you can confirm.]</p><!-- /wp:paragraph -->',
		),
		'products' => array(
			'title' => 'Products',
			'content' => '<!-- wp:paragraph --><p>Browse the catalogue below. Add verified product information in the WordPress dashboard under Products.</p><!-- /wp:paragraph -->',
		),
		'contact-us' => array(
			'title' => 'Contact Us',
			'content' => '<!-- wp:heading --><h2 class="wp-block-heading">Let\'s start a conversation</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Use the form to share a business enquiry. Add confirmed phone and address details under Settings &gt; Sanghavi Trading.</p><!-- /wp:paragraph -->',
		),
		'request-a-quote' => array(
			'title' => 'Request a Quote',
			'content' => '<!-- wp:paragraph --><p>Tell us what you need and how we can reach you. The enquiry form will be ready to send after you configure the company email in Settings > Sanghavi Trading.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[sanghavi_quote_form]<!-- /wp:shortcode -->',
		),
	);

	$created = array();
	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $existing ) {
			$created[ $slug ] = $existing->ID;
			if ( '' === trim( $existing->post_content ) && 'publish' === $existing->post_status ) {
				wp_update_post( array( 'ID' => $existing->ID, 'post_content' => $page['content'] ) );
			}
			continue;
		}
		$page_id = wp_insert_post( array(
			'post_title' => $page['title'],
			'post_name' => $slug,
			'post_status' => 'publish',
			'post_type' => 'page',
			'post_content' => $page['content'],
		), true );
		if ( ! is_wp_error( $page_id ) ) {
			$created[ $slug ] = $page_id;
		}
	}

	if ( isset( $created['home'] ) && 'posts' === get_option( 'show_on_front' ) && ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', absint( $created['home'] ) );
	}

	$menu_name = 'Sanghavi Trading Main Menu';
	$menu = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( ! is_wp_error( $menu_id ) ) {
			$menu_slugs = array( 'home', 'about-us', 'products', 'contact-us' );
			foreach ( $menu_slugs as $slug ) {
				if ( isset( $created[ $slug ] ) ) {
					wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $created[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				}
			}
			$locations = get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	if ( ! get_option( 'sanghavi_rewrite_rules_flushed' ) ) {
		flush_rewrite_rules( false );
		update_option( 'sanghavi_rewrite_rules_flushed', 1, false );
	}

	update_option( 'sanghavi_starter_pages_seeded', 1, false );
}
add_action( 'init', 'sanghavi_seed_editable_pages', 30 );
