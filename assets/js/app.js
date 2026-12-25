(function () {
  const catchCake = document.querySelector('.catch-cake');

  if (catchCake) {
    catchCake.classList.add('cake-preparing');

    window.setTimeout(function () {
      const logo = document.querySelector('.site-brand img');
      if (!logo) {
        catchCake.classList.remove('cake-preparing');
        catchCake.classList.add('cake-landed');
        return;
      }

      const logoRect = logo.getBoundingClientRect();
      const cakeRect = catchCake.getBoundingClientRect();
      const startX = logoRect.left + (logoRect.width / 2);
      const startY = logoRect.top + (logoRect.height / 2);
      const targetX = cakeRect.left + (cakeRect.width / 2);
      const targetY = cakeRect.top + (cakeRect.height / 2);

      catchCake.style.setProperty('--cake-drop-x', (startX - targetX) + 'px');
      catchCake.style.setProperty('--cake-drop-y', (startY - targetY) + 'px');
      catchCake.classList.remove('cake-preparing');
      catchCake.classList.add('cake-entering');

      window.setTimeout(function () {
        catchCake.classList.remove('cake-entering');
        catchCake.classList.add('cake-landed');
      }, 950);
    }, 1500);

    catchCake.addEventListener('click', function () {
      const distanceToBottom =
        document.documentElement.scrollHeight -
        (window.scrollY + window.innerHeight);

      if (distanceToBottom <= 100) {
        const orderUrl = catchCake.getAttribute('data-order-url');
        window.location.href = orderUrl + (orderUrl.includes('?') ? '&' : '?') + 'caught=1';
        return;
      }

      catchCake.classList.remove('chasing');
      void catchCake.offsetWidth;
      catchCake.classList.add('chasing');
      window.scrollBy({
        top: Math.max(window.innerHeight * 0.75, 420),
        behavior: 'smooth'
      });
    });
  }

  const menuToggle = document.querySelector('.menu-toggle');
  const siteNav = document.getElementById('site-navigation');

  if (menuToggle && siteNav) {
    function setMenu(open) {
      siteNav.classList.toggle('open', open);
      menuToggle.classList.toggle('open', open);
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      menuToggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    }

    menuToggle.addEventListener('click', function () {
      setMenu(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    siteNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        setMenu(false);
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        setMenu(false);
      }
    });

    document.addEventListener('click', function (event) {
      if (!siteNav.contains(event.target) && !menuToggle.contains(event.target)) {
        setMenu(false);
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth >= 768) {
        setMenu(false);
      }
    });
  }

  document.querySelectorAll('[data-open-modal]').forEach(function (button) {
    button.addEventListener('click', function () {
      const modal = document.getElementById(button.getAttribute('data-open-modal'));
      if (modal) {
        modal.hidden = false;
        document.body.classList.add('modal-open');
      }
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach(function (button) {
    button.addEventListener('click', function () {
      const modal = button.closest('.modal');
      if (modal) {
        modal.hidden = true;
        document.body.classList.remove('modal-open');
      }
    });
  });

  document.querySelectorAll('.modal').forEach(function (modal) {
    modal.addEventListener('click', function (event) {
      if (event.target === modal) {
        modal.hidden = true;
        document.body.classList.remove('modal-open');
      }
    });
  });

  document.querySelectorAll('.order-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      const name = form.querySelector('[name="customer_name"]').value.trim();
      const phone = form.querySelector('[name="customer_phone"]').value.trim();
      const address = form.querySelector('[name="delivery_address"]').value.trim();
      const errorBox = form.querySelector('.form-error');

      if (!name || !phone || !address) {
        errorBox.hidden = false;
        errorBox.textContent = 'Please fill in your name, phone number, and delivery address.';
        return;
      }

      const normalized = normalizeLkPhone(phone);
      if (!/^94[0-9]{9}$/.test(normalized)) {
        errorBox.hidden = false;
        errorBox.textContent = 'Please enter a valid Sri Lankan WhatsApp number.';
        return;
      }

      const siteName = (window.SITE && window.SITE.name) ? window.SITE.name : 'Shop';
      const ownerWhatsapp = (window.SITE && window.SITE.whatsapp) ? window.SITE.whatsapp : '';
      const message = [
        'New Order — ' + siteName,
        '',
        'Product: ' + form.dataset.product,
        'Price: ' + form.dataset.price,
        'Update: ' + form.dataset.when,
        '',
        'Customer Name: ' + name,
        'Phone Number: ' + normalized,
        'Delivery Address: ' + address
      ].join('\n');

      window.open('https://wa.me/' + ownerWhatsapp + '?text=' + encodeURIComponent(message), '_blank', 'noopener');
      const modal = form.closest('.modal');
      if (modal) {
        modal.hidden = true;
        document.body.classList.remove('modal-open');
      }
    });
  });

  document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
    const slides = Array.from(carousel.querySelectorAll('.bake-slide'));
    const dots = Array.from(carousel.querySelectorAll('.bake-dot'));
    let index = 0;

    function show(next) {
      index = (next + slides.length) % slides.length;
      slides.forEach(function (slide, i) {
        slide.hidden = i !== index;
      });
      dots.forEach(function (dot, i) {
        dot.classList.toggle('active', i === index);
      });
    }

    const prev = carousel.querySelector('[data-prev]');
    const next = carousel.querySelector('[data-next]');
    if (prev) prev.addEventListener('click', function () { show(index - 1); });
    if (next) next.addEventListener('click', function () { show(index + 1); });
    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { show(i); });
    });

    let startX = 0;
    carousel.addEventListener('touchstart', function (event) {
      startX = event.changedTouches[0].clientX;
    }, { passive: true });
    carousel.addEventListener('touchend', function (event) {
      const delta = event.changedTouches[0].clientX - startX;
      if (Math.abs(delta) > 40) {
        show(delta < 0 ? index + 1 : index - 1);
      }
    }, { passive: true });
  });

  document.querySelectorAll('[data-expand-panel]').forEach(function (button) {
    const panelId = button.getAttribute('data-expand-panel');
    const panel = document.getElementById(panelId);
    if (!panel) {
      return;
    }

    function setOpen(open) {
      panel.hidden = !open;
      document.querySelectorAll('[data-expand-panel="' + panelId + '"]').forEach(function (toggle) {
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        const icon = toggle.querySelector('.moment-toggle-icon');
        if (icon) {
          icon.textContent = open ? '−' : '+';
        }
      });
    }

    button.addEventListener('click', function () {
      setOpen(panel.hidden);
    });
  });

  const lightbox = document.getElementById('lightbox');
  if (lightbox) {
    document.querySelectorAll('[data-lightbox]').forEach(function (link) {
      link.addEventListener('click', function (event) {
        event.preventDefault();
        const image = lightbox.querySelector('img');
        const source = link.getAttribute('href');
        image.alt = link.getAttribute('data-caption') || 'Gallery photo';
        lightbox.querySelector('p').textContent = image.alt;
        image.src = source;
        lightbox.hidden = false;
        document.body.classList.add('modal-open');
      });
    });
    lightbox.addEventListener('click', function () {
      lightbox.hidden = true;
      document.body.classList.remove('modal-open');
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !lightbox.hidden) {
        lightbox.hidden = true;
        document.body.classList.remove('modal-open');
      }
    });
  }

  function normalizeLkPhone(phone) {
    const digits = String(phone).replace(/\D+/g, '');
    if (digits.startsWith('94') && digits.length >= 11) return digits;
    if (digits.startsWith('0') && digits.length >= 10) return '94' + digits.slice(1);
    if (digits.length === 9) return '94' + digits;
    return digits;
  }
})();
