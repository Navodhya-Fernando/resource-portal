<!-- Section B: Australian Universities & Upskilling Platforms -->
<section class="ds-cards-wrap">
  <div class="cards-grid-3x2">
    <article class="card">
      <h4 class="card-title">Victoria University</h4>
      <p class="card-desc">Microcredentials in data analytics, digital skills, leadership, and education.</p>
      <a class="card-btn" href="https://www.vu.edu.au/study-at-vu/courses/short-courses/microcredential-courses" target="_blank" rel="noopener">View Courses</a>
    </article>

    <article class="card">
      <h4 class="card-title">University of Melbourne</h4>
      <p class="card-desc">Agile, sustainability, project management, and digital transformation.</p>
      <a class="card-btn" href="https://study.unimelb.edu.au/study-with-us/professional-development/micro-credentials-and-short-courses-for-individuals" target="_blank" rel="noopener">View Courses</a>
    </article>

    <article class="card">
      <h4 class="card-title">RMIT University</h4>
      <p class="card-desc">AI, design thinking, cybersecurity, marketing, and tech innovation.</p>
      <a class="card-btn" href="https://www.rmit.edu.au/study-with-us/short-courses" target="_blank" rel="noopener">View Courses</a>
    </article>

    <article class="card">
      <h4 class="card-title">Open Universities Australia</h4>
      <p class="card-desc">Accredited microcredentials and skill-building courses from Australian universities.</p>
      <a class="card-btn" href="https://www.open.edu.au" target="_blank" rel="noopener">View Courses</a>
    </article>

    <article class="card">
      <h4 class="card-title">FutureLearn</h4>
      <p class="card-desc">Short, recognized online courses in Australian healthcare, project management, and education.</p>
      <a class="card-btn" href="https://www.futurelearn.com" target="_blank" rel="noopener">View Courses</a>
    </article>

    <article class="card">
      <h4 class="card-title">TAFE NSW</h4>
      <p class="card-desc">Recognized micro-credentials and skill sets in trades, aged care, and digital design.</p>
      <a class="card-btn" href="https://www.tafensw.edu.au" target="_blank" rel="noopener">View Courses</a>
    </article>
  </div>
</section>

<style>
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
.cards-grid-3x2 {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-bottom: 22px;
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
  .cards-grid-3x2 {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 600px) {
  .cards-grid-3x2 {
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