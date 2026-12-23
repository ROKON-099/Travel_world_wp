
<?php get_header(); ?>
<div class="tw-login-wrapper position-relative  bg-white">
    <div class="container">
        <section class="tw-login-section">
            <div class="tw-login-card">
                <div class="row g-0">
                    
                    <!-- বাম পাশের ইমেজ কলাম -->
                    <div class="col-lg-6 tw-login-left">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Login/login-banner.png" alt="Travel World" class="w-100 h-100 object-fit-cover">
                    </div>

                    <!-- ডান পাশের রেজিস্ট্রেশন ফর্ম কলাম -->
                    <div class="col-lg-6 tw-login-right position-relative d-flex flex-column justify-content-center p-4 p-md-5">
                        
                        <div class="text-center mb-4">
                            <div class="tw-welcome-wrapper d-inline-block position-relative">
                                <h1 class="tw-register-title mb-1">CREATE AN ACCOUNT</h1>
                                
                                <!-- একত্রিত প্লেন ও ডটেড লাইন ইমেজ -->
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Login/airplane.png" alt="Plane Path" class="tw-plane-combined-img  d-none d-md-block">
                            </div>
                            <p class="text-muted tw-terms-text mb-0">
                                By creating an account, you agree to our 
                                <a href="#" class="tw-register-link">Privacy policy</a> and 
                                <a href="#" class="tw-register-link">Terms of use</a>.
                            </p>
                        </div>

                        <!-- এরর মেসেজ (যদি থাকে) -->
                        <?php if ( ! empty( $register_error ) ) : ?>
                            <div class="alert alert-danger py-2 small text-center mx-auto" style="max-width: 380px;">
                                <?php echo esc_html( $register_error ); ?>
                            </div>
                        <?php endif; ?>

                        <!-- রেজিস্ট্রেশন ফর্ম -->
                        <form method="post" action="" class="tw-reg-form">
                            <?php wp_nonce_field( 'tw_register_action', 'tw_register_nonce' ); ?>
                            
                            <!-- First Name & Last Name পাশাপাশি -->
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <input type="text" name="first_name" class="form-control tw-input" placeholder="First Name" required>
                                </div>
                                <div class="col-6">
                                    <input type="text" name="last_name" class="form-control tw-input" placeholder="Last Name" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <input type="email" name="user_email" class="form-control tw-input" placeholder="Enter Email" required>
                            </div>

                            <div class="mb-3">
                                <input type="password" name="user_pass" class="form-control tw-input" placeholder="Enter Password" required>
                            </div>

                            <div class="mb-4">
                                <input type="tel" name="mobile_number" class="form-control tw-input" placeholder="Mobile Number" required>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn tw-login-btn">CREATE ACCOUNT</button>
                            </div>
                        </form>

                        <!-- OR ডিভাইডার -->
                        <div class="tw-divider text-center my-2">
                            <span>OR</span>
                        </div>

                        <!-- সোশ্যাল বাটন (Google অরিজিনাল ৪ কালার SVG সহ) -->
                        <div class="d-flex justify-content-center gap-3 mb-3">
                            <a href="#" class="tw-social-btn" aria-label="Google">
                                <svg width="18" height="18" viewBox="0 0 48 48">
                                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                                </svg>
                            </a>
                            <a href="#" class="tw-social-btn" aria-label="Facebook">
                                <i class="fa-brands fa-facebook text-primary fs-5"></i>
                            </a>
                            <a href="#" class="tw-social-btn" aria-label="Apple">
                                <i class="fa-brands fa-apple text-dark fs-5"></i>
                            </a>
                        </div>

                        <p class="text-center small text-muted mb-5">
                            Already have an account? <a href="<?php echo esc_url( home_url('/login/') ); ?>" class="tw-register-link">Login</a>
                        </p>

                        <!-- নিচের ল্যান্ডমার্ক ভেক্টর -->
                        <div class="tw-bottom-landmarks d-flex justify-content-between align-items-end">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Login/Mosque.svg" alt="Taj Mahal" class="tw-landmark-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Login/Mosque 2.svg" alt="Buildings" class="tw-landmark-img">
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php get_footer(); ?>

