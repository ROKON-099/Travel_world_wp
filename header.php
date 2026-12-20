<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header bg-white py-3">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            
            <!-- Left: Logo -->
            <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Logo/logo 1.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="45">
                <?php endif; ?>
            </a>

            <!-- Mobile Menu Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#travelworldNavbar" aria-controls="travelworldNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Right: Static Navigation Links & Auth Buttons -->
            <div class="collapse navbar-collapse" id="travelworldNavbar">
                
                <!-- Static Nav Links -->
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-4 mb-3 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo is_front_page() ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo is_page( 'about' ) ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo is_page( 'tours' ) ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/tours' ) ); ?>">Tours</a>
                    </li>
                </ul>

                <!-- Static Login & Register Buttons -->
                <div class="d-flex align-items-center gap-3 ms-lg-5">
                    <a href="<?php echo esc_url( home_url( '/login' ) ); ?>" class="btn-login fw-semibold text-dark text-decoration-none">
                        Login
                    </a>
                    <a href="<?php echo esc_url( home_url( '/register' ) ); ?>" class="btn btn-register rounded-pill px-4 py-2 fw-semibold text-white">
                        Register
                    </a>
                </div>

            </div>

        </div>
    </nav>
</header>
