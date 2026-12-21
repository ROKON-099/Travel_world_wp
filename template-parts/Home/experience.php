<?php
/**
 * Template part for displaying the Experience section
 */
?>

<section class="experience-section bg-white py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            
            <!-- Left Content & Stats Column -->
            <div class="col-lg-6 col-md-12 text-start">
                <span class="experience-badge d-inline-block rounded-pill px-3 py-1 mb-3">Experience</span>
                <h2 class="experience-title fw-medium mb-3">
                    With our all experience <br class="d-none d-sm-inline"> we will serve you
                </h2>
                <p class="experience-desc text-muted mb-4">
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. <br class="d-none d-md-inline">
                    Quas aliquam, hic tempora inventore suscipit unde.
                </p>

                <!-- 3 Orange Counter Boxes -->
                <div class="d-flex flex-wrap gap-4 pt-2">
                    
                    <!-- Stat 1 -->
                    <div class="stat-item text-center">
                        <div class="stat-box rounded-3 d-flex align-items-center justify-content-center text-white fw-semibold mx-auto mb-2">
                            12k+
                        </div>
                        <span class="stat-label text-muted d-block">Successful trip</span>
                    </div>

                    <!-- Stat 2 -->
                    <div class="stat-item text-center">
                        <div class="stat-box rounded-3 d-flex align-items-center justify-content-center text-white fw-semibold mx-auto mb-2">
                            2k+
                        </div>
                        <span class="stat-label text-muted d-block">Regular clients</span>
                    </div>

                    <!-- Stat 3 -->
                    <div class="stat-item text-center">
                        <div class="stat-box rounded-3 d-flex align-items-center justify-content-center text-white fw-semibold mx-auto mb-2">
                            15
                        </div>
                        <span class="stat-label text-muted d-block">Year experience</span>
                    </div>

                </div>
            </div>

            <!-- Right Illustration Column -->
            <div class="col-lg-6 col-md-12 text-center">
                <div class="experience-img-wrap">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/experience 1.png' ); ?>" alt="Travel Experience" class="img-fluid" loading="lazy">
                </div>
            </div>

        </div>
    </div>
</section>
