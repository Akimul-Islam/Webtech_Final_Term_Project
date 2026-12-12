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
      <!-- Brand Logo -->
      <a href="index.php?page=home" class="brand-logo" aria-label="Localnest Home">
        <img src="photos/localnest logo.svg" alt="Localnest Logo" width="36" height="36" />
        <span>localnest</span>
      </a>

      <nav class="nav-links" aria-label="Main Navigation">
        <a href="#featuredSection" class="nav-link active" data-nav-filter="all">Home</a>
        <a href="#featuredSection" class="nav-link" data-nav-filter="Homestay">Homestays</a>
        <a href="#featuredSection" class="nav-link" data-nav-filter="Local tour">Local Tours</a>
        <a href="index.php?page=register" class="nav-link">Become a Host/Guide</a>
      </nav>

      <div class="nav-actions">
        <a href="index.php?page=login" class="btn btn-outline-primary">Login</a>
        <a href="index.php?page=register" class="btn btn-primary">Register</a>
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
                placeholder="Where do you want to go?"
              />
            </div>
          </div>

          <div class="search-field">
            <label for="searchDate">Date</label>
            <div class="input-with-icon">
              <i class="fa-regular fa-calendar"></i>
              <input
                type="text"
                id="searchDate"
                name="date"
                class="form-control"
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
                <option value="all">Homestay or Tour</option>
                <option value="Homestay">Homestay</option>
                <option value="Local tour">Local Tour</option>
              </select>
            </div>
          </div>

          <button type="submit" class="btn btn-primary search-btn">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span>Search</span>
          </button>
        </form>
      </div>
    </section>

    <section id="featuredSection" class="featured-section">
      <div class="container">
        <div class="section-header">
          <div>
            <h2 class="section-title">Featured Homestays &amp; Tours</h2>
            <p class="section-subtitle" id="featuredFilterStatus">
              Thoughtfully chosen stays and experiences, brought to you by locals.
            </p>
          </div>
        </div>

        <div id="listingsGrid" class="listings-grid">

          <article
            class="listing-card"
            data-category="Homestay"
            data-title="Srimangal Tea Garden Cottage"
            data-location="Srimangal, Sylhet"
            data-price="2200"
            data-unit="night"
          >
            <div class="listing-thumb">
              <i class="fa-solid fa-house"></i>
              <span>Homestay image</span>
            </div>
            <div class="listing-body">
              <div class="listing-meta-top">
                <span class="listing-type-label">Homestay</span>
                <span class="badge badge-verified">
                  <i class="fa-regular fa-circle-check"></i>
                  Verified
                </span>
              </div>
              <h3 class="listing-title">Srimangal Tea Garden Cottage</h3>
              <p class="listing-location">
                <i class="fa-solid fa-location-dot"></i>
                Srimangal, Sylhet
              </p>
              <div class="listing-footer">
                <div class="listing-price">&#2547;2,200 <span>/ night</span></div>
                <a href="index.php?page=traveler-dashboard" class="btn btn-primary">View / Book</a>
              </div>
            </div>
          </article>

          <article
            class="listing-card"
            data-category="Local tour"
            data-title="Old Dhaka Heritage & Food Walk"
            data-location="Old Dhaka, Dhaka"
            data-price="800"
            data-unit="tour"
          >
            <div class="listing-thumb">
              <i class="fa-regular fa-map"></i>
              <span>Tour image</span>
            </div>
            <div class="listing-body">
              <div class="listing-meta-top">
                <span class="listing-type-label">Local tour</span>
                <span class="badge badge-verified">
                  <i class="fa-regular fa-circle-check"></i>
                  Verified
                </span>
              </div>
              <h3 class="listing-title">Old Dhaka Heritage &amp; Food Walk</h3>
              <p class="listing-location">
                <i class="fa-solid fa-location-dot"></i>
                Old Dhaka, Dhaka
              </p>
              <div class="listing-footer">
                <div class="listing-price">&#2547;800 <span>/ tour</span></div>
                <a href="index.php?page=traveler-dashboard" class="btn btn-primary">View / Book</a>
              </div>
            </div>
          </article>

          <article
            class="listing-card"
            data-category="Homestay"
            data-title="Sajek Cloud View Eco Stay"
            data-location="Sajek Valley, Rangamati"
            data-price="1800"
            data-unit="night"
          >
            <div class="listing-thumb">
              <i class="fa-solid fa-house"></i>
              <span>Homestay image</span>
            </div>
            <div class="listing-body">
              <div class="listing-meta-top">
                <span class="listing-type-label">Homestay</span>
                <span class="badge badge-verified">
                  <i class="fa-regular fa-circle-check"></i>
                  Verified
                </span>
              </div>
              <h3 class="listing-title">Sajek Cloud View Eco Stay</h3>
              <p class="listing-location">
                <i class="fa-solid fa-location-dot"></i>
                Sajek Valley, Rangamati
              </p>
              <div class="listing-footer">
                <div class="listing-price">&#2547;1,800 <span>/ night</span></div>
                <a href="index.php?page=traveler-dashboard" class="btn btn-primary">View / Book</a>
              </div>
            </div>
          </article>

          <article
            class="listing-card"
            data-category="Local tour"
            data-title="Nilgiri & Chimbuk Hill Sunrise Trek"
            data-location="Bandarban, Chattogram"
            data-price="1200"
            data-unit="tour"
          >
            <div class="listing-thumb">
              <i class="fa-regular fa-map"></i>
              <span>Tour image</span>
            </div>
            <div class="listing-body">
              <div class="listing-meta-top">
                <span class="listing-type-label">Local tour</span>
                <span class="badge badge-verified">
                  <i class="fa-regular fa-circle-check"></i>
                  Verified
                </span>
              </div>
              <h3 class="listing-title">Nilgiri &amp; Chimbuk Hill Sunrise Trek</h3>
              <p class="listing-location">
                <i class="fa-solid fa-location-dot"></i>
                Bandarban, Chattogram
              </p>
              <div class="listing-footer">
                <div class="listing-price">&#2547;1,200 <span>/ tour</span></div>
                <a href="index.php?page=traveler-dashboard" class="btn btn-primary">View / Book</a>
              </div>
            </div>
          </article>

          <article
            class="listing-card"
            data-category="Homestay"
            data-title="Kaptai Lakefront Family Homestay"
            data-location="Kaptai, Rangamati"
            data-price="2000"
            data-unit="night"
          >
            <div class="listing-thumb">
              <i class="fa-solid fa-house"></i>
              <span>Homestay image</span>
            </div>
            <div class="listing-body">
              <div class="listing-meta-top">
                <span class="listing-type-label">Homestay</span>
                <span class="badge badge-verified">
                  <i class="fa-regular fa-circle-check"></i>
                  Verified
                </span>
              </div>
              <h3 class="listing-title">Kaptai Lakefront Family Homestay</h3>
              <p class="listing-location">
                <i class="fa-solid fa-location-dot"></i>
                Kaptai, Rangamati
              </p>
              <div class="listing-footer">
                <div class="listing-price">&#2547;2,000 <span>/ night</span></div>
                <a href="index.php?page=traveler-dashboard" class="btn btn-primary">View / Book</a>
              </div>
            </div>
          </article>

          <article
            class="listing-card"
            data-category="Local tour"
            data-title="Ratargul Swamp Forest Boat Tour"
            data-location="Gowainghat, Sylhet"
            data-price="1500"
            data-unit="tour"
          >
            <div class="listing-thumb">
              <i class="fa-regular fa-map"></i>
              <span>Tour image</span>
            </div>
            <div class="listing-body">
              <div class="listing-meta-top">
                <span class="listing-type-label">Local tour</span>
                <span class="badge badge-verified">
                  <i class="fa-regular fa-circle-check"></i>
                  Verified
                </span>
              </div>
              <h3 class="listing-title">Ratargul Swamp Forest Boat Tour</h3>
              <p class="listing-location">
                <i class="fa-solid fa-location-dot"></i>
                Gowainghat, Sylhet
              </p>
              <div class="listing-footer">
                <div class="listing-price">&#2547;1,500 <span>/ tour</span></div>
                <a href="index.php?page=traveler-dashboard" class="btn btn-primary">View / Book</a>
              </div>
            </div>
          </article>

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
            <li><a href="#featuredSection">Homestays</a></li>
            <li><a href="#featuredSection">Local Tours</a></li>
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
