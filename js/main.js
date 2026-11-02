/**
 * Wax Pro - Main JavaScript
 * مغسلة واكس برو للسيارات المتنقلة
 */

'use strict';

/* ===========================
   1. ACTIVE NAV LINK
=========================== */
(function setActiveNav() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && (href === currentPage || (currentPage === '' && href === 'index.php'))) {
            link.classList.add('active');
            link.setAttribute('aria-current', 'page');
        } else {
            link.classList.remove('active');
        }
    });
})();

/* ===========================
   2. SCROLL-TO-TOP BUTTON
=========================== */
(function initScrollTop() {
    const btn = document.getElementById('scrollTopBtn');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        btn.classList.toggle('show', window.scrollY > 400);
    }, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();

/* ===========================
   3. FADE-UP SCROLL ANIMATION
=========================== */
(function initFadeAnimations() {
    const targets = document.querySelectorAll('.fade-up');
    if (!targets.length) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    targets.forEach((el, i) => {
        el.style.transitionDelay = `${i * 0.08}s`;
        observer.observe(el);
    });
})();

/* ===========================
   4. NAVBAR SCROLL EFFECT
=========================== */
(function initNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 60) {
            navbar.style.padding = '8px 0';
            navbar.style.boxShadow = '0 4px 30px rgba(204,0,0,0.4)';
        } else {
            navbar.style.padding = '14px 0';
            navbar.style.boxShadow = '0 2px 20px rgba(204,0,0,0.3)';
        }
    }, { passive: true });
})();

/* ===========================
   5. BOOKING FORM → WHATSAPP
=========================== */
(function initBookingForm() {
    const form = document.getElementById('bookingForm');
    if (!form) return;

    const WHATSAPP_NUMBER = '966537654402';

    // Car type labels
    const carTypeLabels = {
        sedan:  'سيدان',
        suv:    'SUV',
        pickup: 'بيكاب',
        van:    'فان'
    };

    // Package labels (mapping to actual services)
    const packageLabels = {
        'basic-ext':  'غسيل عادي - خارجي',
        'basic-full': 'غسيل عادي - داخلي وخارجي',
        'vip-ext':    'غسيل VIP - خارجي',
        'vip-full':   'غسيل VIP - داخلي وخارجي'
    };

    // Car size labels
    const carSizeLabels = {
        small:  'صغير',
        medium: 'وسط',
        large:  'كبير'
    };

    // Package prices by size [small, medium, large]
    const packagePrices = {
        'basic-ext':  { small: 30, medium: 35, large: 40 },
        'basic-full': { small: 45, medium: 50, large: 55 },
        'vip-ext':    { small: 45, medium: 50, large: 60 },
        'vip-full':   { small: 65, medium: 70, large: 75 }
    };

    // === Live Price Calculator ===
    const pkgEl  = document.getElementById('package');
    const sizeEl = document.getElementById('carSize');
    const summaryEl = document.getElementById('priceSummary');

    function getExtraPrice(input, size) {
        if (input.dataset.priceFixed) {
            return parseInt(input.dataset.priceFixed, 10);
        }
        const key = 'price' + (size || 'medium').charAt(0).toUpperCase() + (size || 'medium').slice(1);
        // dataset turns "data-price-small" into priceSmall
        return parseInt(input.dataset[key] || input.dataset.priceMedium || input.dataset.priceSmall || 0, 10);
    }

    function recalculatePrice() {
        if (!summaryEl) return;

        const pkgVal  = pkgEl.value;
        const sizeVal = sizeEl.value;
        const rowPkg     = document.getElementById('priceRowPackage');
        const rowExtras  = document.getElementById('priceRowExtras');
        const rowTotal   = document.getElementById('priceRowTotal');
        const rowEmpty   = document.getElementById('priceEmpty');
        const labelPkg   = document.getElementById('priceLabelPkg');
        const valuePkg   = document.getElementById('priceValuePkg');
        const valueTotal = document.getElementById('priceValueTotal');

        let total = 0;
        let hasBase = false;

        // Package base price
        if (pkgVal && sizeVal && packagePrices[pkgVal] && packagePrices[pkgVal][sizeVal] != null) {
            const base = packagePrices[pkgVal][sizeVal];
            hasBase = true;
            total += base;
            rowPkg.style.display = 'flex';
            labelPkg.textContent = `(${packageLabels[pkgVal]} — ${carSizeLabels[sizeVal]})`;
            valuePkg.textContent = base + ' ر.س';
        } else {
            rowPkg.style.display = 'none';
        }

        // Extras
        rowExtras.innerHTML = '';
        const checkedExtras = document.querySelectorAll('input[name="extras"]:checked');
        checkedExtras.forEach(el => {
            const price = getExtraPrice(el, sizeVal || 'medium');
            total += price;
            const row = document.createElement('div');
            row.className = 'price-row price-extra';
            row.innerHTML = `
                <span class="price-label">${el.dataset.name}</span>
                <span class="price-value">${price} ر.س</span>
            `;
            rowExtras.appendChild(row);
        });

        // Show / hide total
        if (hasBase || checkedExtras.length > 0) {
            rowEmpty.style.display = 'none';
            rowTotal.style.display = 'flex';
            valueTotal.textContent = total + ' ر.س';
        } else {
            rowEmpty.style.display = 'flex';
            rowTotal.style.display = 'none';
        }
    }

    // Bind change listeners
    if (pkgEl)  pkgEl.addEventListener('change', recalculatePrice);
    if (sizeEl) sizeEl.addEventListener('change', recalculatePrice);
    document.querySelectorAll('input[name="extras"]').forEach(el => {
        el.addEventListener('change', recalculatePrice);
    });
    // Initial calc (in case of pre-filled values via URL)
    recalculatePrice();

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();

        // Bootstrap validation
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            // Scroll to first invalid field
            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
            return;
        }

        form.classList.add('was-validated');

        // Collect values
        const name      = document.getElementById('fullName').value.trim();
        const phone     = document.getElementById('phone').value.trim();
        const carType   = document.getElementById('carType').value;
        const carSize   = document.getElementById('carSize').value;
        const pkg       = document.getElementById('package').value;
        const datetime  = document.getElementById('datetime').value;
        const address   = document.getElementById('address').value.trim();
        const notes     = document.getElementById('notes').value.trim();

        // Collect selected extras with their prices
        const extras = Array.from(
            document.querySelectorAll('input[name="extras"]:checked')
        ).map(el => {
            const price = getExtraPrice(el, carSize || 'medium');
            return { name: el.dataset.name, price };
        });

        // Calculate total price
        let totalPrice = 0;
        if (packagePrices[pkg] && packagePrices[pkg][carSize] != null) {
            totalPrice += packagePrices[pkg][carSize];
        }
        extras.forEach(ex => { totalPrice += ex.price; });

        // Format date/time nicely
        let datetimeFormatted = datetime;
        try {
            const dt = new Date(datetime);
            datetimeFormatted = dt.toLocaleString('ar-SA', {
                weekday: 'long', year: 'numeric', month: 'long',
                day: 'numeric', hour: '2-digit', minute: '2-digit'
            });
        } catch (_) { /* keep raw */ }

        // Get base price for display
        const basePrice = (packagePrices[pkg] && packagePrices[pkg][carSize] != null)
            ? packagePrices[pkg][carSize]
            : 0;

        // Build WhatsApp message (نص نظيف بدون إيموجي للتوافق الكامل)
        const lines = [
            '*طلب حجز موعد جديد*',
            '*مغسلة Wax Pro للسيارات المتنقلة*',
            '------------------------------',
            `- الاسم: ${name}`,
            `- رقم الجوال: ${phone}`,
            `- نوع السيارة: ${carTypeLabels[carType] || carType}`,
            `- حجم السيارة: ${carSizeLabels[carSize] || carSize}`,
            `- الباقة المطلوبة: ${packageLabels[pkg] || pkg} (${basePrice} ر.س)`,
            `- التاريخ والوقت: ${datetimeFormatted}`,
            `- الموقع/العنوان: ${address}`
        ];

        // Append selected extras (if any)
        if (extras.length > 0) {
            lines.push('------------------------------');
            lines.push('*الخدمات الإضافية المطلوبة:*');
            extras.forEach(item => lines.push(`+ ${item.name} (${item.price} ر.س)`));
        }

        // Price total
        lines.push('------------------------------');
        lines.push(`*الإجمالي التقديري: ${totalPrice} ر.س*`);

        if (notes) {
            lines.push('------------------------------');
            lines.push(`- ملاحظات: ${notes}`);
        }

        const message = lines.join('\n');

        const encodedMessage = encodeURIComponent(message);
        const waURL = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodedMessage}`;

        // Show success feedback before redirect
        showBookingSuccess();
        setTimeout(() => { window.open(waURL, '_blank'); }, 1200);
    });

    function showBookingSuccess() {
        let successDiv = document.getElementById('bookingSuccess');
        if (!successDiv) {
            successDiv = document.createElement('div');
            successDiv.id = 'bookingSuccess';
            successDiv.className = 'alert-success-custom mt-4';
            successDiv.innerHTML = `
                <span style="font-size:1.5rem">✅</span>
                <div>
                    <strong>جاري التوجيه إلى واتساب...</strong><br>
                    <small>سيتم فتح محادثة واتساب لإتمام الحجز.</small>
                </div>`;
            form.parentNode.insertBefore(successDiv, form.nextSibling);
        }
        successDiv.style.display = 'flex';
        successDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
})();

/* ===========================
   6. CONTACT FORM VALIDATION
=========================== */
(function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            form.classList.add('was-validated');
            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            form.classList.add('was-validated');
        }
    });
})();

/* ===========================
   7. PACKAGE CARD BOOK BUTTONS
   (services.php → booking.php pre-fill)
=========================== */
(function initPackageButtons() {
    document.querySelectorAll('[data-package]').forEach(btn => {
        btn.addEventListener('click', function () {
            const pkg = this.dataset.package;
            window.location.href = `booking.php?package=${encodeURIComponent(pkg)}`;
        });
    });
})();

/* ===========================
   8. AUTO-SELECT PACKAGE FROM URL
   (booking.php query string)
=========================== */
(function autoSelectPackage() {
    const select = document.getElementById('package');
    if (!select) return;

    const params = new URLSearchParams(window.location.search);
    const pkg = params.get('package');
    if (pkg) {
        const opt = select.querySelector(`option[value="${CSS.escape(pkg)}"]`);
        if (opt) {
            select.value = pkg;
            select.closest('.mb-3')?.classList.add('highlighted');
        }
    }
})();

/* ===========================
   9. COUNTER ANIMATION (Hero stats)
=========================== */
(function initCounters() {
    const counters = document.querySelectorAll('[data-count]');
    if (!counters.length) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el     = entry.target;
            const target = parseInt(el.dataset.count, 10);
            const suffix = el.dataset.suffix || '';
            let start    = 0;
            const step   = Math.ceil(target / 60);
            const timer  = setInterval(() => {
                start += step;
                if (start >= target) {
                    el.textContent = target + suffix;
                    clearInterval(timer);
                } else {
                    el.textContent = start + suffix;
                }
            }, 30);
            observer.unobserve(el);
        });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
})();

/* ===========================
   10. TOOLTIPS INIT
=========================== */
(function initTooltips() {
    const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipEls.forEach(el => {
        new bootstrap.Tooltip(el, { trigger: 'hover' });
    });
})();

/* ===========================
   11. SMOOTH ANCHOR SCROLLING
=========================== */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            const navbarH = document.querySelector('.navbar')?.offsetHeight || 0;
            const top = target.getBoundingClientRect().top + window.scrollY - navbarH - 15;
            window.scrollTo({ top, behavior: 'smooth' });
        }
    });
});
