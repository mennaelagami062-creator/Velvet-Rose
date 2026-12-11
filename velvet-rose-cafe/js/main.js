// ===== Shared JavaScript for every page =====
// Mobile menu toggle
const toggle = document.querySelector('.nav-toggle');
const navMenu = document.querySelector('.nav-menu');
toggle.addEventListener('click', () => {
  const open = navMenu.classList.toggle('open');
  toggle.textContent = open ? '✕' : '☰';
  toggle.setAttribute('aria-expanded', open);
});

// Back-to-top button appears after scrolling
const toTop = document.querySelector('.to-top');
window.addEventListener('scroll', () => toTop.classList.toggle('show', window.scrollY > 400));

// Current year in footer
document.getElementById('year').textContent = new Date().getFullYear();
