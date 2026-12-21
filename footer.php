<footer id="colophon" class="site-footer bg-white pt-5 pb-4">
    <div class="container">
        <div class="row gy-4">
            
            <!-- Column 1: Logo, Description, Social Icons & Copyright -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php if ( has_custom_logo() ) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Logo/logo 1.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="45">
                        <?php endif; ?>
                    </a>
                </div>

                <p class="footer-desc text-muted mb-4">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Commodi, enim.
                </p>

                <!-- Static Social Links -->
                <div class="footer-socials d-flex align-items-center gap-3 mb-4">
                    <a href="https://youtube.com" target="_blank" rel="noopener" class="social-icon" aria-label="YouTube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                    <a href="https://twitter.com" target="_blank" rel="noopener" class="social-icon" aria-label="Twitter">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener" class="social-icon" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener" class="social-icon" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>

                <p class="footer-copyright text-muted mb-0">
                    &copy; <?php echo date( 'Y' ); ?> <span class="brand-credit">Vipin_uidesigns</span>. All Rights Reserved
                </p>
            </div>

            <!-- Column 2: Discover -->
            <div class="col-lg-2 col-md-6 offset-lg-1">
                <h5 class="footer-heading mb-3">Discover</h5>
                <ul class="list-unstyled footer-links d-flex flex-column gap-2">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/tours' ) ); ?>">Tours</a></li>
                </ul>
            </div>

            <!-- Column 3: Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading mb-3">Quick Links</h5>
                <ul class="list-unstyled footer-links d-flex flex-column gap-2">
                    <li><a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>">Gallery</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/login' ) ); ?>">Login</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/register' ) ); ?>">Register</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading mb-3">Contact</h5>
                <ul class="list-unstyled footer-contact d-flex flex-column gap-3">
                    <li class="d-flex align-items-start gap-2">
                        <i class="fa-solid fa-location-dot contact-icon mt-1"></i>
                        <span><strong>Address:</strong> Lorem</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="fa-regular fa-envelope contact-icon mt-1"></i>
                        <span><strong>Email:</strong> xyz@mail.com</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="fa-solid fa-phone contact-icon mt-1"></i>
                        <span><strong>Phone:</strong> 00022200222</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</footer>

<?php wp_footer(); ?>



</body>
</html>
