<!-- Networking Platforms Page -->
<section class="ds-cards-wrap">
  <div class="cards-grid-5x2">
    <article class="card">
      <h4 class="card-title">LinkedIn</h4>
      <p class="card-desc">#1 professional networking platform for jobs, events, and industry groups.</p>
      <a class="card-btn" href="https://www.linkedin.com" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">Engineers Australia</h4>
      <p class="card-desc">Networking events, memberships, and meetups for engineering professionals.</p>
      <a class="card-btn" href="https://www.engineersaustralia.org.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">CPA Australia</h4>
      <p class="card-desc">Accounting & finance professionals networking and professional development.</p>
      <a class="card-btn" href="https://www.cpaaustralia.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">Australian Computer Society</h4>
      <p class="card-desc">Networking events, forums, and certifications for IT & tech professionals.</p>
      <a class="card-btn" href="https://www.acs.org.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">AHRI</h4>
      <p class="card-desc">Australian HR Institute for HR professionals networking and learning events.</p>
      <a class="card-btn" href="https://www.ahri.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">Eventbrite Australia</h4>
      <p class="card-desc">Professional events, seminars, and workshops across Australia.</p>
      <a class="card-btn" href="https://www.eventbrite.com.au" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">Meetup.com</h4>
      <p class="card-desc">Professional and interest-based meetups in major Australian cities.</p>
      <a class="card-btn" href="https://www.meetup.com" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">Internations</h4>
      <p class="card-desc">Expat professionals networking and events in Sydney, Melbourne, Brisbane.</p>
      <a class="card-btn" href="https://www.internations.org" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">Slack/Discord Communities</h4>
      <p class="card-desc">Open networking channels for tech, startups, and creative professionals.</p>
      <a class="card-btn" href="#" target="_blank" rel="noopener">Explore</a>
    </article>

    <article class="card">
      <h4 class="card-title">Facebook Groups/Events</h4>
      <p class="card-desc">City and industry-specific groups for jobs and professional networking.</p>
      <a class="card-btn" href="https://www.facebook.com" target="_blank" rel="noopener">Explore</a>
    </article>
  </div>
</section>

<style>
  /* Common Wrapper */
.ds-cards-wrap {
  background: #24101a;
  padding: 36px 28px;
  border-radius: 15px;
  font-family: 'Poppins', sans-serif;
  max-width: 1200px;
  margin: 0 auto;
  color: #fff;
}

.ds-cards-wrap h2 {
  font-size: 26px;
  margin: 0 0 20px 0;
  font-weight: 700;
  text-align: center;
  color: #fff;
}

/* Grids */
.cards-grid,
.cards-grid-4x2,
.cards-grid-5x2 {
  display: grid;
  gap: 16px;
  margin-bottom: 22px;
}

.cards-grid {
  grid-template-columns: repeat(5, 1fr);
}

.cards-grid-4x2 {
  grid-template-columns: repeat(4, 1fr);
}

.cards-grid-5x2 {
  grid-template-columns: repeat(5, 1fr);
}

/* Cards */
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
  min-height: 220px;
  transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  border-color: #f6b900;
}

/* Titles & Descriptions */
.card-title {
  font-size: 18px;
  font-weight: 700;
  margin: 6px 0 10px 0;
  color: #24101a;
}

.card-desc {
  font-size: 15px;
  line-height: 1.55;
  margin: 0 0 12px 0;
  color: #3a2a31;
  flex-grow: 1;
}

/* Buttons */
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

/* Responsive Breakpoints */
@media (max-width: 1024px) {
  .cards-grid,
  .cards-grid-4x2,
  .cards-grid-5x2 {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 600px) {
  .cards-grid,
  .cards-grid-4x2,
  .cards-grid-5x2 {
    grid-template-columns: 1fr; /* Single column on mobile */
  }
  .card {
    min-height: unset;
    padding: 14px;
    text-align: left;
  }
  .card-desc {
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 10px;
  }
}
</style>