// ===== Book a table page JavaScript =====
// No booking dates in the past
const dateInput = document.getElementById('res_date');
dateInput.min = new Date().toISOString().split('T')[0];

// Guests + / − stepper
const guests = document.getElementById('guests');
document.querySelectorAll('.stepper button').forEach(btn => {
  btn.addEventListener('click', () => {
    const next = Number(guests.value) + Number(btn.dataset.step);
    if (next >= 1 && next <= 12) guests.value = next;
  });
});

// Character counter for notes
const notes = document.getElementById('notes');
const charCount = document.getElementById('charCount');
notes.addEventListener('input', () => charCount.textContent = notes.value.length + ' / 200');

// Check the form before sending it to PHP
const form = document.getElementById('bookingForm');
const formError = document.getElementById('formError');
form.addEventListener('submit', e => {
  let firstBad = null;
  ['full_name', 'email', 'res_date', 'res_time'].forEach(id => {
    const field = document.getElementById(id);
    field.classList.remove('invalid');
    if (!field.checkValidity() || field.value.trim() === '') {
      void field.offsetWidth;
      field.classList.add('invalid');
      firstBad = firstBad || field;
    }
  });
  const phone = document.getElementById('phone');
  if (phone.value && !/^01[0125]\d{8}$/.test(phone.value)) {
    phone.classList.add('invalid');
    firstBad = firstBad || phone;
  }
  if (firstBad) {
    e.preventDefault();
    formError.textContent = 'Check the highlighted fields.';
    firstBad.focus();
  } else {
    formError.textContent = '';
  }
});
