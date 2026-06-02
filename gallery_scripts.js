/* INTERACTIVE COMPONENT SCRIPTS - GALLERY & CAROUSEL */

// Toggle gallery layout filtering panel
function toggleFiltres() {
  const panel = document.getElementById('filtresPanel');
  if (panel) panel.classList.toggle('open');
}

// Layout Switcher (Grid / List)
function setView(view) {
  const grid = document.getElementById('galerieGrid');
  const btnGrid = document.getElementById('btnGrid');
  const btnList = document.getElementById('btnList');
  
  if (!grid) return;
  
  if (view === 'grid') {
    grid.classList.remove('list-view');
    if (btnGrid) btnGrid.classList.add('active');
    if (btnList) btnList.classList.remove('active');
  } else {
    grid.classList.add('list-view');
    if (btnList) btnList.classList.add('active');
    if (btnGrid) btnGrid.classList.remove('remove');
  }
}

// Instant Dynamic Search And Categorization
let currentCat = 'tous';

function filtrer(cat, btn) {
  currentCat = cat;
  document.querySelectorAll('.btn-cat').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');
  applyFilters();
}

document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }
});

function applyFilters() {
  const searchField = document.getElementById('searchInput');
  const query = searchField ? searchField.value.toLowerCase().trim() : '';
  const cards = document.querySelectorAll('.photo-card');
  let visibleCount = 0;

  cards.forEach(card => {
    const title = card.dataset.title ? card.dataset.title.toLowerCase() : '';
    const cat = card.dataset.cat || '';

    const matchCat = (currentCat === 'tous' || cat === currentCat);
    const matchSearch = title.includes(query);

    if (matchCat && matchSearch) {
      card.classList.remove('hidden');
      visibleCount++;
    } else {
      card.classList.add('hidden');
    }
  });

  const noRes = document.getElementById('noResult');
  if (noRes) {
    noRes.style.display = (visibleCount === 0) ? 'block' : 'none';
  }
}