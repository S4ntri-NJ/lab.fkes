// resources/js/app.js
// ---------- bootstrap import (jika ada) ----------
import './bootstrap'; // hapus jika project kamu tidak punya bootstrap.js

// ---------- UTAMA: fitur interaktif (menu mobile, confirm logout, loading bar, tombol anim) ----------
(() => {
  // util: safe query
  const q = (sel, ctx = document) => ctx.querySelector(sel);
  const qAll = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  // Add small body animation class on DOM ready
  document.addEventListener('DOMContentLoaded', () => {
    document.body.classList.add('animate-fade-in');
  });

  // MOBILE MENU TOGGLE (works for button injected in blade)
  const mobileMenuBtn = q('#mobile-menu-btn');
  const mobileMenu = q('#mobile-menu');
  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
      mobileMenu.classList.toggle('flex');
      mobileMenu.classList.toggle('animate-fade-in');
    });
  }

  // LOGOUT CONFIRM (safely find the logout form)
  const logoutForm = document.querySelector("form[action][method='POST']") ||
                     document.querySelector("form[action*='logout']");
  if (logoutForm) {
    // verify it's actually the logout form by checking action includes 'logout'
    const isLogout = logoutForm.getAttribute('action') && logoutForm.getAttribute('action').includes('logout');
    if (isLogout) {
      logoutForm.addEventListener('submit', (e) => {
        if (!confirm('Apakah Anda yakin ingin keluar dari sistem?')) e.preventDefault();
      });
    }
  }

  // BUTTON CLICK EFFECT (small scale animation)
  document.addEventListener('click', (ev) => {
    const btn = ev.target.closest('.btn-add');
    if (btn) {
      btn.classList.add('scale-95');
      setTimeout(() => btn.classList.remove('scale-95'), 150);
    }
  });

  // ---------- LOADING BAR (robust)
  document.addEventListener('DOMContentLoaded', () => {
    // create bar
    const bar = document.createElement('div');
    bar.id = 'loading-bar';
    bar.style.position = 'fixed';
    bar.style.top = '0';
    bar.style.left = '0';
    bar.style.height = '3px';
    bar.style.width = '0%';
    bar.style.background = 'linear-gradient(90deg, #1E88E5, #42A5F5)';
    bar.style.zIndex = '9999';
    bar.style.transition = 'width 0.3s ease, opacity 0.4s ease';
    bar.style.opacity = '0';
    document.body.appendChild(bar);

    let loadingTimer = null;

    function startLoading() {
      clearTimeout(loadingTimer);
      bar.style.opacity = '1';
      bar.style.width = '6%';
      // gradual increase so it looks alive
      loadingTimer = setTimeout(() => bar.style.width = '60%', 150);
      loadingTimer = setTimeout(() => bar.style.width = '80%', 700);
    }

    function finishLoading() {
      clearTimeout(loadingTimer);
      bar.style.width = '100%';
      // fade out after full
      setTimeout(() => {
        bar.style.opacity = '0';
        setTimeout(() => bar.style.width = '0%', 400);
      }, 250);
    }

    // Attach listeners to all same-origin links and forms
    // Use event delegation: listen on document and intercept clicks on <a>
    document.addEventListener('click', (e) => {
      const a = e.target.closest('a');
      if (!a) return;
      const href = a.getAttribute('href');
      if (!href) return;
      // ignore anchors, javascript links and external links
      if (href.startsWith('#') || href.startsWith('javascript:')) return;
      // respect target=_blank
      const target = a.getAttribute('target');
      if (target && target !== '_self') return;
      // same-origin check
      try {
        const url = new URL(href, window.location.href);
        if (url.origin !== window.location.origin) return;
      } catch (err) {
        // malformed URL -> ignore
        return;
      }
      startLoading();
      // let navigation proceed normally
    });

    // forms
    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!(form instanceof HTMLFormElement)) return;
      // if form has data-no-loading attribute, skip
      if (form.dataset && form.dataset.noLoading !== undefined) return;
      startLoading();
    });

    // finish on load
    window.addEventListener('load', finishLoading);
    // also finish when turbolinks or similar dispatches (safe)
    document.addEventListener('turbolinks:load', finishLoading);
    document.addEventListener('alpine:initializing', finishLoading);
  });
})();
// ==========================================================
// ⚡ TRANSISI HALAMAN - SISTEM PEMINJAMAN BARANG UNUJA
// ==========================================================

// Efek fade-in saat halaman dimuat
document.addEventListener("DOMContentLoaded", () => {
    document.body.classList.add("page-enter");
    setTimeout(() => {
        document.body.classList.add("page-enter-active");
    }, 10);
});

// Efek fade-out sebelum berpindah halaman
document.querySelectorAll("a[href]").forEach(link => {
    const href = link.getAttribute("href");

    // Hindari link kosong, anchor, dan tombol logout
    if (!href || href.startsWith("#") || link.hasAttribute("data-no-transition")) return;

    link.addEventListener("click", (e) => {
        if (
            link.target === "_blank" ||
            e.metaKey ||
            e.ctrlKey ||
            link.href.startsWith("javascript:")
        ) return;

        e.preventDefault();
        document.body.classList.add("page-leave");
        setTimeout(() => {
            window.location.href = href;
        }, 300); // durasi 0.3 detik
    });
});
