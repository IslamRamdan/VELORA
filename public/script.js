/* =========================================================
   الذهبي لجلي وتلميع الرخام والبلاط — Script
   ========================================================= */

document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Preloader ---------- */
  const preloader = document.querySelector('.preloader');
  window.addEventListener('load', () => {
    setTimeout(() => preloader && preloader.classList.add('hide'), 400);
  });
  setTimeout(() => preloader && preloader.classList.add('hide'), 1800);

  /* ---------- Dynamic year ---------- */
  const yearEl = document.getElementById('currentYear');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  /* ---------- Navbar scroll state ---------- */
  const navbar = document.querySelector('.navbar-luxury');
  const onScrollNav = () => {
    if (window.scrollY > 60) navbar.classList.add('scrolled');
    else navbar.classList.remove('scrolled');
  };
  onScrollNav();
  window.addEventListener('scroll', onScrollNav);

  /* Close mobile menu on link click */
  document.querySelectorAll('.navbar-collapse .nav-link').forEach(link => {
    link.addEventListener('click', () => {
      const collapse = document.querySelector('.navbar-collapse');
      if (collapse.classList.contains('show')) {
        bootstrap.Collapse.getOrCreateInstance(collapse).hide();
      }
    });
  });

  /* ---------- Back to top ---------- */
  const backToTop = document.querySelector('.back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('show', window.scrollY > 500);
    });
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ---------- Hero typing effect ---------- */
  const typedEl = document.getElementById('typedText');
  if (typedEl) {
    const phrases = [
      'يعيد للرخام بريقه الأصلي',
      'يمنح البلاط لمعانًا فاخرًا',
      'يحمي أرضيتك لسنوات طويلة',
      'يجعل منزلك تحفة تلمع دائمًا'
    ];
    let phraseIndex = 0, charIndex = 0, deleting = false;

    const type = () => {
      const current = phrases[phraseIndex];
      if (!deleting) {
        charIndex++;
        typedEl.textContent = current.slice(0, charIndex);
        if (charIndex === current.length) {
          deleting = true;
          setTimeout(type, 1800);
          return;
        }
      } else {
        charIndex--;
        typedEl.textContent = current.slice(0, charIndex);
        if (charIndex === 0) {
          deleting = false;
          phraseIndex = (phraseIndex + 1) % phrases.length;
        }
      }
      setTimeout(type, deleting ? 40 : 70);
    };
    type();
  }

  /* ---------- Hero floating particles ---------- */
  const particlesWrap = document.querySelector('.hero-particles');
  if (particlesWrap) {
    for (let i = 0; i < 28; i++) {
      const span = document.createElement('span');
      span.style.right = Math.random() * 100 + '%';
      span.style.bottom = -Math.random() * 40 + 'px';
      span.style.animationDuration = (8 + Math.random() * 10) + 's';
      span.style.animationDelay = (Math.random() * 10) + 's';
      span.style.width = span.style.height = (2 + Math.random() * 3) + 'px';
      particlesWrap.appendChild(span);
    }
  }

  /* ---------- Lightbox Modal ---------- */
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxVideo = document.getElementById('lightbox-video');
  const lightboxClose = document.getElementById('lightbox-close');

  if (lightbox) {
    document.querySelectorAll('.lightbox-trigger').forEach(item => {
      item.addEventListener('click', () => {
        const type = item.getAttribute('data-type');
        const src = item.getAttribute('data-src');

        if (type === 'image') {
          lightboxImg.src = src;
          lightboxImg.classList.remove('d-none');
          lightboxVideo.classList.add('d-none');
          lightboxVideo.pause();
        } else if (type === 'video') {
          lightboxVideo.src = src;
          lightboxVideo.classList.remove('d-none');
          lightboxImg.classList.add('d-none');
          lightboxVideo.play();
        }

        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
      });
    });

    lightboxClose.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });

    function closeLightbox() {
      lightbox.classList.remove('active');
      document.body.style.overflow = '';
      lightboxVideo.pause();
      setTimeout(() => {
        lightboxImg.src = '';
        lightboxVideo.src = '';
      }, 300);
    }
  }

  /* ---------- Scroll reveal (IntersectionObserver) ---------- */
  const revealEls = document.querySelectorAll('.reveal, .reveal-scale');
  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  revealEls.forEach(el => io.observe(el));

  /* ---------- Animated counters ---------- */
  const counters = document.querySelectorAll('.counter[data-count]');
  const counterIO = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const target = parseInt(el.getAttribute('data-count'), 10);
      const suffixEl = el.querySelector('.count-suffix');
      let current = 0;
      const duration = 1600;
      const steps = 60;
      const increment = target / steps;
      const stepTime = duration / steps;
      const numNode = el.firstChild;

      const tick = () => {
        current += increment;
        if (current >= target) {
          el.childNodes[0].nodeValue = target;
        } else {
          el.childNodes[0].nodeValue = Math.floor(current);
          setTimeout(tick, stepTime);
        }
      };
      // Ensure a text node exists before the suffix span
      if (el.childNodes[0].nodeType !== Node.TEXT_NODE) {
        el.insertBefore(document.createTextNode('0'), el.firstChild);
      }
      tick();
      counterIO.unobserve(el);
    });
  }, { threshold: 0.4 });
  counters.forEach(c => counterIO.observe(c));

  /* ---------- Contact form -> WhatsApp ---------- */
  const WHATSAPP_NUMBER = '966502517213';
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('cf-name').value.trim();
      const phone = document.getElementById('cf-phone').value.trim();
      const service = document.getElementById('cf-service').value;
      const area = document.getElementById('cf-area').value.trim();
      const message = document.getElementById('cf-message').value.trim();

      if (!name || !phone || !service) {
        contactForm.classList.add('was-validated');
        return;
      }

      let text = `مرحبًا الذهبي لجلي وتلميع الرخام والبلاط 👋%0A`;
      text += `الاسم: ${name}%0A`;
      text += `رقم الجوال: ${phone}%0A`;
      text += `الخدمة المطلوبة: ${service}%0A`;
      if (area) text += `الحي / المنطقة: ${area}%0A`;
      if (message) text += `تفاصيل إضافية: ${message}%0A`;
      text += `أرجو التواصل معي لتحديد موعد المعاينة.`;

      const url = `https://wa.me/${WHATSAPP_NUMBER}?text=${text}`;
      window.open(url, '_blank');
      contactForm.reset();
      contactForm.classList.remove('was-validated');

      const successMsg = document.getElementById('formSuccess');
      if (successMsg) {
        successMsg.classList.remove('d-none');
        setTimeout(() => successMsg.classList.add('d-none'), 5000);
      }
    });
  }

  /* ---------- Service quick-select from cards to form ---------- */
  document.querySelectorAll('[data-select-service]').forEach(btn => {
    btn.addEventListener('click', () => {
      const service = btn.getAttribute('data-select-service');
      const select = document.getElementById('cf-service');
      if (select) {
        [...select.options].forEach(opt => {
          if (opt.value === service) select.value = service;
        });
      }
      const contactSection = document.getElementById('contact');
      if (contactSection) contactSection.scrollIntoView({ behavior: 'smooth' });
    });
  });

});