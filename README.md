# Bridging Borders Kigali (BBK)

**Amplifying Migrant Youth Voices for Narrative Transformation in Rwanda's Capital and Community**

Bridging Borders Kigali is a youth-led community initiative that trains young migrants
and refugees living in Kigali, Rwanda, in digital storytelling — video, photo essays, and
audio — so they can share their own experiences, challenge negative stereotypes, and build
empathy with host communities. This repository contains the initiative's website: a PHP +
MySQL platform for publishing stories, collecting community involvement, and managing the
site through a role-based admin panel.

---

## Table of Contents

- [About the Initiative](#about-the-initiative)
- [Where We Work](#where-we-work)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Roles & Permissions](#roles--permissions)
- [Getting Started](#getting-started)
- [Environment Variables](#environment-variables)
- [Security](#security)
- [Roadmap](#roadmap)
- [Contributing](#contributing)
- [License](#license)
- [Contact](#contact)

---

## About the Initiative

While Rwanda has a long history of hosting refugees and migrants, negative public
perceptions — often fueled by misinformation and limited direct engagement with migrant
experiences — can hinder social cohesion and integration. BBK responds to this by
equipping young migrants and refugees (ages 16–30) with digital storytelling skills and a
platform to be heard, rather than talked about.

**Goals:**
- Train at least 20 young migrants and refugees in narrative development, video/photo
  production, audio recording, and social media engagement
- Produce and share at least 30 authentic digital stories, reaching 10,000+ people
- Host at least 2 community engagement events to foster dialogue between migrant and
  host communities
- Strengthen participants' digital literacy and future employment/education prospects
- Promote inclusive, rights-based public conversation about migration in Kigali

## Where We Work

| Neighborhood | District | Common Stereotype Addressed |
|---|---|---|
| Kiyovu | Gasabo | The "temporary guest" — assumed not to be a permanent community member |
| Kimironko | Gasabo | The "competitor" — seen as taking local jobs |
| Nyamirambo | Nyarugenge | The "outsider" — treated as "just passing through" even after years of residency |

## Features

- Public pages: About, Where We Work, Goals & Objectives, Methodology, Timeline, Stories,
  Get Involved, Contact
- A filterable **Stories** gallery (by type: video / photo essay / audio, and by
  neighborhood), backed by MySQL
- **Get Involved** and **Contact** forms that write to the database (volunteer, partner,
  and donor interest tracking)
- Role-based **admin panel**:
  - **System Admin** — manages site appearance (background, colors, logo), toggles
    section visibility, manages user accounts and roles, views the full activity log
  - **Publisher** — creates and manages stories, views (read-only) incoming messages
- **Activity logging** of all meaningful admin actions (logins, role changes, content
  changes, settings changes, unauthorized access attempts)
- **In-admin notifications** (new messages, new stories, role changes) via a notification
  bell
- Fully responsive, mobile-first design with the BBK brand palette (navy blue + coral)

## Tech Stack

- **Backend:** PHP (no framework), PDO for all database access
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, vanilla JavaScript (no frameworks/libraries)
- **Hosting target:** any standard shared PHP + MySQL host

## Project Structure

```
/bbk-site
├── public/              # Web root — only this folder is publicly accessible
│   ├── index.php, about.php, where-we-work.php, goals.php,
│   │   methodology.php, timeline.php, stories.php, story.php,
│   │   get-involved.php, contact.php
│   ├── assets/          # css, js, images
│   └── admin/           # role-protected admin panel
├── app/                 # Application code — NOT web-accessible
│   ├── config.php       # loads settings from .env
│   ├── Database.php     # PDO connection
│   ├── includes/        # shared header/nav/footer
│   ├── helpers/         # validation, CSRF, auth/role checks
│   └── models/          # all SQL lives here (Story, User, ActivityLog, etc.)
├── database/
│   └── bbk_schema.sql   # full schema + seed data
├── .env.example         # placeholder env config (copy to .env)
├── .gitignore
└── README.md
```

`app/` sits above the web root so application code, models, and `.env` can never be
requested directly through a URL, even under a misconfigured host.

## Database Schema

Core tables (see `database/bbk_schema.sql` for full definitions):

- `users` — accounts with `role` (`system_admin` or `publisher`), active status
- `stories` — title, type, neighborhood, description, media
- `submissions` — Get Involved form entries (volunteer / partner / donor)
- `contact_messages` — Contact form entries
- `site_settings` — background/colors/logo/site name, editable by System Admin
- `section_visibility` — per-section show/hide toggle
- `activity_logs` — audit trail of admin actions
- `notifications` — per-user in-admin notifications

## Roles & Permissions

| Capability | System Admin | Publisher |
|---|:---:|:---:|
| Create / edit / delete stories | ✅ | ✅ |
| View contact messages & submissions | ✅ | ✅ (read-only) |
| Manage users & delegate roles | ✅ | ❌ |
| Change site background / colors / logo | ✅ | ❌ |
| Show / hide site sections | ✅ | ❌ |
| View full system activity log | ✅ | own actions only |
| Manage notifications | ✅ | own notifications only |

Every permission is enforced **server-side on the action itself**, not just by hiding
menu links — a `require_role()` check runs at the top of every admin page and endpoint.

## Getting Started

### Prerequisites
- PHP 8.x
- MySQL 5.7+ / MariaDB
- A local PHP server (e.g. `php -S localhost:8000 -t public`) or XAMPP/MAMP/Laragon

### Setup

```bash
# 1. Clone the repository
git clone https://github.com/<your-username>/bbk-site.git
cd bbk-site

# 2. Copy the environment file and fill in your database credentials
cp .env.example .env

# 3. Create the database and import the schema
mysql -u <user> -p -e "CREATE DATABASE bbk_db"
mysql -u <user> -p bbk_db < database/bbk_schema.sql

# 4. Serve the site locally (document root must be /public)
php -S localhost:8000 -t public
```

Then visit `http://localhost:8000` in your browser.

On first run, log in to `/admin/login.php` with the seed System Admin account created by
the schema's setup instructions, then immediately create your real admin account(s) and
deactivate the seed account.

## Environment Variables

Set these in `.env` (see `.env.example` for the template):

```
DB_HOST=localhost
DB_NAME=bbk_db
DB_USER=your_db_user
DB_PASS=your_db_password
APP_ENV=production
```

`.env` is excluded from version control via `.gitignore` — never commit real credentials.

## Security

- All database queries use PDO **prepared statements** — no raw string concatenation
- All output is escaped with `htmlspecialchars()` to prevent XSS
- **CSRF tokens** are required on every form submission
- Admin passwords are stored with `password_hash()` / verified with `password_verify()`
- Sessions use `httponly` and `samesite` cookie flags, and session IDs are regenerated
  on login
- Login attempts are rate-limited to slow down brute-force attempts
- Every admin action is authorization-checked server-side and written to the activity log
- Application code, models, and `.env` live outside the public web root

If you discover a security issue, please open an issue or contact the maintainer
directly rather than disclosing it publicly.

## Roadmap

- [ ] Image/video upload handling for stories (with MIME/type validation)
- [ ] Email notifications in addition to in-admin notifications
- [ ] Public map view of the three target neighborhoods
- [ ] Multi-language support (English / Kinyarwanda / French)

## Contributing

Contributions are welcome. Please open an issue to discuss a change before submitting a
pull request, and keep new code consistent with the existing structure (models for all
SQL, CSRF on all forms, role checks on all admin actions).

## License

This project is open for community and educational use. Add your preferred license
(e.g. MIT) in a `LICENSE` file before publishing.

## Contact

**Project Coordinator:** Joseph Manirakiza
**Initiative:** Bridging Borders Kigali, Rwanda

For partnership, volunteering, or media inquiries, use the Contact or Get Involved page
on the live site once deployed.