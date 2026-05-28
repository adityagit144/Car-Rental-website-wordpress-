<?php

/**
 * Template Name: Thank You Page
 */

get_header();
?>

<section style="padding:100px 20px; text-align:center; background:#f9fafc;">

    <div style="
        max-width:600px;
        margin:auto;
        background:white;
        padding:50px 30px;
        border-radius:18px;
        box-shadow:0 10px 25px rgba(0,0,0,0.12);
    ">

        <h1 style="font-size:40px; color:#2c3e50;">
            ✅ Thank You!
        </h1>

        <p style="font-size:18px; color:#555; margin-top:15px;">
            Your booking enquiry has been submitted successfully.
            Our team will contact you shortly.
        </p>

        <a href="<?php echo site_url(); ?>"
            style="
             display:inline-block;
             margin:15px;
             padding:12px 25px;
             background:#007bff;
             color:white;
             text-decoration:none;
             font-weight:bold;
             border-radius:8px;
           ">
            Back to Home
        </a>

        <a href="https://wa.me/919646464646?text=Hi%20Mittal%20Travels,%20I%20submitted%20an%20enquiry."
            target="_blank"
            style="
             display:inline-block;
             margin:15px;
             padding:12px 25px;
             background:#25d366;
             color:white;
             text-decoration:none;
             font-weight:bold;
             border-radius:8px;
           ">
            WhatsApp Now
        </a>

    </div>

</section>
<script>
    gtag('event', 'conversion', {
        'send_to': 'AW-990794814/iircCKbs6HEQvqi52AM'
    });
</script>

<?php get_footer(); ?>