<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Localnest — Homestays &amp; Local Guided Tours in Bangladesh</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/index.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>

  <header class="public-navbar">
    <div class="container navbar-inner">
      <a href="index.php?page=home" class="brand-logo">
        <img src="photos/localnest logo.svg" alt="Localnest Logo" width="34" height="34" />
        <span>localnest</span>
      </a>

      <nav class="nav-links" aria-label="Main Navigation">
        <a href="index.php?page=home" class="nav-link <?= $category === 'all' ? 'active' : '' ?>">All</a>
        <a href="index.php?page=home&amp;category=Homestay#featuredSection" class="nav-link <?= $category === 'Homestay' ? 'active' : '' ?>">Homestays</a>
        <a href="index.php?page=home&amp;category=Local+tour#featuredSection" class="nav-link <?= $category === 'Local tour' ? 'active' : '' ?>">Local Tours</a>
        <a href="index.php?page=register" class="nav-link">Become a Host / Guide</a>
      </nav>

      <div class="nav-actions">
        <?php if ($isLoggedIn): ?>
          <a href="index.php?page=<?= htmlspecialchars($dashboardPage) ?>" class="btn btn-outline-primary">My Dashboard</a>
          <a href="index.php?page=logout" class="btn btn-primary">Logout</a>
        <?php else: ?>
          <a href="index.php?page=login" class="btn btn-outline-primary">Login</a>
          <a href="index.php?page=register" class="btn btn-primary">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main>
    <section class="hero-section">
      <div class="container">
        <h1 class="hero-title">Find Local Homestays &amp;<br />Custom Guided Tours</h1>
        <p class="hero-subtitle">Stay with verified Bangladeshi hosts and explore with local tour guides.</p>

        <form method="GET" action="index.php#featuredSection" class="search-bar-card">
          <input type="hidden" name="page" value="home" />

          <div>
            <label for="destinationInput" class="form-label">Destination or Keyword</label>
            <input
              type="text"
              id="destinationInput"
              name="destination"
              class="form-control"
              placeholder="Sylhet, Sajek, Cox's Bazar, Sundarbans..."
              value="<?= htmlspecialchars($destination) ?>"
            />
          </div>

          <div>
            <label for="categorySelect" class="form-label">Category</label>
            <select id="categorySelect" name="category" class="form-control">
              <option value="all" <?= $category === 'all' ? 'selected' : '' ?>>All Listings</option>
              <option value="Homestay" <?= $category === 'Homestay' ? 'selected' : '' ?>>Homestays</option>
              <option value="Local tour" <?= $category === 'Local tour' ? 'selected' : '' ?>>Local Tours</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i> Search
          </button>
        </form>
      </div>
    </section>

    <section id="featuredSection" class="featured-section">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Verified Homestays &amp; Guided Tours</h2>
          <p class="section-subtitle">Listings approved by the platform administrator appear below.</p>
        </div>

        <div class="listings-grid">
          <?php if (empty($listings)): ?>
            <div class="empty-catalog-msg card">
              <p>No approved listings match your search yet. Once a Host adds a homestay or a Guide creates a tour package and Admin approves it, it appears here.</p>
            </div>
          <?php else: ?>
            <?php foreach ($listings as $item): ?>
              <article class="listing-card">
                <div class="listing-thumb">
                  <?php if (!empty($item['photo_path'])): ?>
                    <img
                      src="<?= htmlspecialchars($item['photo_path']) ?>"
                      alt="<?= htmlspecialchars($item['title']) ?>"
                      class="listing-thumb-img"
                    />
                  <?php else: ?>
                    <i class="fa-solid <?= $item['type'] === 'Homestay' ? 'fa-house' : 'fa-compass' ?>"></i>
                    <span><?= htmlspecialchars($item['category']) ?></span>
                  <?php endif; ?>
                </div>

                <div class="listing-body">
                  <div class="listing-meta-top">
                    <span class="badge <?= $item['type'] === 'Homestay' ? 'badge-info' : 'badge-verified' ?>">
                      <?= htmlspecialchars($item['category']) ?>
                    </span>
                    <span class="listing-type-label">Verified</span>
                  </div>

                  <h3 class="listing-title"><?= htmlspecialchars($item['title']) ?></h3>
                  <p class="listing-location">
                    <i class="fa-solid fa-location-dot"></i>
                    <?= htmlspecialchars($item['location']) ?>
                  </p>

                  <div class="listing-footer">
                    <div class="listing-price">
                      ৳<?= number_format((float) $item['price'], 0) ?>
                      <span>/ <?= htmlspecialchars($item['unit']) ?></span>
                    </div>
                    <a
                      href="index.php?page=traveler-dashboard&amp;start_type=<?= urlencode($item['type']) ?>&amp;start_id=<?= (int) $item['id'] ?>#ajaxNegotiationCard"
                      class="btn btn-outline-primary"
                    >
                      View / Book
                    </a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

  <footer class="public-footer">
    <div class="container footer-grid">
      <div>
        <a href="index.php?page=home" class="brand-logo">
          <img src="photos/localnest logo.svg" alt="Localnest Logo" width="30" height="30" />
          <span>localnest</span>
        </a>
        <p class="footer-tagline">Integrated Homestay &amp; Local Experience Booking Platform across Bangladesh.</p>
        <p class="footer-copy">&copy; <?= date('Y') ?> Localnest Bangladesh.</p>
      </div>

      <div>
        <h4 class="footer-col-title">Explore</h4>
        <ul class="footer-links">
          <li><a href="index.php?page=home&amp;category=Homestay#featuredSection">Verified Homestays</a></li>
          <li><a href="index.php?page=home&amp;category=Local+tour#featuredSection">Local Guided Tours</a></li>
        </ul>
      </div>

      <div>
        <h4 class="footer-col-title">Account</h4>
        <ul class="footer-links">
          <li><a href="index.php?page=login">Sign In</a></li>
          <li><a href="index.php?page=register">Create Account</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>
</html>
