<!-- Online Learning Platforms: Cards View -->
<section class="ds-cards-wrap">
  <div class="cards-grid">
    <article class="card">
      <h4 class="card-title">Alison <span class="card-badge">Free</span></h4>
      <p class="card-desc">Free online courses in business, IT, and health.</p>
      <a class="card-btn" href="https://alison.com" target="_blank" rel="noopener">Visit Site</a>
    </article>

    <article class="card">
      <h4 class="card-title">Coursera</h4>
      <p class="card-desc">University-backed courses & professional certificates.</p>
      <a class="card-btn" href="https://www.coursera.org" target="_blank" rel="noopener">Visit Site</a>
    </article>

    <article class="card">
      <h4 class="card-title">edX</h4>
      <p class="card-desc">Courses from top universities like MIT & Harvard.</p>
      <a class="card-btn" href="https://www.edx.org" target="_blank" rel="noopener">Visit Site</a>
    </article>

    <article class="card">
      <h4 class="card-title">Udemy</h4>
      <p class="card-desc">Practical, on-demand skills for professionals.</p>
      <a class="card-btn" href="https://www.udemy.com" target="_blank" rel="noopener">Visit Site</a>
    </article>

    <article class="card">
      <h4 class="card-title">LinkedIn Learning</h4>
      <p class="card-desc">Short courses on workplace tools & leadership.</p>
      <a class="card-btn" href="https://www.linkedin.com/learning" target="_blank" rel="noopener">Visit Site</a>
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
