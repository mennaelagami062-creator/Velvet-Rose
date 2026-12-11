<?php
$page = 'contact';
$pageTitle = 'Book a table';
require 'includes/db.php';

$message = '';
$type = '';

// Save a reservation in the database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name   = trim($_POST['full_name'] ?? '');
  $email  = trim($_POST['email'] ?? '');
  $phone  = trim($_POST['phone'] ?? '');
  $guests = (int) ($_POST['guests'] ?? 0);
  $date   = $_POST['res_date'] ?? '';
  $time   = $_POST['res_time'] ?? '';
  $notes  = trim($_POST['notes'] ?? '');

  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $date === '' || $time === '' || $guests < 1 || $guests > 12) {
    $message = 'Please fill in your name, a valid email, the date, the time and 1 to 12 guests.';
    $type = 'error';
  } elseif ($dbError) {
    $message = 'The booking was not saved because the database is not connected. Check includes/db.php.';
    $type = 'error';
  } else {
    $stmt = $conn->prepare("INSERT INTO reservations (full_name, email, phone, guests, res_date, res_time, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sssisss', $name, $email, $phone, $guests, $date, $time, $notes);
    if ($stmt->execute()) {
      $message = 'Table booked! See you on ' . htmlspecialchars($date) . ' at ' . htmlspecialchars($time) . ', ' . htmlspecialchars($name) . ' 🌸';
      $type = 'success';
    } else {
      $message = 'The booking was not saved. Please try again.';
      $type = 'error';
    }
    $stmt->close();
  }
}

// Read how many bookings we have (retrieving data from the database)
$totalBookings = 0;
if (!$dbError) {
  $r = $conn->query("SELECT COUNT(*) AS total FROM reservations");
  if ($r) $totalBookings = $r->fetch_assoc()['total'];
}
include 'includes/header.php';
?>
<section class="page-banner">
  <h1>Book a table</h1>
  <p><?= number_format($totalBookings) ?> tables booked online so far</p>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="form-card">
      <?php if ($message): ?>
        <div class="alert <?= $type ?>"><?= $message ?></div>
      <?php endif; ?>
      <form method="post" action="contact.php" id="bookingForm" novalidate>
        <div class="field">
          <label for="full_name">Full name *</label>
          <input type="text" id="full_name" name="full_name" required>
        </div>
        <div class="row">
          <div class="field">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required>
          </div>
          <div class="field">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" placeholder="01xxxxxxxxx">
          </div>
        </div>
        <div class="row">
          <div class="field">
            <label for="res_date">Date *</label>
            <input type="date" id="res_date" name="res_date" required>
          </div>
          <div class="field">
            <label for="res_time">Time *</label>
            <input type="time" id="res_time" name="res_time" min="08:00" max="23:30" required>
          </div>
        </div>
        <div class="field">
          <label for="guests">Guests *</label>
          <div class="stepper">
            <button type="button" data-step="-1" aria-label="Fewer guests">−</button>
            <input type="number" id="guests" name="guests" value="2" min="1" max="12" readonly>
            <button type="button" data-step="1" aria-label="More guests">+</button>
          </div>
        </div>
        <div class="field">
          <label for="notes">Notes <span id="charCount">0 / 200</span></label>
          <textarea id="notes" name="notes" rows="3" maxlength="200" placeholder="Birthday, window seat, high chair…"></textarea>
        </div>
        <p class="form-error" id="formError"></p>
        <button type="submit" class="btn">Book my table</button>
      </form>
    </div>

    <aside class="info">
      <h2>Find us</h2>
      <table class="styled-table">
        <tbody>
          <tr><td>📍 Address</td><td>12 Rose Street, Alexandria</td></tr>
          <tr><td>📞 Phone</td><td>03 555 0123</td></tr>
          <tr><td>✉️ Email</td><td>hello@velvetrose.cafe</td></tr>
          <tr><td>🕗 Hours</td><td>Daily, 8 AM to midnight</td></tr>
        </tbody>
      </table>
      <a href="about.php#hours" class="more-link">Full opening hours</a>
    </aside>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
