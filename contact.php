<?php
$pageTitle = 'تواصل معنا';

// Handle form submission
$successMessage = '';
$errorMessage   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim(strip_tags($_POST['contactName']    ?? ''));
    $email   = trim(strip_tags($_POST['contactEmail']   ?? ''));
    $subject = trim(strip_tags($_POST['contactSubject'] ?? ''));
    $message = trim(strip_tags($_POST['contactMessage'] ?? ''));

    // Basic validation
    if (empty($name) || strlen($name) < 3) {
        $errorMessage = 'يرجى إدخال اسم صحيح (3 أحرف على الأقل).';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'يرجى إدخال بريد إلكتروني صحيح.';
    } elseif (empty($message) || strlen($message) < 10) {
        $errorMessage = 'يرجى إدخال رسالة مفصلة (10 أحرف على الأقل).';
    } else {
        // In a real project you would mail() here.
        // For this demo we just show success.
        $successMessage = "شكراً لك يا <strong>" . htmlspecialchars($name) . "</strong>!
                           تم استلام رسالتك بنجاح. سنتواصل معك على
                           <strong>" . htmlspecialchars($email) . "</strong> قريباً. 🎉";
    }
}

include 'includes/header.php';
?>

<!-- ===========================
     PAGE HEADER
=========================== -->
<section class="page-header">
    <div class="page-header-content container">
        <h1>تواصل <span>معنا</span></h1>
        <p style="color:rgba(255,255,255,0.55);margin-bottom:15px;">نحن هنا للإجابة على جميع استفساراتك</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">تواصل معنا</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ===========================
     CONTACT INFO CARDS
=========================== -->
<section class="contact-section">
    <div class="container">

        <!-- Info Cards Row -->
        <div class="row g-4 mb-5">

            <div class="col-lg-3 col-md-6 fade-up">
                <div class="contact-info-card">
                    <div class="contact-info-icon"
                         style="background:rgba(160,40,53,0.08);color:var(--primary);border:2px solid rgba(160,40,53,0.15);">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h6 style="font-weight:800;color:var(--dark);margin-bottom:8px;">الهاتف</h6>
                    <p style="font-size:0.9rem;color:var(--gray);margin-bottom:12px;">اتصل بنا مباشرة</p>
                    <a href="tel:+966537654402" class="btn btn-sm btn-primary-custom number-ltr">
                        +966 537 654 402
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 fade-up">
                <div class="contact-info-card">
                    <div class="contact-info-icon"
                         style="background:rgba(37,211,102,0.1);color:#25D366;border:2px solid rgba(37,211,102,0.2);">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <h6 style="font-weight:800;color:var(--dark);margin-bottom:8px;">واتساب</h6>
                    <p style="font-size:0.9rem;color:var(--gray);margin-bottom:12px;">تواصل فوري ومريح</p>
                    <a href="https://wa.me/966537654402" target="_blank"
                       class="btn btn-sm btn-whatsapp number-ltr">
                        <i class="bi bi-whatsapp me-1"></i>+966 537 654 402
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 fade-up">
                <div class="contact-info-card">
                    <div class="contact-info-icon"
                         style="background:rgba(59,130,246,0.1);color:#3b82f6;border:2px solid rgba(59,130,246,0.2);">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h6 style="font-weight:800;color:var(--dark);margin-bottom:8px;">البريد الإلكتروني</h6>
                    <p style="font-size:0.9rem;color:var(--gray);margin-bottom:12px;">راسلنا في أي وقت</p>
                    <a href="mailto:info@waxpro.sa" class="btn btn-sm"
                       style="background:#3b82f6;color:#fff;border-radius:25px;font-family:'Tajawal',sans-serif;font-weight:600;">
                        info@waxpro.sa
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 fade-up">
                <div class="contact-info-card">
                    <div class="contact-info-icon"
                         style="background:rgba(245,197,24,0.1);color:#f59e0b;border:2px solid rgba(245,197,24,0.2);">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h6 style="font-weight:800;color:var(--dark);margin-bottom:8px;">نطاق الخدمة</h6>
                    <p style="font-size:0.9rem;color:var(--gray);margin-bottom:12px;">نصل إليك في</p>
                    <div style="font-size:0.85rem;color:var(--dark);font-weight:600;">
                        الجبيل الصناعية وجميع الأحياء
                    </div>
                </div>
            </div>

        </div>

        <!-- Form + Map Row -->
        <div class="row g-4">

            <!-- Contact Form -->
            <div class="col-lg-7 fade-up">
                <div class="contact-form-card">
                    <h3 style="font-weight:800;margin-bottom:6px;">
                        <i class="bi bi-send-fill text-danger me-2"></i>أرسل لنا رسالة
                    </h3>
                    <p style="color:var(--gray);font-size:0.95rem;margin-bottom:28px;padding-bottom:18px;border-bottom:1px solid rgba(0,0,0,0.08);">
                        سنرد عليك خلال 24 ساعة في أيام العمل
                    </p>

                    <!-- Success / Error Alerts -->
                    <?php if ($successMessage): ?>
                    <div class="alert-success-custom mb-4">
                        <span style="font-size:1.6rem;">✅</span>
                        <div><?php echo $successMessage; ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($errorMessage): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4"
                         style="border-radius:12px;font-family:'Tajawal',sans-serif;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <?php echo htmlspecialchars($errorMessage); ?>
                    </div>
                    <?php endif; ?>

                    <form id="contactForm" method="POST" action="contact.php" novalidate>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="contactName" class="form-label">
                                    <i class="bi bi-person me-1 text-danger"></i>
                                    الاسم <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="contactName"
                                       name="contactName"
                                       value="<?php echo htmlspecialchars($_POST['contactName'] ?? ''); ?>"
                                       placeholder="اسمك الكامل" required minlength="3">
                                <div class="invalid-feedback">يرجى إدخال الاسم (3 أحرف على الأقل)</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="contactEmail" class="form-label">
                                    <i class="bi bi-envelope me-1 text-danger"></i>
                                    البريد الإلكتروني <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control number-ltr" id="contactEmail"
                                       name="contactEmail"
                                       value="<?php echo htmlspecialchars($_POST['contactEmail'] ?? ''); ?>"
                                       placeholder="example@email.com" required>
                                <div class="invalid-feedback">يرجى إدخال بريد إلكتروني صحيح</div>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="contactSubject" class="form-label">
                                    <i class="bi bi-tag me-1 text-danger"></i>
                                    الموضوع
                                </label>
                                <input type="text" class="form-control" id="contactSubject"
                                       name="contactSubject"
                                       value="<?php echo htmlspecialchars($_POST['contactSubject'] ?? ''); ?>"
                                       placeholder="موضوع رسالتك (اختياري)">
                            </div>

                            <div class="col-12 mb-4">
                                <label for="contactMessage" class="form-label">
                                    <i class="bi bi-chat-text me-1 text-danger"></i>
                                    الرسالة <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="contactMessage"
                                          name="contactMessage" rows="5"
                                          placeholder="اكتب رسالتك هنا..." required minlength="10"><?php echo htmlspecialchars($_POST['contactMessage'] ?? ''); ?></textarea>
                                <div class="invalid-feedback">يرجى كتابة رسالة (10 أحرف على الأقل)</div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit-contact">
                            <i class="bi bi-send-fill me-2"></i>
                            إرسال الرسالة
                        </button>

                    </form>
                </div>
            </div>

            <!-- Map + Coverage -->
            <div class="col-lg-5 fade-up">

                <!-- Map Placeholder -->
                <div class="map-placeholder mb-4">
                    <div class="map-icon">🗺️</div>
                    <p style="font-size:1rem;font-weight:600;color:rgba(255,255,255,0.7);">
                        مغسلة واكس برو المتنقلة
                    </p>
                    <p style="font-size:0.85rem;">خدمة متنقلة — نأتي إليك في</p>
                    <a href="https://wa.me/966537654402?text=أريد الاستفسار عن نطاق الخدمة"
                       target="_blank" class="btn btn-sm btn-whatsapp mt-2">
                        <i class="bi bi-whatsapp me-1"></i> تحقق من نطاق خدمتك
                    </a>
                </div>

                <!-- Coverage Areas -->
                <div style="background:var(--white);border-radius:var(--radius);padding:28px;box-shadow:var(--shadow);">
                    <h5 style="font-weight:800;margin-bottom:16px;color:var(--dark);">
                        <i class="bi bi-pin-map-fill text-danger me-2"></i>
                        مناطق الخدمة
                    </h5>
                    <p style="font-size:0.9rem;color:var(--gray);margin-bottom:16px;">
                        نغطي جميع أحياء مدينة الجبيل الصناعية وضواحيها:
                    </p>
                    <div>
                        <?php
                        $areas = [
                            'الجبيل الصناعية','الجبيل البلد','الفناتير','الحويلات',
                            'اللؤلؤ','مدينة الجبيل الجامعية','الدفي','جلمودة',
                            'الدانة','العزيزية','حي الفيصلية','مشرفة','الواحة'
                        ];
                        foreach ($areas as $area) {
                            echo "<span class='coverage-area-badge'>" . htmlspecialchars($area) . "</span>";
                        }
                        ?>
                        <span class="coverage-area-badge" style="background:rgba(160,40,53,0.15);border-color:var(--primary);color:var(--primary);font-weight:800;">
                            + المزيد
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
