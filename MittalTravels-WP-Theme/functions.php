<?php

/**
 * Functions.php for Twenty Twenty-Five Child Theme
 * Updated: SEO features, Phone Validation, and Newsletter support added.
 */

/* ---------------------------------------------------------
 * 1. SEO & Theme Setup (NEW)
 * --------------------------------------------------------- */
function urbania_theme_setup()
{
    // SEO: Let WordPress manage the <title> tag automatically.
    // This allows us to remove the hardcoded <title> tag in header.php later.
    add_theme_support('title-tag');

    // Social: Enable thumbnails for link sharing (Facebook/WhatsApp preview images)
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'urbania_theme_setup');

/* ---------------------------------------------------------
 * 2. SEO Meta Tags & Open Graph (NEW)
 * --------------------------------------------------------- */
function urbania_add_seo_meta_tags()
{
    // 1. Meta Description (Google Search Snippet)
    $meta_desc = "Book Luxury Urbania Vans in Chandigarh with Mittal Travels. Affordable 12-seater rental for Himachal, Amritsar, and family tours.";

    // Custom descriptions for specific pages
    if (is_page('about')) {
        $meta_desc = "About Mittal Travels: We provide premium car rental services in Chandigarh with expert drivers and luxury 12-seater Urbania vans.";
    } elseif (is_page('contact')) {
        $meta_desc = "Contact Mittal Travels Chandigarh for Urbania bookings. Call +91 98150 46464 for luxury van rentals.";
    }

    echo '<meta name="description" content="' . esc_attr($meta_desc) . '" />' . "\n";

    // 2. Open Graph Tags (WhatsApp/Facebook Preview)
    echo '<meta property="og:site_name" content="Mittal Travels" />' . "\n";
    echo '<meta property="og:title" content="' . get_the_title() . ' - Mittal Travels" />' . "\n";
    echo '<meta property="og:type" content="website" />' . "\n";
    echo '<meta property="og:url" content="' . get_permalink() . '" />' . "\n";

    // Default Social Image (Use your Urbania image)
    echo '<meta property="og:image" content="' . get_stylesheet_directory_uri() . '/assets/images/urbania1.png" />' . "\n";
}
add_action('wp_head', 'urbania_add_seo_meta_tags');

/* ---------------------------------------------------------
 * 3. Styles & Scripts (Cleaned Up)
 * --------------------------------------------------------- */
function enqueue_theme_assets()
{
    // 1. jQuery
    wp_enqueue_script('jquery');

    // 2. Parent Styles
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme(get_template())->get('Version')
    );


    // 3. Third-party Libraries (iziToast & FontAwesome)
    wp_enqueue_style('izitoast-css', get_stylesheet_directory_uri() . '/assets/css/iziToast.min.css');
    wp_enqueue_script('izitoast-js', get_stylesheet_directory_uri() . '/assets/js/iziToast.min.js', array('jquery'), null, true);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css');

    // 4. Bootstrap 5
    wp_enqueue_style('bootstrap-css', get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.3.0');
    wp_enqueue_script('bootstrap-js', get_stylesheet_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '5.3.0', true);

    // 5. Child Theme Custom CSS
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/assets/css/style.css', array('bootstrap-css'), '1.0.1');

    // 6. Pass data to JS (for AJAX)
    wp_localize_script('jquery', 'ajax_obj', array('ajax_url' => admin_url('admin-ajax.php')));
}
add_action('wp_enqueue_scripts', 'enqueue_theme_assets');

/* ---------------------------------------------------------
 * 4. Menus
 * --------------------------------------------------------- */
function register_custom_menus()
{
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'twentytwentyfive-child'),
    ));
}
add_action('init', 'register_custom_menus');

// Fallback menu (Kept from your original file)
function default_menu()
{
    echo '<ul class="navbar-nav mx-auto mb-2 mb-lg-0" style="font-weight: 600; font-size: 1rem;">
            <li class="nav-item"><a class="nav-link active" href="' . esc_url(home_url()) . '">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Vehicle Models</a></li>
            <li class="nav-item"><a class="nav-link" href="#">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Testimonials</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
          </ul>';
}

/* ---------------------------------------------------------
 * 5. AJAX: Booking Form (Unified & Validated)
 * --------------------------------------------------------- */
add_action('wp_ajax_submit_booking', 'handle_booking_submission');
add_action('wp_ajax_nopriv_submit_booking', 'handle_booking_submission');

function handle_booking_submission()
{
    // Security Check
    if (!isset($_POST['booking_nonce']) || !wp_verify_nonce($_POST['booking_nonce'], 'submit_booking')) {
        wp_send_json_error('Security check failed. Please refresh the page.');
        wp_die();
    }

    $name     = sanitize_text_field($_POST['name'] ?? '');
    $email    = sanitize_email($_POST['email'] ?? '');
    $phone    = sanitize_text_field($_POST['phone'] ?? '');
    $location = sanitize_text_field($_POST['location'] ?? '');
    $date     = sanitize_text_field($_POST['date'] ?? '');

    // Strict Phone Validation (Indian 10-digit)
    if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
        wp_send_json_error('Invalid phone number. Please enter a 10-digit Indian mobile number.');
        wp_die();
    }

    if ($name && $email && $location && $date) {
        $to      = 'adityasharma.mcl@gmail.com';
        $subject = 'New Urbania Booking Request: ' . $name;
        $message = "New booking details:\n\nName: $name\nEmail: $email\nPhone: $phone\nLocation: $location\nDate: $date\n";
        $headers = array('Content-Type: text/plain; charset=UTF-8');

        if (wp_mail($to, $subject, $message, $headers)) {
            wp_send_json_success(array(
                'message' => 'Thank you! Your booking request has been sent.',
                'redirect' => site_url('/thank-you/')
            ));
        } else {
            wp_send_json_error('Server error: Could not send email.');
        }
    } else {
        wp_send_json_error('All fields are required.');
    }
    wp_die();
}

/* ---------------------------------------------------------
 * 6. AJAX: Contact Form
 * --------------------------------------------------------- */
add_action('wp_ajax_submit_contact', 'handle_contact_submission');
add_action('wp_ajax_nopriv_submit_contact', 'handle_contact_submission');

function handle_contact_submission()
{
    if (!isset($_POST['contact_nonce']) || !wp_verify_nonce($_POST['contact_nonce'], 'submit_contact')) {
        wp_send_json_error('Security check failed.');
        wp_die();
    }

    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $to      = 'adityasharma.mcl@gmail.com';
        $subject = 'Contact Inquiry from ' . $name;
        $body    = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
        $headers = array('Content-Type: text/plain; charset=UTF-8');

        if (wp_mail($to, $subject, $body, $headers)) {
            wp_send_json_success('Message sent successfully!');
        } else {
            wp_send_json_error('Failed to send message.');
        }
    } else {
        wp_send_json_error('Please fill in all required fields.');
    }
    wp_die();
}

/* ---------------------------------------------------------
 * 7. AJAX: Newsletter (Restored)
 * --------------------------------------------------------- */
add_action('wp_ajax_submit_newsletter', 'handle_newsletter_submission');
add_action('wp_ajax_nopriv_submit_newsletter', 'handle_newsletter_submission');

function handle_newsletter_submission()
{
    $email = sanitize_email($_POST['subscriber_email'] ?? '');

    if (is_email($email)) {
        $to      = 'adityasharma.mcl@gmail.com';
        $subject = 'New Newsletter Subscriber';
        $message = "New subscriber email: $email";

        wp_mail($to, $subject, $message);
        echo '<div style="color: green; font-weight: bold;">Thank you for subscribing!</div>';
    } else {
        echo '<div style="color: red;">Invalid email address.</div>';
    }
    wp_die();
}
/* ---------------------------------------------------------
 * 8. AJAX: Career Application (NEW)
 * --------------------------------------------------------- */
add_action('wp_ajax_submit_career', 'handle_career_submission');
add_action('wp_ajax_nopriv_submit_career', 'handle_career_submission');

function handle_career_submission()
{
    if (!isset($_POST['career_nonce']) || !wp_verify_nonce($_POST['career_nonce'], 'submit_career')) {
        wp_send_json_error('Security check failed.');
        wp_die();
    }

    $name     = sanitize_text_field($_POST['name'] ?? '');
    $email    = sanitize_email($_POST['email'] ?? '');
    $phone    = sanitize_text_field($_POST['phone'] ?? '');
    $position = sanitize_text_field($_POST['position'] ?? '');
    $exp      = sanitize_textarea_field($_POST['experience'] ?? '');

    if ($name && $email && $phone) {
        // CLIENT EMAIL HERE
        $to      = 'info@mittaltravels.com';
        $subject = 'New Job Application: ' . $position;
        $body    = "Applicant: $name\nPosition: $position\nPhone: $phone\nEmail: $email\n\nExperience:\n$exp";
        $headers = array('Content-Type: text/plain; charset=UTF-8');

        if (wp_mail($to, $subject, $body, $headers)) {
            wp_send_json_success('Application received. We will contact you soon.');
        } else {
            wp_send_json_error('Server error. Please try again.');
        }
    } else {
        wp_send_json_error('Please fill in all required fields.');
    }
    wp_die();
}
