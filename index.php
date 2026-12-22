<?php
require_once __DIR__ . '/data/portfolio.php';

$brand = $portfolio['brand'];
$navItems = $portfolio['nav'];
$about = $portfolio['about'];
$works = $portfolio['works'];
$experience = $portfolio['experience'];
$contactSection = $portfolio['contact_section'];
$footer = $portfolio['footer'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($brand['title'], ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="Portofolio Full Stack Developer &amp; Product Designer oleh Matthew. Layanan pembuatan web, aplikasi, dan design system." />

  <!-- Google Fonts: Anton & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css" />

  <!-- GSAP & ScrollTrigger (deferred) -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
  <script src="assets/js/main.js" defer></script>
</head>
<body>
  <!-- 1. Floating Top Navigation Bar -->
  <header class="site-header">
    <nav class="nav-pill" aria-label="Navigasi utama">
      <a href="#hero" class="brand-link">
        <span class="brand-mark" aria-hidden="true">
          <img src="assets/img/logo.png" alt="" width="36" height="36" class="brand-logo-img" />
        </span>
        <span class="brand-text">
          <span class="brand-prefix"><?= htmlspecialchars($brand['prefix'], ENT_QUOTES, 'UTF-8') ?></span>
          <span class="brand-name"><?= htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8') ?></span>
        </span>
      </a>

      <div class="nav-links" id="desktopNav">
        <?php foreach ($navItems as $idx => $item): ?>
          <?php if ($idx > 0): ?>
            <span class="nav-sep" aria-hidden="true">/</span>
          <?php endif; ?>
          <?php if ($item['action'] === 'modal'): ?>
            <button type="button" class="nav-link nav-link-btn" data-open-contact>
              <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
            </button>
          <?php else: ?>
            <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>" class="nav-link">
              <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>

      <div class="nav-actions">
        <button
          type="button"
          class="mobile-menu-btn"
          id="mobileMenuToggle"
          aria-label="Buka menu navigasi"
          aria-expanded="false"
          aria-controls="mobileDrawer"
        >
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <line x1="4" y1="7" x2="20" y2="7" />
            <line x1="4" y1="12" x2="20" y2="12" />
            <line x1="4" y1="17" x2="20" y2="17" />
          </svg>
        </button>
      </div>
    </nav>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer" id="mobileDrawer" hidden>
      <div class="mobile-drawer-inner">
        <?php foreach ($navItems as $item): ?>
          <?php if ($item['action'] === 'modal'): ?>
            <button type="button" class="mobile-nav-item" data-open-contact>
              <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
            </button>
          <?php else: ?>
            <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>" class="mobile-nav-item">
              <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </header>

  <main>
    <!-- 2. Hero Section -->
    <section id="hero" class="hero-section">
      <div class="hero-circle hero-circle-1" aria-hidden="true"></div>
      <div class="hero-circle hero-circle-2" aria-hidden="true"></div>
      <div class="hero-circle hero-circle-3" aria-hidden="true"></div>

      <div class="container hero-top">
        <div class="hero-role">
          <p class="text-mask"><span class="text-mask-inner js-hero-mask"><?= htmlspecialchars($brand['role_line_1'], ENT_QUOTES, 'UTF-8') ?></span></p>
          <p class="text-mask"><span class="text-mask-inner js-hero-mask"><?= htmlspecialchars($brand['role_line_2'], ENT_QUOTES, 'UTF-8') ?></span></p>
        </div>
      </div>

      <div class="hero-stage">
        <div class="marquee-wrapper" aria-hidden="true">
          <div class="marquee-track marquee-slow">
            <span class="font-display hero-marquee-text">
              <?= htmlspecialchars($brand['hero_marquee'], ENT_QUOTES, 'UTF-8') ?>
            </span>
            <span class="font-display hero-marquee-text">
              <?= htmlspecialchars($brand['hero_marquee'], ENT_QUOTES, 'UTF-8') ?>
            </span>
          </div>
        </div>

        <h1 class="sr-only">Code by Matthew, Freelance Full Stack Web and App Developer</h1>

        <div class="hero-portrait-wrap js-hero-portrait">
          <div class="hero-portrait-frame">
            <img
              src="<?= htmlspecialchars($brand['portrait_url'], ENT_QUOTES, 'UTF-8') ?>"
              alt="<?= htmlspecialchars($brand['portrait_alt'], ENT_QUOTES, 'UTF-8') ?>"
              width="900"
              height="1200"
              fetchpriority="high"
              class="hero-portrait-img"
              onerror="this.onerror=null;this.src='https://placehold.co/600x800/111111/ffffff?text=MATTHEW';"
            />
            <div class="hero-portrait-vignette" aria-hidden="true"></div>
          </div>
        </div>
      </div>

      <div class="container hero-bottom">
        <a href="#about" class="scroll-down-btn gsap-magnetic js-hero-fade">
          <span>Scroll down</span>
          <svg class="scroll-down-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" y1="5" x2="12" y2="19" />
            <polyline points="19 12 12 19 5 12" />
          </svg>
        </a>
      </div>
    </section>

    <!-- 3. Section 02/05 : /ABOUT -->
    <section id="about" class="about-section">
      <div class="container">
        <div class="section-index-row">
          <span class="section-index"><?= htmlspecialchars($about['index'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>

        <div class="about-grid">
          <div class="about-left js-reveal-about">
            <h2 class="font-display section-display-title text-white text-mask">
              <span class="text-mask-inner js-text-mask"><?= htmlspecialchars($about['heading'], ENT_QUOTES, 'UTF-8') ?></span>
            </h2>
            <div class="about-arrow" aria-hidden="true">
              <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="19" x2="19" y2="5" />
                <polyline points="9 5 19 5 19 15" />
              </svg>
            </div>
          </div>

          <div class="about-right js-reveal-about">
            <p class="about-bio">
              &ldquo;<?= htmlspecialchars($about['bio'], ENT_QUOTES, 'UTF-8') ?>&rdquo;
            </p>
            <div class="about-status-wrap">
              <p class="about-status">
                <?= htmlspecialchars($about['status'], ENT_QUOTES, 'UTF-8') ?>
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Marquee Ticker Banner -->
    <div class="ticker-banner marquee-wrapper" aria-hidden="true">
      <div class="marquee-track marquee-fast">
        <span class="font-display ticker-text"><?= htmlspecialchars($about['ticker'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="font-display ticker-text"><?= htmlspecialchars($about['ticker'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="font-display ticker-text"><?= htmlspecialchars($about['ticker'], ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    </div>

    <!-- 5. Section 03/05 : /WORKS -->
    <section id="works" class="works-section">
      <div class="container">
        <div class="section-index-row works-index-row">
          <span class="section-index section-index-dark"><?= htmlspecialchars($works['index'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>

        <div class="works-header">
          <div class="works-header-copy js-reveal-works">
            <h2 class="font-display section-display-title text-ink text-mask">
              <span class="text-mask-inner js-text-mask"><?= htmlspecialchars($works['heading'], ENT_QUOTES, 'UTF-8') ?></span>
            </h2>
            <p class="works-intro">
              <?= htmlspecialchars($works['intro'], ENT_QUOTES, 'UTF-8') ?>
            </p>
          </div>
        </div>

        <div class="carousel-toolbar">
          <span class="carousel-label"><?= htmlspecialchars($works['section_label'], ENT_QUOTES, 'UTF-8') ?></span>
          <div class="carousel-controls">
            <button type="button" id="prevWorkBtn" class="btn-icon-circle gsap-magnetic" aria-label="Proyek sebelumnya">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 18 9 12 15 6" />
              </svg>
            </button>
            <button type="button" id="nextWorkBtn" class="btn-icon-circle gsap-magnetic" aria-label="Proyek berikutnya">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6" />
              </svg>
            </button>
          </div>
        </div>

        <div id="worksCarousel" class="works-carousel no-scrollbar">
          <div id="worksMarqueeTrack" class="works-marquee-track">
            <?php for ($copy = 0; $copy < 2; $copy++): ?>
              <?php foreach ($works['projects'] as $idx => $project): ?>
                <article class="work-card" data-project-index="<?= (int) $idx ?>"<?= $copy === 1 ? ' aria-hidden="true"' : '' ?>>
                  <button
                    type="button"
                    class="work-card-trigger"
                    data-open-project="<?= (int) $idx ?>"
                    <?= $copy === 1 ? 'tabindex="-1"' : '' ?>
                    aria-label="Lihat detail proyek <?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?>"
                  >
                    <div class="work-card-media">
                      <img
                        src="<?= htmlspecialchars($project['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?>"
                        width="900"
                        height="675"
                        loading="lazy"
                        class="work-card-img"
                        onerror="this.onerror=null;this.src='https://placehold.co/800x600/e5e5e5/111111?text=<?= urlencode($project['title']) ?>';"
                      />
                      <span class="work-card-badge"><?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?></span>
                      <div class="work-card-overlay" aria-hidden="true">
                        <div class="work-card-arrow">
                          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7" />
                            <polyline points="7 7 17 7 17 17" />
                          </svg>
                        </div>
                      </div>
                    </div>
                    <div class="work-card-meta">
                      <h3 class="font-display work-card-title"><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                      <div class="work-card-sub">
                        <span><?= htmlspecialchars($project['category'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span aria-hidden="true">&bull;</span>
                        <span><?= htmlspecialchars($project['year'], ENT_QUOTES, 'UTF-8') ?></span>
                      </div>
                    </div>
                  </button>
                </article>
              <?php endforeach; ?>
            <?php endfor; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. Section 04/05 : Experience -->
    <section id="experience" class="experience-section">
      <div class="container">
        <div class="section-index-row works-index-row">
          <span class="section-index"><?= htmlspecialchars($experience['index'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>

        <div class="experience-section-header js-reveal-experience">
          <h2 class="font-display section-display-title text-white text-mask">
            <span class="text-mask-inner js-text-mask"><?= htmlspecialchars($experience['heading'], ENT_QUOTES, 'UTF-8') ?></span>
          </h2>
          <p class="experience-section-intro">
            <?= htmlspecialchars($experience['intro'], ENT_QUOTES, 'UTF-8') ?>
          </p>
        </div>

        <div class="experience-columns">
          <!-- Riwayat Kerja -->
          <div class="experience-group">
            <h3 class="experience-group-title"><?= htmlspecialchars($experience['work_title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <div class="experience-timeline">
              <?php foreach ($experience['work'] as $item): ?>
                <article class="experience-row">
                  <div class="experience-row-num"><?= htmlspecialchars($item['number'], ENT_QUOTES, 'UTF-8') ?></div>
                  <div class="experience-row-main">
                    <div class="experience-row-top">
                      <h4 class="experience-row-role"><?= htmlspecialchars($item['role'], ENT_QUOTES, 'UTF-8') ?></h4>
                      <span class="experience-row-period"><?= htmlspecialchars($item['period'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <p class="experience-row-company">
                      <?= htmlspecialchars($item['company'], ENT_QUOTES, 'UTF-8') ?><?= !empty($item['location']) ? ' &bull; ' . htmlspecialchars($item['location'], ENT_QUOTES, 'UTF-8') : '' ?>
                    </p>
                    <?php if (!empty($item['desc'])): ?>
                      <p class="experience-row-desc"><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Organisasi -->
          <div class="experience-group">
            <h3 class="experience-group-title"><?= htmlspecialchars($experience['organization_title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <div class="experience-timeline">
              <?php foreach ($experience['organization'] as $item): ?>
                <article class="experience-row">
                  <div class="experience-row-num"><?= htmlspecialchars($item['number'], ENT_QUOTES, 'UTF-8') ?></div>
                  <div class="experience-row-main">
                    <div class="experience-row-top">
                      <h4 class="experience-row-role"><?= htmlspecialchars($item['role'], ENT_QUOTES, 'UTF-8') ?></h4>
                      <span class="experience-row-period"><?= htmlspecialchars($item['period'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <p class="experience-row-company">
                      <?= htmlspecialchars($item['company'], ENT_QUOTES, 'UTF-8') ?><?= !empty($item['location']) ? ' &bull; ' . htmlspecialchars($item['location'], ENT_QUOTES, 'UTF-8') : '' ?>
                    </p>
                    <?php if (!empty($item['desc'])): ?>
                      <p class="experience-row-desc"><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. Section 05/05 : Contact Me -->
    <section id="contact-section" class="contact-section">
      <div class="container">
        <div class="section-index-row">
          <span class="section-index"><?= htmlspecialchars($contactSection['index'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>

        <div class="contact-grid">
          <!-- Left: Circular Portrait + Name -->
          <div class="contact-profile js-reveal-contact">
            <div class="contact-avatar-wrap">
              <img
                src="<?= htmlspecialchars($contactSection['photo'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($contactSection['photo_alt'], ENT_QUOTES, 'UTF-8') ?>"
                width="480"
                height="480"
                loading="lazy"
                class="contact-avatar"
                onerror="this.onerror=null;this.src='https://placehold.co/480x480/181818/ffffff?text=PHOTO';"
              />
            </div>
            <h3 class="font-display contact-name text-mask">
              <span class="text-mask-inner js-text-mask"><?= htmlspecialchars($contactSection['name'], ENT_QUOTES, 'UTF-8') ?></span>
            </h3>
            <p class="contact-subtitle">
              <?= htmlspecialchars($contactSection['subtitle'], ENT_QUOTES, 'UTF-8') ?>
            </p>
          </div>

          <!-- Right: CONTACT ME + Social Links -->
          <div class="contact-info js-reveal-contact">
            <h2 class="font-display contact-heading text-mask">
              <span class="text-mask-inner js-text-mask"><?= htmlspecialchars($contactSection['heading'], ENT_QUOTES, 'UTF-8') ?></span>
            </h2>

            <ul class="contact-socials">
              <?php foreach ($contactSection['socials'] as $social): ?>
                <li class="contact-social-row">
                  <a
                    href="<?= htmlspecialchars($social['url'], ENT_QUOTES, 'UTF-8') ?>"
                    <?= $social['platform'] !== 'email' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                    class="contact-social-item"
                  >
                    <span class="contact-social-icon" aria-hidden="true">
                      <?php if ($social['platform'] === 'instagram'): ?>
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                          <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                          <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                        </svg>
                      <?php elseif ($social['platform'] === 'tiktok'): ?>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                          <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
                        </svg>
                      <?php elseif ($social['platform'] === 'youtube'): ?>
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                          <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z" />
                        </svg>
                      <?php elseif ($social['platform'] === 'email'): ?>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <rect x="2" y="4" width="20" height="16" rx="2" />
                          <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                      <?php endif; ?>
                    </span>
                    <span class="font-display contact-social-handle">
                      <?= htmlspecialchars($social['handle'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- 7. Footer Section -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-signature-wrap">
        <div class="font-display footer-signature text-mask" aria-hidden="true">
          <span class="text-mask-inner js-text-mask"><?= htmlspecialchars($footer['signature'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
      </div>

      <div class="footer-bottom">
        <span><?= htmlspecialchars($footer['copyright'], ENT_QUOTES, 'UTF-8') ?></span>
        <span><?= htmlspecialchars($footer['availability'], ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    </div>
  </footer>

  <!-- Contact / Hire Me Modal -->
  <div
    id="contactModal"
    class="modal-backdrop"
    role="dialog"
    aria-modal="true"
    aria-labelledby="contactModalTitle"
    hidden
  >
    <div class="modal-card modal-card-sm">
      <button type="button" class="modal-close-btn" data-close-contact aria-label="Tutup modal kontak">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
      </button>

      <span class="modal-eyebrow">PROJECT INQUIRY</span>
      <h3 id="contactModalTitle" class="font-display modal-title">HIRE ME</h3>

      <form id="contactForm" class="contact-form" novalidate>
        <div class="form-field">
          <label for="contactName" class="form-label">Nama Anda</label>
          <input id="contactName" name="name" type="text" required placeholder="Nama lengkap atau perusahaan" class="form-input" />
        </div>
        <div class="form-field">
          <label for="contactChannel" class="form-label">Email / WhatsApp</label>
          <input id="contactChannel" name="contact" type="text" required placeholder="email@domain.com atau +62..." class="form-input" />
        </div>
        <div class="form-field">
          <label for="contactDetails" class="form-label">Detail Proyek</label>
          <textarea id="contactDetails" name="details" rows="3" required placeholder="Ceritakan singkat tentang produk, timeline, dan kebutuhan teknis Anda..." class="form-input form-textarea"></textarea>
        </div>

        <div id="contactError" class="form-error" role="alert" hidden></div>

        <button type="submit" id="contactSubmitBtn" class="btn-submit gsap-magnetic">
          <span class="btn-submit-label">Kirim Pesan Proyek</span>
        </button>
      </form>

      <div id="contactSuccess" class="contact-success" hidden>
        <div class="success-icon" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" />
          </svg>
        </div>
        <h4 class="font-display success-title">Pesan Terkirim!</h4>
        <p id="contactSuccessMsg" class="success-desc">Matthew akan segera menghubungi Anda dalam 1x24 jam kerja.</p>
      </div>
    </div>
  </div>

  <!-- Project Detail Preview Modal -->
  <div
    id="projectModal"
    class="modal-backdrop"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalProjectTitle"
    hidden
  >
    <div class="modal-card modal-card-lg">
      <button type="button" class="modal-close-btn modal-close-floating" data-close-project aria-label="Tutup pratinjau proyek">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
      </button>

      <div class="project-modal-media">
        <img id="modalProjectImg" src="" alt="Pratinjau proyek" width="900" height="506" class="project-modal-img" />
      </div>

      <div class="project-modal-body">
        <div class="project-modal-meta">
          <span id="modalProjectCategory">CATEGORY</span>
          <span id="modalProjectYear">2025</span>
        </div>
        <h3 id="modalProjectTitle" class="font-display project-modal-title">PROJECT</h3>
        <p id="modalProjectDesc" class="project-modal-desc"></p>
        <div class="project-modal-footer">
          <button type="button" class="btn-text-muted" data-close-project>Tutup</button>
          <button type="button" id="discussSimilarBtn" class="btn-dark-pill gsap-magnetic">
            Diskusikan Proyek Serupa
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    window.PORTFOLIO_DATA = <?= json_encode([
        'projects' => $works['projects'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  </script>
</body>
</html>
