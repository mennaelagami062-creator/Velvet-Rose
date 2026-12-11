// ===== Home page JavaScript =====
// Live clock next to the PHP date
const clock = document.getElementById('live-clock');
function tick() {
  clock.textContent = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}
tick();
setInterval(tick, 1000);

// Greeting that changes with the time of day
const hour = new Date().getHours();
document.getElementById('greeting').textContent =
  hour < 12 ? 'Good morning ☀️ First coffee is on us at 8 AM.' :
  hour < 18 ? 'Good afternoon 🌸 Time for a sweet break.' :
              'Good evening 🌙 Dessert is still being served.';

// Favourite (heart) buttons
document.querySelectorAll('.fav-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const liked = btn.classList.toggle('liked');
    btn.textContent = liked ? '♥' : '♡';
  });
});

// Testimonial slider with dots
const slides = document.querySelectorAll('.testimonial');
const dots = document.querySelector('.dots');
let current = 0;
slides.forEach((_, i) => {
  const dot = document.createElement('button');
  dot.setAttribute('aria-label', 'Show review ' + (i + 1));
  dot.addEventListener('click', () => show(i));
  dots.appendChild(dot);
});
function show(i) {
  slides[current].classList.remove('active');
  dots.children[current].classList.remove('active');
  current = i;
  slides[current].classList.add('active');
  dots.children[current].classList.add('active');
}
show(0);
setInterval(() => show((current + 1) % slides.length), 5000);
