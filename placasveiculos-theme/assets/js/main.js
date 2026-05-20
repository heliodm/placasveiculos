/* PlacasVeículos – main.js */
(function () {
  'use strict';

  /* ============================================================
     HEADER SCROLL
     ============================================================ */
  const header = document.getElementById('site-header');

  function updateHeader() {
    if (!header) return;
    header.classList.toggle('scrolled', window.scrollY > 50);
  }

  window.addEventListener('scroll', updateHeader, { passive: true });
  updateHeader();

  /* ============================================================
     MENU MOBILE
     ============================================================ */
  const toggle = document.getElementById('menu-toggle');
  const nav    = document.getElementById('main-nav');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      const isOpen = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(isOpen));
      toggle.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');

      // Anima o ícone hamburger → X
      const spans = toggle.querySelectorAll('span');
      if (isOpen) {
        spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
        spans[1].style.opacity   = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
      } else {
        spans.forEach(function (s) {
          s.style.transform = '';
          s.style.opacity   = '';
        });
      }
    });

    // Fecha menu ao clicar em link
    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        const spans = toggle.querySelectorAll('span');
        spans.forEach(function (s) { s.style.transform = ''; s.style.opacity = ''; });
      });
    });
  }

  /* ============================================================
     SMOOTH SCROLL PARA ÂNCORAS INTERNAS
     ============================================================ */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const id = anchor.getAttribute('href').slice(1);
      if (!id) return;
      const target = document.getElementById(id);
      if (!target) return;

      e.preventDefault();
      const offset = 80; // Altura do header fixo
      const top    = target.getBoundingClientRect().top + window.scrollY - offset;
      window.scrollTo({ top: top, behavior: 'smooth' });
    });
  });

  /* ============================================================
     REVEAL ON SCROLL (Intersection Observer)
     ============================================================ */
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );

    document.querySelectorAll('.reveal').forEach(function (el) {
      io.observe(el);
    });
  } else {
    // Fallback para browsers sem suporte
    document.querySelectorAll('.reveal').forEach(function (el) {
      el.classList.add('visible');
    });
  }

  /* ============================================================
     CONTADORES ANIMADOS (hero stats)
     ============================================================ */
  function animateCounter(el, end, suffix) {
    const duration = 1800;
    const start    = 0;
    const step     = end / (duration / 16);
    let   current  = start;

    const timer = setInterval(function () {
      current += step;
      if (current >= end) {
        current = end;
        clearInterval(timer);
      }
      el.textContent = Math.floor(current).toLocaleString('pt-BR') + suffix;
    }, 16);
  }

  const statsObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      const el      = entry.target;
      const raw     = el.dataset.count || el.textContent;
      const suffix  = raw.replace(/[0-9.,]/g, '');
      const number  = parseFloat(raw.replace(/[^0-9.]/g, ''));
      if (!isNaN(number)) animateCounter(el, number, suffix);
      statsObserver.unobserve(el);
    });
  }, { threshold: 0.5 });

  document.querySelectorAll('.hero-stat-number').forEach(function (el) {
    el.dataset.count = el.textContent;
    statsObserver.observe(el);
  });

  /* ============================================================
     BOTÃO FLUTUANTE WHATSAPP
     ============================================================ */
  const waUrl   = (typeof pvData !== 'undefined' && pvData.whatsapp) ? pvData.whatsapp : '#';
  const waFloat = document.createElement('a');

  waFloat.href   = waUrl !== '#'
    ? waUrl + '?text=' + encodeURIComponent('Olá! Gostaria de um orçamento de placas veiculares.')
    : '#';
  waFloat.target = '_blank';
  waFloat.rel    = 'noopener noreferrer';
  waFloat.className = 'whatsapp-float';
  waFloat.setAttribute('aria-label', 'Falar no WhatsApp');
  waFloat.innerHTML =
    '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' +
    '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>' +
    '</svg>';

  document.body.appendChild(waFloat);

  /* ============================================================
     FORMULÁRIO DE CONTATO (AJAX)
     ============================================================ */
  const form    = document.getElementById('pv-contact-form');
  const msgBox  = document.getElementById('pv-form-message');
  const submit  = document.getElementById('pv-submit');

  if (form && msgBox && submit) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      // Validação básica
      const name    = form.querySelector('[name="name"]');
      const email   = form.querySelector('[name="email"]');
      const message = form.querySelector('[name="message"]');

      if (!name.value.trim() || !email.value.trim() || !message.value.trim()) {
        showMsg('error', 'Por favor, preencha todos os campos obrigatórios.');
        return;
      }

      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        showMsg('error', 'Por favor, insira um e-mail válido.');
        return;
      }

      // Estado de loading
      submit.disabled     = true;
      submit.textContent  = 'Enviando...';

      const data = new FormData(form);
      data.append('action', 'pv_contact');
      data.append('nonce',  (typeof pvData !== 'undefined' ? pvData.nonce : ''));

      const ajaxUrl = (typeof pvData !== 'undefined' && pvData.ajaxUrl)
        ? pvData.ajaxUrl
        : '/wp-admin/admin-ajax.php';

      fetch(ajaxUrl, { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.success) {
            showMsg('success', res.data.msg);
            form.reset();
          } else {
            showMsg('error', res.data.msg || 'Erro ao enviar. Tente pelo WhatsApp.');
          }
        })
        .catch(function () {
          showMsg('error', 'Falha na conexão. Por favor, tente pelo WhatsApp.');
        })
        .finally(function () {
          submit.disabled    = false;
          submit.innerHTML   =
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>' +
            ' Enviar Mensagem';
        });
    });
  }

  function showMsg(type, text) {
    if (!msgBox) return;
    msgBox.className  = 'form-group full form-msg form-msg--' + type;
    msgBox.textContent = text;
    msgBox.style.display = 'block';
    msgBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    setTimeout(function () { msgBox.style.display = 'none'; }, 8000);
  }

  /* ============================================================
     MÁSCARA TELEFONE
     ============================================================ */
  const phoneInput = document.getElementById('pv-phone');
  if (phoneInput) {
    phoneInput.addEventListener('input', function () {
      let v = this.value.replace(/\D/g, '').slice(0, 11);
      if (v.length >= 11) {
        v = v.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
      } else if (v.length >= 7) {
        v = v.replace(/(\d{2})(\d{4,5})(\d{0,4})/, '($1) $2-$3');
      } else if (v.length >= 3) {
        v = v.replace(/(\d{2})(\d+)/, '($1) $2');
      }
      this.value = v;
    });
  }

})();
