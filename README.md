<div align="center">

# ✦ ፖሊ ግቢ ጉባኤ ✦

### PolyCampus Gibi Gubaye

**Ethiopian Orthodox Tewahedo Church · Campus Fellowship Management System**

<br>

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)

<br>

<img src="https://img.shields.io/badge/UI_Language-Amharic_(አማርኛ)-C9A227?style=flat-square" alt="Amharic UI">
<img src="https://img.shields.io/badge/Stage-Learning_Skeleton-1A237E?style=flat-square" alt="Learning skeleton">
<img src="https://img.shields.io/badge/Team-5_Members-6366f1?style=flat-square" alt="Team size">

<br><br>

> *"ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።"*
> — መዝሙረ ዳዊት 133፥1

</div>

---

## About the project

PolyCampus Gibi Gubaye is a group assignment to design and build a website for managing the Bahir Dar University Poly Campus fellowship. The planned site includes public information, courses, news, fellowship family information, student and leader areas, and an admin interface.

The `design/` folder contains the Figma-generated React prototype. Treat it as the visual and feature reference. The assignment implementation is being built separately with the concepts taught in class.

## Current course stage

The team is building the interface incrementally with HTML, CSS, JavaScript, and PHP. Pages now use `.php` so shared headers and footers can be included. Existing placeholder pages remain available for the team to implement.

The `components/` directory contains the shared public header and footer. The `utils/icons.php` helper returns SVG markup through `getIcon("location")`. Load it with `require_once` before calling it. The landing, course, family, ancestor, news, and footer views use this helper for their inline icons. Add a named case in the helper when another icon is needed. The course and news data files each return one shared array. The homepage uses `array_slice` to show the first six courses and first three stories. The listing pages use the same data with the reusable card components. Admin screens remain planned placeholders.

For database setup, configure the credentials in config/db.ubuntu.php or config/db.window.php. The setup script prefers the Ubuntu file when both exist. Run php database/setup.php from the project folder to create the database and its tables. Existing tables are left in place.

Run the site locally from the project folder with `php -S localhost:8000`, then open `http://localhost:8000`.

## Local database collaboration

For an existing local database, apply any new numbered migration in `database/migrations/` before running setup and seed. After that, run these commands from the project folder.

```bash
php database/setup.php
php database/seed.php
```

The seed script reads the PHP data arrays and inserts missing ancestors, families, courses, and news. Run it once per local database and again after new seed entries are added. Existing records are kept unchanged, so edits to existing seed entries do not automatically sync. Ancestors and families are matched by slug, courses and news by title. Coordinate title changes and database edits with the team.

Seeded content images live in the tracked `uploads/defaults/` folder. User and future admin uploads go in the ignored `uploads/users/`, `uploads/news/`, or `uploads/courses/` folders, and their relative paths are stored in the database. For an existing database, run the SQL files in `database/migrations/` in number order before setup and seed. Migration `003-family-leaders-as-users.sql` links existing male and female leader accounts to family parent slots, then removes the sample parent name and photo fields. New databases use the current schema. News without a valid published_date is skipped until its date is corrected. The news cards use `utils/ethiopian-date.php` to display Gregorian dates in the Ethiopian calendar. No user accounts are seeded.

## Visual system

Follow the visual direction in the Figma reference and existing project styles:

| Element | Direction |
|:--|:--|
| Primary color | `#1A237E` — deep royal blue |
| Accent color | `#C9A227` — warm gold |
| Background | `#FFF8E7` — soft cream |
| Main text | `#1E1E1E` — dark ink |
| Body type | Noto Sans Ethiopic |
| Heading type | Noto Serif Ethiopic |
| Interface language | Amharic, with English where useful |
| Icons | Lucide-style icons, consistent with the design reference |
| Layout | Responsive desktop, tablet, and mobile layouts |

Use the shared stylesheet for common colors, typography, navigation, buttons, and cards. Keep admin-specific rules in `admin.css`, and responsive adjustments in `responsive.css`. Avoid introducing a different color or type system on an individual page.

## Project structure

```text
PolyCampus-Gibi-Gubaye/
├── index.php                         Landing page
├── README.md                          Project guide for the team
├── pages/                             Public website pages
│   ├── courses.php                   Course catalog
│   ├── course-detail.php             One course with announcements
│   ├── news.php                      News and article listing
│   ├── news-detail.php               Full news article
│   ├── family.php                    Fellowship family tree / ancestor listing
│   ├── ancestor.php                  Families under one ancestor
│   ├── family-detail.php             Family leaders and member list
│   ├── my-family.php                 Student's own family area
│   ├── leader.php                    Read-only family leader dashboard
│   ├── login.php                     Sign-in screen
│   └── signup.php                    Registration screen
├── config/                            Local MySQL connection settings
├── database/                          Schema, setup, and seed scripts
│   ├── schema.sql
│   ├── setup.php
│   ├── seed.php
│   ├── family-data.php                Ancestor and family queries
│   ├── course-data.php                Course and enrollment queries
│   ├── news-data.php                  News queries
│   ├── user-data.php                  Sign-in and account queries
│   ├── admin-data.php                 Admin dashboard queries
│   └── migrations/                    One-time updates for existing local databases
│       ├── 001-local-image-paths.sql
│       ├── 002-move-seeded-images-to-uploads.sql
│       ├── 003-family-leaders-as-users.sql
│       └── 004-remove-course-lessons-and-materials.sql
├── admin/                             Admin interface screens
│   ├── guard.php                     Admin-only page check
│   ├── index.php                     Dashboard overview
│   ├── courses.php                   Course management
│   ├── course-form.php               Add/edit course form
│   ├── news.php                      News management
│   ├── news-form.php                 Add/edit news form
│   ├── families.php                  Family management
│   ├── students.php                  Student directory
│   ├── student-detail.php            Student details
│   └── components/                   Admin-only reusable interface pieces
│       ├── sidebar.php
│       ├── topbar.php
│       ├── stat-card.php
│       ├── course-row.php
│       ├── news-row.php
│       ├── family-student-row.php
│       ├── unassigned-student-row.php
│       └── course-progress.php
├── data/                              PHP data arrays
│   ├── courses.php                    Initial course data
│   ├── course-announcements.php       Initial course announcements
│   ├── news.php                       Initial news data
│   ├── ancestors.php                  Initial ancestor data
│   ├── families.php                   Initial family data
│   └── users.php                      Initial admin, leader, and student accounts
├── handlers/                          Sign-up, sign-in, and sign-out handlers
│   ├── signup.php
│   ├── login.php
│   └── logout.php
├── components/                        Shared header, footer, and cards
│   ├── header.php
│   ├── footer.php
│   ├── page-banner.php                Shared public page title and breadcrumb banner
│   ├── course-card.php                Reusable course card
│   ├── news-card.php                  Reusable news card
│   ├── ancestor-card.php              Reusable ancestor card
│   ├── family-card.php                Reusable family overview card
│   ├── family-leader-card.php         Reusable father or mother card
│   ├── family-member-card.php         Reusable family member card
│   ├── leader-student-card.php        Reusable desktop row and mobile student card
│   ├── leader-student-modal.php       Student details shown from the leader page
│   ├── filter-button.php              Course filters and ancestor tabs
│   ├── breadcrumb.php                 Course detail breadcrumb
│   ├── course-info-item.php           Course summary item
│   ├── course-announcement-item.php   Announcement row
│   ├── progress-bar.php               Course enrollment progress
│   ├── status-badge.php               Course status label
│   └── modal.php                      Reusable modal window
├── utils/                             Reusable helper functions
│   ├── auth.php                       Starts the shared PHP session
│   ├── icons.php                      Returns reusable SVG icons by name
│   └── ethiopian-date.php             Converts Ethiopian and Gregorian dates
├── design/                            Figma design reference
├── uploads/                           Images used by the site
│   ├── defaults/                      Tracked seed images
│   └── users/                         Seeded leader portraits and local profile photos
└── assets/
    ├── css/
    │   ├── style.css                  Shared styles and design tokens
    │   ├── header.css                 Header and navigation
    │   ├── footer.css                 Footer
    │   ├── home.css                   Landing page
    │   ├── courses.css                Course pages
    │   ├── family.css                 Family pages
    │   ├── family-detail.css          Family details and member cards
    │   ├── leader.css                Family leader dashboard
    │   ├── modal.css                 Shared modal styles
    │   ├── admin.css                 Shared admin shell and navigation
    │   ├── admin-dashboard.css       Admin dashboard layout and cards
    │   ├── admin-courses.css         Admin course list styles
    │   ├── admin-course-form.css     Admin course create and edit form
    │   ├── admin-news.css            Admin news list styles
    │   ├── admin-news-form.css       Admin news create and edit form
    │   ├── admin-families.css        Admin family management styles
    │   ├── ancestor.css               Ancestor pages
    │   ├── news.css                   News pages
    │   ├── news-card.css                 Shared news card styles
    │   ├── signup.css                 Account screens
    │   └── responsive.css             Responsive adjustments
    ├── js/
    │   ├── main.js                    Shared interface behavior
    │   ├── header.js                  Header and mobile navigation
    │   ├── carousel.js                Landing page carousel controls
    │   ├── filter.js                  Course search and status filtering
    │   ├── family-members.js          Family member search
    │   ├── signup.js                  Registration year selection
    │   ├── modal.js                   Dialog and modal behavior
    │   ├── admin.js                   Shared admin shell behavior
    │   ├── admin-courses.js           Course list search
    │   ├── admin-news.js              News list search
    │   └── admin-families.js          Family list search
    └── images/                        Site images and logo marks
```

The public homepage, family page, ancestor page, and family detail page read ancestors and families from MySQL through `database/family-data.php`. Family father and mother details come from the leader accounts referenced by `families.father_user_id` and `families.mother_user_id`. Student accounts use `users.family_id` for family membership. The family detail page also reads registered students from the `users` table. The leader page finds the signed-in leader through the family’s father or mother reference and lists students assigned to that family. Course pages use `database/course-data.php`, and news pages use `database/news-data.php`; the homepage includes both. Family and member counts come from the database. The PHP data files remain the initial seed source.

Course detail loads course announcements through `database/course-data.php`. Enrollment uses the `enrollments` table and requires a signed-in user session. Sign-up and sign-in use the `users` table through `database/user-data.php`; new users have the student role and no family assignment. Profile photos are optional and saved under `uploads/users/`.

The course filters and ancestor tabs use `components/filter-button.php`. Course buttons filter cards with JavaScript. Ancestor tabs and banners use the same images as the ancestor cards.

## What belongs in the main sections

### Public pages

- **Landing:** fellowship introduction, featured courses, family overview, and recent news.
- **Courses:** course cards, status labels, search, and filtering.
- **Course detail:** course description and an announcements section for enrolled students.
- **News:** article cards that lead to individual stories.
- **Family:** ancestors, families under each ancestor, and family member details.
- **Student and leader pages:** personal family information and leader tools as represented in the design.
- **Account pages:** sign-in and registration layouts.

### Admin pages

The admin area is being built as a separate set of PHP pages under `admin/`. `guard.php` limits those pages to signed-in admin accounts. The dashboard uses live database counts and lists students who have not yet been assigned to a family. The courses and news pages list database records, support title search, and provide add, view, edit, and delete actions. Their forms are shared for creating and editing records. The Families page groups families by ancestor, lets admins update family names and linked leader accounts, and shows each family’s student members.

### CSS and JavaScript

Keep common styles and interactions in the shared asset files described above. Use page-specific classes where needed, while maintaining the shared colors and typography. Add JavaScript behavior only as the team learns and implements the matching interface elements.

## Team workflow

1. Check the Figma design for the page or component you are assigned.
2. Agree on the page owner and files before editing to reduce conflicts.
3. Build the page structure in HTML, then style it with the shared visual system.
4. Add JavaScript only for interactions represented in the design and covered in class.
5. Commit a focused change with a message that explains what the team added.

> **Reminder:** Some pages remain placeholders. Build them as the team covers the required concepts.
