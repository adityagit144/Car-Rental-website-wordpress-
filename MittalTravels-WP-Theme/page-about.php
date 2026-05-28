<?php

/**
 * About Page Template for Twenty Twenty-Five Child Theme
 * Updated: SEO Heading Hierarchy & Descriptive Alt Text
 */
get_header();
?>

<section class="about-hero-section py-5" style="background: #FAFAFA;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="fw-bold mb-3" style="color:#181D31; font-size: 3rem;">
                    About <span style="color:#fba81a;">Mittal Travels</span>
                </h1>
                <p class="lead" style="color: #444;">
                    Our journey started with a mission: to provide <span style="color:#FF5E19;">effortless</span>,
                    comfortable car rentals so you can travel stylishly with your loved ones. With years of experience
                    and a focus on outstanding service, we promise a personalized, worry-free trip for every traveler.
                </p>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/mittal.png"
                    alt="Arjun Mittal, Founder of Mittal Travels Chandigarh"
                    class="img-fluid rounded shadow" style="max-width:300px;" draggable="false" />
            </div>
        </div>
    </div>
</section>

<section class="about-values py-5"
    style="background:
        linear-gradient(rgba(0,0,0,0.52), rgba(0,0,0,0.52)),
        url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/about-bg.jpg')
        center / cover no-repeat;">

    <div class="container">
        <h2 class="mb-4 text-center" style="font-size:2.2rem; color:#181D31;">
            Why Choose Mittal Travels?
        </h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="icon-box mb-3">
                    <i class="fas fa-car fa-2x" style="color:#FF5E19;"></i>
                </div>
                <h3 class="h4 fw-bold mb-2">Premium Fleet</h3>
                <p>Travel in luxury and comfort with our modern Urbania vans, maintained for both safety and style.</p>
            </div>
            <div class="col-md-4 mb-4">
                <div class="icon-box mb-3">
                    <i class="fas fa-user-tie fa-2x" style="color:#FF5E19;"></i>
                </div>
                <h3 class="h4 fw-bold mb-2">Experienced Drivers</h3>
                <p>Friendly, professional staff ensure your journey is smooth from booking to drop-off.</p>
            </div>
            <div class="col-md-4 mb-4">
                <div class="icon-box mb-3">
                    <i class="fas fa-map-marked-alt fa-2x" style="color:#FF5E19;"></i>
                </div>
                <h3 class="h4 fw-bold mb-2">Flexible Destinations</h3>
                <p>From Himachal to Amritsar, book rides tailored to any tour, city, or event travel need.</p>
            </div>
        </div>
    </div>

    <style>
        .about-values h2,
        .about-values h3 {
            color: #ffffff !important;
        }

        .about-values p {
            color: rgba(255, 255, 255, 0.92) !important;
        }
    </style>

</section>

<!-- NEW: Services Section (Client-provided, fits seamlessly) -->
<section class="py-5" style="background:#FFF;">
    <div class="container">
        <h2 class="mb-4 text-center" style="font-size:3.8rem; color: #a1a1a1; font-family: Montserrat, sans-serif;">Our Services</h2>
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="icon-box mb-3"><span style="font-size:2.5rem;">🚗</span></div>
                <h4 class="h5 fw-bold mb-2">Rental Car Services</h4>
            </div>
            <div class="col-md-3 mb-4">
                <div class="icon-box mb-3"><span style="font-size:2.5rem;">🚘</span></div>
                <h4 class="h5 fw-bold mb-2">Self-Drive Cars</h4>
            </div>
            <div class="col-md-3 mb-4">
                <div class="icon-box mb-3"><span style="font-size:2.5rem;">👨‍✈️</span></div>
                <h4 class="h5 fw-bold mb-2">Driver-Driven Vehicles</h4>
            </div>
            <div class="col-md-3 mb-4">
                <div class="icon-box mb-3"><span style="font-size:2.5rem;">👨‍👩‍👧‍👦</span></div>
                <h4 class="h5 fw-bold mb-2">Family Travel</h4>
            </div>
            <div class="col-md-3 mb-4">
                <div class="icon-box mb-3"><span style="font-size:2.5rem;">🏢</span></div>
                <h4 class="h5 fw-bold mb-2">Corporate Travel</h4>
            </div>
            <div class="col-md-3 mb-4">
                <div class="icon-box mb-3"><span style="font-size:2.5rem;">🏛️</span></div>
                <h4 class="h5 fw-bold mb-2">Institutional Travel</h4>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="icon-box mb-3"><span style="font-size:2.5rem;">💼</span></div>
                <h4 class="h5 fw-bold mb-2">Business Travel</h4>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="icon-box mb-3"><span style="font-size:2.5rem;">👥</span></div>
                <h4 class="h5 fw-bold mb-2">Group Travel</h4>
            </div>
        </div>
    </div>
</section>

<!-- NEW: Locations Section (Complete client list, compact grid) -->
<section class="about-details py-5" style="background:#F9F9F9;">
    <div class="container">

        <h2 class="mb-4 text-center fw-bold" style="font-size:2.2rem; color:#181D31;">
            Service Locations – Complete North India
        </h2>

        <div class="row justify-content-center desktop-ps">
            <div class="col-lg-10">
                <div class="row">

                    <!-- Left Column -->
                    <div class="col-md-6 mb-4">
                        <h4 class="fw-bold mb-3" style="color:#181D31;">Punjab & Haryana</h4>
                        <ul class="list-unstyled" style="font-size:1.1rem;color:#444;">
                            <li>• Chandigarh Tricity (Chd, Mohali, Panchkula)</li>
                            <li>• Amritsar, Ludhiana, Jalandhar</li>
                            <li>• Delhi NCR: Delhi, Noida, Gurgaon, Panipat, Sonipat</li>
                        </ul>

                        <h4 class="fw-bold mt-4 mb-3" style="color:#181D31;">Rajasthan & Uttarakhand</h4>
                        <ul class="list-unstyled" style="font-size:1.1rem;color:#444;">
                            <li>• Jaipur, Jodhpur, Udaipur, Kota</li>
                            <li>• Dehradun, Haridwar, Rishikesh, Nainital</li>
                        </ul>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6 mb-4">
                        <h4 class="fw-bold mb-3" style="color:#181D31;">Himachal Pradesh</h4>
                        <ul class="list-unstyled" style="font-size:1.1rem;color:#444;">
                            <li>• Shimla, Manali, Dharamshala, Dalhousie, Kullu</li>
                        </ul>

                        <h4 class="fw-bold mt-4 mb-3" style="color:#181D31;">J&K, Ladakh & UP</h4>
                        <ul class="list-unstyled" style="font-size:1.1rem;color:#444;">
                            <li>• Srinagar, Jammu</li>
                            <li>• Leh (Ladakh)</li>
                            <li>• Uttar Pradesh (Select Locations)</li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>


<section class="about-details py-5" style="background:#FFF;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/urbania1.png"
                    alt="12 Seater Luxury Urbania Van Interior"
                    class="img-fluid rounded" draggable="false" />
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold h3" style="color:#181D31;">Our Promises</h2>
                <ul class="list-unstyled mt-3" style="font-size:1.1rem;color:#444;">
                    <li class="mb-2"><span style="color:#FF5E19;"><i class="fas fa-check-circle"></i></span> Transparent pricing—no hidden fees</li>
                    <li class="mb-2"><span style="color:#FF5E19;"><i class="fas fa-check-circle"></i></span> Support 7 days a week</li>
                    <li class="mb-2"><span style="color:#FF5E19;"><i class="fas fa-check-circle"></i></span> All bookings handled securely online</li>
                    <li class="mb-2"><span style="color:#FF5E19;"><i class="fas fa-check-circle"></i></span> Extra comfort & safety for families and groups</li>
                    <li class="mb-2"><span style="color:#FF5E19;"><i class="fas fa-check-circle"></i></span> 24/7 availability</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="about-presentation py-5" style="background:#FAFAFA;">
    <div class="container">

        <!-- Heading -->
        <h2 class="mb-3 text-center" style="font-size:2.2rem; color:#181D31;">
            Company Profile
        </h2>

        <!-- PDF Viewer -->
        <div
            style="
                width:100%;
                height:80vh;
                border-radius:12px;
                overflow:hidden;
                box-shadow:0 10px 30px rgba(0,0,0,0.1);
                background:#fff;
            ">

            <iframe
                src="https://mittaltravels.com/wp-content/uploads/2026/01/Mittal-travels-ppt.pdf"
                width="100%"
                height="100%"
                style="border:none;"
                loading="lazy">
            </iframe>

        </div>

        <!-- CTA BELOW PDF -->
        <div class="d-flex justify-content-end mt-3">
            <a
                href="https://mittaltravels.com/wp-content/uploads/2026/01/Mittal-travels-ppt.pdf"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-view-profile">
                View Company Profile
            </a>
        </div>

    </div>
</section>

<style>
    .btn-view-profile {
        background: #181D31;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.25s ease, transform 0.2s ease;
    }

    .btn-view-profile:hover {
        background: #FF5E19;
        color: #fff;
        transform: translateY(-1px);
    }

    /* Mobile */
    @media (max-width: 768px) {
        .btn-view-profile {
            width: 100%;
            text-align: center;
        }
    }
</style>



<section class="about-cta py-5 text-center" style="background:#FFF;">
    <div class="container">
        <h2 class="fw-bold mb-2">Ready to ride with us?</h2>
        <p class="lead mb-4">Book your next trip or reach out to our expert team for personalized tour options.</p>

        <button type="button" class="btn-book" id="btn-open-booking">
            <i class="fas fa-calendar-alt"></i>
            Book Now
        </button>

        <a href="tel:919646464646" class="btn btn-lg" style="background:#181D31;color:#fff;">Call Us</a>
    </div>
</section>

<?php get_footer(); ?>