<?php
/**
 * Template part for displaying the Services section
 */
?>

<section class="services-section bg-white py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            
            <!-- Left Heading Column -->
            <div class="col-lg-3 col-md-12 text-start">
                <span class="services-subtitle d-block mb-2">What we serve</span>
                <h2 class="services-title fw-semibold mb-0">We offer our best services</h2>
            </div>

            <!-- Right 3 Service Cards -->
            <div class="col-lg-9 col-md-12">
                <div class="row g-4">
                    
                    <!-- Card 1 -->
                    <div class="col-md-4">
                        <div class="service-card h-100 p-4 rounded-3 bg-white text-start">
                            <div class="service-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-4">
                                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Logo/weather.svg' ); ?>" alt="Calculate Weather" width="50" height="50">
                            </div>
                            <h5 class="service-card-title fw-medium mb-2">Calculate Weather</h5>
                            <p class="service-card-text text-muted mb-0">
                                Lorem ipsum dolor sit amet, adipisicing elit.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <div class="service-card h-100 p-4 rounded-3 bg-white text-start">
                            <div class="service-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-4">
                                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Logo/tour guide.svg' ); ?>" alt="Best Tour Guide" width="50" height="50">
                            </div>
                            <h5 class="service-card-title fw-medium mb-2">Best Tour Guide</h5>
                            <p class="service-card-text text-muted mb-0">
                                Lorem ipsum dolor sit amet, adipisicing elit.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-4">
                        <div class="service-card h-100 p-4 rounded-3 bg-white text-start">
                            <div class="service-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-4">
                                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Logo/customization.svg' ); ?>" alt="Customization" width="50" height="50">
                            </div>
                            <h5 class="service-card-title fw-medium mb-2">Customization</h5>
                            <p class="service-card-text text-muted mb-0">
                                Lorem ipsum dolor sit amet, adipisicing elit.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
