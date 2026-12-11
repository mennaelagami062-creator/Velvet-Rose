<?php
$page = 'about';
$pageTitle = 'About us';
include 'includes/header.php';
?>
<section class="page-banner">
  <h1>Our story</h1>
  <p>From one espresso machine to Alexandria's pinkest café.</p>
</section>

<section class="section">
  <div class="container story">
    <img src="images/storefront.svg" alt="The Velvet Rose Café storefront with a striped awning">
    <div>
      <h2>Made with love since 2019</h2>
      <p>Velvet Rose started as a small coffee corner run by three friends who loved baking. We wanted a place that feels soft and warm, where you can stay for one coffee or for the whole afternoon.</p>
      <p>Today we roast our own beans, bake everything in-house and still write every cup's name by hand.</p>
      <a href="#hours" class="btn btn-outline">See opening hours</a>
    </div>
  </div>
</section>

<section class="numbers">
  <div class="container numbers-grid">
    <div><span class="counter" data-target="7">0</span><p>Years open</p></div>
    <div><span class="counter" data-target="120000">0</span><p>Cups served</p></div>
    <div><span class="counter" data-target="35">0</span><p>Desserts on the menu</p></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-title"><h2>How we got here</h2></div>
    <ol class="timeline">
      <li><strong>2019</strong><p>Opened with 4 tables and one espresso machine.</p></li>
      <li><strong>2021</strong><p>Created the rose latte, still our best seller.</p></li>
      <li><strong>2023</strong><p>Started roasting our own coffee beans.</p></li>
      <li><strong>2026</strong><p>Moved to a bigger space on Rose Street.</p></li>
    </ol>
  </div>
</section>

<section class="section hours" id="hours">
  <div class="container hours-grid">
    <div>
      <div class="section-title left"><h2>Opening hours</h2></div>
      <div class="table-wrap">
        <table class="styled-table">
          <thead><tr><th>Day</th><th>Open</th><th>Close</th></tr></thead>
          <tbody>
            <tr><td>Saturday to Wednesday</td><td>8:00 AM</td><td>12:00 AM</td></tr>
            <tr><td>Thursday</td><td>8:00 AM</td><td>1:00 AM</td></tr>
            <tr><td>Friday</td><td>1:00 PM</td><td>1:00 AM</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div>
      <div class="section-title left"><h2>Questions</h2></div>
      <div class="faq">
        <button class="faq-q">Do you have vegan options?</button>
        <div class="faq-a"><p>Yes. Every drink can be made with oat or almond milk, and we have two vegan cakes every day.</p></div>
        <button class="faq-q">Can I study or work here?</button>
        <div class="faq-a"><p>Of course. There is free Wi-Fi and plugs at most tables.</p></div>
        <button class="faq-q">Do you host birthdays?</button>
        <div class="faq-a"><p>Yes. Book a table and write "birthday" in the notes, and we'll decorate it.</p></div>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
