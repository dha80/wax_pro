<?php
$pageTitle = 'الصفحة الرئيسية';
include 'includes/header.php';
?>

<!-- ===========================
     HERO SECTION
=========================== -->
<section class="hero-section" id="hero">
    <div class="hero-bg"></div>
    <div class="hero-particles"></div>

    <div class="hero-content container">

        <!-- Hero Logo -->
        <img src="images/logo.png" alt="Wax Pro Logo" class="hero-logo"
             onerror="this.style.display='none';">

        <div class="hero-badge">
            <i class="bi bi-geo-alt-fill me-1"></i>
            خدمة متنقلة في الجبيل الصناعية
        </div>

        <h1 class="hero-title">
            <span class="red-text">Wax Pro</span><br>
            مغسلة واكس برو
        </h1>

        <p class="hero-subtitle">للسيارات المتنقلة</p>

        <p class="hero-tagline">
            <strong>نأتي إليك أينما كنت</strong> —
            في الجبيل الصناعية
        </p>

        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="booking.php" class="btn-hero-primary">
                <i class="bi bi-calendar-check-fill"></i>
                احجز الآن
            </a>
            <a href="services.php" class="btn-hero-secondary">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                خدماتنا
            </a>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat-num" data-count="4" data-suffix="">4</span>
                <span class="hero-stat-label">باقات غسيل</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num" data-count="8" data-suffix="+">8+</span>
                <span class="hero-stat-label">خدمات إضافية</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num" data-count="30" data-suffix=" ر.س">30 ر.س</span>
                <span class="hero-stat-label">يبدأ من</span>
            </div>
        </div>
    </div>

    <div class="scroll-indicator">
        <i class="bi bi-chevron-double-down"></i>
    </div>
</section>

<!-- ===========================
     FEATURES SECTION
=========================== -->
<section class="features-section" id="features">
    <div class="container">

        <div class="section-header fade-up">
            <span class="section-badge">لماذا واكس برو؟</span>
            <h2 class="section-title">مميزاتنا التي تجعلنا <span class="accent">الأفضل</span></h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">نقدم تجربة غسيل سيارة لا مثيل لها مع الراحة والاحترافية</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h4>نأتي إليك</h4>
                    <p>لا تحتاج إلى مغادرة منزلك أو مكتبك. فريقنا المتنقل يصل إليك في أي مكان داخل نطاق الخدمة.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-droplet-half"></i>
                    </div>
                    <h4>توفير الماء</h4>
                    <p>نستخدم تقنيات حديثة وصديقة للبيئة تقلص استهلاك الماء بنسبة تصل إلى 90% دون المساس بجودة النظافة.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <h4>سرعة الخدمة</h4>
                    <p>نُنجز الخدمة بأقل من ساعة لتعود سيارتك لامعة ونظيفة دون تضييع وقتك الثمين.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check-fill"></i>
                    </div>
                    <h4>منتجات آمنة</h4>
                    <p>نستخدم منتجات تنظيف عالمية مرخصة وآمنة تماماً على طلاء سيارتك وتحافظ على لمعانها.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <h4>جودة مضمونة</h4>
                    <p>فريق محترف مدرب على أعلى معايير الجودة. غير راضٍ؟ نعيد الخدمة مجاناً حتى تُرضيك.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-calendar2-check-fill"></i>
                    </div>
                    <h4>حجز سهل وسريع</h4>
                    <p>احجز موعدك في دقيقة واحدة عبر واتساب دون تعقيدات، وتأكيد فوري من فريقنا.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ===========================
     SERVICES PREVIEW
=========================== -->
<section class="services-preview" id="services-preview">
    <div class="container">

        <div class="section-header fade-up">
            <span class="section-badge">باقاتنا</span>
            <h2 class="section-title">خدمات <span class="accent">تناسب</span> جميع الاحتياجات</h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">أربع باقات تناسب جميع الاحتياجات + خدمات إضافية</p>
        </div>

        <div class="row g-4">

            <!-- 1 -->
            <div class="col-lg-3 col-md-6 fade-up">
                <div class="service-preview-card">
                    <div class="service-preview-img bg-eco">🚿</div>
                    <div class="service-preview-body">
                        <h5>غسيل عادي - خارجي</h5>
                        <p>غسيل خارجي بالشامبو + تلميع الكفرات</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="service-price-badge">من 30 ر.س</span>
                            <a href="booking.php?package=basic-ext" class="btn btn-sm btn-primary-custom">
                                احجز <i class="bi bi-arrow-left ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2 -->
            <div class="col-lg-3 col-md-6 fade-up">
                <div class="service-preview-card">
                    <div class="service-preview-img bg-mid">🧽</div>
                    <div class="service-preview-body">
                        <h5>عادي - داخلي وخارجي</h5>
                        <p>غسيل شامل + كنس داخلي + تلميع الديكور</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="service-price-badge">من 45 ر.س</span>
                            <a href="booking.php?package=basic-full" class="btn btn-sm btn-primary-custom">
                                احجز <i class="bi bi-arrow-left ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3 -->
            <div class="col-lg-3 col-md-6 fade-up">
                <div class="service-preview-card">
                    <div class="service-preview-img bg-mid">✨</div>
                    <div class="service-preview-body">
                        <h5>VIP - خارجي</h5>
                        <p>غسيل + طبقة واكس + إزالة شوائب المقدمة</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="service-price-badge">من 45 ر.س</span>
                            <a href="booking.php?package=vip-ext" class="btn btn-sm btn-primary-custom">
                                احجز <i class="bi bi-arrow-left ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4 -->
            <div class="col-lg-3 col-md-6 fade-up">
                <div class="service-preview-card">
                    <div class="service-preview-img bg-prem">👑</div>
                    <div class="service-preview-body">
                        <h5>VIP - داخلي وخارجي</h5>
                        <p>الباقة الشاملة مع واكس وتعطير ونظافة كاملة</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="service-price-badge">من 65 ر.س</span>
                            <a href="booking.php?package=vip-full" class="btn btn-sm btn-primary-custom">
                                احجز <i class="bi bi-arrow-left ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-5 fade-up">
            <a href="services.php" class="btn btn-primary-custom px-5 py-3">
                <i class="bi bi-grid-3x3-gap me-2"></i>
                عرض جميع الباقات والمقارنة
            </a>
        </div>

    </div>
</section>

<!-- ===========================
     TESTIMONIALS
=========================== -->
<section class="testimonials-section" id="testimonials">
    <div class="container position-relative" style="z-index:2;">

        <div class="section-header fade-up">
            <span class="section-badge" style="background:rgba(160,40,53,0.2);border-color:rgba(160,40,53,0.4);">آراء عملائنا</span>
            <h2 class="section-title">ماذا يقول <span class="accent">عملاؤنا؟</span></h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">آلاف العملاء السعداء يثقون في واكس برو</p>
        </div>

        <div class="row g-4">

            <!-- Review 1 -->
            <div class="col-lg-4 col-md-6 fade-up">
                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">
                        خدمة ممتازة بكل المقاييس! جاءوا في الموعد المحدد تماماً وغسلوا سيارتي وكأنها خرجت من المعرض. أنصح الجميع بواكس برو.
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">م</div>
                        <div>
                            <div class="testimonial-name">محمد العتيبي</div>
                            <div class="testimonial-location">
                                <i class="bi bi-geo-alt-fill me-1" style="color:var(--primary);font-size:0.75rem;"></i>
                                الجبيل الصناعية — VIP داخلي وخارجي
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="col-lg-4 col-md-6 fade-up">
                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">
                        مريحة جداً، ما احتجت أخرج من البيت! الفريق محترف ومؤدب والنتيجة أفضل من أي مغسلة ثابتة جربتها. سعر الباقة الاقتصادية يستاهل.
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">س</div>
                        <div>
                            <div class="testimonial-name">سارة الشمري</div>
                            <div class="testimonial-location">
                                <i class="bi bi-geo-alt-fill me-1" style="color:var(--primary);font-size:0.75rem;"></i>
                                الجبيل الصناعية — عادي داخلي وخارجي
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="col-lg-4 col-md-6 fade-up">
                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">
                        كريم واكس يدوم طويل وحماية الطلاء واضحة. عندي لاند كروزر وصعب أغسله بأي مكان، لكن واكس برو اشتغلوا عليه باحترافية عالية.
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">ع</div>
                        <div>
                            <div class="testimonial-name">عبدالله الدوسري</div>
                            <div class="testimonial-location">
                                <i class="bi bi-geo-alt-fill me-1" style="color:var(--primary);font-size:0.75rem;"></i>
                                الجبيل الصناعية — VIP داخلي وخارجي
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===========================
     CTA SECTION
=========================== -->
<section class="cta-section" id="cta">
    <div class="container position-relative" style="z-index:2;">
        <div class="row justify-content-center">
            <div class="col-lg-8 fade-up">
                <span class="section-badge" style="background:rgba(255,255,255,0.2);border-color:rgba(255,255,255,0.4);color:#fff;">
                    🎉 ابدأ الآن
                </span>
                <h2 class="section-title mt-3">جاهز لسيارة <span style="color:#fff3;">نظيفة ولامعة؟</span></h2>
                <p>لا تنتظر أكثر — احجز موعدك الآن عبر واتساب وسيصل فريقنا إليك خلال ساعات!</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="booking.php" class="btn-cta-white">
                        <i class="bi bi-calendar-check-fill"></i>
                        احجز موعدك الآن
                    </a>
                    <a href="https://wa.me/966537654402" target="_blank"
                       class="btn btn-whatsapp px-4 py-3 fs-6">
                        <i class="bi bi-whatsapp"></i>
                        تواصل عبر واتساب
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
