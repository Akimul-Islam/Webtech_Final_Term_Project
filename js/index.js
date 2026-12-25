/**
 * ============================================================================
 * PUBLIC HOMEPAGE LIVE AJAX SEARCH (js/index.js)
 * Implements Lecture 11 (XMLHttpRequest + JSON.parse + createElement/textContent)
 * Calling GET api/listings.php asynchronously without reloading the page.
 * Pressing the Search button still performs a bookmarkable GET request to PHP.
 * ============================================================================
 */

const destinationInput = document.getElementById('searchDestination');
const categorySelect = document.getElementById('searchCategory');
const listingsGrid = document.getElementById('listingsGrid');
const filterStatus = document.getElementById('featuredFilterStatus');
const navFilterLinks = document.querySelectorAll('[data-nav-filter]');

function formatTaka(amount) {
  const num = Math.round(parseFloat(amount) || 0);
  return '৳' + num.toLocaleString('en-IN');
}

function renderListings(items) {
  if (!listingsGrid) return;
  listingsGrid.innerHTML = '';

  if (!items || items.length === 0) {
    const emptyBox = document.createElement('p');
    emptyBox.className = 'empty-catalog-msg';
    emptyBox.textContent = 'No approved homestays or local tours matched your search.';
    listingsGrid.appendChild(emptyBox);
    return;
  }

  for (let i = 0; i < items.length; i++) {
    const item = items[i];

    const card = document.createElement('article');
    card.className = 'listing-card';

    // Thumbnail area (shows uploaded photo if available, otherwise icon placeholder)
    const thumb = document.createElement('div');
    thumb.className = 'listing-thumb';

    if (item.photo_path) {
      const img = document.createElement('img');
      img.src = item.photo_path;
      img.alt = item.title;
      img.className = 'listing-thumb-img';
      thumb.appendChild(img);
    } else {
      const icon = document.createElement('i');
      icon.className = item.category === 'Homestay' ? 'fa-solid fa-house' : 'fa-regular fa-map';
      const label = document.createElement('span');
      label.textContent = item.category === 'Homestay' ? 'Homestay image' : 'Tour image';
      thumb.appendChild(icon);
      thumb.appendChild(label);
    }

    const body = document.createElement('div');
    body.className = 'listing-body';

    const metaTop = document.createElement('div');
    metaTop.className = 'listing-meta-top';

    const typeSpan = document.createElement('span');
    typeSpan.className = 'listing-type-label';
    typeSpan.textContent = item.category;

    const badge = document.createElement('span');
    badge.className = 'badge badge-verified';
    const checkIcon = document.createElement('i');
    checkIcon.className = 'fa-regular fa-circle-check';
    badge.appendChild(checkIcon);
    badge.appendChild(document.createTextNode(' Verified'));

    metaTop.appendChild(typeSpan);
    metaTop.appendChild(badge);

    const titleEl = document.createElement('h3');
    titleEl.className = 'listing-title';
    titleEl.textContent = item.title;

    const locEl = document.createElement('p');
    locEl.className = 'listing-location';
    const pinIcon = document.createElement('i');
    pinIcon.className = 'fa-solid fa-location-dot';
    locEl.appendChild(pinIcon);
    locEl.appendChild(document.createTextNode(' ' + item.location));

    const footer = document.createElement('div');
    footer.className = 'listing-footer';

    const priceDiv = document.createElement('div');
    priceDiv.className = 'listing-price';
    priceDiv.textContent = formatTaka(item.price) + ' ';
    const unitSpan = document.createElement('span');
    unitSpan.textContent = '/ ' + item.unit;
    priceDiv.appendChild(unitSpan);

    const bookLink = document.createElement('a');
    bookLink.href =
      'index.php?page=traveler-dashboard&start_type=' +
      encodeURIComponent(item.category) +
      '&start_id=' +
      encodeURIComponent(item.id) +
      '#ajaxNegotiationCard';
    bookLink.className = 'btn btn-primary';
    bookLink.textContent = 'View / Book';

    footer.appendChild(priceDiv);
    footer.appendChild(bookLink);

    body.appendChild(metaTop);
    body.appendChild(titleEl);
    body.appendChild(locEl);
    body.appendChild(footer);

    card.appendChild(thumb);
    card.appendChild(body);
    listingsGrid.appendChild(card);
  }
}

function fetchListingsViaAjax() {
  const destination = destinationInput ? destinationInput.value.trim() : '';
  const category = categorySelect ? categorySelect.value : 'all';

  const url =
    'api/listings.php?destination=' +
    encodeURIComponent(destination) +
    '&category=' +
    encodeURIComponent(category);

  const xhr = new XMLHttpRequest();
  xhr.open('GET', url, true);
  xhr.onload = function () {
    if (xhr.status === 200) {
      const items = JSON.parse(xhr.responseText);
      renderListings(items);
      if (filterStatus) {
        filterStatus.textContent =
          'Showing ' +
          items.length +
          (items.length === 1 ? ' verified result' : ' verified results') +
          (destination ? ' for "' + destination + '"' : '') +
          '.';
      }
    }
  };
  xhr.send();
}

if (destinationInput) {
  destinationInput.addEventListener('keyup', fetchListingsViaAjax);
}

if (categorySelect) {
  categorySelect.addEventListener('change', fetchListingsViaAjax);
}

for (let i = 0; i < navFilterLinks.length; i++) {
  navFilterLinks[i].addEventListener('click', function () {
    for (let j = 0; j < navFilterLinks.length; j++) {
      navFilterLinks[j].classList.remove('active');
    }
    navFilterLinks[i].classList.add('active');

    const selectedCat = navFilterLinks[i].getAttribute('data-nav-filter') || 'all';
    if (categorySelect) {
      categorySelect.value = selectedCat;
      fetchListingsViaAjax();
    }
  });
}
