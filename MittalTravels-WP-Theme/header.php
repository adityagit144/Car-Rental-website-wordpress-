<?php

/**
 * Header template for Twenty Twenty-Five Child Theme
 * Updated: SEO Optimized (Title tag removed, Alt text improved)
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <?php wp_head(); ?>

    <!-- Google Ads Conversion Function -->
    <script>
        function gtag_report_conversion(url) {
            var callback = function() {
                if (typeof(url) != 'undefined') {
                    window.location = url;
                }
            };
            gtag('event', 'conversion', {
                'send_to': 'AW-990794814/iircCKbs6HEQvqi52AM',
                'event_callback': callback
            });
            return false;
        }
    </script>
    <!-- End Google Ads Conversion Function -->
    <!-- Favicon -->
    <link rel="icon" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/favicon.ico" type="image/x-icon">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/favicon-16x16.png">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/apple-touch-icon.png">
</head>

<body <?php body_class(); ?> style="background-color: #fafafa; font-family: 'Poppins', sans-serif, Arial, sans-serif;">
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo home_url(); ?>">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo.png"
                    alt="Mittal Travels Chandigarh Logo"
                    draggable="false" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_front_page()) echo 'active'; ?>"
                            href="<?php echo home_url(); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_page('about')) echo 'active'; ?>" href="/about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_page('careers')) echo 'active'; ?>" href="/careers">Careers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if (is_page('contact')) echo 'active'; ?>" href="/contact">Contact</a>
                    </li>
                </ul>

                <!-- <div class="d-flex align-items-center">
                    <button class="btn-register">Register</button>
                </div> -->
            </div>
        </div>
    </nav>