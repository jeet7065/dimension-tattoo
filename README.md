# Dimension Tattoo — Official Website

A monochrome, editorial brutalist tattoo studio website built with **HTML5, CSS3, Vanilla JavaScript, PHP 8.x, PHPMailer (Gmail SMTP), GSAP + ScrollTrigger, and Lenis** — with **NO database**.

---

## Key Features
- **Brand Identity:** `#080808` Black / `#FFFFFF` White / `#FF3503` accent (~5% usage only). Preserved original `logo.png`.
- **Typography:** Anton (hero headlines), Oswald (headings), Inter (body), Space Mono (editorial metadata & numbering).
- **Verified Media:** Uses all 23 unique supplied tattoo photos (`12.jpg` was detected as an exact MD5 duplicate of `10.jpg` and skipped in display), converted `about-image.heic` → `assets/images/about-owner.jpg`, and lazy-loaded all 3 supplied vertical MP4 videos. Original `/photos-and-videos/` folder is completely untouched.
- **Database-Free Booking System:** 3-step booking wizard submitting directly to `dimensiontattoo2019@gmail.com` via PHPMailer + authenticated Gmail SMTP (STARTTLS, port 587). Includes:
  - Server-side & client-side validation
  - CSRF protection & session-based rate limiting
  - Honeypot anti-spam trap
  - Strict reference image upload checks (JPG/PNG/WebP, max 3 files, 3 MB each / 7 MB total) attached temporarily and deleted immediately after sending
  - Customer acknowledgement email (explicitly stating it is a **REQUEST**, not a confirmed appointment)
  - Honest error handling with WhatsApp fallback if SMTP is unavailable or fails
- **Bluehost Shared Hosting Ready:** No Node.js required in production; Composer `vendor/` dependencies are included locally.

---

## Local Development (XAMPP)
1. Ensure Apache is running in XAMPP and the project lives at `C:\xampp\htdocs\dimension-tattoo\`.
2. Copy `.env.example` to `.env`:
   ```powershell
   Copy-Item .env.example .env
   ```
3. Fill in your Gmail SMTP credentials inside `.env` (see below).
4. Open `http://localhost/dimension-tattoo/` in your browser.

---

## Composer Dependencies
Already installed in `vendor/` (`phpmailer/phpmailer` v7.5.0). To reinstall or update locally:
```bash
composer install --no-interaction --prefer-dist
```
Do **not** commit `.env` to Git. Deploy the `vendor/` folder directly to Bluehost if SSH/Composer is unavailable on your hosting plan.

---

## Gmail SMTP & App Password Setup
1. Sign in to the Gmail account you want to send booking emails from.
2. Enable **2-Step Verification** in **Google Account → Security**.
3. Open **Google Account → Security → App passwords**.
4. Create a new app password (name it `Dimension Tattoo Website`).
5. Copy the generated 16-character password (no spaces) into `.env`:
   ```env
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_ENCRYPTION=tls
   MAIL_USERNAME=your-smtp-account@gmail.com
   MAIL_PASSWORD=your16charapppassword
   MAIL_FROM_ADDRESS=your-smtp-account@gmail.com
   MAIL_FROM_NAME="Dimension Tattoo"
   MAIL_TO_ADDRESS=dimensiontattoo2019@gmail.com
   MAIL_TO_NAME="Dimension Tattoo"
   ```

> **Note:** On Gmail SMTP, `MAIL_FROM_ADDRESS` should match `MAIL_USERNAME`. The client's email is automatically set as `Reply-To`, so replying in Gmail goes straight to the customer.

---

## Bluehost cPanel Deployment
1. Upload the project files into `public_html/` (or your addon domain root) via **cPanel File Manager** or SFTP.
2. **Important Security Step:** Upload `.env` **one level above `public_html/`** (e.g., `/home/yourusername/.env`). The bootstrap loader in `app/Helpers/helpers.php` automatically checks both the project root and its parent directory.
3. Verify `.htaccess` was uploaded (hidden dotfiles may be hidden by default in File Manager — enable **Show Hidden Files**).
4. Ensure PHP version in **cPanel → MultiPHP Manager** is set to **PHP 8.2 or 8.3** with `openssl`, `fileinfo`, `mbstring`, and `curl` enabled.
5. Update `robots.txt` and `sitemap.xml` by replacing `https://dimensiontattoo.example` with your real live domain.
6. Test the live booking form with a real email + 1 reference image attachment and verify both the studio email and customer acknowledgement arrive.

---

## Updating Photos, Videos & Business Details
- **Business info, phones, email, upload limits:** Edit `config/app.php`.
- **Portfolio photos, categories, titles, alt text, services, videos:** Edit `config/portfolio.php`.
- **Add new tattoo photos:** Drop images into `assets/images/work/` and add an entry to `'works'` in `config/portfolio.php`.
- **Replace founder photo:** Replace `assets/images/about-owner.jpg` (portrait aspect ratio recommended).
- **Replace videos:** Replace files in `assets/videos/` and matching poster images in `assets/images/posters/`.

---

## Project Structure
```
dimension-tattoo/
├── app/
│   ├── Helpers/helpers.php        # Env loader, CSRF, rate limit, URL helpers
│   └── Services/
│       ├── MailService.php        # PHPMailer Gmail SMTP dispatch + ack email
│       └── UploadService.php      # Temp-only validated image attachments
├── config/
│   ├── app.php                    # Studio metadata, contacts, upload limits
│   ├── mail.php                   # SMTP config from .env
│   └── portfolio.php              # Verified 23-piece portfolio + 3 videos manifest
├── includes/
│   ├── header.php                 # Shared <head>, fonts, SEO, JSON-LD, preloader
│   ├── navigation.php             # Shared header nav + mobile fullscreen drawer
│   ├── booking-cta.php            # Reusable high-impact booking CTA
│   └── footer.php                 # Shared footer, lightbox, Lenis/GSAP scripts
├── assets/
│   ├── css/                       # main.css, components.css, animations.css, responsive.css
│   ├── js/                        # main.js, animations.js, gallery.js, booking.js
│   ├── images/                    # logo.png, about-owner.jpg, work/, posters/
│   └── videos/                    # editted-video.mp4, video-1.mp4, video-2.mp4
├── pages/                         # about.php, services.php, gallery.php, contact.php
├── public/booking-submit.php      # Database-free POST booking endpoint
├── photos-and-videos/             # Untouched original supplied assets
├── vendor/                        # Composer PHPMailer dependencies
├── index.php                      # Homepage
├── .htaccess                      # Protects private dirs & enables caching/gzip
├── .env.example                   # Placeholder SMTP configuration
├── robots.txt
└── sitemap.xml
```
