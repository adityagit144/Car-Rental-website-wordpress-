<?php

/**
 * Contact Page Template
 * Updated: SEO Hierarchy & AJAX Form Handler
 */
get_header();
?>

<section class="contact-hero py-5" style="background:#FAFAFA;">
  <div class="container text-center">
    <h1 class="fw-bold mb-3" style="color:#181D31;">Contact <span style="color:#fba81a;">Mittal Travels</span></h1>
    <p class="lead" style="color:#444;">Let’s get your journey started! Reach us for booking, support, or travel queries anytime.</p>
  </div>
</section>

<section class="contact-details py-5">
  <div class="container">
    <div class="row mb-5">
      <div class="col-md-4 text-center mb-4">
        <div class="icon-box mb-2">
          <i class="fas fa-phone-alt fa-2x" style="color:#FF5E19;"></i>
        </div>
        <h2 class="h5 fw-bold mb-1">Phone</h2>
        <p><a href="tel:919646464646" style="color:#181D31; text-decoration:none;">+91 9646464646</a></p>
      </div>
      <div class="col-md-4 text-center mb-4">
        <div class="icon-box mb-2">
          <i class="fas fa-envelope fa-2x" style="color:#FF5E19;"></i>
        </div>
        <h2 class="h5 fw-bold mb-1">Email</h2>
        <p><a href="mailto:adityasharma.mcl@gmail.com" style="color:#181D31; text-decoration:none;">mittaltravels.com@gmail.com</a></p>
      </div>
      <div class="col-md-4 text-center mb-4">
        <div class="icon-box mb-2">
          <i class="fas fa-map-marker-alt fa-2x" style="color:#FF5E19;"></i>
        </div>
        <h2 class="h5 fw-bold mb-1">Location</h2>
        <p style="color:#181D31;">MPJQ+9X7 Park No-14, Phase 11, Sector 65, Sahibzada Ajit Singh Nagar, Punjab 160062, India</p>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card p-4 shadow" style="border-radius:16px;">
          <h2 class="h3 fw-bold mb-3" style="color:#181D31;">Send Us a Message</h2>

          <form id="contact-form" method="post">
            <?php wp_nonce_field('submit_contact', 'contact_nonce'); ?>
            <input type="hidden" name="action" value="submit_contact" />

            <div class="mb-3">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
              <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="mb-3">
              <input type="tel" name="phone" class="form-control" placeholder="Phone (optional)">
            </div>
            <div class="mb-3">
              <textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" id="contact-submit-btn" class="btn" style="background:#fba81a;color:#fff;">Send Message</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>

<script>
  jQuery(document).ready(function($) {
    // Helper function for Toasts
    function showContactMsg(type, msg) {
      if (typeof iziToast !== 'undefined') {
        if (type === 'success') {
          iziToast.success({
            title: 'Success',
            message: msg,
            position: 'topRight',
            timeout: 4000
          });
        } else {
          iziToast.error({
            title: 'Error',
            message: msg,
            position: 'topRight',
            timeout: 4000
          });
        }
      } else {
        alert(msg);
      }
    }

    $('#contact-form').on('submit', function(e) {
      e.preventDefault();
      var $form = $(this);
      var submitBtn = $('#contact-submit-btn');

      submitBtn.prop('disabled', true).text('Sending...');

      $.ajax({
        type: 'POST',
        url: ajax_obj.ajax_url, // Using the variable from functions.php
        data: $form.serialize(),
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            showContactMsg('success', response.data);
            $form[0].reset();
          } else {
            showContactMsg('error', response.data);
          }
        },
        error: function() {
          showContactMsg('error', 'Something went wrong. Please try again.');
        },
        complete: function() {
          submitBtn.prop('disabled', false).text('Send Message');
        }
      });
    });
  });
</script>

<?php get_footer(); ?>