/**
 * Code by Matthew — Portfolio Interactions & GSAP Animations
 */

document.addEventListener('DOMContentLoaded', () => {
  const data = window.PORTFOLIO_DATA || { projects: [], processSteps: [] };

  // =========================================================================
  // 1. GSAP + ScrollTrigger Setup (respecting prefers-reduced-motion)
  // =========================================================================
  const hasGsap = typeof window.gsap !== 'undefined';
  const hasScrollTrigger = typeof window.ScrollTrigger !== 'undefined';

  if (hasGsap && hasScrollTrigger) {
    window.gsap.registerPlugin(window.ScrollTrigger);

    const mm = window.gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
      const gsap = window.gsap;

      // Hero Entrance (with Masking Text Reveal)
      const heroTl = gsap.timeline({ defaults: { ease: 'power4.out' } });
      heroTl
        .from('.js-hero-mask', {
          yPercent: 115,
          skewY: 3,
          duration: 0.9,
          stagger: 0.12,
        })
        .from(
          '.js-hero-fade',
          {
            y: 20,
            opacity: 0,
            duration: 0.7,
          },
          '-=0.55'
        )
        .from(
          '.js-hero-portrait',
          {
            y: 48,
            opacity: 0,
            scale: 0.96,
            duration: 0.95,
          },
          '-=0.6'
        );

      // Masking Text Reveal on Scroll (Headings & Signature)
      document.querySelectorAll('.js-text-mask').forEach((el) => {
        gsap.from(el, {
          yPercent: 115,
          skewY: 3,
          duration: 0.95,
          ease: 'power4.out',
          scrollTrigger: {
            trigger: el.closest('.text-mask') || el,
            start: 'top 86%',
            once: true,
          },
        });
      });

      // About Section ScrollTrigger
      if (document.querySelector('.js-reveal-about')) {
        gsap.from('.js-reveal-about', {
          y: 36,
          opacity: 0,
          duration: 0.8,
          stagger: 0.15,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '#about',
            start: 'top 78%',
            once: true,
          },
        });
      }

      // Works Header ScrollTrigger
      if (document.querySelector('.js-reveal-works')) {
        gsap.from('.js-reveal-works', {
          y: 32,
          opacity: 0,
          duration: 0.75,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '#works',
            start: 'top 80%',
            once: true,
          },
        });
      }

      // Works Cards Staggered ScrollTrigger
      if (document.querySelector('.work-card')) {
        gsap.from('.work-card', {
          y: 42,
          opacity: 0,
          duration: 0.8,
          stagger: 0.12,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '#worksCarousel',
            start: 'top 84%',
            once: true,
          },
        });
      }

      // Experience Section ScrollTrigger
      if (document.querySelector('.js-reveal-experience')) {
        gsap.from('.js-reveal-experience', {
          y: 32,
          opacity: 0,
          duration: 0.75,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '#experience',
            start: 'top 80%',
            once: true,
          },
        });
      }

      if (document.querySelector('.experience-row')) {
        gsap.from('.experience-row', {
          y: 28,
          opacity: 0,
          duration: 0.7,
          stagger: 0.12,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '.experience-timeline',
            start: 'top 84%',
            once: true,
          },
        });
      }

      // Contact Section ScrollTrigger
      if (document.querySelector('.js-reveal-contact')) {
        gsap.from('.js-reveal-contact', {
          y: 36,
          opacity: 0,
          duration: 0.8,
          stagger: 0.15,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '#contact-section',
            start: 'top 78%',
            once: true,
          },
        });
      }

      if (document.querySelector('.contact-social-row')) {
        gsap.from('.contact-social-row', {
          x: 28,
          opacity: 0,
          duration: 0.65,
          stagger: 0.1,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '.contact-socials',
            start: 'top 84%',
            once: true,
          },
        });
      }

      document.querySelectorAll('.contact-social-item').forEach((item) => {
        const icon = item.querySelector('.contact-social-icon');
        const handle = item.querySelector('.contact-social-handle');

        item.addEventListener('mouseenter', () => {
          gsap.to(icon, { scale: 1.1, rotation: -6, duration: 0.3, ease: 'back.out(1.7)' });
          gsap.to(handle, { x: 8, duration: 0.3, ease: 'power2.out' });
        });

        item.addEventListener('mouseleave', () => {
          gsap.to(icon, { scale: 1, rotation: 0, duration: 0.3, ease: 'power2.out' });
          gsap.to(handle, { x: 0, duration: 0.3, ease: 'power2.out' });
        });
      });

      // ---------------------------------------------------------------------
      // GSAP Magnetic & Tactile Button Animations
      // ---------------------------------------------------------------------
      document.querySelectorAll('.gsap-magnetic').forEach((btn) => {
        const strength = btn.classList.contains('btn-circle-cta') ? 0.22 : 0.3;

        btn.addEventListener('mouseenter', () => {
          gsap.to(btn, {
            scale: 1.04,
            duration: 0.3,
            ease: 'power2.out',
          });
        });

        btn.addEventListener('mousemove', (e) => {
          const rect = btn.getBoundingClientRect();
          const relX = e.clientX - rect.left - rect.width / 2;
          const relY = e.clientY - rect.top - rect.height / 2;

          gsap.to(btn, {
            x: relX * strength,
            y: relY * strength,
            duration: 0.28,
            ease: 'power2.out',
          });
        });

        btn.addEventListener('mouseleave', () => {
          gsap.to(btn, {
            x: 0,
            y: 0,
            scale: 1,
            duration: 0.55,
            ease: 'elastic.out(1, 0.5)',
          });
        });

        btn.addEventListener('mousedown', () => {
          gsap.to(btn, { scale: 0.95, duration: 0.12, ease: 'power2.out' });
        });

        btn.addEventListener('mouseup', () => {
          gsap.to(btn, { scale: 1.04, duration: 0.2, ease: 'power2.out' });
        });
      });

      // ---------------------------------------------------------------------
      // GSAP Continuous Horizontal Marquee for Works Carousel
      // ---------------------------------------------------------------------
      const worksCarouselEl = document.getElementById('worksCarousel');
      const worksMarqueeTrack = document.getElementById('worksMarqueeTrack');
      const prevBtn = document.getElementById('prevWorkBtn');
      const nextBtn = document.getElementById('nextWorkBtn');

      if (worksCarouselEl && worksMarqueeTrack) {
        const worksMarqueeTween = gsap.to(worksMarqueeTrack, {
          xPercent: -50,
          duration: 18,
          ease: 'none',
          repeat: -1,
        });

        worksMarqueeTween.totalTime(worksMarqueeTween.duration() * 50);

        worksCarouselEl.addEventListener('mouseenter', () => {
          worksMarqueeTween.pause();
        });

        worksCarouselEl.addEventListener('mouseleave', () => {
          worksMarqueeTween.play();
        });

        if (prevBtn && nextBtn) {
          const stepTime = worksMarqueeTween.duration() / Math.max(data.projects.length, 1);

          const nudgeMarquee = (delta) => {
            const wasPaused = worksMarqueeTween.paused();
            worksMarqueeTween.pause();
            gsap.to(worksMarqueeTween, {
              totalTime: worksMarqueeTween.totalTime() + delta,
              duration: 0.55,
              ease: 'power2.out',
              overwrite: true,
              onComplete: () => {
                if (!wasPaused) worksMarqueeTween.play();
              },
            });
          };

          prevBtn.addEventListener('click', () => nudgeMarquee(-stepTime));
          nextBtn.addEventListener('click', () => nudgeMarquee(stepTime));
        }
      }

      // ---------------------------------------------------------------------
      // GSAP Card Hover Animations
      // ---------------------------------------------------------------------
      document.querySelectorAll('.work-card').forEach((card) => {
        const img = card.querySelector('.work-card-img');
        const overlay = card.querySelector('.work-card-overlay');
        const arrow = card.querySelector('.work-card-arrow');
        const title = card.querySelector('.work-card-title');

        card.addEventListener('mouseenter', () => {
          gsap.to(img, {
            scale: 1.07,
            duration: 0.6,
            ease: 'power3.out',
          });
          gsap.to(overlay, {
            opacity: 1,
            duration: 0.35,
            ease: 'power2.out',
          });
          gsap.to(arrow, {
            scale: 1,
            opacity: 1,
            rotation: 0,
            duration: 0.4,
            ease: 'back.out(1.7)',
          });
          gsap.to(title, {
            y: -4,
            duration: 0.35,
            ease: 'power2.out',
          });
        });

        card.addEventListener('mouseleave', () => {
          gsap.to(img, {
            scale: 1,
            duration: 0.55,
            ease: 'power3.out',
          });
          gsap.to(overlay, {
            opacity: 0,
            duration: 0.3,
            ease: 'power2.out',
          });
          gsap.to(arrow, {
            scale: 0.65,
            opacity: 0,
            rotation: -12,
            duration: 0.25,
            ease: 'power2.in',
          });
          gsap.to(title, {
            y: 0,
            duration: 0.35,
            ease: 'power2.out',
          });
        });
      });
    });
  }

  // =========================================================================
  // 2. Mobile Navigation Drawer
  // =========================================================================
  const mobileMenuToggle = document.getElementById('mobileMenuToggle');
  const mobileDrawer = document.getElementById('mobileDrawer');

  function closeMobileDrawer() {
    if (!mobileDrawer || !mobileMenuToggle) return;
    mobileDrawer.hidden = true;
    mobileMenuToggle.setAttribute('aria-expanded', 'false');
  }

  if (mobileMenuToggle && mobileDrawer) {
    mobileMenuToggle.addEventListener('click', () => {
      const isOpen = !mobileDrawer.hidden;
      mobileDrawer.hidden = isOpen;
      mobileMenuToggle.setAttribute('aria-expanded', String(!isOpen));
    });

    mobileDrawer.querySelectorAll('a, button').forEach((item) => {
      item.addEventListener('click', closeMobileDrawer);
    });
  }

  // =========================================================================
  // 3. Works Carousel Controls (Fallback when GSAP / reduced motion inactive)
  // =========================================================================
  const worksCarousel = document.getElementById('worksCarousel');
  const prevWorkBtn = document.getElementById('prevWorkBtn');
  const nextWorkBtn = document.getElementById('nextWorkBtn');

  if (worksCarousel && prevWorkBtn && nextWorkBtn && (!hasGsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
    worksCarousel.style.overflowX = 'auto';
    prevWorkBtn.addEventListener('click', () => {
      worksCarousel.scrollBy({ left: -460, behavior: 'smooth' });
    });
    nextWorkBtn.addEventListener('click', () => {
      worksCarousel.scrollBy({ left: 460, behavior: 'smooth' });
    });
  }

  // =========================================================================
  // 4. Modals (Contact & Project Preview)
  // =========================================================================
  const contactModal = document.getElementById('contactModal');
  const contactForm = document.getElementById('contactForm');
  const contactError = document.getElementById('contactError');
  const contactSuccess = document.getElementById('contactSuccess');
  const contactSuccessMsg = document.getElementById('contactSuccessMsg');
  const contactSubmitBtn = document.getElementById('contactSubmitBtn');
  const contactSubmitLabel = contactSubmitBtn ? contactSubmitBtn.querySelector('.btn-submit-label') : null;

  const projectModal = document.getElementById('projectModal');
  let lastFocusedEl = null;

  function openContactModal(triggerEl) {
    if (!contactModal) return;
    lastFocusedEl = triggerEl || document.activeElement;
    if (contactForm) {
      contactForm.hidden = false;
      contactForm.reset();
    }
    if (contactSuccess) contactSuccess.hidden = true;
    if (contactError) {
      contactError.hidden = true;
      contactError.textContent = '';
    }
    contactModal.hidden = false;
    document.body.style.overflow = 'hidden';

    if (hasGsap) {
      window.gsap.fromTo(
        contactModal.querySelector('.modal-card'),
        { y: 24, opacity: 0, scale: 0.96 },
        { y: 0, opacity: 1, scale: 1, duration: 0.3, ease: 'power3.out' }
      );
    }

    const firstInput = document.getElementById('contactName');
    if (firstInput) firstInput.focus();
  }

  function closeContactModal() {
    if (!contactModal || contactModal.hidden) return;
    contactModal.hidden = true;
    document.body.style.overflow = '';
    if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
      lastFocusedEl.focus();
    }
  }

  function openProjectModal(index, triggerEl) {
    const project = data.projects[index];
    if (!project || !projectModal) return;

    lastFocusedEl = triggerEl || document.activeElement;

    const imgEl = document.getElementById('modalProjectImg');
    const titleEl = document.getElementById('modalProjectTitle');
    const catEl = document.getElementById('modalProjectCategory');
    const yearEl = document.getElementById('modalProjectYear');
    const descEl = document.getElementById('modalProjectDesc');

    if (imgEl) {
      imgEl.src = project.image;
      imgEl.alt = project.title;
    }
    if (titleEl) titleEl.textContent = project.title;
    if (catEl) catEl.textContent = project.category;
    if (yearEl) yearEl.textContent = project.year;
    if (descEl) descEl.textContent = project.desc;

    projectModal.hidden = false;
    document.body.style.overflow = 'hidden';

    if (hasGsap) {
      window.gsap.fromTo(
        projectModal.querySelector('.modal-card'),
        { y: 24, opacity: 0, scale: 0.96 },
        { y: 0, opacity: 1, scale: 1, duration: 0.3, ease: 'power3.out' }
      );
    }

    const closeBtn = projectModal.querySelector('[data-close-project]');
    if (closeBtn) closeBtn.focus();
  }

  function closeProjectModal() {
    if (!projectModal || projectModal.hidden) return;
    projectModal.hidden = true;
    document.body.style.overflow = '';
    if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
      lastFocusedEl.focus();
    }
  }

  document.querySelectorAll('[data-open-contact]').forEach((el) => {
    el.addEventListener('click', (e) => {
      e.preventDefault();
      openContactModal(el);
    });
  });

  document.querySelectorAll('[data-close-contact]').forEach((el) => {
    el.addEventListener('click', closeContactModal);
  });

  document.querySelectorAll('[data-open-project]').forEach((el) => {
    el.addEventListener('click', () => {
      openProjectModal(Number(el.dataset.openProject), el);
    });
  });

  document.querySelectorAll('[data-close-project]').forEach((el) => {
    el.addEventListener('click', closeProjectModal);
  });

  const discussSimilarBtn = document.getElementById('discussSimilarBtn');
  if (discussSimilarBtn) {
    discussSimilarBtn.addEventListener('click', () => {
      closeProjectModal();
      const contactSectionEl = document.getElementById('contact-section');
      if (contactSectionEl) {
        contactSectionEl.scrollIntoView({ behavior: 'smooth' });
      }
    });
  }

  if (contactModal) {
    contactModal.addEventListener('click', (e) => {
      if (e.target === contactModal) closeContactModal();
    });
  }

  if (projectModal) {
    projectModal.addEventListener('click', (e) => {
      if (e.target === projectModal) closeProjectModal();
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMobileDrawer();
      closeContactModal();
      closeProjectModal();
    }
  });

  // =========================================================================
  // 5. Contact Form Submission via PHP Endpoint
  // =========================================================================
  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      if (contactError) {
        contactError.hidden = true;
        contactError.textContent = '';
      }

      const formData = {
        name: document.getElementById('contactName').value.trim(),
        contact: document.getElementById('contactChannel').value.trim(),
        details: document.getElementById('contactDetails').value.trim(),
      };

      if (contactSubmitBtn) contactSubmitBtn.disabled = true;
      if (contactSubmitLabel) contactSubmitLabel.textContent = 'Mengirim...';

      try {
        const res = await fetch('api/contact.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(formData),
        });

        const result = await res.json();

        if (!res.ok || !result.ok) {
          const firstFieldError = result.errors ? Object.values(result.errors)[0] : '';
          throw new Error(firstFieldError || result.message || 'Gagal mengirim pesan.');
        }

        contactForm.hidden = true;
        if (contactSuccessMsg && result.message) {
          contactSuccessMsg.textContent = result.message;
        }
        if (contactSuccess) contactSuccess.hidden = false;
      } catch (err) {
        if (contactError) {
          contactError.textContent = err.message || 'Terjadi kesalahan saat mengirim pesan.';
          contactError.hidden = false;
        }
      } finally {
        if (contactSubmitBtn) contactSubmitBtn.disabled = false;
        if (contactSubmitLabel) contactSubmitLabel.textContent = 'Kirim Pesan Proyek';
      }
    });
  }
});
