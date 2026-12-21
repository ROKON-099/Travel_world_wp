<?php get_header(); ?>


    
<!-- About Hero Banner Section -->
<section class="common-banner overflow-hidden">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about/about.png" alt="About Us" class="w-100 h-100 object-fit-cover">
</section>


<!-- Who We Are & Our Mission Section -->
<section class="about-info-section py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            
            <!-- Left Text Content -->
            <div class="col-12 col-lg-6">
                <!-- Who We Are -->
                <div class="mb-4 pb-2">
                    <h2 class="about-heading fw-semibold mb-3">
                        Who <span class="highlight-text">We Are?</span>
                    </h2>
                    <p class="about-desc mb-0">
                        We're all about creating unforgettable experiences for our guests. Our journey began with a simple passion for exploring the beauty of the World.
                    </p>
                </div>

                <!-- Our Mission -->
                <div>
                    <h2 class="about-heading fw-semibold mb-3">
                        Our <span class="highlight-text">Mission</span>
                    </h2>
                    <p class="about-desc mb-0">
                        We believe that travel is not just about visiting new places, but about immersing yourself in new cultures, connecting with nature, and making memories that last a lifetime.
                    </p>
                </div>
            </div>

            <!-- Right Image -->
            <div class="col-12 col-lg-6 text-center text-lg-end">
                <div class="about-img-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about/mission.png" alt="Our Mission" class="img-fluid rounded-3">
                </div>
            </div>

        </div>
    </div>
</section>





<?php get_template_part( 'template-parts/home/service' ); ?>
<?php get_template_part( 'template-parts/home/newsletter' ); ?>
<?php get_footer(); ?>