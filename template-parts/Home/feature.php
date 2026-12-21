<?php
/**
 * Template part for displaying the Featured Tours section
 */
?>

<section class="featured-tours-section bg-white py-5">
    <div class="container">
        
        <!-- Section Header -->
        <div class="mb-4 text-start">
            <span class="featured-badge d-inline-block rounded-pill px-3 py-1 mb-2">Explore</span>
            <h2 class="featured-title fw-semibold mb-0">Our featured tours</h2>
        </div>

        <!-- Staggered Bento/Masonry Grid -->
        <div class="row g-3">
            
            <!-- Column 1: London (Top) + UAE (Bottom) -->
            <div class="col-lg-3 col-md-6 d-flex flex-column gap-3">
                <a href="#" class="tour-card tour-h-md rounded-3 overflow-hidden d-block">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Feature/tour-london 1.png' ); ?>" alt="Big Ben London" class="w-100 h-100 object-fit-cover" loading="lazy">
                </a>

                <a href="#" class="tour-card tour-h-md rounded-3 overflow-hidden d-block">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Feature/tour-uae.png' ); ?>" alt="Dubai UAE" class="w-100 h-100 object-fit-cover" loading="lazy">
                </a>
            </div>

            <!-- Column 2: Indonesia (Taller Top) + Thailand (Shorter Bottom) -->
            <div class="col-lg-3 col-md-6 d-flex flex-column gap-3">
                <a href="#" class="tour-card tour-h-lg rounded-3 overflow-hidden d-block">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Feature/tour-indonesia.png' ); ?>" alt="Bali Indonesia" class="w-100 h-100 object-fit-cover" loading="lazy">
                </a>

                <a href="#" class="tour-card tour-h-sm rounded-3 overflow-hidden d-block">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Feature/tour-thailand.png' ); ?>" alt="Phetchabun Thailand" class="w-100 h-100 object-fit-cover" loading="lazy">
                </a>
            </div>

            <!-- Column 3 (Wide 50%): Australia (Full Top) + France & China (Split Bottom) -->
            <div class="col-lg-6 col-md-12 d-flex flex-column gap-3">
                <!-- Wide Top Card -->
                <a href="#" class="tour-card tour-h-md rounded-3 overflow-hidden d-block">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Feature/tour-austrelia.png' ); ?>" alt="Sydney Australia" class="w-100 h-100 object-fit-cover" loading="lazy">
                </a>

                <!-- Two Bottom Cards -->
                <div class="row g-3">
                    <div class="col-sm-6">
                        <a href="#" class="tour-card tour-h-md rounded-3 overflow-hidden d-block">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Feature/tour-france.png' ); ?>" alt="Paris France" class="w-100 h-100 object-fit-cover" loading="lazy">
                        </a>
                    </div>

                    <div class="col-sm-6">
                        <a href="#" class="tour-card tour-h-md rounded-3 overflow-hidden d-block">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Feature/tour-china.png' ); ?>" alt="Wuxi China" class="w-100 h-100 object-fit-cover" loading="lazy">
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
