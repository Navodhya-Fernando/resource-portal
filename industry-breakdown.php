<section class="ds-cards-wrap">

  <!-- Controls -->
  <div class="filter-bar">
    <input id="recruiterSearch" class="filter-search" type="text" placeholder="Search recruiters… (e.g., Hays, Paxus)" />

    <!-- Desktop/Tablet: chips -->
    <div class="chip-row" id="industryChips" aria-label="Industry filters">
      <button class="chip" data-key="graduates" aria-pressed="true">Graduates / Post Study</button>
      <button class="chip" data-key="it">IT</button>
      <button class="chip" data-key="data">Data</button>
      <button class="chip" data-key="finance">Finance</button>
      <button class="chip" data-key="business">Business</button>
      <button class="chip" data-key="engineering">Engineering</button>
      <button class="chip" data-key="trades_technical">Trades & Technical</button>
      <button class="chip" data-key="construction">Construction</button>
      <button class="chip" data-key="healthcare">Healthcare</button>
      <button class="chip" data-key="nursing">Nursing</button>
      <button class="chip" data-key="agedcare">Aged Care</button>
      <button class="chip" data-key="alliedhealth">Allied Health</button>
      <button class="chip" data-key="hospitality_service">Hospitality & Service</button>
      <button class="chip" data-key="customerservice">Customer Service</button>
      <button class="chip" data-key="agriculture_regional">Agriculture & Regional Work</button>
    </div>

    <!-- Mobile: multi-select dropdown -->
    <label class="mobile-filter-label" for="industrySelect">Filter industries</label>
    <select id="industrySelect" class="mobile-multiselect" multiple>
      <option value="graduates" selected>Graduates / Post Study</option>
      <option value="it">IT</option>
      <option value="data">Data</option>
      <option value="finance">Finance</option>
      <option value="business">Business</option>
      <option value="engineering">Engineering</option>
      <option value="trades_technical">Trades & Technical</option>
      <option value="construction">Construction</option>
      <option value="healthcare">Healthcare</option>
      <option value="nursing">Nursing</option>
      <option value="agedcare">Aged Care</option>
      <option value="alliedhealth">Allied Health</option>
      <option value="hospitality_service">Hospitality & Service</option>
      <option value="customerservice">Customer Service</option>
      <option value="agriculture_regional">Agriculture & Regional Work</option>
    </select>
    <small class="mobile-filter-hint">Tip: tap and select multiple.</small>
  </div>

  <!-- Results grid (3 per row desktop) -->
  <div class="cards-grid-3x" id="recruiterGrid">
    <!-- Generalist / Skilled migration friendly -->
    <article class="card" data-industries="graduates,business,finance,engineering,it">
      <h4 class="card-title">Hays Australia</h4>
      <p class="card-desc">Specialist recruitment across professional streams; strong for graduates & skilled migrants.</p>
      <a class="card-btn" href="https://www.hays.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,business,finance,engineering,it">
      <h4 class="card-title">Randstad Australia</h4>
      <p class="card-desc">Large generalist with specialist teams in tech, healthcare, and construction.</p>
      <a class="card-btn" href="https://www.randstad.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,trades_technical,construction,agriculture_regional">
      <h4 class="card-title">Konnecting Recruitment & Migration</h4>
      <p class="card-desc">Recruitment + migration services for trades, construction, and regional roles.</p>
      <a class="card-btn" href="https://www.konnecting.com" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,trades_technical,construction,agriculture_regional">
      <h4 class="card-title">Nucleus International Recruitment</h4>
      <p class="card-desc">International recruitment across trades and regional placements.</p>
      <a class="card-btn" href="https://www.nucleusgrp.com" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,agriculture_regional,trades_technical">
      <h4 class="card-title">Global Skilled Employment Services</h4>
      <p class="card-desc">Skilled roles in agriculture and regional sectors.</p>
      <a class="card-btn" href="https://www.globskilled.com" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,trades_technical,agriculture_regional">
      <h4 class="card-title">Skilled Migration Group</h4>
      <p class="card-desc">Recruitment for skilled migrants across trades and regional employers.</p>
      <a class="card-btn" href="https://www.smgmigration.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <!-- Professional / IT / Finance -->
    <article class="card" data-industries="graduates,it,data">
      <h4 class="card-title">Clicks IT</h4>
      <p class="card-desc">IT roles for developers, analysts, PMs, and digital specialists.</p>
      <a class="card-btn" href="https://www.clicks.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,it,data,business">
      <h4 class="card-title">Paxus</h4>
      <p class="card-desc">Technology and digital recruitment across Australia.</p>
      <a class="card-btn" href="https://www.paxus.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,finance,business">
      <h4 class="card-title">Robert Walters</h4>
      <p class="card-desc">Professional recruitment in finance, business, and corporate roles.</p>
      <a class="card-btn" href="https://www.robertwalters.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,finance,business">
      <h4 class="card-title">Robert Half</h4>
      <p class="card-desc">Accounting, finance, and business support roles.</p>
      <a class="card-btn" href="https://www.roberthalf.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,it,business,finance">
      <h4 class="card-title">Talent International</h4>
      <p class="card-desc">Tech & digital talent across startups, enterprises, and government.</p>
      <a class="card-btn" href="https://www.talentinternational.com" target="_blank" rel="noopener">Explore</a>
    </article>

    <!-- Healthcare & Hospitality -->
    <article class="card" data-industries="graduates,healthcare,nursing,agedcare,alliedhealth">
      <h4 class="card-title">Healthcare Australia</h4>
      <p class="card-desc">Nursing, aged care, and allied health across Australia.</p>
      <a class="card-btn" href="https://www.healthcareaustralia.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,hospitality_service,customerservice">
      <h4 class="card-title">Hospoworld</h4>
      <p class="card-desc">Hospitality & retail management roles nationwide.</p>
      <a class="card-btn" href="https://www.hospoworld.com" target="_blank" rel="noopener">Explore</a>
    </article>

    <!-- Big generalists often used by migrants -->
    <article class="card" data-industries="graduates,business,finance,engineering,it,trades_technical">
      <h4 class="card-title">Adecco Australia</h4>
      <p class="card-desc">Large recruiter across multiple sectors incl. office, industrial, and tech.</p>
      <a class="card-btn" href="https://www.adecco.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,business,finance,engineering,it">
      <h4 class="card-title">Michael Page</h4>
      <p class="card-desc">Professional roles across business, finance, and tech.</p>
      <a class="card-btn" href="https://www.michaelpage.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,business,finance,engineering,it">
      <h4 class="card-title">Hudson</h4>
      <p class="card-desc">Professional & project recruitment across government and private sectors.</p>
      <a class="card-btn" href="https://www.hudson.com" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card" data-industries="graduates,business,engineering,trades_technical">
      <h4 class="card-title">ManpowerGroup Australia</h4>
      <p class="card-desc">Generalist staffing & skilled roles across Australia.</p>
      <a class="card-btn" href="https://www.manpower.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <!-- Agriculture / Regional -->
    <article class="card" data-industries="graduates,agriculture_regional">
      <h4 class="card-title">Agri Labour Australia</h4>
      <p class="card-desc">Seasonal & skilled roles in agri and regional areas.</p>
      <a class="card-btn" href="https://www.agrilabour.com.au" target="_blank" rel="noopener">Explore</a>
    </article>
  </div>

  <p id="noResults" class="no-results" hidden>No recruiters match your filters yet. Try removing a filter or clearing the search.</p>
</section>


<style>
  /* Wrap */
  .ds-cards-wrap { background:#24101a; padding:36px 28px; border-radius:15px; font-family:'Poppins',sans-serif; max-width:1200px; margin:0 auto; color:#fff; }
  .ds-cards-wrap h2 { font-size:26px; margin:0 0 12px 0; font-weight:700; text-align:center; }
  .page-subtitle { text-align:center; font-size:16px; color:#ffe590; margin:-6px 0 18px 0; line-height:1.6; }

  /* Controls */
  .filter-bar { display:flex; flex-direction:column; gap:12px; margin-bottom:12px; }
  .filter-search { width:100%; max-width:600px; margin:0 auto; padding:12px 14px; border-radius:12px; border:2px solid #eee; font-size:14px; text-align:center; }

  /* Chips (desktop/tablet) */
  .chip-row { display:flex; flex-wrap:wrap; gap:8px; justify-content:center; }
  .chip { background:#fff; color:#24101a; border:2px solid #ddd; border-radius:999px; padding:8px 12px; font-weight:600; font-size:13px; cursor:pointer; transition:all .2s ease; }
  .chip[aria-pressed="true"], .chip.active { background:#f6b900; color:#411c30; border-color:#f6b900; }

  /* Mobile multi-select */
  .mobile-filter-label { display:none; text-align:center; font-weight:600; }
  .mobile-multiselect { display:none; width:100%; max-width:600px; margin:0 auto; padding:10px 12px; border-radius:12px; border:2px solid #eee; font-size:14px; }
  .mobile-filter-hint { display:none; text-align:center; color:#ffe590; margin-top:-6px; }

  /* Grid */
  .cards-grid-3x { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-top:10px; }

  /* Cards (reuse your style) */
  .card { background:#fff; color:#24101a; border-radius:14px; border:2px solid #eee; padding:16px; text-align:center; display:flex; flex-direction:column; justify-content:space-between; min-height:200px; transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
  .card:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,.08); border-color:#f6b900; }
  .card-title { font-size:18px; font-weight:700; margin:6px 0 10px 0; color:#24101a; }
  .card-desc { font-size:15px; line-height:1.55; margin:0 0 12px 0; color:#3a2a31; flex-grow:1; }
  .card-btn { display:inline-block; background:#f6b900; color:#411c30; font-weight:600; font-size:14px; padding:10px 14px; border-radius:10px; text-decoration:none; transition:background .2s ease, opacity .2s ease; margin-top:auto; }
  .card-btn:hover { background:#ffe590; opacity:.95; }

  .no-results { text-align:center; color:#ffe590; margin-top:8px; }

  /* Responsive */
  @media (max-width:1024px){ .cards-grid-3x{ grid-template-columns:repeat(2,1fr); } }

  @media (max-width:600px){
    /* Hide chips, show dropdown */
    .chip-row { display:none; }
    .mobile-filter-label, .mobile-multiselect, .mobile-filter-hint { display:block; }
    .filter-search { text-align:left; }

    .cards-grid-3x { grid-template-columns:1fr; }
    .card { min-height:unset; text-align:left; padding:14px; }
    .card-desc { font-size:16px; line-height:1.6; margin-bottom:10px; }
  }
</style>

<script>
(function(){
  const chips = Array.from(document.querySelectorAll('#industryChips .chip'));
  const select = document.getElementById('industrySelect');
  const searchInput = document.getElementById('recruiterSearch');
  const grid = document.getElementById('recruiterGrid');
  const cards = Array.from(grid.querySelectorAll('.card'));
  const noResults = document.getElementById('noResults');

  function getActiveKeys(){
    // Desktop chips if visible
    const useChips = window.matchMedia('(min-width: 601px)').matches;
    if (useChips) {
      return chips.filter(c => c.getAttribute('aria-pressed') === 'true').map(c => c.dataset.key);
    }
    // Mobile select
    return Array.from(select.selectedOptions).map(o => o.value);
  }

  function applyFilters(){
    const q = searchInput.value.trim().toLowerCase();
    const activeKeys = getActiveKeys();

    let anyVisible = false;
    cards.forEach(card => {
      const name = card.querySelector('.card-title').textContent.toLowerCase();
      const tags = (card.dataset.industries || '').split(',').map(s => s.trim());
      const matchesText = !q || name.includes(q);
      const matchesChips = activeKeys.length === 0 || activeKeys.some(k => tags.includes(k));
      const show = matchesText && matchesChips;
      card.style.display = show ? '' : 'none';
      if (show) anyVisible = true;
    });

    noResults.hidden = anyVisible;
  }

  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      const pressed = chip.getAttribute('aria-pressed') === 'true';
      chip.setAttribute('aria-pressed', String(!pressed));
      chip.classList.toggle('active', !pressed);
      applyFilters();
    });
  });

  select.addEventListener('change', applyFilters);
  searchInput.addEventListener('input', applyFilters);

  // Keep filters in sync when resizing across the breakpoint
  let lastMobile = window.matchMedia('(max-width: 600px)').matches;
  window.addEventListener('resize', () => {
    const isMobile = window.matchMedia('(max-width: 600px)').matches;
    if (isMobile !== lastMobile) {
      // If switching to mobile and no mobile selection yet, mirror chips
      if (isMobile) {
        const activeChipKeys = chips.filter(c => c.getAttribute('aria-pressed') === 'true').map(c => c.dataset.key);
        Array.from(select.options).forEach(o => { o.selected = activeChipKeys.includes(o.value); });
      } else {
        // Switching to desktop: mirror select to chips
        const selected = Array.from(select.selectedOptions).map(o => o.value);
        chips.forEach(c => {
          const on = selected.includes(c.dataset.key);
          c.setAttribute('aria-pressed', String(on));
          c.classList.toggle('active', on);
        });
      }
      lastMobile = isMobile;
      applyFilters();
    }
  });

  // Initial run
  applyFilters();
})();
</script>