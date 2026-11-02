<?php
$pageTitle = 'خدماتنا';
include 'includes/header.php';
?>

<!-- ===========================
     PAGE HEADER
=========================== -->
<section class="page-header">
    <div class="page-header-content container">
        <h1><span>خدماتنا</span> وأسعارنا</h1>
        <p style="color:rgba(255,255,255,0.55);margin-bottom:15px;">
            باقات غسيل وخدمات إضافية بأسعار تنافسية في الجبيل الصناعية
        </p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">خدماتنا</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ===========================
     MAIN PACKAGES
=========================== -->
<section class="packages-section" id="packages">
    <div class="container">

        <div class="section-header fade-up">
            <span class="section-badge">باقات الغسيل</span>
            <h2 class="section-title">باقات <span class="accent">الغسيل الأساسية</span></h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">اختر الباقة المناسبة لسيارتك وحجمها</p>
        </div>

        <div class="row g-4">

            <!-- ============= 1. غسيل عادي - خارجي ============= -->
            <div class="col-lg-6 fade-up">
                <div class="package-card">
                    <div class="package-header eco">
                        <div class="package-icon">🚿</div>
                        <div class="package-name">غسيل عادي</div>
                        <div class="package-subtype">خارجي فقط</div>
                        <div class="package-price-from">
                            يبدأ من <strong>30</strong> ر.س
                        </div>
                    </div>
                    <div class="package-body">
                        <h6 class="package-includes-title">يشمل:</h6>
                        <ul class="package-features">
                            <li><i class="bi bi-check-circle-fill check-icon"></i> غسيل خارجي بالشامبو</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> تلميع الكفرات</li>
                        </ul>

                        <h6 class="package-includes-title mt-3">الأسعار حسب الحجم:</h6>
                        <div class="price-tiers">
                            <div class="price-tier">
                                <span class="tier-label">صغير</span>
                                <span class="tier-price">30 ر.س</span>
                            </div>
                            <div class="price-tier">
                                <span class="tier-label">وسط</span>
                                <span class="tier-price">35 ر.س</span>
                            </div>
                            <div class="price-tier">
                                <span class="tier-label">كبير</span>
                                <span class="tier-price">40 ر.س</span>
                            </div>
                        </div>

                        <a href="booking.php?package=basic-ext" class="btn-package btn-package-outline mt-3">
                            <i class="bi bi-calendar-check me-2"></i> احجز الآن
                        </a>
                    </div>
                </div>
            </div>

            <!-- ============= 2. غسيل عادي - داخلي وخارجي ============= -->
            <div class="col-lg-6 fade-up">
                <div class="package-card">
                    <div class="package-header mid">
                        <div class="package-icon">🧽</div>
                        <div class="package-name">غسيل عادي</div>
                        <div class="package-subtype">داخلي وخارجي</div>
                        <div class="package-price-from">
                            يبدأ من <strong>45</strong> ر.س
                        </div>
                    </div>
                    <div class="package-body">
                        <h6 class="package-includes-title">يشمل:</h6>
                        <ul class="package-features">
                            <li><i class="bi bi-check-circle-fill check-icon"></i> غسيل خارجي بالشامبو</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> تلميع الكفرات</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> كنس السيارة من الداخل</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> تلميع الديكور</li>
                        </ul>

                        <h6 class="package-includes-title mt-3">الأسعار حسب الحجم:</h6>
                        <div class="price-tiers">
                            <div class="price-tier">
                                <span class="tier-label">صغير</span>
                                <span class="tier-price">45 ر.س</span>
                            </div>
                            <div class="price-tier">
                                <span class="tier-label">وسط</span>
                                <span class="tier-price">50 ر.س</span>
                            </div>
                            <div class="price-tier">
                                <span class="tier-label">كبير</span>
                                <span class="tier-price">55 ر.س</span>
                            </div>
                        </div>

                        <a href="booking.php?package=basic-full" class="btn-package btn-package-outline mt-3">
                            <i class="bi bi-calendar-check me-2"></i> احجز الآن
                        </a>
                    </div>
                </div>
            </div>

            <!-- ============= 3. غسيل VIP - خارجي ============= -->
            <div class="col-lg-6 fade-up">
                <div class="package-card">
                    <div class="package-badge-top">VIP</div>
                    <div class="package-header mid">
                        <div class="package-icon">✨</div>
                        <div class="package-name">غسيل VIP</div>
                        <div class="package-subtype">خارجي فقط</div>
                        <div class="package-price-from">
                            يبدأ من <strong>45</strong> ر.س
                        </div>
                    </div>
                    <div class="package-body">
                        <h6 class="package-includes-title">يشمل:</h6>
                        <ul class="package-features">
                            <li><i class="bi bi-check-circle-fill check-icon"></i> غسيل خارجي بالشامبو</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> طبقة الواكس</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> تلميع الكفرات</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> إزالة الشوائب من مقدمة السيارة</li>
                        </ul>

                        <h6 class="package-includes-title mt-3">الأسعار حسب الحجم:</h6>
                        <div class="price-tiers">
                            <div class="price-tier">
                                <span class="tier-label">صغير</span>
                                <span class="tier-price">45 ر.س</span>
                            </div>
                            <div class="price-tier">
                                <span class="tier-label">وسط</span>
                                <span class="tier-price">50 ر.س</span>
                            </div>
                            <div class="price-tier">
                                <span class="tier-label">كبير</span>
                                <span class="tier-price">60 ر.س</span>
                            </div>
                        </div>

                        <a href="booking.php?package=vip-ext" class="btn-package btn-package-outline mt-3">
                            <i class="bi bi-calendar-check me-2"></i> احجز الآن
                        </a>
                    </div>
                </div>
            </div>

            <!-- ============= 4. غسيل VIP - داخلي وخارجي ============= -->
            <div class="col-lg-6 fade-up">
                <div class="package-card featured">
                    <div class="package-badge-top">الأكثر طلباً ★</div>
                    <div class="package-header prem">
                        <div class="package-icon">👑</div>
                        <div class="package-name">غسيل VIP</div>
                        <div class="package-subtype">داخلي وخارجي</div>
                        <div class="package-price-from">
                            يبدأ من <strong>65</strong> ر.س
                        </div>
                    </div>
                    <div class="package-body">
                        <h6 class="package-includes-title">يشمل:</h6>
                        <ul class="package-features">
                            <li><i class="bi bi-check-circle-fill check-icon"></i> غسيل خارجي بالشامبو</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> إزالة الشوائب من مقدمة السيارة</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> طبقة الواكس</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> تلميع الكفرات</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> كنس السيارة من الداخل</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> تلميع الديكورات</li>
                            <li><i class="bi bi-check-circle-fill check-icon"></i> تعطير السيارة</li>
                        </ul>

                        <h6 class="package-includes-title mt-3">الأسعار حسب الحجم:</h6>
                        <div class="price-tiers">
                            <div class="price-tier">
                                <span class="tier-label">صغير</span>
                                <span class="tier-price">65 ر.س</span>
                            </div>
                            <div class="price-tier">
                                <span class="tier-label">وسط</span>
                                <span class="tier-price">70 ر.س</span>
                            </div>
                            <div class="price-tier">
                                <span class="tier-label">كبير</span>
                                <span class="tier-price">75 ر.س</span>
                            </div>
                        </div>

                        <a href="booking.php?package=vip-full" class="btn-package btn-package-solid mt-3">
                            <i class="bi bi-calendar-check me-2"></i> احجز الآن
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ===========================
     ADDITIONAL SERVICES
=========================== -->
<section class="extras-section">
    <div class="container">

        <div class="section-header fade-up">
            <span class="section-badge">خدمات إضافية</span>
            <h2 class="section-title">خدمات <span class="accent">إضافية</span> متميزة</h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">أضف خدمات إضافية لتجربة كاملة لسيارتك</p>
        </div>

        <div class="row g-3">

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="extra-card">
                    <div class="extra-icon"><i class="bi bi-stars"></i></div>
                    <h5>تنظيف ديكورات</h5>
                    <div class="extra-tiers">
                        <div><span>صغير</span><strong>30 ر.س</strong></div>
                        <div><span>كبير</span><strong>40 ر.س</strong></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="extra-card">
                    <div class="extra-icon"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                    <h5>تنظيف اسيات مخمل</h5>
                    <div class="extra-tiers">
                        <div><span>السعر الأساسي</span><strong>100 ر.س</strong></div>
                        <div><span>مع السيت الثالث</span><strong>150 ر.س</strong></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="extra-card">
                    <div class="extra-icon"><i class="bi bi-bag-check-fill"></i></div>
                    <h5>تنظيف اسيات جلد</h5>
                    <div class="extra-tiers">
                        <div><span>السعر الأساسي</span><strong>90 ر.س</strong></div>
                        <div><span>مع السيت الثالث</span><strong>140 ر.س</strong></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="extra-card">
                    <div class="extra-icon"><i class="bi bi-gear-fill"></i></div>
                    <h5>تنظيف وتلميع مكينة</h5>
                    <div class="extra-tiers">
                        <div><span>سعر ثابت</span><strong>40 ر.س</strong></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="extra-card">
                    <div class="extra-icon"><i class="bi bi-lightbulb-fill"></i></div>
                    <h5>تلميع أنوار</h5>
                    <div class="extra-tiers">
                        <div><span>سعر ثابت</span><strong>40 ر.س</strong></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="extra-card">
                    <div class="extra-icon"><i class="bi bi-droplet-fill"></i></div>
                    <h5>واكس كريمي</h5>
                    <div class="extra-tiers">
                        <div><span>صغير</span><strong>80 ر.س</strong></div>
                        <div><span>كبير</span><strong>90 ر.س</strong></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="extra-card">
                    <div class="extra-icon"><i class="bi bi-shield-shaded"></i></div>
                    <h5>نانو سيلنت</h5>
                    <div class="extra-tiers">
                        <div><span>صغير</span><strong>20 ر.س</strong></div>
                        <div><span>وسط</span><strong>25 ر.س</strong></div>
                        <div><span>كبير</span><strong>30 ر.س</strong></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="extra-card">
                    <div class="extra-icon"><i class="bi bi-record-circle-fill"></i></div>
                    <h5>تنظيف عميق للجنوط والبطانات</h5>
                    <div class="extra-tiers">
                        <div><span>يبدأ من</span><strong>30 ر.س</strong></div>
                        <div><span>حتى</span><strong>40 ر.س</strong></div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ===========================
     COMPARISON TABLE
=========================== -->
<section class="comparison-section">
    <div class="container">

        <div class="section-header fade-up">
            <span class="section-badge">مقارنة الباقات</span>
            <h2 class="section-title">قارن بين <span class="accent">الباقات</span></h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">جدول مفصّل يوضح الفروقات بين باقاتنا الأربعة</p>
        </div>

        <div class="table-responsive fade-up">
            <table class="table comparison-table table-bordered mb-0">
                <thead>
                    <tr>
                        <th style="min-width:180px;">المميزات</th>
                        <th>عادي خارجي</th>
                        <th>عادي داخلي وخارجي</th>
                        <th>VIP خارجي</th>
                        <th class="featured-col">VIP داخلي وخارجي ★</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>غسيل خارجي بالشامبو</td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                    </tr>
                    <tr>
                        <td>تلميع الكفرات</td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                    </tr>
                    <tr>
                        <td>كنس السيارة من الداخل</td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                    </tr>
                    <tr>
                        <td>تلميع الديكور</td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                    </tr>
                    <tr>
                        <td>طبقة الواكس</td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                    </tr>
                    <tr>
                        <td>إزالة الشوائب من مقدمة السيارة</td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                    </tr>
                    <tr>
                        <td>تعطير السيارة</td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-x-circle-fill text-danger fs-5"></i></td>
                        <td><i class="bi bi-check-circle-fill text-success fs-5"></i></td>
                    </tr>
                    <tr>
                        <td><strong>صغير</strong></td>
                        <td><strong style="color:var(--primary);">30 ر.س</strong></td>
                        <td><strong style="color:var(--primary);">45 ر.س</strong></td>
                        <td><strong style="color:var(--primary);">45 ر.س</strong></td>
                        <td style="background:rgba(160,40,53,0.05);"><strong style="color:var(--primary);">65 ر.س</strong></td>
                    </tr>
                    <tr>
                        <td><strong>وسط</strong></td>
                        <td><strong style="color:var(--primary);">35 ر.س</strong></td>
                        <td><strong style="color:var(--primary);">50 ر.س</strong></td>
                        <td><strong style="color:var(--primary);">50 ر.س</strong></td>
                        <td style="background:rgba(160,40,53,0.05);"><strong style="color:var(--primary);">70 ر.س</strong></td>
                    </tr>
                    <tr>
                        <td><strong>كبير</strong></td>
                        <td><strong style="color:var(--primary);">40 ر.س</strong></td>
                        <td><strong style="color:var(--primary);">55 ر.س</strong></td>
                        <td><strong style="color:var(--primary);">60 ر.س</strong></td>
                        <td style="background:rgba(160,40,53,0.05);"><strong style="color:var(--primary);">75 ر.س</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</section>

<!-- ===========================
     CTA
=========================== -->
<section class="cta-section">
    <div class="container position-relative" style="z-index:2;">
        <div class="row justify-content-center">
            <div class="col-lg-8 fade-up text-center">
                <h2 class="section-title">جاهز للحجز؟</h2>
                <p>اختر باقتك وحجم سيارتك، وسنصل إليك في الجبيل الصناعية</p>
                <a href="booking.php" class="btn-cta-white">
                    <i class="bi bi-calendar-check-fill"></i>
                    احجز موعدك الآن
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
