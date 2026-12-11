// ===== Gallery page JavaScript =====
const items = [...document.querySelectorAll('.gallery-item')];

// Category filter buttons
document.querySelectorAll('.filter').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelector('.filter.active').classList.remove('active');
    btn.classList.add('active');
    const f = btn.dataset.filter;
    items.forEach(item => {
      const show = f === 'all' || item.dataset.category === f;
      item.classList.toggle('hide', !show);
      item.classList.remove('appear');
      if (show) { void item.offsetWidth; item.classList.add('appear'); }
    });
  });
});

// Lightbox
const lightbox = document.getElementById('lightbox');
const lbImg = document.getElementById('lbImg');
const lbCaption = document.getElementById('lbCaption');
let index = 0;
function visibleItems() { return items.filter(i => !i.classList.contains('hide')); }
function openAt(i) {
  const list = visibleItems();
  index = (i + list.length) % list.length;
  const img = list[index].querySelector('img');
  lbImg.src = img.src;
  lbImg.alt = img.alt;
  lbCaption.textContent = img.alt;
  lightbox.classList.add('open');
}
items.forEach(item => item.addEventListener('click', () => openAt(visibleItems().indexOf(item))));
document.querySelector('.lb-close').addEventListener('click', () => lightbox.classList.remove('open'));
document.querySelector('.lb-prev').addEventListener('click', () => openAt(index - 1));
document.querySelector('.lb-next').addEventListener('click', () => openAt(index + 1));
lightbox.addEventListener('click', e => { if (e.target === lightbox) lightbox.classList.remove('open'); });
document.addEventListener('keydown', e => {
  if (!lightbox.classList.contains('open')) return;
  if (e.key === 'Escape') lightbox.classList.remove('open');
  if (e.key === 'ArrowRight') openAt(index + 1);
  if (e.key === 'ArrowLeft') openAt(index - 1);
});
