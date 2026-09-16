// Hanmac Tech — front-end interactions (mobile nav, scroll-reveal, file upload label).
(function () {
  'use strict';

  // Mobile navigation drawer toggle
  var mobileBtn = document.getElementById('mobile-menu-btn');
  var mobileMenu = document.getElementById('mobile-menu');
  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener('click', function () {
      var isExpanded = mobileBtn.getAttribute('aria-expanded') === 'true';
      mobileBtn.setAttribute('aria-expanded', String(!isExpanded));
      mobileBtn.setAttribute('aria-label', !isExpanded ? '메뉴 닫기' : '메뉴 열기');
      mobileMenu.classList.toggle('hidden');
    });
    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileMenu.classList.add('hidden');
        mobileBtn.setAttribute('aria-expanded', 'false');
        mobileBtn.setAttribute('aria-label', '메뉴 열기');
      });
    });
  }

  // Robust IntersectionObserver & fallback for scroll-reveal title animations
  function initScrollReveal() {
    var titles = document.querySelectorAll('.scroll-reveal-title');
    if (!titles.length) return;

    var reveal = function (el) {
      el.classList.add('revealed');
      var bar = el.querySelector('.title-accent-bar');
      if (bar) bar.classList.add('expanded');
    };

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            reveal(entry.target);
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.05, rootMargin: '0px 0px 50px 0px' });

      titles.forEach(function (el) {
        // Immediately reveal if already visible in viewport on initial load or anchor navigation
        var rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
          reveal(el);
        } else {
          observer.observe(el);
        }
      });
    } else {
      titles.forEach(reveal);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScrollReveal);
  } else {
    initScrollReveal();
  }

  // Certification layer popup — show once, honor "오늘 하루 보지 않기"
  var certPopup = document.getElementById('cert-popup');
  if (certPopup) {
    var DISMISS_KEY = 'hmt_cert_dismissed';
    var dismissed = false;
    try {
      dismissed = localStorage.getItem(DISMISS_KEY) === new Date().toDateString();
    } catch (e) { /* storage unavailable → show */ }

    if (!dismissed) {
      certPopup.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    var closePopup = function () {
      var hideToday = document.getElementById('cert_popup_hide_today');
      if (hideToday && hideToday.checked) {
        try {
          localStorage.setItem(DISMISS_KEY, new Date().toDateString());
        } catch (e) { /* ignore */ }
      }
      certPopup.classList.add('hidden');
      document.body.style.overflow = '';
    };

    ['cert_popup_close', 'cert_popup_close_btn', 'cert-popup-backdrop'].forEach(function (id) {
      var el = document.getElementById(id);
      if (el) el.addEventListener('click', closePopup);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !certPopup.classList.contains('hidden')) closePopup();
    });
  }

  // Quote form: file upload status label
  var fileInput = document.getElementById('file_attachment');
  if (fileInput) {
    fileInput.addEventListener('change', function () {
      var status = document.getElementById('file-upload-status');
      if (status) {
        status.textContent = this.files[0]
          ? '선택된 파일: ' + this.files[0].name
          : 'CAD(.dwg), PDF, ZIP 파일 지원 (클릭하여 파일 업로드)';
      }
    });
  }
})();
