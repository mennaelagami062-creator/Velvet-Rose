<?php
$page = 'gallery';
$pageTitle = 'Gallery';
$photos = [
  ['latte.svg', 'Rose latte with heart art', 'drinks'],
  ['cake.svg', 'Cherry velvet cake', 'desserts'],
  ['storefront.svg', 'Our storefront on Rose Street', 'place'],
  ['iced.svg', 'Strawberry iced matcha', 'drinks'],
  ['donut.svg', 'Pink glazed donut', 'desserts'],
  ['coffee.svg', 'Classic hot coffee', 'drinks'],
];
include 'includes/header.php';
?>
<section class="page-banner">
  <h1>Gallery</h1>
  <p>A peek at our cups, cakes and corners. Click any photo to enlarge it.</p>
</section>

<section class="section">
  <div class="container">
    <div class="filters">
      <button class="filter active" data-filter="all">All</button>
      <button class="filter" data-filter="drinks">Drinks</button>
      <button class="filter" data-filter="desserts">Desserts</button>
      <button class="filter" data-filter="place">The café</button>
    </div>
    <div class="gallery-grid">
      <?php foreach ($photos as $p): ?>
        <figure class="gallery-item" data-category="<?= $p[2] ?>">
          <img src="images/<?= $p[0] ?>" alt="<?= $p[1] ?>">
          <figcaption><?= $p[1] ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer">
  <button class="lb-close" aria-label="Close">✕</button>
  <button class="lb-nav lb-prev" aria-label="Previous photo">‹</button>
  <figure><img id="lbImg" src="" alt=""><figcaption id="lbCaption"></figcaption></figure>
  <button class="lb-nav lb-next" aria-label="Next photo">›</button>
</div>
<?php include 'includes/footer.php'; ?>
