<?php
$page = 'index';
$pageTitle = 'Home';
date_default_timezone_set('Africa/Cairo');
$today = date('l, F j, Y');   // dynamic date from PHP
include 'includes/header.php';
?>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-text">
      <p class="date-badge">Today is <strong><?= $today ?></strong>, <span id="live-clock"></span></p>
      <p class="greeting" id="greeting"></p>
      <h1>Pink lattes, warm cakes, slow afternoons.</h1>
      <p class="lead">A small café in Alexandria for specialty coffee, homemade desserts and long talks with friends.</p>
      <div class="hero-btns">
        <a href="menu.php" class="btn">See the menu</a>
        <a href="#specials" class="btn btn-outline">Today's specials</a>
      </div>
    </div>
    <div class="hero-img">
      <div class="steam" aria-hidden="true"><span></span><span></span><span></span></div>
      <img src="images/coffee.svg" alt="A burgundy cup of coffee on a white saucer">
    </div>
  </div>
</section>

<section class="section">
  <div class="container features">
    <div class="feature"><span class="icon">☕</span><h3>Fresh beans</h3><p>Roasted every week and ground for each cup.</p></div>
    <div class="feature"><span class="icon">🧁</span><h3>Baked daily</h3><p>Every cake and croissant comes out of our oven the same morning.</p></div>
    <div class="feature"><span class="icon">🌸</span><h3>Cozy corner</h3><p>Soft chairs, good music and free Wi-Fi for study sessions.</p></div>
  </div>
</section>

<section class="section specials" id="specials">
  <div class="container">
    <div class="section-title">
      <h2>Today's specials</h2>
      <p>Tap the heart to save your favourites.</p>
    </div>
    <div class="specials-grid">
      <div class="special-card">
        <img src="images/latte.svg" alt="Rose latte with heart latte art">
        <div class="card-body">
          <h3>Rose latte</h3><p>Espresso, steamed milk and a touch of rose syrup.</p>
          <div class="card-foot"><span class="price">85 EGP</span><button class="fav-btn" aria-label="Save to favourites">♡</button></div>
        </div>
      </div>
      <div class="special-card">
        <img src="images/cake.svg" alt="Cherry layer cake">
        <div class="card-body">
          <h3>Cherry velvet cake</h3><p>Red velvet layers with cream cheese and cherries.</p>
          <div class="card-foot"><span class="price">110 EGP</span><button class="fav-btn" aria-label="Save to favourites">♡</button></div>
        </div>
      </div>
      <div class="special-card">
        <img src="images/iced.svg" alt="Iced strawberry drink">
        <div class="card-body">
          <h3>Strawberry iced matcha</h3><p>Matcha poured over fresh strawberry milk.</p>
          <div class="card-foot"><span class="price">95 EGP</span><button class="fav-btn" aria-label="Save to favourites">♡</button></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section reviews">
  <div class="container">
    <div class="section-title"><h2>What our guests say</h2></div>
    <div class="testimonial-box">
      <blockquote class="testimonial">“The rose latte is the prettiest drink I've ever had, and it tastes even better.”<cite>Mariam, student</cite></blockquote>
      <blockquote class="testimonial">“My favourite place to study. Quiet in the morning and the cakes are amazing.”<cite>Youssef, engineer</cite></blockquote>
      <blockquote class="testimonial">“We booked a table for a birthday and the staff decorated it with flowers.”<cite>Nour, regular guest</cite></blockquote>
      <div class="dots"></div>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container">
    <h2>Coming with friends?</h2>
    <p>Book a table in a few seconds and we'll keep it ready for you.</p>
    <a href="contact.php" class="btn btn-light">Book a table</a>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
