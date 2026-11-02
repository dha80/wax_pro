<?php
$pageTitle = 'احجز موعد';
include 'includes/header.php';
?>

<!-- ===========================
     PAGE HEADER
=========================== -->
<section class="page-header">
    <div class="page-header-content container">
        <h1>احجز <span>موعدك</span></h1>
        <p style="color:rgba(255,255,255,0.55);margin-bottom:15px;">
            أكمل النموذج وسنتواصل معك عبر واتساب للتأكيد
        </p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">احجز موعد</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ===========================
     BOOKING SECTION
=========================== -->
<section class="booking-section" id="booking">
    <div class="container">
        <div class="row g-4">

            <!-- ===== FORM COLUMN ===== -->
            <div class="col-lg-8 fade-up">
                <div class="booking-card">
                    <h3><i class="bi bi-calendar2-plus text-danger me-2"></i>بيانات الحجز</h3>
                    <p class="subtitle">
                        <i class="bi bi-info-circle me-1 text-danger"></i>
                        أدخل بياناتك أدناه وسيتم توجيهك إلى واتساب لإتمام الحجز
                    </p>

                    <form id="bookingForm" novalidate>

                        <div class="row g-3">

                            <!-- Full Name -->
                            <div class="col-md-6 mb-3">
                                <label for="fullName" class="form-label">
                                    <i class="bi bi-person me-1 text-danger"></i>
                                    الاسم الكامل <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="fullName"
                                       placeholder="أدخل اسمك الكامل"
                                       required minlength="3">
                                <div class="invalid-feedback">يرجى إدخال الاسم الكامل (3 أحرف على الأقل)</div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="bi bi-telephone me-1 text-danger"></i>
                                    رقم الجوال <span class="text-danger">*</span>
                                </label>
                                <input type="tel" class="form-control number-ltr" id="phone"
                                       placeholder="05XXXXXXXX"
                                       pattern="^(05)[0-9]{8}$"
                                       required>
                                <div class="invalid-feedback">يرجى إدخال رقم جوال سعودي صحيح (05XXXXXXXX)</div>
                            </div>

                            <!-- Car Type -->
                            <div class="col-md-6 mb-3">
                                <label for="carType" class="form-label">
                                    <i class="bi bi-car-front me-1 text-danger"></i>
                                    نوع السيارة <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="carType" required>
                                    <option value="" disabled selected>-- اختر نوع السيارة --</option>
                                    <option value="sedan">سيدان</option>
                                    <option value="suv">SUV</option>
                                    <option value="pickup">بيكاب</option>
                                    <option value="van">فان</option>
                                </select>
                                <div class="invalid-feedback">يرجى اختيار نوع السيارة</div>
                            </div>

                            <!-- Package -->
                            <div class="col-md-6 mb-3">
                                <label for="package" class="form-label">
                                    <i class="bi bi-box-seam me-1 text-danger"></i>
                                    الباقة المطلوبة <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="package" required>
                                    <option value="" disabled selected>-- اختر الباقة --</option>
                                    <option value="basic-ext">غسيل عادي - خارجي (يبدأ من 30 ر.س)</option>
                                    <option value="basic-full">غسيل عادي - داخلي وخارجي (يبدأ من 45 ر.س)</option>
                                    <option value="vip-ext">غسيل VIP - خارجي (يبدأ من 45 ر.س)</option>
                                    <option value="vip-full">غسيل VIP - داخلي وخارجي (يبدأ من 65 ر.س)</option>
                                </select>
                                <div class="invalid-feedback">يرجى اختيار الباقة المطلوبة</div>
                            </div>

                            <!-- Car Size -->
                            <div class="col-md-6 mb-3">
                                <label for="carSize" class="form-label">
                                    <i class="bi bi-rulers me-1 text-danger"></i>
                                    حجم السيارة <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="carSize" required>
                                    <option value="" disabled selected>-- اختر الحجم --</option>
                                    <option value="small">صغير</option>
                                    <option value="medium">وسط</option>
                                    <option value="large">كبير</option>
                                </select>
                                <div class="invalid-feedback">يرجى اختيار حجم السيارة</div>
                            </div>

                            <!-- Date & Time -->
                            <div class="col-md-6 mb-3">
                                <label for="datetime" class="form-label">
                                    <i class="bi bi-calendar3 me-1 text-danger"></i>
                                    التاريخ والوقت <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" class="form-control number-ltr"
                                       id="datetime" required>
                                <div class="invalid-feedback">يرجى تحديد تاريخ ووقت الموعد</div>
                            </div>

                            <!-- Address -->
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">
                                    <i class="bi bi-geo-alt me-1 text-danger"></i>
                                    الموقع / العنوان <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="address"
                                       placeholder="الحي، الشارع، الوصف التفصيلي"
                                       required minlength="10">
                                <div class="invalid-feedback">يرجى إدخال العنوان التفصيلي (10 أحرف على الأقل)</div>
                            </div>

                        </div><!-- end row -->

                        <!-- Additional Services -->
                        <div class="extras-block mb-4">
                            <label class="form-label d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-plus-circle-dotted text-danger"></i>
                                <span class="fw-bold">خدمات إضافية</span>
                                <span class="text-muted" style="font-size:0.82rem;font-weight:400;">(اختياري — اختر ما تريد إضافته)</span>
                            </label>

                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="extra-check">
                                        <input type="checkbox" name="extras"
                                               data-name="تنظيف ديكورات"
                                               data-price-small="30" data-price-medium="35" data-price-large="40">
                                        <span class="extra-check-body">
                                            <span class="extra-check-title">تنظيف ديكورات</span>
                                            <span class="extra-check-price">30 - 40 ر.س</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="extra-check">
                                        <input type="checkbox" name="extras"
                                               data-name="تنظيف اسيات مخمل"
                                               data-price-fixed="100">
                                        <span class="extra-check-body">
                                            <span class="extra-check-title">تنظيف اسيات مخمل</span>
                                            <span class="extra-check-price">100 ر.س</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="extra-check">
                                        <input type="checkbox" name="extras"
                                               data-name="تنظيف اسيات جلد"
                                               data-price-fixed="90">
                                        <span class="extra-check-body">
                                            <span class="extra-check-title">تنظيف اسيات جلد</span>
                                            <span class="extra-check-price">90 ر.س</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="extra-check">
                                        <input type="checkbox" name="extras"
                                               data-name="تنظيف وتلميع مكينة"
                                               data-price-fixed="40">
                                        <span class="extra-check-body">
                                            <span class="extra-check-title">تنظيف وتلميع مكينة</span>
                                            <span class="extra-check-price">40 ر.س</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="extra-check">
                                        <input type="checkbox" name="extras"
                                               data-name="تلميع أنوار"
                                               data-price-fixed="40">
                                        <span class="extra-check-body">
                                            <span class="extra-check-title">تلميع أنوار</span>
                                            <span class="extra-check-price">40 ر.س</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="extra-check">
                                        <input type="checkbox" name="extras"
                                               data-name="واكس كريمي"
                                               data-price-small="80" data-price-medium="85" data-price-large="90">
                                        <span class="extra-check-body">
                                            <span class="extra-check-title">واكس كريمي</span>
                                            <span class="extra-check-price">80 - 90 ر.س</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="extra-check">
                                        <input type="checkbox" name="extras"
                                               data-name="نانو سيلنت"
                                               data-price-small="20" data-price-medium="25" data-price-large="30">
                                        <span class="extra-check-body">
                                            <span class="extra-check-title">نانو سيلنت</span>
                                            <span class="extra-check-price">20 - 30 ر.س</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="extra-check">
                                        <input type="checkbox" name="extras"
                                               data-name="تنظيف عميق للجنوط والبطانات"
                                               data-price-fixed="30">
                                        <span class="extra-check-body">
                                            <span class="extra-check-title">تنظيف عميق للجنوط والبطانات</span>
                                            <span class="extra-check-price">من 30 ر.س</span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label">
                                <i class="bi bi-chat-text me-1 text-danger"></i>
                                ملاحظات إضافية
                            </label>
                            <textarea class="form-control" id="notes" rows="3"
                                      placeholder="أي طلبات أو ملاحظات خاصة (اختياري)..."></textarea>
                        </div>

                        <!-- Live Price Summary -->
                        <div class="price-summary" id="priceSummary">
                            <div class="price-summary-header">
                                <i class="bi bi-calculator-fill"></i>
                                <span>ملخص السعر التقديري</span>
                            </div>
                            <div class="price-summary-body">
                                <div class="price-row" id="priceRowPackage" style="display:none;">
                                    <span class="price-label">الباقة <small id="priceLabelPkg"></small></span>
                                    <span class="price-value" id="priceValuePkg">0 ر.س</span>
                                </div>
                                <div id="priceRowExtras"></div>
                                <div class="price-row price-empty" id="priceEmpty">
                                    <i class="bi bi-info-circle me-2"></i>
                                    اختر الباقة وحجم السيارة لحساب السعر
                                </div>
                                <div class="price-row price-total" id="priceRowTotal" style="display:none;">
                                    <span class="price-label">الإجمالي التقديري</span>
                                    <span class="price-value" id="priceValueTotal">0 ر.س</span>
                                </div>
                            </div>
                            <div class="price-summary-note">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                السعر تقديري وقد يختلف قليلاً حسب الحالة الفعلية للسيارة
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn-submit-booking">
                            <i class="bi bi-whatsapp fs-5"></i>
                            إرسال الحجز عبر واتساب
                        </button>

                        <p class="text-muted text-center mt-3" style="font-size:0.85rem;">
                            <i class="bi bi-lock-fill me-1"></i>
                            بياناتك آمنة ولن تُشارك مع أي طرف ثالث
                        </p>

                    </form>

                </div><!-- end booking-card -->
            </div>

            <!-- ===== INFO SIDEBAR ===== -->
            <div class="col-lg-4 fade-up">

                <div class="booking-info-card mb-4">
                    <h4><i class="bi bi-clock-history me-2 text-danger"></i>ساعات العمل</h4>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-sun-fill"></i></div>
                        <div class="info-text">
                            <strong>الأحد — الخميس</strong>
                            <span class="number-ltr">08:00 ص — 10:00 م</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-moon-stars-fill"></i></div>
                        <div class="info-text">
                            <strong>الجمعة — السبت</strong>
                            <span class="number-ltr">10:00 ص — 11:00 م</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div class="info-text">
                            <strong>نطاق الخدمة</strong>
                            <span>الجبيل الصناعية وجميع الأحياء</span>
                        </div>
                    </div>

                    <div class="info-item" style="margin-bottom:0;">
                        <div class="info-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                        <div class="info-text">
                            <strong>مدة الخدمة</strong>
                            <span>45 دقيقة — ساعة ونصف</span>
                        </div>
                    </div>
                </div>

                <!-- Package Summary -->
                <div class="booking-info-card mb-4">
                    <h4><i class="bi bi-grid-3x3-gap-fill me-2 text-danger"></i>ملخص الباقات</h4>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span>عادي - خارجي</span>
                        <strong style="color:var(--primary);">من 30 ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span>عادي - داخلي وخارجي</span>
                        <strong style="color:var(--primary);">من 45 ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span>VIP - خارجي</span>
                        <strong style="color:var(--primary);">من 45 ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span>VIP - داخلي وخارجي</span>
                        <strong style="color:var(--primary);">من 65 ر.س</strong>
                    </div>

                    <a href="services.php" class="btn btn-sm btn-outline-danger w-100 mt-3"
                       style="border-radius:25px;font-family:'Tajawal',sans-serif;font-weight:600;">
                        <i class="bi bi-info-circle me-1"></i>
                        عرض كل الخدمات والأسعار
                    </a>
                </div>

                <!-- WhatsApp Note -->
                <div class="whatsapp-note">
                    <div class="wa-icon">💬</div>
                    <p>
                        بعد الضغط على <strong>"إرسال الحجز"</strong> سيتم فتح واتساب تلقائياً برسالة جاهزة تحتوي جميع بياناتك. أرسل الرسالة وسيتواصل معك فريقنا فوراً لتأكيد الموعد.
                    </p>
                </div>

            </div><!-- end sidebar -->

        </div><!-- end row -->
    </div><!-- end container -->
</section>

<script>
// Set minimum datetime to now
(function () {
    const dtInput = document.getElementById('datetime');
    if (!dtInput) return;
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    dtInput.min = now.toISOString().slice(0, 16);
})();
</script>

<?php include 'includes/footer.php'; ?>
