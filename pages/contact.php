<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Helpers/helpers.php';
$csrfToken = dt_csrf_token();

$currentPage = 'contact';
$pageTitle = 'Contact & Book a Session — Dimension Tattoo';
$pageDescription = 'Request a tattoo session at Dimension Tattoo. Send your concept, placement, size, and reference images directly to our studio email — or chat on WhatsApp.';
$canonicalPath = 'pages/contact.php';

include dirname(__DIR__) . '/includes/header.php';
$waPrimary = dt_whatsapp_url($appConfig['phones'][0]['whatsapp']);
$waSecondary = dt_whatsapp_url($appConfig['phones'][1]['whatsapp']);
?>

<section class="dt-page-hero">
    <div class="dt-container">
        <div class="dt-page-hero-grid">
            <div>
                <span class="dt-eyebrow"><span class="dt-accent-dot"></span>01 / CONTACT &amp; BOOKING</span>
                <h1 class="dt-display-hero" style="margin-top: 1rem;">
                    BOOK A<br><span class="dt-accent-text">SESSION.</span>
                </h1>
            </div>
            <p class="dt-page-hero-note">
                No database, no waiting on middlemen. Your booking request and reference images are delivered directly to our studio inbox via secure SMTP.
            </p>
        </div>
    </div>
</section>

<section class="dt-section dt-section-dark" id="booking">
    <div class="dt-container">
        <div class="dt-contact-grid">
            <!-- Direct Studio Contacts -->
            <aside class="dt-contact-info" aria-label="Direct contact details">
                <div>
                    <span class="dt-eyebrow"><span class="dt-accent-dot"></span>DIRECT CHANNELS</span>
                    <h2 class="dt-display-lg" style="margin-top: 0.9rem;">REACH US<br>DIRECTLY.</h2>
                </div>

                <div class="dt-contact-block">
                    <span class="dt-contact-label">PHONE / WHATSAPP</span>
                    <a href="tel:<?= dt_e($appConfig['phones'][0]['tel']) ?>" class="dt-contact-value"><?= dt_e($appConfig['phones'][0]['display']) ?></a>
                    <a href="<?= dt_e($waPrimary) ?>" target="_blank" rel="noopener noreferrer" class="dt-inline-link">WHATSAPP ENQUIRY ↗</a>
                </div>

                <div class="dt-contact-block">
                    <span class="dt-contact-label">ALTERNATE LINE</span>
                    <a href="tel:<?= dt_e($appConfig['phones'][1]['tel']) ?>" class="dt-contact-value"><?= dt_e($appConfig['phones'][1]['display']) ?></a>
                    <a href="<?= dt_e($waSecondary) ?>" target="_blank" rel="noopener noreferrer" class="dt-inline-link">WHATSAPP ENQUIRY ↗</a>
                </div>

                <div class="dt-contact-block">
                    <span class="dt-contact-label">EMAIL</span>
                    <a href="mailto:<?= dt_e($appConfig['email']) ?>" class="dt-contact-value" style="font-size: clamp(1rem, 1.5vw, 1.25rem); word-break: break-all;"><?= dt_e($appConfig['email']) ?></a>
                </div>

                <div class="dt-contact-block">
                    <span class="dt-contact-label">IMPORTANT NOTE</span>
                    <p class="dt-contact-note">
                        Submitting this form sends a <strong>booking request</strong> — not a confirmed appointment. We will follow up by email or phone to confirm availability and next steps.
                    </p>
                </div>
            </aside>

            <!-- Multi-Step Booking Form -->
            <div class="dt-booking-shell">
                <div class="dt-form-alert" id="dtBookingAlert" role="alert" aria-live="polite"></div>

                <form
                    id="dtBookingForm"
                    action="<?= dt_e(dt_url('public/booking-submit.php')) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    novalidate
                    data-whatsapp="<?= dt_e($waPrimary) ?>"
                >
                    <input type="hidden" name="csrf_token" value="<?= dt_e($csrfToken) ?>">

                    <!-- Honeypot anti-spam trap -->
                    <div class="dt-hp-field" aria-hidden="true">
                        <label for="website_url">Leave this field blank</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="dt-steps-bar" aria-label="Booking progress">
                        <div class="dt-step-indicator is-active" data-step-indicator>
                            <span>01</span>
                            <strong>Your Info</strong>
                        </div>
                        <div class="dt-step-indicator" data-step-indicator>
                            <span>02</span>
                            <strong>Tattoo Idea</strong>
                        </div>
                        <div class="dt-step-indicator" data-step-indicator>
                            <span>03</span>
                            <strong>Schedule</strong>
                        </div>
                    </div>

                    <!-- STEP 1: PERSONAL DETAILS -->
                    <div class="dt-form-step is-active" data-step="0">
                        <div class="dt-field-row">
                            <div class="dt-field">
                                <label for="full_name">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" placeholder="Your full name" autocomplete="name" required>
                                <span class="dt-field-error"></span>
                            </div>

                            <div class="dt-field">
                                <label for="phone">Phone / WhatsApp *</label>
                                <input type="tel" id="phone" name="phone" placeholder="+91 XXXXX XXXXX" autocomplete="tel" required>
                                <span class="dt-field-error"></span>
                            </div>
                        </div>

                        <div class="dt-field">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email" required>
                            <span class="dt-field-error"></span>
                        </div>

                        <div class="dt-field-row">
                            <div class="dt-field">
                                <label for="category">Tattoo Category *</label>
                                <select id="category" name="category" required>
                                    <option value="">Select a category</option>
                                    <option value="Realistic Tattoos">Realistic Tattoos</option>
                                    <option value="Black &amp; Grey Tattoos">Black &amp; Grey Tattoos</option>
                                    <option value="Fine Line Tattoos">Fine Line Tattoos</option>
                                    <option value="Religious &amp; Spiritual">Religious &amp; Spiritual</option>
                                    <option value="Geometric &amp; Linework">Geometric &amp; Linework</option>
                                    <option value="Small &amp; Minimal">Small &amp; Minimal</option>
                                    <option value="Custom &amp; Illustrative">Custom &amp; Illustrative</option>
                                    <option value="Not Sure Yet / Consultation">Not Sure Yet / Consultation</option>
                                </select>
                                <span class="dt-field-error"></span>
                            </div>

                            <div class="dt-field">
                                <label for="preferred_artist">Preferred Artist (Optional)</label>
                                <input type="text" id="preferred_artist" name="preferred_artist" placeholder="e.g. Karan Singh / No preference">
                                <span class="dt-field-error"></span>
                            </div>
                        </div>

                        <div class="dt-form-nav">
                            <span class="font-mono" style="font-size:0.66rem; color:var(--ink-muted-dark);">STEP 1 OF 3</span>
                            <button type="button" class="dt-btn dt-btn-light" data-next-step>NEXT: TATTOO IDEA →</button>
                        </div>
                    </div>

                    <!-- STEP 2: TATTOO DETAILS & REFERENCE IMAGES -->
                    <div class="dt-form-step" data-step="1">
                        <div class="dt-field-row">
                            <div class="dt-field">
                                <label for="placement">Body Placement *</label>
                                <input type="text" id="placement" name="placement" placeholder="e.g. Forearm, Upper Arm, Back" required>
                                <span class="dt-field-error"></span>
                            </div>

                            <div class="dt-field">
                                <label for="size">Approximate Size *</label>
                                <input type="text" id="size" name="size" placeholder="e.g. 4 x 6 inches / Half Sleeve" required>
                                <span class="dt-field-error"></span>
                            </div>
                        </div>

                        <div class="dt-field">
                            <label for="description">Tattoo Description / Concept *</label>
                            <textarea id="description" name="description" rows="4" placeholder="Describe the style, elements, meaning, and anything else we should know..." required></textarea>
                            <span class="dt-field-error"></span>
                        </div>

                        <div class="dt-field">
                            <label for="reference_images">Reference Images (Optional)</label>
                            <div class="dt-file-drop">
                                <input type="file" id="reference_images" name="reference_images[]" accept="image/jpeg,image/png,image/webp" multiple>
                                <span class="dt-field-hint">Max 3 images (JPG, PNG, WebP). Up to 3 MB each / 7 MB total. Attached to email only — never stored permanently.</span>
                                <div class="dt-file-list" id="dtFileList"></div>
                            </div>
                            <span class="dt-field-error"></span>
                        </div>

                        <div class="dt-form-nav">
                            <button type="button" class="dt-btn dt-btn-outline-light" data-prev-step>← BACK</button>
                            <button type="button" class="dt-btn dt-btn-light" data-next-step>NEXT: SCHEDULE →</button>
                        </div>
                    </div>

                    <!-- STEP 3: DATE, TIME & CONSENT -->
                    <div class="dt-form-step" data-step="2">
                        <div class="dt-field-row">
                            <div class="dt-field">
                                <label for="preferred_date">Preferred Date *</label>
                                <input type="date" id="preferred_date" name="preferred_date" required>
                                <span class="dt-field-error"></span>
                            </div>

                            <div class="dt-field">
                                <label for="preferred_time">Preferred Time *</label>
                                <select id="preferred_time" name="preferred_time" required>
                                    <option value="">Select preferred slot</option>
                                    <option value="Morning">Morning</option>
                                    <option value="Afternoon">Afternoon</option>
                                    <option value="Evening">Evening</option>
                                    <option value="Flexible">Flexible</option>
                                </select>
                                <span class="dt-field-error"></span>
                            </div>
                        </div>

                        <div class="dt-field">
                            <label for="notes">Additional Notes (Optional)</label>
                            <textarea id="notes" name="notes" rows="3" placeholder="Cover-up details, preferred contact method, or questions..."></textarea>
                            <span class="dt-field-error"></span>
                        </div>

                        <div class="dt-field">
                            <label class="dt-checkbox">
                                <input type="checkbox" name="consent" value="1" required>
                                <span>I understand this is a booking <strong>request</strong> (not a confirmed appointment) and consent to Dimension Tattoo using my submitted details and reference images solely to respond to my enquiry.</span>
                            </label>
                            <span class="dt-field-error"></span>
                        </div>

                        <div class="dt-form-nav">
                            <button type="button" class="dt-btn dt-btn-outline-light" data-prev-step>← BACK</button>
                            <button type="submit" class="dt-btn dt-btn-accent dt-btn-lg" id="dtBookingSubmit">SEND BOOKING REQUEST</button>
                        </div>
                    </div>
                </form>

                <p class="dt-booking-disclaimer">
                    PRIVACY NOTE: Dimension Tattoo does not store booking submissions or uploaded images in any database. All data is transmitted directly to <?= dt_e($appConfig['email']) ?>.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
