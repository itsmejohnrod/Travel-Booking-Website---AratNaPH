// hotels.js - Render hotel cards from backend/get_hotels.php

function formatPrice(v) {
  try {
    return new Intl.NumberFormat('en-PH', {
      style: 'currency',
      currency: 'PHP'
    }).format(Number(v));
  } catch (e) {
    return '₱' + v;
  }
}

function hotelCardHTML(h) {
  return `
  <div class="card clickable" data-id="${h.id}">
    <img src="${h.image || '/aratnaph/images/placeholder.svg'}" alt="${h.name}">
    <div class="info">
      <h3>${h.name}</h3>
      <p>${h.short}</p>

      <div class="location">📍 ${h.location}</div>

      <div class="rating">⭐ ${h.score}</div>

      <div class="price">Starting at <strong>${formatPrice(h.price)}</strong></div>

      <button class="btn" data-url="${h.detailsUrl}">See Prices</button>
    </div>
  </div>
  `;
}

function attachHandlers(container) {
  container.addEventListener('click', (e) => {
    const card = e.target.closest('.card.clickable');
    if (!card) return;

    const btn = e.target.closest('.btn');
    const url = btn ? btn.getAttribute('data-url') : null;

    // Button click → open details
    if (url) {
      window.location.href = url;
      return;
    }

    // Clicking card also opens details
    const idxUrl = card.querySelector('.btn')?.getAttribute('data-url');
    if (idxUrl) window.location.href = idxUrl;
  });
}

function renderHotels(list) {
  const grid = document.getElementById('hotels-grid');
  if (!grid) return;

  if (list.length === 0) {
    grid.innerHTML =
      '<div style="grid-column:1/-1;padding:40px;text-align:center;color:#666;">No hotels available.</div>';
    return;
  }

  grid.innerHTML = list.map(hotelCardHTML).join('\n');
  attachHandlers(grid);
}

// Convert API hotel object → UI hotel object
function normalizeHotel(h) {
  return {
    id: h.id,
    name: h.name,
    short: h.short || "A comfortable hotel with great service.",
    image: h.image || null, // If you add images later
    location: h.city,
    score: h.score || h.rating,
    ratingLabel: "⭐ " + (h.score || h.rating),
    price: h.price_per_night,
    detailsUrl: `hotel-detail.php?id=${h.id}`
  };
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
  console.log('hotels.js: DOMContentLoaded triggered');
  console.log('hotels.js: Looking for #hotels-grid');
  const gridCheck = document.getElementById('hotels-grid');
  console.log('hotels.js: Grid found?', gridCheck ? 'YES' : 'NO');

  fetch('/aratnaph/backend/get_hotels.php')
    .then(r => {
      console.log('hotels.js: Response received, status:', r.status);
      return r.json();
    })
    .then(data => {
      console.log('hotels.js: Data parsed successfully');
      console.log('hotels.js: data.success:', data.success);
      console.log('hotels.js: data.hotels count:', data.hotels ? data.hotels.length : 'undefined');
      if (!data.success) throw new Error(data.message);

      // Adapt backend → frontend
      const normalized = data.hotels.map(normalizeHotel);
      console.log('hotels.js: Normalized count:', normalized.length);

      renderHotels(normalized);
      console.log('hotels.js: renderHotels() completed');
    })
    .catch(err => {
      console.error('hotels.js: ERROR -', err);
      const grid = document.getElementById('hotels-grid');
      if (grid)
        grid.innerHTML =
          '<div style="grid-column:1/-1;padding:40px;text-align:center;color:#900;">Failed to load hotels.</div>';
    });
});
