/* ==========================================================================
   DIMENSION TATTOO — Multi-Step Booking Form (No Database / PHPMailer SMTP)
   ========================================================================== */

(function () {
    'use strict';

    const form = document.getElementById('dtBookingForm');
    if (!form) return;

    const steps = Array.from(form.querySelectorAll('[data-step]'));
    const indicators = Array.from(form.querySelectorAll('[data-step-indicator]'));
    const alertBox = document.getElementById('dtBookingAlert');
    const submitBtn = document.getElementById('dtBookingSubmit');
    const fileInput = document.getElementById('reference_images');
    const fileList = document.getElementById('dtFileList');

    let currentStep = 0;
    let isSubmitting = false;

    const showAlert = (message, isSuccess = false, showWhatsapp = false) => {
        if (!alertBox) return;
        alertBox.className = 'dt-form-alert is-visible' + (isSuccess ? ' is-success' : '');
        alertBox.innerHTML = '';
        const p = document.createElement('p');
        p.style.margin = '0';
        p.textContent = message;
        alertBox.appendChild(p);

        if (showWhatsapp) {
            const wa = document.createElement('p');
            wa.style.margin = '0.65rem 0 0';
            const link = document.createElement('a');
            link.href = form.dataset.whatsapp || 'https://wa.me/919650552019';
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.textContent = 'Message Dimension Tattoo on WhatsApp (+91 96505 52019) ↗';
            wa.appendChild(link);
            alertBox.appendChild(wa);
        }
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    const clearErrors = () => {
        form.querySelectorAll('.dt-field.has-error').forEach((f) => f.classList.remove('has-error'));
        form.querySelectorAll('.dt-field-error').forEach((e) => { e.textContent = ''; });
    };

    const setFieldError = (name, message) => {
        const input = form.elements[name];
        if (!input) return;
        const field = input.closest('.dt-field');
        if (field) {
            field.classList.add('has-error');
            const errEl = field.querySelector('.dt-field-error');
            if (errEl) errEl.textContent = message;
        }
    };

    const showStep = (idx) => {
        currentStep = Math.max(0, Math.min(steps.length - 1, idx));
        steps.forEach((step, i) => step.classList.toggle('is-active', i === currentStep));
        indicators.forEach((ind, i) => {
            ind.classList.toggle('is-active', i === currentStep);
            ind.classList.toggle('is-complete', i < currentStep);
        });
    };

    const validateStep = (idx) => {
        clearErrors();
        const stepEl = steps[idx];
        let valid = true;

        stepEl.querySelectorAll('[required]').forEach((input) => {
            const name = input.name;
            const val = input.type === 'checkbox' ? input.checked : input.value.trim();

            if (input.type === 'checkbox' && !val) {
                setFieldError(name, 'Please confirm to continue.');
                valid = false;
                return;
            }
            if (!val) {
                setFieldError(name, 'This field is required.');
                valid = false;
                return;
            }
            if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                setFieldError(name, 'Enter a valid email address.');
                valid = false;
            }
            if (name === 'phone') {
                const digits = val.replace(/\D+/g, '');
                if (digits.length < 7 || digits.length > 15) {
                    setFieldError(name, 'Enter a valid phone number.');
                    valid = false;
                }
            }
            if (name === 'description' && val.length < 10) {
                setFieldError(name, 'Please share at least 10 characters about your idea.');
                valid = false;
            }
        });

        return valid;
    };

    // Next / Back navigation
    form.querySelectorAll('[data-next-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                showStep(currentStep + 1);
            }
        });
    });

    form.querySelectorAll('[data-prev-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            clearErrors();
            showStep(currentStep - 1);
        });
    });

    // Reference image preview chips + basic client-side checks
    if (fileInput && fileList) {
        fileInput.addEventListener('change', () => {
            fileList.innerHTML = '';
            const files = Array.from(fileInput.files || []);
            if (files.length > 3) {
                setFieldError('reference_images', 'Please select at most 3 reference images.');
                fileInput.value = '';
                return;
            }
            let total = 0;
            for (const f of files) {
                total += f.size;
                if (f.size > 3 * 1024 * 1024) {
                    setFieldError('reference_images', `"${f.name}" exceeds the 3 MB per-file limit.`);
                    fileInput.value = '';
                    fileList.innerHTML = '';
                    return;
                }
                const chip = document.createElement('span');
                chip.className = 'dt-file-chip';
                chip.textContent = `${f.name} (${(f.size / 1024).toFixed(0)} KB)`;
                fileList.appendChild(chip);
            }
            if (total > 7 * 1024 * 1024) {
                setFieldError('reference_images', 'Combined images must be under 7 MB.');
                fileInput.value = '';
                fileList.innerHTML = '';
            }
        });
    }

    // Set min date to today
    const dateInput = form.elements.preferred_date;
    if (dateInput) {
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        dateInput.min = `${yyyy}-${mm}-${dd}`;
    }

    // Preselect category from ?service= query param
    const params = new URLSearchParams(window.location.search);
    const presetService = params.get('service');
    if (presetService && form.elements.category) {
        const opts = Array.from(form.elements.category.options);
        const match = opts.find((o) => o.value.toLowerCase() === presetService.toLowerCase());
        if (match) form.elements.category.value = match.value;
    }

    // Submit via Fetch to PHP PHPMailer endpoint
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (isSubmitting) return;
        if (!validateStep(currentStep)) return;

        isSubmitting = true;
        const originalLabel = submitBtn ? submitBtn.textContent : 'SEND REQUEST';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'SENDING REQUEST...';
        }
        if (alertBox) alertBox.className = 'dt-form-alert';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            const payload = await response.json().catch(() => null);

            if (response.ok && payload && payload.ok) {
                showAlert(payload.message, true, false);
                if (payload.csrf_token && form.elements.csrf_token) {
                    form.elements.csrf_token.value = payload.csrf_token;
                }
                form.reset();
                if (fileList) fileList.innerHTML = '';
                showStep(0);
            } else {
                const msg = (payload && payload.message)
                    ? payload.message
                    : 'Something went wrong while sending your request. Please reach us directly on WhatsApp.';
                if (payload && payload.errors) {
                    Object.entries(payload.errors).forEach(([k, v]) => setFieldError(k, String(v)));
                }
                showAlert(msg, false, true);
            }
        } catch (err) {
            showAlert('Network error — could not send your request. Please reach us on WhatsApp or call us directly.', false, true);
        } finally {
            isSubmitting = false;
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        }
    });
})();
