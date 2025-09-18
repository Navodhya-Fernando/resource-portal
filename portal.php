<section class="ds-cards-wrap">
  
  <div class="cards-grid-3-2">
    <article class="card">
      <h4 class="card-title">Top Australian Recruiters</h4>
      <p class="card-desc">Find the top recruiters in Australia by industry and region.</p>
      <a class="card-btn" href="https://dreamshift.net/australian-recruiters" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">The Connection Bank</h4>
      <p class="card-desc">Find and download the connection bank template to track your connections.</p>
      <a class="card-btn" href="/connection-bank" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">Online Job Search</h4>
      <p class="card-desc">Action plan + messaging templates for online job search.</p>
      <a class="card-btn" href="/job-search" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card wide">
      <h4 class="card-title">Upskilling Resources</h4>
      <p class="card-desc">Explore online learning and Australian upskilling opportunities.</p>
      <a class="card-btn" href="/upskilling-resources" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card wide">
      <h4 class="card-title">Networking Platforms</h4>
      <p class="card-desc">Find the best networking platforms to build your career connections.</p>
      <a class="card-btn" href="/networking" target="_blank" rel="noopener">Explore</a>
    </article>
  </div>
</section>

<style>
    .cards-grid-3-2 {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-bottom: 22px;
}

.card {
  background: #fff;
  color: #24101a;
  border-radius: 14px;
  border: 2px solid #eee;
  padding: 16px;
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  min-height: 160px;
  transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  border-color: #f6b900;
}

.card-title {
  font-size: 18px;
  font-weight: 700;
  margin: 6px 0 10px 0;
  color: #24101a;
}

.card-desc {
  font-size: 15px;
  line-height: 1.5;
  margin: 0 0 12px 0;
  color: #3a2a31;
  flex-grow: 1;
}

.card-btn {
  display: inline-block;
  background: #f6b900;
  color: #411c30;
  font-weight: 600;
  font-size: 14px;
  padding: 10px 14px;
  border-radius: 10px;
  text-decoration: none;
  transition: background 0.2s ease, opacity 0.2s ease;
  margin-top: auto;
}

.card-btn:hover {
  background: #ffe590;
  opacity: 0.95;
}

/* Make the last 2 cards expand evenly */
.card.wide {
  grid-column: span 1.5;
}

/* Responsive */
@media (max-width: 1024px) {
  .cards-grid-3-2 {
    grid-template-columns: repeat(2, 1fr);
  }
  .card.wide {
    grid-column: span 2;
  }
}

@media (max-width: 600px) {
  .cards-grid-3-2 {
    grid-template-columns: 1fr;
  }
  .card, .card.wide {
    grid-column: auto;
    min-height: unset;
    text-align: left;
    padding: 14px;
  }
  .card-desc {
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 10px;
  }
}
</style>