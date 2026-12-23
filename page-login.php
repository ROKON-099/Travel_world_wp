<?php get_header(); ?>

<!-- মেইন র‍্যাপার -->
<div class="tw-login-wrapper position-relative py-5 bg-white">
    
    <!-- Bootstrap Container (হেডারের সাথে ১০০% অ্যালাইনড) -->
    <div class="container">
        <section class="tw-login-section">
            <div class="tw-login-card">
                <div class="row g-0">
                    
                    <!-- বাম পাশের ইমেজ কলাম -->
                    <div class="col-lg-6 tw-login-left">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Login/login-banner.png" alt="Travel World" class="w-100 h-100 object-fit-cover">
                    </div>

                    <!-- ডান পাশের ফর্ম কলাম -->
                    <div class="col-lg-6 tw-login-right position-relative d-flex flex-column justify-content-center p-4 p-md-5">
                        
                        <div class="text-center mb-4">
                            <div class="tw-welcome-wrapper d-inline-block position-relative">
                                <h1 class="tw-welcome-title mb-0">Welcome</h1>
                                
                                <!-- একসাথে করা প্লেন ও ডটেড লাইন ইমেজ -->
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Login/airplane.png" alt="Plane Path" class="tw-plane-combined-img d-none d-md-block">
                            </div>
                            <p class="text-muted small mt-1">Login with Email</p>
                        </div>

                        <!-- লগইন এরর মেসেজ -->
                        <?php if ( isset( $_GET['login'] ) && $_GET['login'] == 'failed' ) : ?>
                            <div class="alert alert-danger py-2 small text-center">
                                ইউজারনেম বা পাসওয়ার্ড ভুল হয়েছে। আবার চেষ্টা করুন।
                            </div>
                        <?php endif; ?>

                        <!-- কাস্টম WordPress লগইন ফর্ম -->
                        <form name="loginform" id="loginform" action="<?php echo esc_url( site_url( 'wp-login.php', 'login_post' ) ); ?>" method="post">
                            <div class="mb-3">
                                <input type="text" name="log" id="user_login" class="form-control tw-input" placeholder="Enter Email or Username" required>
                            </div>

                            <div class="mb-2">
                                <input type="password" name="pwd" id="user_pass" class="form-control tw-input" placeholder="Enter Password" required>
                            </div>

                            <div class="text-end mb-4">
                                <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="tw-forgot-link">Forgot your password?</a>
                            </div>

                            <div class="d-grid mb-4">
                                <button type="submit" name="wp-submit" id="wp-submit" class="btn tw-login-btn">LOGIN</button>
                                <input type="hidden" name="redirect_to" value="<?php echo esc_url( home_url() ); ?>">
                            </div>
                        </form>

                        <!-- OR ডিভাইডার -->
                        <div class="tw-divider text-center my-3">
                            <span>OR</span>
                        </div>

                        <!-- সোশ্যাল বাটন -->
                        <div class="d-flex justify-content-center gap-3 mb-4">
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
                            Don't have account? <a href="<?php echo esc_url( home_url('/register/') ); ?>" class="tw-register-link">Register Now</a>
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
