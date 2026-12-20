<section class="hero-banner py-5 bg-white position-relative w-100">
    <div class="container">
        <div class="row align-items-center gy-4">
            
            <!-- Left Column: Subtitle Badge, Heading & Description -->
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="d-inline-flex align-items-center gap-2 mb-3">
                        <span class="hero-badge badge rounded-pill fw-normal text-nowrap px-4 py-2">Know Before You Go</span>
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/banner/world 1.svg' ); ?>" alt="World" class="hero-globe-icon">
                    </div>

                    <h1 class="hero-title fw-semibold mb-4">
                        Traveling opens the door to creating <span class="text-highlight">memories</span>
                    </h1>

                    <p class="hero-desc text-secondary mb-0">
                        Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam ipsum nobis asperiores soluta voluptas quas voluptates. Molestiae tempora dignissimos, animi praesentium molestias perferendis porro expedita delectus. Soluta natus porro.
                    </p>
                </div>
            </div>

            <!-- Right Column: 3 Staggered Media Cards -->
            <div class="col-lg-6">
                <div class="row g-3">
                    
                    <!-- Card 1: Image -->
                    <div class="col-4">
                        <div class="hero-media-card rounded-4 overflow-hidden shadow-sm">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/banner/banner-1.png' ); ?>" alt="Mountain Traveler" class="w-100 h-100 object-fit-cover d-block">
                        </div>
                    </div>

                    <!-- Card 2: Image / Video (Staggered Down) -->
                    <div class="col-4 mt-4">
                        <div class="hero-media-card rounded-4 overflow-hidden shadow-sm position-relative">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/banner/video.png' ); ?>" alt="Coastal Castle" class="w-100 h-100 object-fit-cover d-block">
                        </div>
                    </div>

                    <!-- Card 3: Image (Staggered Further Down) -->
                    <div class="col-4 mt-5">
                        <div class="hero-media-card rounded-4 overflow-hidden shadow-sm">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/banner/banner-3.png' ); ?>" alt="Louvre Museum" class="w-100 h-100 object-fit-cover d-block">
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Bottom: Pill Search Bar -->
        <div class="row mt-5">
            <div class="col-lg-9">
                <form action="<?php echo esc_url( home_url( '/tours' ) ); ?>" method="get" class="hero-search-bar bg-white d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    
                    <!-- Location Field -->
                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                        <span class="search-icon d-inline-flex align-items-center"><i class="fa-solid fa-location-dot"></i></span>
                        <div class="w-100">
                            <label for="searchLocation" class="form-label search-label fw-semibold mb-0">Location</label>
                            <input type="text" id="searchLocation" name="location" class="form-control border-0 shadow-none bg-transparent p-0 search-input" placeholder="Where are you going?">
                        </div>
                    </div>

                    <div class="vr d-none d-md-block align-self-center search-divider"></div>

                    <!-- Distance Field -->
                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                        <span class="search-icon d-inline-flex align-items-center"><i class="fa-solid fa-route"></i></span>
                        <div class="w-100">
                            <label for="searchDistance" class="form-label search-label fw-semibold mb-0">Distance</label>
                            <input type="number" id="searchDistance" name="distance" class="form-control border-0 shadow-none bg-transparent p-0 search-input" placeholder="Distance k/m">
                        </div>
                    </div>

                    <div class="vr d-none d-md-block align-self-center search-divider"></div>

                    <!-- Max People Field -->
                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                        <span class="search-icon d-inline-flex align-items-center"><i class="fa-solid fa-user-group"></i></span>
                        <div class="w-100">
                            <label for="searchPeople" class="form-label search-label fw-semibold mb-0">Max People</label>
                            <input type="number" id="searchPeople" name="max_people" class="form-control border-0 shadow-none bg-transparent p-0 search-input" placeholder="0" min="1">
                        </div>
                    </div>

                    <!-- Orange Submit Button -->
                    <button type="submit" class="btn search-submit-btn text-white border-0 rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-label="Search Tours">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>

                </form>
            </div>
        </div>

    </div>
</section>
