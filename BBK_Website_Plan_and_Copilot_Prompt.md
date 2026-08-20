# Bridging Borders Kigali (BBK) — Website Plan & Copilot Build Prompt

## 1. Site Plan (what the website will contain)

**Brand:** Bridging Borders Kigali — navy blue (#1B2A57-ish) + coral/orange (#E8562F-ish) from the logo, clean sans-serif type, bridge/handshake motif.

**Pages / Sections:**

1. **Home**
   - Hero with logo, tagline: "Amplifying Migrant Youth Voices for Narrative Transformation in Rwanda's Capital and Community"
   - Short mission statement (from Project Overview)
   - 3 impact stat cards: 20 youth trained · 30 digital stories · 10,000+ people reached
   - CTA buttons: "Read Our Stories" / "Support the Project" / "Get Involved"

2. **About / Project Overview**
   - Full project overview text
   - Theme statement (quoted)
   - Problem statement summary (stereotypes, "invisible struggle", child's perspective)

3. **Where We Work**
   - Three neighborhood profile cards: Kiyovu, Kimironko, Nyamirambo — each with the specific stereotype named ("temporary guest," "competitor," "outsider") and the stat tied to it
   - Optional simple map/illustration of Kigali with three markers

4. **Goals & Objectives**
   - The 5 objectives as a checklist/grid (Empower, Transform Narratives, Foster Empathy, Enhance Digital Literacy, Promote Inclusive Dialogue)

5. **Methodology / How It Works**
   - Horizontal timeline of the 10 activities (Outreach → Curriculum → Workshops → Mentorship → Platform → Social Campaign → Community Events → M&E → Reporting)

6. **Timeline**
   - Month-by-month Gantt-style bar (Month 1–11) built from the Timelines table

7. **Stories (Digital Storytelling Hub)**
   - Grid/gallery placeholder for video, photo-essay, and audio stories (this is the actual "amplify voices" platform mentioned in the methodology — likely the most important page)
   - Filter by neighborhood or story type
   - Each story card: thumbnail, title, one-line description, link/play

8. **Get Involved**
   - Three paths: Volunteer/Mentor, Partner Organization (NGOs, UNHCR, media), Donate/Fund
   - Simple contact form

9. **Impact / Outcomes**
   - The 6 Expected Outcomes as icons + short text

10. **Contact / Footer**
    - Contact form, email, social links, logo, project coordinator credit (Joseph Manirakiza), copyright

**Tech approach:** PHP + MySQL (via PDO) + CSS + vanilla JS — a real dynamic backend so Stories, Contact messages, and Get-Involved submissions are stored in a database and manageable, not hardcoded. This matches the kind of stack that runs on ordinary shared/free PHP+MySQL hosting (like InfinityFree/great-site.net-style hosts), so it will deploy the same way your other project does.

**Structure:**
- `index.php` — home page, pulls featured stories from DB
- `about.php`, `where-we-work.php`, `goals.php`, `methodology.php`, `timeline.php` — mostly static content pages, same header/footer include
- `stories.php` — full story gallery, filterable, reads from `stories` table
- `story.php?id=` — single story detail page
- `get-involved.php` — volunteer/partner/donate interest form → `submissions` table
- `contact.php` — contact form → `contact_messages` table
- `includes/db.php` — PDO connection
- `includes/header.php`, `includes/footer.php`, `includes/nav.php` — shared layout
- `admin/` (optional, simple password-protected) — add/edit/delete stories and view messages
- `assets/css/styles.css`, `assets/js/script.js`, `assets/img/`
- `database/bbk_schema.sql` — table creation script

**Database tables (MySQL):**
- `stories` (id, title, type ENUM('video','photo_essay','audio'), neighborhood, description, thumbnail_path, media_url, created_at)
- `submissions` (id, name, email, interest ENUM('volunteer','partner','donor'), message, created_at)
- `contact_messages` (id, name, email, message, created_at)
- `admin_users` (id, username, password_hash) — for the optional admin panel

---

## 2. Prompt to give Copilot (copy-paste this)

```
I'm building a website for a youth-led community initiative called "Bridging Borders Kigali (BBK)" —
a youth-led digital storytelling initiative in Kigali, Rwanda that trains young migrants
and refugees to tell their own stories and challenge negative stereotypes about migration.

Build a dynamic multi-page website using PHP + MySQL (via PDO) + CSS3 + vanilla JS,
no frameworks (no Laravel, no jQuery, no Bootstrap — plain PHP and custom CSS/JS).
This needs to run on standard shared PHP/MySQL hosting. Use a clean, community-initiative
style: generous white space, rounded cards, soft shadows, a sticky nav bar, mobile-first
responsive design.

PROJECT STRUCTURE
Create this exact file/folder layout:
- index.php
- about.php
- where-we-work.php
- goals.php
- methodology.php
- timeline.php
- stories.php
- story.php (single story view, reads ?id= from the URL)
- get-involved.php
- contact.php
- includes/db.php (PDO connection using constants for host/db/user/pass at the top,
  wrapped in try/catch, throws a friendly error if connection fails)
- includes/header.php (opens <html>, <head>, meta tags, links CSS, includes nav)
- includes/nav.php (sticky nav bar with logo + links to every page above)
- includes/footer.php (footer content + closes </html>)
- assets/css/styles.css
- assets/js/script.js
- assets/img/ (folder for bbk_logo.png and story thumbnails)
- database/bbk_schema.sql (CREATE TABLE statements + a few sample INSERT rows for stories)
- admin/login.php, admin/dashboard.php, admin/add-story.php, admin/delete-story.php
  (simple session-based password login to add/edit/delete stories and view submitted
  messages — use password_hash()/password_verify(), prepared statements only, and
  session_start() with a basic auth check at the top of every admin page)

DATABASE (MySQL, use PDO everywhere — no mysqli, no raw string-concatenated queries,
always use prepared statements with bound parameters):

CREATE TABLE stories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  type ENUM('video','photo_essay','audio') NOT NULL,
  neighborhood ENUM('Kiyovu','Kimironko','Nyamirambo') NOT NULL,
  description TEXT,
  thumbnail_path VARCHAR(255),
  media_url VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  interest ENUM('volunteer','partner','donor') NOT NULL,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL
);

BRAND
- Primary navy blue: #1B2A57
- Accent coral/orange: #E8562F
- Neutral background: #F7F7F5, text: #1F1F1F
- Font: a clean sans-serif (e.g., "Poppins" for headings, "Inter" for body), loaded via Google Fonts
- Logo file: bbk_logo.png (bridge + handshake + Kigali skyline) — use it in the nav and footer

PAGES / SECTIONS (single-page site with anchor navigation: Home, About, Where We Work,
Goals, Methodology, Timeline, Stories, Get Involved, Contact)

1. HERO (id="home")
   - Full-width section, logo top-left in nav
   - H1: "Bridging Borders Kigali"
   - Subhead: "Amplifying Migrant Youth Voices for Narrative Transformation in Rwanda's Capital and Community"
   - 3 stat cards: "20 Youth Trained" / "30 Digital Stories" / "10,000+ People Reached"
   - Two buttons: "See Our Stories" (scrolls to #stories) and "Get Involved" (scrolls to #getinvolved)

2. ABOUT (id="about")
   - Heading "Our Project"
   - Paragraph (use this text, lightly formatted):
     "BRIDGING BORDERS KIGALI is a youth-led initiative dedicated to fostering positive
     narratives surrounding migration within the vibrant Kigali community, Rwanda. The
     project empowers young migrants and refugees residing in Kigali to share their
     personal stories through the dynamic medium of digital media. By creating and widely
     disseminating these compelling narratives, BBK aims to counter negative stereotypes,
     cultivate empathy within Kigali's diverse host communities, and advocate for the full
     inclusion and well-being of young migrants and refugees who call Kigali home."
   - A styled pull-quote block for the theme statement:
     "Cultural and Digital Innovation for Narrative Transformation — championing vulnerable
     communities on the move by empowering young migrants and refugees to share their
     experiences and challenge negative perceptions."

3. WHERE WE WORK (id="where")
   - Heading "Where We Work in Kigali"
   - 3-column card grid, one per neighborhood, each with a name, district, the local
     stereotype in quotes, and a one-line stat:
     - Kiyovu (Gasabo) — the "temporary guest" stereotype — ~30% of surveyed host
       residents express concern about rising refugee numbers
     - Kimironko (Gasabo) — the "competitor" stereotype — ~40% of migrant/refugee youth
       report difficulty finding stable work
     - Nyamirambo (Nyarugenge) — the "outsider" stereotype — 50% of migrant youth report
       experiencing social exclusion

4. GOALS & OBJECTIVES (id="goals")
   - Heading "What We're Working Toward"
   - 5-item checklist/grid with icons (use simple inline SVG icons or emoji placeholders):
     1. Empower 20 young migrants & refugees with digital storytelling skills
     2. Create & share 30+ authentic digital stories reaching 10,000+ people
     3. Host 2+ community events to foster empathy and dialogue
     4. Strengthen digital literacy and future opportunity for participants
     5. Promote inclusive, rights-based public conversation about migration

5. METHODOLOGY (id="methodology")
   - Heading "How the Project Works"
   - Horizontal (desktop) / vertical (mobile) step timeline, 10 steps, short labels:
     Outreach & Recruitment → Stakeholder Engagement → Curriculum Development →
     Storytelling Workshops (Phase 1 & 2) → Mentorship & Content Creation →
     Online Platform Launch → Social Media Campaign → Community Events →
     Monitoring & Evaluation → Reporting

6. TIMELINE (id="timeline")
   - Heading "Project Timeline (11 Months)"
   - Simple CSS Gantt-style bar chart built from this data (render as horizontal bars
     across a Month 1–11 axis, one row per activity):
     - Planning & Outreach: Month 1
     - Stakeholder Engagement: Month 1-2
     - Recruitment & Selection: Month 2-3
     - Curriculum Development: Month 3
     - Workshops Phase 1: Month 4-5
     - Content Ideation: Month 5-6
     - Workshops Phase 2: Month 6-7
     - Mentorship & Content Support: Month 7-9
     - Online Platform Development: Month 8-9
     - Social Media Campaign: Month 9-10
     - Community Events: Month 10-11
     - Monitoring & Evaluation: Month 1-11
     - Data Analysis & Reporting: Month 11

7. stories.php — "Voices from Kigali"
   - Query all rows from `stories` via PDO (SELECT ... ORDER BY created_at DESC), render
     as a responsive card grid: thumbnail, title, neighborhood badge, type badge, short
     description, link to story.php?id=X
   - Filter buttons "All / Video / Photo Essay / Audio" and neighborhood filter — implement
     as GET query params (?type=video&neighborhood=Kiyovu) handled server-side in the PDO
     query with WHERE clauses built safely (bound parameters, never string-concatenated)
   - story.php reads the id from $_GET, validates it's an integer, fetches that one row
     with a prepared statement, and shows the full description + embedded media
     (use an <iframe> or <video>/<audio> tag depending on `type`)

8. get-involved.php
   - Heading "Get Involved"
   - 3 cards: "Volunteer / Mentor", "Partner With Us" (NGOs, UNHCR, media), "Support the
     Project" — each links down to a shared form on the same page
   - Form: Name, Email, Interest (select: Volunteer/Partner/Donor), Message
   - On POST: validate/sanitize input (trim, check required fields, validate email with
     filter_var(FILTER_VALIDATE_EMAIL)), insert into `submissions` via a prepared
     statement, then show a success message (redirect with ?success=1 to avoid resubmit
     on refresh)

9. contact.php
   - Heading "Get in Touch"
   - Form: Name, Email, Message
   - On POST: same validation approach, insert into `contact_messages` via PDO prepared
     statement, redirect with ?success=1 and show a thank-you message
   - Footer (in includes/footer.php, shown on every page): logo, tagline, social icon
     placeholders (Facebook, Instagram, X, YouTube), "Project Coordinator: Joseph
     Manirakiza", copyright line "© 2026 Bridging Borders Kigali. All rights reserved."

ADMIN PANEL (basic, session-based, no third-party auth library)
- admin/login.php: form posts username/password, looks up admin_users by username with
  a prepared statement, verifies with password_verify(), on success sets $_SESSION,
  redirects to dashboard.php
- Every other admin/*.php file starts with session_start() and redirects to login.php
  if not authenticated
- admin/dashboard.php: lists submissions and contact_messages in tables, lists existing
  stories with edit/delete links
- admin/add-story.php: form to insert a new story (title, type, neighborhood,
  description, thumbnail_path, media_url) via a prepared INSERT
- admin/delete-story.php: deletes a story by id (POST only, prepared DELETE statement,
  confirm via a simple "are you sure" step)

SECURITY / CODE QUALITY REQUIREMENTS
- ALWAYS use PDO prepared statements with bound parameters — never concatenate user
  input into SQL strings
- Escape all dynamic output with htmlspecialchars() to prevent XSS
- Set PDO to throw exceptions (PDO::ERRMODE_EXCEPTION) and wrap DB calls in try/catch
  with a generic user-facing error message (don't leak DB errors to the page)
- Store DB credentials as constants at the top of includes/db.php with a comment saying
  "replace with your real hosting DB credentials before deploying"
- Use CSRF protection on all forms (a simple session token hidden field, checked on POST)
- Hash admin passwords with password_hash()/password_verify(), never store plaintext

FRONTEND REQUIREMENTS
- Shared header/nav/footer includes so every page looks consistent
- Sticky top nav with logo + links to every page, collapsing into a hamburger menu on
  mobile (vanilla JS toggle)
- Fade-in-on-scroll animation for section headings and cards (IntersectionObserver,
  no libraries)
- Fully responsive: mobile (<600px), tablet, desktop breakpoints
- Accessible: semantic HTML5 tags, alt text on all images, sufficient color contrast,
  visible focus states
- Add code comments marking where I should swap in real story content and images later

Please generate includes/db.php and database/bbk_schema.sql first, then index.php with
includes/header.php, nav.php, and footer.php, then the remaining pages one at a time.
```

---

### How to use this
1. Set up a local PHP + MySQL environment (XAMPP/MAMP/Laragon, or php -S + a MySQL
   install) so you can test before uploading to your host.
2. Create the folder structure above in VS Code with Copilot enabled.
3. Paste the prompt into Copilot Chat and ask it to generate files in the order suggested
   at the end of the prompt (db.php + schema first, since everything else depends on them).
4. Run `database/bbk_schema.sql` against your MySQL database (locally, then again on
   whatever MySQL database your host — e.g. an InfinityFree/great-site.net-style
   PHP+MySQL host — gives you) before testing the site.
5. Update the DB credential constants in `includes/db.php` to match your host's database
   name, username, password, and host address.
6. Drop `bbk_logo.png` into `assets/img/`, then use `admin/add-story.php` to add your
   real stories once participants start producing content.
