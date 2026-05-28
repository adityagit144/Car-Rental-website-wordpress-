<?php

/**
 * Front Page Template for Twenty Twenty-Five Child Theme
 * Updated: SEO Heading Hierarchy & Image Alt Attributes fixed.
 */

get_header(); // Includes header.php
?>

<!-- <section class="banner-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="banner-content">
                     <h5>Plan your trip now</h5>
                    
                    <h1>
                        Save <span class="highlight">big</span><br />
                        with our Urbania
                    </h1>
                    
                    <p>
                        Experience luxury and togetherness on every journey, making memories in unrivaled comfort with Urbania.
                    </p>
                    
                    <button type="button" class="btn-book"
                        onclick="document.getElementById('bookingform').scrollIntoView({ behavior: 'smooth' }); document.getElementById('bookingform').focus();">
                        Book Ride
                    </button>

                    <button type="button" class="btn-learn" onclick="window.location.href='tel:+919646464636'">
                        Call Now
                    </button>

                </div>
            </div>

            <div class="col-lg-6 text-center">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/urbania1.png"
                    alt="12 Seater Luxury Urbania Van Rental in Chandigarh" 
                    class="img-fluid" draggable="false" />
            </div>
        </div>
    </div>
</section> -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

<section class="banner-section position-relative overflow-hidden mb-3">

    <div class="video-background">
        <video autoplay muted loop playsinline id="heroVideo">
            <source src="<?php echo get_stylesheet_directory_uri(); ?>/assets/videos/urbania-vid.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
    </div>

    <div class="container position-relative text-white-on-video" style="z-index: 2;">

        <div class="row align-items-center" style="min-height: 80vh;">

            <div class="">
                <div class="banner-content">

                    <h5 id="typewriter-h5">Plan your trip now</h5>

                    <h1>
                        Save <span class="highlight">big</span><br />
                        with our
                        <span class="flip-container">
                            <span class="flipper">
                                <span class="flip-front">Urbania</span>
                                <span class="flip-back">Car Rental</span>
                            </span>
                        </span>
                    </h1>

                    <p>
                        Experience luxury and togetherness on every journey, making memories in unrivaled comfort with
                        Urbania.
                    </p>

                    <div class="banner-buttons">
                        <button type="button" class="btn-book" onclick="scrollToBookingSection()">
                            Book Ride
                        </button>


                        <a href="tel:+919646464646"
                            class="btn-learn"
                            onclick="gtag_report_conversion('tel:+919646464646')">
                            Call Now
                        </a>


                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<section id="bookingScrollTarget" class="mt-3">
    <section class="hero-support mt-3">
        <div class="hero-support-inner">
            <p class="hero-support-text">
                <strong>Urbania on rent in Chandigarh and Mohali</strong> for family trips, corporate travel,
                weddings, and outstation tours — delivered with professional drivers,
                spacious seating, and transparent pricing by <strong>Mittal Travels</strong>.
            </p>
        </div>
    </section>


    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // --- Typewriter Effect ---
            const h5 = document.getElementById('typewriter-h5');
            const text = h5.innerText;
            h5.innerText = ''; // Clear text
            h5.style.opacity = 1; // Make visible

            let i = 0;

            function type() {
                if (i < text.length) {
                    h5.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, 50); // Typing speed
                } else {
                    h5.classList.remove('typing-cursor'); // Remove cursor when done
                }
            }

            setTimeout(type, 500); // Start after 0.5s

            // --- GSAP Staggered Entrance ---
            const tl = gsap.timeline({
                defaults: {
                    ease: "power3.out"
                }
            });

            tl.from("h1", {
                    y: 40,
                    opacity: 0,
                    duration: 1,
                    delay: 0.8
                })
                .from("p", {
                    y: 20,
                    opacity: 0,
                    duration: 0.8
                }, "-=0.6")
                .from(".btn-book", {
                    x: -20,
                    opacity: 0,
                    duration: 0.6
                }, "-=0.4")
                .from(".btn-learn", {
                    x: -20,
                    opacity: 0,
                    duration: 0.6
                }, "-=0.4");
        });
    </script>

    <section class="form-section mt-4" id="bookingform">
        <div class="container">
            <form class="form-card" id="booking-form" method="post">
                <?php wp_nonce_field('submit_booking', 'booking_nonce'); ?>
                <input type="hidden" name="action" value="submit_booking" />
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="form-group">
                            <span class="form-icon"><i class="fas fa-user"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="Name" required />
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form-group">
                            <span class="form-icon"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="Email" required />
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form-group">
                            <span class="form-icon"><i class="fas fa-phone"></i></span>
                            <input type="tel" name="phone" class="form-control" placeholder="Mobile Number"
                                maxlength="10" pattern="[0-9]{10}" title="Please enter a valid 10-digit mobile number"
                                required />
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form-group">
                            <span class="form-icon"><i class="fas fa-map-marker-alt"></i></span>
                            <input type="text" name="location" class="form-control" placeholder="Location" required />
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form-group">
                            <span class="form-icon"><i class="fas fa-calendar-alt"></i></span>
                            <input type="date" name="date" class="form-control" placeholder="Date" required />
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-6">
                        <button type="submit" id="submit-btn" class="btn-submit">Confirm Booking</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</section>
<section class="container-section">
    <div class="more-divider">
        <span>Book</span>
    </div>
    <h2 class="attractions-heading">URBANIA FOR</h2>

    <div class="row g-4 attraction-swiper">
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card attraction-card">
                <img src="https://s7ap1.scene7.com/is/image/incredibleindia/rohtang-pass-manali-himachal-pradesh-1-attr-hero?qlt=82&ts=1726730701545"
                    alt="Himachal Pradesh Rohtang Pass Tour" />
                <div class="card-bottom-overlay">
                    <div class="card-name-overlay">HIMACHAL</div>
                    <a class="whatsapp-chat-btn" href="https://wa.me/919646464646?text=Hi" target="_blank" rel="noopener">
                        <span class="whatsapp-icon"><i class="fab fa-whatsapp"></i></span> Chat Now
                    </a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card attraction-card">
                <img src="https://media.istockphoto.com/id/871986376/photo/sunset-at-tapovan-uttarakhand.jpg?s=612x612&w=0&k=20&c=pSzjFpnyv7CwTncRKOMadgch7GzuByO7heWiakLGdrw="
                    alt="Uttarakhand Tapovan Sunset View" />
                <div class="card-bottom-overlay">
                    <div class="card-name-overlay">UTTARAKHAND</div>
                    <a class="whatsapp-chat-btn" href="https://wa.me/919646464646?text=Hi" target="_blank" rel="noopener">
                        <span class="whatsapp-icon"><i class="fab fa-whatsapp"></i></span> Chat Now
                    </a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card attraction-card">
                <img src="https://imgs.search.brave.com/6ICRc4G_iRMvPo59lnPjqwTpBQlWR0j2mi-Y7XhZqQU/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pbWFn/ZXMucGV4ZWxzLmNv/bS9waG90b3MvMzQ0/NTkxMjQvcGV4ZWxz/LXBob3RvLTM0NDU5/MTI0L2ZyZWUtcGhv/dG8tb2YtbWFqZXN0/aWMtaW5kaWEtZ2F0/ZS1pbi1uZXctZGVs/aGktYWdhaW5zdC1j/bGVhci1za3kuanBl/Zz9hdXRvPWNvbXBy/ZXNzJmNzPXRpbnlz/cmdiJmRwcj0xJnc9/NTAw"
                    alt="India Gate Delhi Sightseeing Tour" />
                <div class="card-bottom-overlay">
                    <div class="card-name-overlay">DELHI</div>
                    <a class="whatsapp-chat-btn" href="https://wa.me/919646464646?text=Hi" target="_blank" rel="noopener">
                        <span class="whatsapp-icon"><i class="fab fa-whatsapp"></i></span> Chat Now
                    </a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card attraction-card">
                <img src="https://thefoodiediaries.co/wp-content/uploads/2017/04/img_7260.jpg"
                    alt="Golden Temple Amritsar Tour" />
                <div class="card-bottom-overlay">
                    <div class="card-name-overlay">AMRITSAR</div>
                    <a class="whatsapp-chat-btn" href="https://wa.me/919646464646?text=Hi" target="_blank" rel="noopener">
                        <span class="whatsapp-icon"><i class="fab fa-whatsapp"></i></span> Chat Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-section">

    <div class="more-divider">
        <span>Stories</span>
    </div>

    <h2 class="attractions-heading">OUR STORIES</h2>

    <div class="row g-4">

        <!-- Story 1 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="https://www.instagram.com/reel/DSB_Bi7kgLO/?igsh=MWd3aXNobGdjeDVibg==" target="_blank"
                rel="noopener" class="card attraction-card">

                <video class="story-video" muted autoplay loop playsinline>
                    <source src="<?php echo get_stylesheet_directory_uri(); ?>/assets/videos/Reel.mp4" type="video/mp4">
                </video>

                <div class="card-bottom-overlay">

                </div>
            </a>
        </div>

        <!-- Story 2 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="https://www.instagram.com/p/DSkX_Ycj2Rc/?igsh=MXY4MmhyeGd2YWh4MA==" target="_blank" rel="noopener"
                class="card attraction-card">

                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/post1.png"
                    alt="Mittal Travels Instagram Post" />

                <div class="card-bottom-overlay">

                </div>
            </a>
        </div>

        <!-- Story 3 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="https://www.instagram.com/p/DRMDd2Xj-TH/?img_index=2&igsh=MTUxaHJ5YXVsc3gwZQ==" target="_blank"
                rel="noopener" class="card attraction-card">

                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/post2.png"
                    alt="Urbania Travel Reel" />

                <div class="card-bottom-overlay">

                </div>
            </a>
        </div>

        <!-- Story 4 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="https://www.instagram.com/p/DRMDd2Xj-TH/?igsh=MTUxaHJ5YXVsc3gwZQ==" target="_blank" rel="noopener"
                class="card attraction-card">

                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/post3.png"
                    alt="Mittal Travels Instagram Story" />

                <div class="card-bottom-overlay">

                </div>
            </a>
        </div>

    </div>
</section>


<div class="mittal-sticky-banner">
    <div class="banner-profile">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/mittal.png"
            alt="Mittal Travels Agency Logo" />
        <div>
            <div class="banner-company">MITTAL TRAVELS</div>
            <span class="banner-role">Car Rental Experts</span>
        </div>
    </div>
    <div class="banner-desc">
        Propelling your journey forward with our passionate and expert service.
    </div>
    <a href="tel:9646464646" class="banner-call"
        onclick="gtag_report_conversion('tel:9646464646')">
        <span class="shake-icon">&#128222;</span> Book Now : 919646464646
    </a>

</div>

<section class="urbania-spotlight mt-5">
    <span class="d-block text-center text-muted h5">Plan your trip with Urbania</span>
    <h2 class="urbania-headline">Enjoyable & Effortless Car Rental</h2>

    <div class="urbania-steps">
        <div class="urbania-step">
            <div class="urbania-ico-bg">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/image1.png" alt="Luggage Icon"
                    class="urbania-step-icon" />
            </div>
            <h3 class="urbania-step-title">Pack Your Luggage</h3>
            <p class="urbania-step-desc">Prepare for your next adventure with comfort and extra space.</p>
        </div>
        <div class="urbania-step">
            <div class="urbania-ico-bg">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/image2.png"
                    alt="Operator Contact Icon" class="urbania-step-icon" />
            </div>
            <h3 class="urbania-step-title">Contact Operator</h3>
            <p class="urbania-step-desc">Let our staff guide you and make your journey hassle-free.</p>
        </div>
        <div class="urbania-step">
            <div class="urbania-ico-bg">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/image3.png"
                    alt="Driving Wheel Icon" class="urbania-step-icon pt-3" />
            </div>
            <h3 class="urbania-step-title pt-1">Let Us Drive</h3>
            <p class="urbania-step-desc">Enjoy the trip—sit back, relax, and reach your destination safely.</p>
        </div>
    </div>
</section>

<a href="https://wa.me/919646464646?text=Hi"
    target="_blank"
    rel="noopener"
    class="whatsapp-fixed-btn"
    onclick="gtag_report_conversion('https://wa.me/919646464646')">
    <span class="whatsapp-icon"><i class="fab fa-whatsapp" style="font-size:24px;"></i></span>
    Chat Now
</a>



<script>
    function scrollToBookingSection() {
        const target = document.getElementById('bookingScrollTarget');
        if (!target) return;

        const offset = 120; // header spacing
        const top =
            target.getBoundingClientRect().top +
            window.pageYOffset -
            offset;

        window.scrollTo({
            top: top,
            behavior: 'smooth'
        });
    }
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const container = document.querySelector('.attraction-swiper');
        if (!container) return;

        const originalHTML = container.innerHTML;
        let swiperInstance = null;

        function enableMobileSwiper() {
            if (swiperInstance) return;

            container.classList.remove('row', 'g-4');
            container.classList.add('swiper');

            const slides = [...container.children];
            const wrapper = document.createElement('div');
            wrapper.className = 'swiper-wrapper';

            slides.forEach(slide => {
                slide.classList.remove('col-sm-6', 'col-md-4', 'col-lg-3');
                slide.classList.add('swiper-slide');
                wrapper.appendChild(slide);
            });

            container.innerHTML = '';
            container.appendChild(wrapper);

            swiperInstance = new Swiper(container, {
                slidesPerView: 1.3, // ✅ FIX: keeps right card visible
                centeredSlides: true,
                spaceBetween: 12,
                loop: false, // ✅ FIX: stops restart/jump issue
                rewind: true,
                speed: 600,
                grabCursor: true,
                resistance: true,
                resistanceRatio: 0.85,

                autoplay: {
                    delay: 2800,
                    disableOnInteraction: false
                }
            });
        }

        function disableMobileSwiper() {
            if (!swiperInstance) return;

            swiperInstance.destroy(true, true);
            swiperInstance = null;

            container.className = 'row g-4 attraction-swiper';
            container.innerHTML = originalHTML;
        }

        function handleResize() {
            if (window.innerWidth <= 768) {
                enableMobileSwiper();
            } else {
                disableMobileSwiper();
            }
        }

        handleResize();
        window.addEventListener('resize', handleResize);

    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const form = document.getElementById("booking-form");

        form.addEventListener("submit", function(e) {
            e.preventDefault();

            const formData = new FormData(form);

            // ✅ Show loading (optional)
            document.getElementById("submit-btn").innerText = "Submitting...";

            fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {

                    if (data.success) {

                        // ✅ Redirect after successful submission
                        window.location.href = data.data.redirect;

                    } else {

                        alert(data.data);
                        document.getElementById("submit-btn").innerText = "Confirm Booking";

                    }

                })
                .catch(() => {
                    alert("Something went wrong. Please try again.");
                    document.getElementById("submit-btn").innerText = "Confirm Booking";
                });

        });

    });
</script>



<?php get_footer(); // Includes footer.php 
?>