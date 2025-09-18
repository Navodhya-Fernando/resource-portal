<section class="ds-cards-wrap">

  <!-- Filter Controls -->
  <div class="filter-bar">
    <input id="citySearch" class="filter-search" type="text" placeholder="Search recruiters… (e.g., Hays, Randstad)" />

    <!-- Desktop Chips -->
    <div class="chip-row" id="cityChips">
      <button class="chip" data-key="melbourne" aria-pressed="true">Melbourne</button>
      <button class="chip" data-key="sydney">Sydney</button>
      <button class="chip" data-key="brisbane">Brisbane</button>
      <button class="chip" data-key="perth">Perth</button>
      <button class="chip" data-key="adelaide">Adelaide</button>
      <button class="chip" data-key="regional">Regional</button>
    </div>

    <!-- Mobile Dropdown -->
    <label class="mobile-filter-label" for="citySelect">Filter cities</label>
    <select id="citySelect" class="mobile-multiselect" multiple>
      <option value="melbourne" selected>Melbourne</option>
      <option value="sydney">Sydney</option>
      <option value="brisbane">Brisbane</option>
      <option value="perth">Perth</option>
      <option value="adelaide">Adelaide</option>
      <option value="regional">Regional</option>
    </select>
    <small class="mobile-filter-hint">Tip: tap and select multiple.</small>
  </div>

  <!-- Recruiter Cards -->
  <div class="cards-grid-3x" id="cityRecruiterGrid">

    <!-- Generalist & Skilled Migration -->
    <article class="card" data-cities="melbourne,sydney,brisbane,perth,adelaide">
      <h4 class="card-title">Hays Australia</h4>
      <p class="card-desc">Specialist recruitment across multiple industries with national coverage.</p>
      <a class="card-btn" href="https://www.hays.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne,sydney,brisbane,perth,adelaide,regional">
      <h4 class="card-title">Randstad Australia</h4>
      <p class="card-desc">Recruitment and staffing across metro and regional Australia.</p>
      <a class="card-btn" href="https://www.randstad.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne,sydney,brisbane,perth,adelaide,regional">
      <h4 class="card-title">Chandler Macleod</h4>
      <p class="card-desc">One of Australia's largest recruiters with metro and regional offices.</p>
      <a class="card-btn" href="https://www.chandlermacleod.com" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne">
      <h4 class="card-title">Dixon Appointments</h4>
      <p class="card-desc">Melbourne-focused recruitment for public sector & corporate roles.</p>
      <a class="card-btn" href="https://www.dixonappointments.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="sydney,melbourne">
      <h4 class="card-title">Tandem Partners (HR)</h4>
      <p class="card-desc">HR recruitment specialists with offices in Sydney and Melbourne.</p>
      <a class="card-btn" href="https://www.tandempartners.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne,sydney,brisbane,perth,adelaide,regional">
      <h4 class="card-title">Drake International</h4>
      <p class="card-desc">Recruitment & HR consulting with metro and regional coverage.</p>
      <a class="card-btn" href="https://au.drakeintl.com" target="_blank">Explore</a>
    </article>

    <!-- Professional Services & Corporate -->
    <article class="card" data-cities="melbourne,sydney,brisbane,perth,adelaide">
      <h4 class="card-title">Robert Walters</h4>
      <p class="card-desc">Professional recruitment across finance, IT, and corporate sectors.</p>
      <a class="card-btn" href="https://www.robertwalters.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne,sydney,brisbane">
      <h4 class="card-title">Robert Half</h4>
      <p class="card-desc">Specialists in accounting, finance, and business support roles.</p>
      <a class="card-btn" href="https://www.roberthalf.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne,sydney,brisbane,perth,adelaide">
      <h4 class="card-title">Talent International</h4>
      <p class="card-desc">IT, tech, and digital recruitment across all major Australian cities.</p>
      <a class="card-btn" href="https://www.talentinternational.com" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne,sydney,brisbane,perth">
      <h4 class="card-title">Sharp & Carter</h4>
      <p class="card-desc">Professional services recruitment in finance, HR, and marketing.</p>
      <a class="card-btn" href="https://www.sharpandcarter.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne,sydney,brisbane">
      <h4 class="card-title">Morgan Consulting</h4>
      <p class="card-desc">Recruitment services for corporate and executive roles.</p>
      <a class="card-btn" href="https://www.morganconsulting.com.au" target="_blank">Explore</a>
    </article>

    <!-- IT & Technology Recruiters -->
    <article class="card" data-cities="melbourne,sydney,brisbane,adelaide,perth">
      <h4 class="card-title">Clicks IT</h4>
      <p class="card-desc">IT recruitment specialists with nationwide coverage.</p>
      <a class="card-btn" href="https://www.clicks.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne,sydney,brisbane,perth,adelaide">
      <h4 class="card-title">Paxus (IT)</h4>
      <p class="card-desc">Tech and digital recruitment across all key metro markets.</p>
      <a class="card-btn" href="https://www.paxus.com.au" target="_blank">Explore</a>
    </article>

    <!-- Real Estate & Property -->
    <article class="card" data-cities="melbourne">
      <h4 class="card-title">Spire Recruitment (Real Estate)</h4>
      <p class="card-desc">Melbourne-based property & real estate recruitment agency.</p>
      <a class="card-btn" href="https://www.spirerecruitment.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="perth">
      <h4 class="card-title">Prime Recruitment (Property & Construction)</h4>
      <p class="card-desc">WA-focused property & construction recruitment services.</p>
      <a class="card-btn" href="https://www.primerecruitment.com.au" target="_blank">Explore</a>
    </article>

    <article class="card" data-cities="melbourne">
      <h4 class="card-title">Oak Recruitment (Real Estate)</h4>
      <p class="card-desc">Melbourne-based agency specializing in real estate talent.</p>
      <a class="card-btn" href="https://www.oakrecruitment.com.au" target="_blank">Explore</a>
    </article>

    <!-- Niche & Part-Time -->
    <article class="card" data-cities="sydney">
      <h4 class="card-title">Focus Recruitment (Part-Time)</h4>
      <p class="card-desc">Sydney recruitment agency specializing in flexible roles.</p>
      <a class="card-btn" href="https://www.focusrecruitment.com.au" target="_blank">Explore</a>
    </article>

  </div>

  <p id="cityNoResults" class="no-results" hidden>No recruiters match your city selection yet. Try removing a filter or clearing the search.</p>
</section>

<style>
    .cards-grid-3x {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-top: 10px;
}

.filter-bar {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 12px;
}

.filter-search {
  width: 100%;
  max-width: 600px;
  margin: 0 auto;
  padding: 12px 14px;
  border-radius: 12px;
  border: 2px solid #eee;
  font-size: 14px;
  text-align: center;
}

.chip-row {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  justify-content: center;
}

.chip {
  background: #fff;
  color: #24101a;
  border: 2px solid #ddd;
  border-radius: 999px;
  padding: 8px 12px;
  font-weight: 600;
  font-size: 13px;
  cursor: pointer;
  transition: all 0.2s ease;
}
.chip[aria-pressed="true"],
.chip.active {
  background: #f6b900;
  color: #411c30;
  border-color: #f6b900;
}

.mobile-filter-label,
.mobile-multiselect,
.mobile-filter-hint {
  display: none;
}

.mobile-multiselect {
  width: 100%;
  max-width: 600px;
  margin: 0 auto;
  padding: 10px 12px;
  border-radius: 12px;
  border: 2px solid #eee;
  font-size: 14px;
}

.no-results {
  text-align: center;
  color: #ffe590;
  margin-top: 8px;
}

/* Responsive */
@media (max-width: 1024px) {
  .cards-grid-3x {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 600px) {
  .chip-row {
    display: none;
  }
  .mobile-filter-label,
  .mobile-multiselect,
  .mobile-filter-hint {
    display: block;
    text-align: center;
  }
  .cards-grid-3x {
    grid-template-columns: 1fr;
  }
  .filter-search {
    text-align: left;
  }
  .card {
    text-align: left;
  }
}
</style>

<script>
(function(){
  const chips = Array.from(document.querySelectorAll('#cityChips .chip'));
  const select = document.getElementById('citySelect');
  const searchInput = document.getElementById('citySearch');
  const grid = document.getElementById('cityRecruiterGrid');
  const cards = Array.from(grid.querySelectorAll('.card'));
  const noResults = document.getElementById('cityNoResults');

  function getActiveKeys(){
    const useChips = window.matchMedia('(min-width: 601px)').matches;
    return useChips
      ? chips.filter(c => c.getAttribute('aria-pressed') === 'true').map(c => c.dataset.key)
      : Array.from(select.selectedOptions).map(o => o.value);
  }

  function applyFilters(){
    const q = searchInput.value.trim().toLowerCase();
    const activeKeys = getActiveKeys();

    let anyVisible = false;
    cards.forEach(card => {
      const name = card.querySelector('.card-title').textContent.toLowerCase();
      const tags = (card.dataset.cities || '').split(',').map(s => s.trim());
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

  window.addEventListener('resize', () => {
    const isMobile = window.matchMedia('(max-width: 600px)').matches;
    if (isMobile) {
      const activeKeys = chips.filter(c => c.getAttribute('aria-pressed') === 'true').map(c => c.dataset.key);
      Array.from(select.options).forEach(o => o.selected = activeKeys.includes(o.value));
    }
    applyFilters();
  });

  applyFilters();
})();
</script>