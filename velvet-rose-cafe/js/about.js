// ===== About page JavaScript =====
// Count-up numbers when they appear on screen
const counters = document.querySelectorAll('.counter');
const counterObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const el = entry.target;
    const target = +el.dataset.target;
    const start = performance.now();
    function step(now) {
      const progress = Math.min((now - start) / 1500, 1);
      el.textContent = Math.floor(progress * target).toLocaleString() + (progress === 1 && target > 1000 ? '+' : '');
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
    counterObserver.unobserve(el);
  });
}, { threshold: 0.5 });
counters.forEach(c => counterObserver.observe(c));

// FAQ accordion
document.querySelectorAll('.faq-q').forEach(q => {
  q.addEventListener('click', () => {
    const answer = q.nextElementSibling;
    const open = q.classList.toggle('open');
    answer.style.maxHeight = open ? answer.scrollHeight + 'px' : '0';
  });
});
