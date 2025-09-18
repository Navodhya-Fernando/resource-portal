
# Resource Portal 🌐

A **PHP-based web portal** providing access to online courses, upskilling platforms, networking resources, and top recruiter listings with city and industry-based breakdowns.

[![Platform](https://img.shields.io/badge/Platform-Web%20%7C%20PHP-blue)](#)
[![Language](https://img.shields.io/badge/Language-PHP%20%7C%20HTML%20%7C%20CSS%20%7C%20JS-yellow)](#)
[![License](https://img.shields.io/badge/License-MIT-red)](#)
[![Version](https://img.shields.io/badge/Version-1.0.0-orange)](#)

---

## Live Demo

[**🔗 Visit Resource Portal**](https://dreamshift.net/resource-portal)

---

## Features

- **Top Recruiters Listing**: Breakdown by **city** and **industry** with multi-select filters.  
- **Upskilling Resources**: Short courses and certifications from top Australian universities.  
- **Networking Platforms**: Meetup, Eventbrite, LinkedIn, and more for career growth.  
- **Responsive Design**: Optimized for desktop and mobile with **multi-select dropdown** support.  
- **Search Filters**: Instant recruiter filtering with city & industry tags.  

---

## Screenshots  

| Portal Home | Search Feature | Multi-Select Dropdown |
|-------------|----------------|-------------------------|
| ![Portal](portal.png) | ![Search](search.png) | ![MultiSelect](multiselect.png) |

---

## Installation

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/resource-portal.git
cd resource-portal
```

### 2. Setup Server
- Place files in your local PHP server directory (e.g., `htdocs` for XAMPP).  
- Start Apache/MySQL server if needed.  

### 3. Access the Portal
Open browser at:
```
http://localhost/resource-portal
```

---

## Project Structure
```
resource-portal/
├─ index.php                  # Main landing page
├─ online-courses.php         # Online learning platforms
├─ upskilling-platforms.php    # Australian universities & microcredentials
├─ networking.php              # Networking resources
├─ recruiters-city.php         # Recruiters by city
├─ recruiters-industry.php     # Recruiters by industry
├─ assets/
│  ├─ css/                     # Stylesheets
│  ├─ js/                      # JavaScript
│  └─ images/                  # Screenshots & assets
├─ README.md
└─ LICENSE
```

---

## Roadmap

- [ ] Add **bookmarking** for favorite recruiters & courses  
- [ ] Integration with **Google Maps API** for recruiter office locations  
- [ ] User authentication & personalized dashboards  

---

## License

MIT — see [LICENSE](LICENSE) for details.

---