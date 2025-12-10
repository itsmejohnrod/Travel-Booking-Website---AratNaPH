// packages.js - render package cards from data/tours.json and enable client-side filters

let TOURS = [];

function formatCurrencyPHP(v){
  try{ return new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP'}).format(Number(v)); }catch(e){ return '₱'+v; }
}

function createCardHTML(tour){
  return `
  <div class="card" data-price="${tour.price}" data-destination="${tour.destination}">
    <img src="${tour.image}" alt="${tour.title}" loading="lazy" data-id="${tour.id || ''}" data-images='${JSON.stringify(tour.images || [tour.image])}' onerror="this.onerror=null;this.src='/aratnaph/images/placeholder.svg'">
    <div class="info">
      <h3><a href="${tour.detailsUrl}">${tour.title}</a></h3>
      <p>${tour.description}</p>
      <div class="details"><i class="fas fa-clock"></i> ${tour.duration}</div>
      <div class="booking-bar">
        <div class="price">${formatCurrencyPHP(tour.price)}</div>
        <button onclick="bookTour('${tour.id}', '${tour.price}', '${tour.duration_nights || 1}')">Book Now</button>
      </div>
    </div>
  </div>
  `;
}

function renderGrid(list){
  const grid = document.getElementById('package-grid');
  if(!grid) return;
  if(list.length === 0){
    grid.innerHTML = '<div style="grid-column:1/-1;padding:40px;text-align:center;color:#666;">No packages match your filters.</div>';
    return;
  }
  grid.innerHTML = list.map(createCardHTML).join('\n');
  // attach gallery handlers for images rendered in cards
  attachGalleryHandlers();
}

function attachGalleryHandlers(){
  const grid = document.getElementById('package-grid');
  if(!grid) return;
  const imgs = grid.querySelectorAll('.card img');
  imgs.forEach((img)=>{
    // avoid double-binding
    if(img.dataset.galleryAttached) return;
    img.dataset.galleryAttached = '1';
    img.style.cursor = 'pointer';
    img.addEventListener('click', ()=>{
      try{
        const data = img.getAttribute('data-images');
        const imgsList = data ? JSON.parse(data) : [img.src];
        if(window.Gallery) Gallery.open(imgsList, 0);
        else window.open(img.src, '_blank');
      }catch(e){ window.open(img.src, '_blank'); }
    });
  });
}

function applyFilters(){
  const priceFilter = document.getElementById('price-filter').value;
  const destinationFilter = document.getElementById('destination-filter').value;

  const filtered = TOURS.filter(t => {
    let okPrice = true;
    let okDest = true;
    if(priceFilter === 'under10k') okPrice = Number(t.price) < 10000;
    else if(priceFilter === 'over10k') okPrice = Number(t.price) >= 10000;
    if(destinationFilter && destinationFilter !== 'all') okDest = t.destination === destinationFilter;
    return okPrice && okDest;
  });
  renderGrid(filtered);
}

// Initialize
document.addEventListener('DOMContentLoaded', ()=>{
  console.log('packages.js: DOMContentLoaded triggered');
  console.log('packages.js: Looking for #package-grid');
  const gridCheck = document.getElementById('package-grid');
  console.log('packages.js: Grid found?', gridCheck ? 'YES' : 'NO');

    fetch('/aratnaph/backend/get_tours.php')
      .then(r => {
        console.log('packages.js: Response received, status:', r.status);
        console.log('packages.js: content-type:', r.headers.get('content-type'));
        return r.text().then(txt => {
          // Try to parse JSON; if it fails, log the returned HTML (or error) for debugging
          try {
            const data = JSON.parse(txt);
            return data;
          } catch (e) {
            console.error('packages.js: Failed to parse JSON response. Response starts with:', txt.slice(0,200));
            // Re-throw so the downstream catch() handles it
            throw new Error('Invalid JSON response from backend/get_tours.php');
          }
        });
      })
      .then(data => {
      console.log('packages.js: Data parsed successfully');
      console.log('packages.js: data.success:', data.success);
      console.log('packages.js: data.tours count:', data.tours ? data.tours.length : 'undefined');
      if(data.success){
        TOURS = data.tours || [];
      } else {
        throw new Error(data.message || 'Failed to load tours');
      }
      console.log('packages.js: TOURS array set, count:', TOURS.length);
      renderGrid(TOURS);
      console.log('packages.js: renderGrid() completed');

      // wire filters
      const dest = document.getElementById('destination-filter');
      const price = document.getElementById('price-filter');
      if(dest) dest.addEventListener('change', applyFilters);
      if(price) price.addEventListener('change', applyFilters);

      // if query params exist (e.g., ?destination=cebu) apply it
      const params = new URLSearchParams(location.search);
      const qdest = params.get('destination');
      const qprice = params.get('price');
      if(qdest){
        const el = document.getElementById('destination-filter');
        if(el) el.value = qdest;
      }
      if(qprice){
        const el = document.getElementById('price-filter');
        if(el) el.value = qprice;
      }
      // apply filters after settings
      applyFilters();
    })
    .catch(err => {
      console.error('packages.js: ERROR -', err);
      // leave existing static cards if any, or show message
      const grid = document.getElementById('package-grid');
      if(grid) grid.innerHTML = '<div style="grid-column:1/-1;padding:40px;text-align:center;color:#900;">Failed to load packages: ' + err.message + '</div>';
    });
});

// Book tour - redirect to book-now with parameters
function bookTour(tourId, price, nights) {
  const today = new Date().toISOString().split('T')[0];
  const nextDay = new Date(Date.now() + 86400000).toISOString().split('T')[0];

  const params = new URLSearchParams({
    tour_id: tourId,
    travel_date: today,
    guests: 1,
    price: price,
    nights: nights || 1
  });

  window.location.href = `book-now.php?${params.toString()}`;
}

function filterPackages(){ if(typeof applyFilters === 'function') applyFilters(); }
