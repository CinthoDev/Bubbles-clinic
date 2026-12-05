<?php
if (!defined('ABSPATH')) { exit; }

function bubbles_clinic_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 180, 'width' => 180, 'flex-height' => true, 'flex-width' => true));
    register_nav_menus(array('primary' => __('Primary Menu', 'bubbles-clinic')));
}
add_action('after_setup_theme', 'bubbles_clinic_setup');

function bubbles_clinic_assets() {
    wp_enqueue_style('bubbles-clinic-style', get_stylesheet_uri(), array(), '1.1.0');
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
