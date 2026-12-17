<footer class="footer footer-one bg-black text-white py-5">
    <div class="footer-top">
        <div class="container">
            <div class="row row-gap-4">
                <div class="col-lg-4">
                    <div class="footer-about">
                        <div class="footer-logo">
                            <h3 style="
                                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                font-size: 40px;
                                font-weight: 800;
                                color: #0d47a1;
                                text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
                            ">
                                Exam<span style="color: #ff6f00; font-style: italic;">Yoddha</span>
                            </h3>
                        </div>
                        <p class="mt-3">Your ultimate online mock test and practice platform for competitive exams, academic tests, and professional certifications.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-widget footer-menu">
                        <h5 class="footer-title text-white">Quick Links</h5>
                        <ul class="list-unstyled">
                            <li><a href="index.php" class="nav-link-custom">Home</a></li>
                            <li><a href="tests.php" class="nav-link-custom">Tests</a></li>
                            <li><a href="user_performance.php" class="nav-link-custom">My Stats</a></li>
                            <?php if (!isset($_SESSION['u_id'])): ?>
                                <li><a href="login.php" class="nav-link-custom">Sign In</a></li>
                                <li><a href="register.php" class="nav-link-custom">Register</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-widget footer-contact">
                        <h5 class="footer-title text-white">Contact Us</h5>
                        <div class="contact-info">
                            <p><i class="fas fa-envelope me-2"></i> support@examyoddha.com</p>
                            <p><i class="fas fa-phone me-2"></i> +91 XXX XXX XXXX</p>
                            <div class="social-links mt-3">
                                <a href="#" class="nav-link-custom d-inline-block me-3"><i class="fab fa-facebook"></i></a>
                                <a href="#" class="nav-link-custom d-inline-block me-3"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="nav-link-custom d-inline-block me-3"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="nav-link-custom d-inline-block"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom mt-4 pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-md-0">© <?php echo date('Y'); ?> ExamYoddha. All rights reserved.</p>
                </div>
                <div class="col-md-6">
                    <ul class="list-inline mb-0 text-center text-md-end">
                        <li class="list-inline-item"><a href="privacy-policy.php" class="nav-link-custom">Privacy Policy</a></li>
                        <li class="list-inline-item"><a href="terms.php" class="nav-link-custom">Terms of Use</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
.footer-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.footer .nav-link-custom {
    color: rgba(255,255,255,0.8);
    padding: 0.5rem 0;
    display: block;
    transition: all 0.3s ease;
}

.footer .nav-link-custom:hover {
    color: #ffc107;
    text-decoration: none;
    background-color: transparent;
}

.footer-bottom {
    font-size: 0.9rem;
}

.social-links a {
    padding: 0.5rem;
    font-size: 1.2rem;
}

.social-links a:hover {
    color: #ffc107;
}

.contact-info p {
    color: rgba(255,255,255,0.8);
    margin-bottom: 0.5rem;
}
</style>