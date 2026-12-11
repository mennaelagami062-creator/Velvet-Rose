<?php
$page = 'menu';
$pageTitle = 'Menu';
require 'includes/db.php';

$categories = [
  'coffee'    => ['Hot coffee', 'coffee.svg'],
  'cold'      => ['Cold drinks', 'iced.svg'],
  'desserts'  => ['Desserts', 'cake.svg'],
  'breakfast' => ['Breakfast & bites', 'donut.svg'],
];

// Read the menu from the database
$items = [];
if (!$dbError) {
  $result = $conn->query("SELECT category, name, description, price FROM menu_items ORDER BY category, id");
  if ($result) {
    while ($row = $result->fetch_assoc()) {
      $items[$row['category']][] = $row;
    }
  }
}
include 'includes/header.php';
?>
<section class="page-banner">
  <h1>Our menu</h1>
  <p>Everything is made fresh. Prices include tax.</p>
</section>

<section class="section">
  <div class="container">
    <nav class="category-nav" aria-label="Menu sections">
      <?php foreach ($categories as $key => $cat): ?>
        <a href="#<?= $key ?>"><?= $cat[0] ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="menu-search">
      <input type="search" id="menuSearch" placeholder="Search the menu, e.g. latte" aria-label="Search the menu">
    </div>
    <p class="no-results" id="noResults">No items match your search. Try another word.</p>

    <?php if ($dbError): ?>
      <p class="db-error">The menu could not load because the database is not connected. Check the settings in includes/db.php.</p>
    <?php endif; ?>

    <?php foreach ($categories as $key => $cat): ?>
      <div class="menu-category" id="<?= $key ?>">
        <div class="category-head">
          <img src="images/<?= $cat[1] ?>" alt="<?= $cat[0] ?>">
          <h2><?= $cat[0] ?></h2>
        </div>
        <div class="table-wrap">
          <table class="styled-table menu-table">
            <thead><tr><th>Item</th><th>Description</th><th>Price</th></tr></thead>
            <tbody>
              <?php foreach ($items[$key] ?? [] as $item): ?>
                <tr>
                  <td class="item-name"><?= htmlspecialchars($item['name']) ?></td>
                  <td><?= htmlspecialchars($item['description']) ?></td>
                  <td class="price"><?= number_format($item['price']) ?> EGP</td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <a href="#top" class="back-link">↑ Back to top</a>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
