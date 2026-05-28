<?php
/**
 * Template Name: Career Page
 * Description: Career page for Mittal Travels
 */
get_header();
?>

<section class="about-hero-section py-5" style="background: #FAFAFA;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="fw-bold mb-3" style="color:#181D31; font-size: 3rem;">
                    Join the <span style="color:#fba81a;">Mittal Team</span>
                </h1>
                <p class="lead" style="color: #444;">
                    We are always looking for professional drivers and support staff who share our passion for safety and hospitality. Build a stable career with one of Chandigarh's most trusted travel agencies.
                </p>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/urbania1.png" 
                     alt="Join Mittal Travels Team"
                     class="img-fluid rounded"  draggable="false" />
            </div>
        </div>
    </div>
</section>

<section class="about-values py-5">
    <div class="container">
        <h2 class="mb-5 text-center" style="font-size:2.2rem; font-weight:600; color:#181D31;">
            Why Work With Us?
        </h2>
        <div class="row text-center pt-2">
            <div class="col-md-4 mb-4 px-5">
                <div class="icon-box mb-3">
                    <i class="fas fa-wallet fa-2x" style="color:#FF5E19;"></i>
                </div>
                <h3 class="h4 fw-bold mb-2">Competitive Pay</h3>
                <p>We offer the best market rates and timely payments for our drivers and staff.</p>
            </div>
            <div class="col-md-4 mb-4 px-5">
                <div class="icon-box mb-3">
                    <i class="fas fa-users fa-2x" style="color:#FF5E19;"></i>
                </div>
                <h3 class="h4 fw-bold mb-2">Respectful Culture</h3>
                <p>We treat our team like family. Your safety and dignity are our top priority.</p>
            </div>
            <div class="col-md-4 mb-4 px-5">
                <div class="icon-box mb-3">
                    <i class="fas fa-chart-line fa-2x" style="color:#FF5E19;"></i>
                </div>
                <h3 class="h4 fw-bold mb-2">Growth Growth</h3>
                <p>As we expand our fleet of Urbania vans, opportunities for senior roles grow with us.</p>
            </div>
        </div>
    </div>
</section>

<section class="career-openings py-5" style="background:#fff;">
    <div class="container">
        <h2 class="mb-5 text-center" style="font-size:2.2rem; color:#181D31;">Current Openings</h2>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="job-card mb-4 p-4 border rounded shadow-sm d-md-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="h5 fw-bold mb-1" style="color:#181D31;">Senior Urbania Driver</h3>
                        <p class="mb-2 text-muted"><i class="fas fa-map-marker-alt me-2"></i>Chandigarh & Himachal Routes</p>
                        <span class="badge bg-light text-dark border">Full Time</span>
                        <span class="badge bg-light text-dark border">5+ Years Exp</span>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <button class="btn-book" onclick="scrollToApply('Senior Driver')">Apply Now</button>
                    </div>
                </div>

                <div class="job-card mb-4 p-4 border rounded shadow-sm d-md-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="h5 fw-bold mb-1" style="color:#181D31;">Travel Coordinator</h3>
                        <p class="mb-2 text-muted"><i class="fas fa-map-marker-alt me-2"></i>Chandigarh Office</p>
                        <span class="badge bg-light text-dark border">Full Time</span>
                        <span class="badge bg-light text-dark border">Freshers Welcome</span>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <button class="btn-book" onclick="scrollToApply('Travel Coordinator')">Apply Now</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="form-section mt-5" id="apply-form-section" style="margin-bottom: 80px;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold" style="color:#181D31;">Apply Now</h2>
            <p class="text-muted">Fill out the form below and we will call you.</p>
        </div>

        <form class="form-card" id="career-form" method="post" style="max-width: 800px; margin: 0 auto;">
            <?php wp_nonce_field('submit_career', 'career_nonce'); ?>
            <input type="hidden" name="action" value="submit_career" />
            
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <span class="form-icon"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <span class="form-icon"><i class="fas fa-phone"></i></span>
                        <input type="tel" name="phone" class="form-control" placeholder="Mobile Number" maxlength="10" required />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <span class="form-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="Email Address" required />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <span class="form-icon"><i class="fas fa-briefcase"></i></span>
                        <input type="text" name="position" id="position-input" class="form-control" placeholder="Position Applying For" required />
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group">
                        <textarea name="experience" class="form-control" rows="4" placeholder="Tell us about your driving experience or past work..." style="padding-left: 15px; height: auto;" required></textarea>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" id="career-submit-btn" class="btn-submit">Submit Application</button>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
// Scroll Helper
function scrollToApply(positionName) {
    document.getElementById('position-input').value = positionName;
    document.getElementById('apply-form-section').scrollIntoView({ behavior: 'smooth' });
}

// AJAX Submission Logic
jQuery(document).ready(function($) {
    function showCareerMsg(type, msg) {
        if (typeof iziToast !== 'undefined') {
            if (type === 'success') {
                iziToast.success({ title: 'Success', message: msg, position: 'topRight', timeout: 4000 });
            } else {
                iziToast.error({ title: 'Error', message: msg, position: 'topRight', timeout: 4000 });
            }
        } else {
            alert(msg);
        }
    }

    $('#career-form').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var submitBtn = $('#career-submit-btn');

        submitBtn.prop('disabled', true).text('Submitting...');

        $.ajax({
            type: 'POST',
            url: ajax_obj.ajax_url, 
            data: $form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showCareerMsg('success', response.data);
                    $form[0].reset();
                } else {
                    showCareerMsg('error', response.data);
                }
            },
            error: function() {
                showCareerMsg('error', 'Something went wrong. Please try again.');
            },
            complete: function() {
                submitBtn.prop('disabled', false).text('Submit Application');
            }
        });
    });
});
</script>

<?php get_footer(); ?>