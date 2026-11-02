<!-- ======== FOOTER ======== -->
<footer class="footer">
    <div class="container">
        <div class="row gy-5">

            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-logo">
                    <img src="images/logo.png" alt="Wax Pro Logo" class="footer-logo-img"
                         onerror="this.style.display='none';">
                    <span>Wax <span class="red-text">Pro</span></span>
                </div>
                <p class="footer-description">
                    مغسلة واكس برو للسيارات المتنقلة في الجبيل الصناعية. نقدم خدمات غسيل وتلميع للسيارات في موقعك مباشرة.
                </p>
                <p class="footer-description" style="font-size:0.82rem;color:rgba(255,255,255,0.35);">
                    <i class="bi bi-mortarboard-fill me-1"></i>
                    موقع تدريبي — مادة تقنيات الأنترنت المتقدمة — الكلية التقنية
                </p>
                <div class="footer-social">
                    <a href="https://wa.me/966537654402" target="_blank" class="social-btn"
                       title="واتساب" aria-label="واتساب">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">روابط سريعة</h6>
                <ul class="footer-links">
                    <li><a href="index.php">الصفحة الرئيسية</a></li>
                    <li><a href="services.php">خدماتنا والباقات</a></li>
                    <li><a href="booking.php">احجز موعداً</a></li>
                    <li><a href="contact.php">تواصل معنا</a></li>
                    <li><a href="student.php">بيانات المتدرب</a></li>
                </ul>
            </div>

            <!-- Services Links -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading">خدماتنا</h6>
                <ul class="footer-links">
                    <li><a href="services.php">غسيل عادي - خارجي (من 30 ر.س)</a></li>
                    <li><a href="services.php">عادي - داخلي وخارجي (من 45 ر.س)</a></li>
                    <li><a href="services.php">VIP - خارجي (من 45 ر.س)</a></li>
                    <li><a href="services.php">VIP - داخلي وخارجي (من 65 ر.س)</a></li>
                    <li><a href="services.php">خدمات إضافية</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading">تواصل معنا</h6>

                <div class="footer-contact-item">
                    <div class="footer-contact-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div class="footer-contact-text">
                        <strong>الهاتف</strong>
                        <a href="tel:+966537654402" class="number-ltr"
                           style="color:rgba(255,255,255,0.55);">+966 537 654 402</a>
                    </div>
                </div>

                <div class="footer-contact-item">
                    <div class="footer-contact-icon" style="background:rgba(37,211,102,0.12);color:#25D366;border-color:rgba(37,211,102,0.2);">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div class="footer-contact-text">
                        <strong>واتساب</strong>
                        <a href="https://wa.me/966537654402" target="_blank" class="number-ltr"
                           style="color:#25D366;">+966 537 654 402</a>
                    </div>
                </div>

                <div class="footer-contact-item">
                    <div class="footer-contact-icon">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div class="footer-contact-text">
                        <strong>البريد الإلكتروني</strong>
                        <a href="mailto:info@waxpro.sa"
                           style="color:rgba(255,255,255,0.55);">info@waxpro.sa</a>
                    </div>
                </div>

                <div class="footer-contact-item">
                    <div class="footer-contact-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div class="footer-contact-text">
                        <strong>نطاق الخدمة</strong>
                        <span>الجبيل الصناعية وضواحيها — خدمة متنقلة</span>
                    </div>
                </div>

            </div>

        </div><!-- end row -->
    </div><!-- end container -->

    <!-- Footer Bottom Bar -->
    <div class="footer-bottom">
        <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2">
            <p>
                &copy; <?php echo date('Y'); ?>
                <span class="red-text">واكس برو</span>
                — الجبيل الصناعية
            </p>
            <p>
                مشروع طالب دبلوم — الكلية التقنية بالسعودية 🇸🇦
            </p>
        </div>
    </div>

</footer>
<!-- ======== END FOOTER ======== -->

<!-- Scroll-to-top button -->
<button id="scrollTopBtn" title="العودة للأعلى" aria-label="العودة للأعلى">
    <i class="bi bi-chevron-up"></i>
</button>

<!-- Bootstrap 5 JS Bundle (Popper included) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>

<!-- Custom JS -->
<script src="<?php echo isset($basePath) ? $basePath : ''; ?>js/main.js"></script>

</body>
</html>
