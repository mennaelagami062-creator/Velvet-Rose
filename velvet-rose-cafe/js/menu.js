// ===== Menu page JavaScript =====
// Live search across all menu tables
const search = document.getElementById('menuSearch');
const rows = document.querySelectorAll('.menu-table tbody tr');
const noResults = document.getElementById('noResults');
search.addEventListener('input', () => {
  const q = search.value.trim().toLowerCase();
  let shown = 0;
  rows.forEach(row => {
    const match = row.textContent.toLowerCase().includes(q);
    row.style.display = match ? '' : 'none';
    if (match) shown++;
  });
  noResults.style.display = shown === 0 && q ? 'block' : 'none';
});

// Highlight the category you are scrolling through
const links = document.querySelectorAll('.category-nav a');
const categories = document.querySelectorAll('.menu-category');
window.addEventListener('scroll', () => {
  let currentId = '';
  categories.forEach(cat => { if (window.scrollY >= cat.offsetTop - 220) currentId = cat.id; });
  links.forEach(link => link.classList.toggle('active', link.getAttribute('href') === '#' + currentId));
});

// Click a row to flash it pink
rows.forEach(row => row.addEventListener('click', () => {
  row.classList.remove('flash');
  void row.offsetWidth;          // restart the animation
  row.classList.add('flash');
}));
