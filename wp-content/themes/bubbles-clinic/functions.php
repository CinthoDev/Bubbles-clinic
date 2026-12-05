<?php
if (!defined('ABSPATH')) { exit; }

function bubbles_clinic_setup() {
    add_theme_support('title-tag');
    add_theme_support('site-icon');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 180, 'width' => 180, 'flex-height' => true, 'flex-width' => true));
    register_nav_menus(array('primary' => __('Primary Menu', 'bubbles-clinic')));
}
add_action('after_setup_theme', 'bubbles_clinic_setup');

function bubbles_clinic_assets() {
    wp_enqueue_style('bubbles-clinic-style', get_stylesheet_uri(), array(), '1.2.0');
    wp_enqueue_script('bubbles-clinic-script', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'bubbles_clinic_assets');

function bubbles_clinic_customize($wp_customize) {
    $wp_customize->add_section('bubbles_clinic_details', array('title' => __('Bubbles Clinic Details', 'bubbles-clinic'), 'priority' => 30));
    $fields = array(
        'phone' => array('Clinic phone', '+256 777 680 537'),
        'whatsapp' => array('WhatsApp number (international digits only)', '256777680537'),
        'email' => array('Appointment notification email', get_option('admin_email')),
        'address' => array('Clinic address', 'Ntinda Kigoowa Road, near Ntinda Hospital'),
        'hours' => array('Opening hours', 'Please contact us for current opening hours'),
        'map_url' => array('Google Maps embed URL (optional)', '')
    );
    foreach ($fields as $key => $data) {
        $wp_customize->add_setting('bubbles_' . $key, array('default' => $data[1], 'sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control('bubbles_' . $key, array('label' => $data[0], 'section' => 'bubbles_clinic_details', 'type' => 'text'));
    }
}
add_action('customize_register', 'bubbles_clinic_customize');

function bubbles_clinic_handle_appointment() {
    if (!isset($_POST['bubbles_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bubbles_nonce'])), 'bubbles_appointment')) {
        wp_die(esc_html__('Security check failed. Please go back and try again.', 'bubbles-clinic'));
    }
    $name = isset($_POST['patient_name']) ? sanitize_text_field(wp_unslash($_POST['patient_name'])) : '';
    $phone = isset($_POST['patient_phone']) ? sanitize_text_field(wp_unslash($_POST['patient_phone'])) : '';
    $service = isset($_POST['service']) ? sanitize_text_field(wp_unslash($_POST['service'])) : '';
    $date = isset($_POST['preferred_date']) ? sanitize_text_field(wp_unslash($_POST['preferred_date'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
    if (!$name || !$phone || !$service) {
        wp_safe_redirect(add_query_arg('appointment', 'error', wp_get_referer() ?: home_url('/'))); exit;
    }
    $to = sanitize_email(get_theme_mod('bubbles_email', get_option('admin_email')));
    $subject = 'Website appointment request - ' . $name;
    $body = "A new appointment enquiry was submitted on the Bubbles Family Clinic website.\n\nName: {$name}\nPhone: {$phone}\nService: {$service}\nPreferred date: {$date}\nMessage: {$message}\n\nPlease contact the visitor to confirm availability.";
    $headers = array('Content-Type: text/plain; charset=UTF-8');
    $sent = $to ? wp_mail($to, $subject, $body, $headers) : false;
    wp_safe_redirect(add_query_arg('appointment', $sent ? 'sent' : 'error', wp_get_referer() ?: home_url('/'))); exit;
}
add_action('admin_post_nopriv_bubbles_appointment', 'bubbles_clinic_handle_appointment');
add_action('admin_post_bubbles_appointment', 'bubbles_clinic_handle_appointment');

function bubbles_clinic_phone_link() {
    $phone = preg_replace('/[^0-9+]/', '', get_theme_mod('bubbles_phone', '+256 777 680 537'));
    return 'tel:' . $phone;
}
function bubbles_clinic_whatsapp_link() {
    $number = preg_replace('/[^0-9]/', '', get_theme_mod('bubbles_whatsapp', '256777680537'));
    return 'https://wa.me/' . $number;
}


function bubbles_clinic_seo_plugin_active() {
    $active = (array) get_option('active_plugins', array());
    foreach ($active as $plugin) {
        if (strpos($plugin, 'wordpress-seo/') === 0 || strpos($plugin, 'seo-by-rank-math/') === 0 || strpos($plugin, 'all-in-one-seo-pack/') === 0 || strpos($plugin, 'autodescription/') === 0) return true;
    }
    return class_exists('WPSEO_Options') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || function_exists('the_seo_framework');
}
function bubbles_clinic_document_title($title) {
    return (!bubbles_clinic_seo_plugin_active() && is_front_page()) ? 'Bubbles Family Clinic | Family Healthcare in Ntinda, Kampala' : $title;
}
add_filter('pre_get_document_title', 'bubbles_clinic_document_title', 20);

function bubbles_clinic_head_metadata() {
    $icon = get_template_directory_uri() . '/assets/images/bubbles-clinic-favicon.svg';
    if (!bubbles_clinic_seo_plugin_active() && is_front_page()) {
        $description = 'Looking for a family clinic in Ntinda, Kampala? Bubbles Family Clinic offers check-ups, paediatric care, immunisation, wound care and laboratory testing.';
        $canonical = home_url('/');
        echo '<meta name="description" content="' . esc_attr($description) . '">' . "\\n";
        echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\\n";
        echo '<meta property="og:type" content="website">' . "\\n";
        echo '<meta property="og:site_name" content="Bubbles Family Clinic">' . "\\n";
        echo '<meta property="og:title" content="Bubbles Family Clinic | Family Healthcare in Ntinda, Kampala">' . "\\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\\n";
        echo '<meta property="og:url" content="' . esc_url($canonical) . '">' . "\\n";
        echo '<meta name="twitter:card" content="summary">' . "\\n";
        echo '<meta name="twitter:title" content="Bubbles Family Clinic | Family Healthcare in Ntinda, Kampala">' . "\\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\\n";
    }
    remove_action('wp_head', 'wp_site_icon', 99);
    echo '<link rel="icon" href="' . esc_url($icon) . '" type="image/svg+xml">' . "\\n";
    echo '<link rel="shortcut icon" href="' . esc_url($icon) . '" type="image/svg+xml">' . "\\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($icon) . '">' . "\\n";
    echo '<link rel="manifest" href="' . esc_url(get_template_directory_uri() . '/site.webmanifest') . '">' . "\\n";
}
add_action('wp_head', 'bubbles_clinic_head_metadata', 1);

function bubbles_clinic_local_business_schema() {
    if (is_admin() || bubbles_clinic_seo_plugin_active()) return;
    $schema = array(
        '@context' => 'https://schema.org', '@type' => 'MedicalClinic',
        'name' => 'Bubbles Family Clinic', 'url' => home_url('/'),
        'description' => 'Family-focused healthcare in Ntinda, Kampala, including general health check-ups, paediatric care, vaccination and immunisation, minor procedures, wound care, laboratory testing and health education.',
        'telephone' => get_theme_mod('bubbles_phone', '+256 777 680 537'),
        'address' => array('@type' => 'PostalAddress', 'streetAddress' => get_theme_mod('bubbles_address', 'Ntinda Kigoowa Road, near Ntinda Hospital'), 'addressLocality' => 'Kampala', 'addressCountry' => 'UG'),
        'areaServed' => array('@type' => 'City', 'name' => 'Kampala')
    );
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\\n";
}
add_action('wp_head', 'bubbles_clinic_local_business_schema', 20);
