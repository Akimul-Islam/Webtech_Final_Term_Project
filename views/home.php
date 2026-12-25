<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Localnest — Find Local Homestays &amp; Custom Guided Tours</title>
  <link rel="stylesheet" href="css/index.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body data-page="home">

  <header class="public-navbar">
    <div class="container navbar-inner">
      <a href="index.php?page=home" class="brand-logo" aria-label="Localnest Home">
        <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
        <span>localnest</span>
      </a>

      <nav class="nav-links" aria-label="Main Navigation">
        <a href="#featuredSection" class="nav-link <?= ($category ?? 'all') === 'all' ? 'active' : '' ?>" data-nav-filter="all">Home</a>
        <a href="#featuredSection" class="nav-link <?= ($category ?? '') === 'Homestay' ? 'active' : '' ?>" data-nav-filter="Homestay">Homestays</a>
        <a href="#featuredSection" class="nav-link <?= ($category ?? '') === 'Local tour' ? 'active' : '' ?>" data-nav-filter="Local tour">Local Tours</a>
        <a href="index.php?page=register" class="nav-link">Become a Host/Guide</a>
      </nav>

      <div class="nav-actions">
        <?php if (!empty($isLoggedIn)): ?>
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
        <p class="hero-subtitle">
          Stay with welcoming hosts. Explore with local experts. Find your kind of getaway.
        </p>

        <form id="homeSearchForm" method="GET" action="index.php" class="search-bar-card" novalidate>
          <input type="hidden" name="page" value="home" />
          <div class="search-field">
            <label for="searchDestination">Destination</label>
            <div class="input-with-icon">
              <i class="fa-solid fa-location-dot"></i>
              <input
                type="text"
                id="searchDestination"
                name="destination"
                class="form-control"
                value="<?= htmlspecialchars($destination ?? '') ?>"
                placeholder="Where do you want to go?"
              />
            </div>
          </div>

          <div class="search-field">
            <label for="searchDate">Date</label>
            <div class="input-with-icon">
              <i class="fa-regular fa-calendar"></i>
              <input
                type="<?= !empty($date) ? 'date' : 'text' ?>"
                id="searchDate"
                name="date"
                class="form-control"
                value="<?= htmlspecialchars($date ?? '') ?>"
                placeholder="Select a date"
                onfocus="this.type='date'"
                onblur="if(!this.value) this.type='text'"
              />
            </div>
          </div>

          <div class="search-field">
            <label for="searchCategory">Category</label>
            <div class="input-with-icon">
              <i class="fa-solid fa-border-all"></i>
              <select id="searchCategory" name="category" class="form-control">
                <option value="all" <?= ($category ?? 'all') === 'all' ? 'selected' : '' ?>>Homestay or Tour</option>
                <option value="Homestay" <?= ($category ?? '') === 'Homestay' ? 'selected' : '' ?>>Homestay</option>
                <option value="Local tour" <?= ($category ?? '') === 'Local tour' ? 'selected' : '' ?>>Local Tour</option>
              </select>
            </div>
          </div>

          <button type="submit" class="btn btn-primary search-btn">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span>Search</span>
          </button>
        </form>

        <?php if (!empty($searchError)): ?>
          <div class="search-error-banner" role="alert">
            <?= htmlspecialchars($searchError) ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section id="featuredSection" class="featured-section">
      <div class="container">
        <div class="section-header">
          <div>
            <h2 class="section-title">Featured Homestays &amp; Tours</h2>
            <p class="section-subtitle" id="featuredFilterStatus">
              <?php if (($destination ?? '') !== '' || ($category ?? 'all') !== 'all'): ?>
                Showing <?= count($listings ?? []) ?> verified result(s)<?= ($destination ?? '') !== '' ? ' for "' . htmlspecialchars($destination) . '"' : '' ?>.
              <?php else: ?>
                Thoughtfully chosen stays and experiences, brought to you by locals.
              <?php endif; ?>
            </p>
          </div>
        </div>

        <div id="listingsGrid" class="listings-grid">
          <?php if (empty($listings)): ?>
            <p class="empty-catalog-msg">No approved homestays or local tours matched your search.</p>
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
                  <?php elseif ($item['category'] === 'Homestay'): ?>
                    <i class="fa-solid fa-house"></i>
                    <span>Homestay image</span>
                  <?php else: ?>
                    <i class="fa-regular fa-map"></i>
                    <span>Tour image</span>
                  <?php endif; ?>
                </div>
                <div class="listing-body">
                  <div class="listing-meta-top">
                    <span class="listing-type-label"><?= htmlspecialchars($item['category']) ?></span>
                    <span class="badge badge-verified">
                      <i class="fa-regular fa-circle-check"></i>
                      Verified
                    </span>
                  </div>
                  <h3 class="listing-title"><?= htmlspecialchars($item['title']) ?></h3>
                  <p class="listing-location">
                    <i class="fa-solid fa-location-dot"></i>
                    <?= htmlspecialchars($item['location']) ?>
                  </p>
                  <div class="listing-footer">
                    <div class="listing-price">&#2547;<?= number_format((float) $item['price'], 0) ?> <span>/ <?= htmlspecialchars($item['unit']) ?></span></div>
                    <a href="index.php?page=traveler-dashboard&amp;start_type=<?= urlencode($item['category']) ?>&amp;start_id=<?= (int) $item['id'] ?>#ajaxNegotiationCard" class="btn btn-primary">View / Book</a>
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
    <div class="container">
      <div class="footer-grid">
        <div>
          <a href="index.php?page=home" class="brand-logo">
            <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
            <span>localnest</span>
          </a>
          <p class="footer-tagline">A little closer to local life.</p>
          <p class="footer-copy">&copy; 2026 Localnest. All rights reserved.</p>
        </div>

        <div>
          <h4 class="footer-col-title">Explore</h4>
          <ul class="footer-links">
            <li><a href="index.php?page=home">Home</a></li>
            <li><a href="index.php?page=home&amp;category=Homestay#featuredSection">Homestays</a></li>
            <li><a href="index.php?page=home&amp;category=Local+tour#featuredSection">Local Tours</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-col-title">Community &amp; support</h4>
          <ul class="footer-links">
            <li><a href="index.php?page=register">Become a Host/Guide</a></li>
            <li><a href="index.php?page=profile-settings">Help Center</a></li>
            <li><a href="index.php?page=login">Privacy &amp; Terms</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>

  <script src="js/index.js"></script>
</body>
</html>
