# ፖሊ ግቢ ጉባኤ — Developer Guide

> **Team Documentation** · Read this before writing any code.

---

## ⚡ Quick Start — Get the Project Running

```bash
# 1. Clone the repo
git clone https://github.com/ban-space/Poly-Gbi-Gubaye-System.git
cd Poly-Gbi-Gubaye-System

# 2. Copy/move the project folder into XAMPP's htdocs folder
#    Example: C:\xampp\htdocs\PolyCampus-Gibi-Gubaye\

# 3. Open XAMPP Control Panel → Start Apache

# 4. Open in browser
http://localhost/PolyCampus-Gibi-Gubaye/
```

> **Why XAMPP?** Our `.php` files need Apache + PHP to run. A browser can't open `.php` files directly — it will show raw code. XAMPP provides the local server.
>
> **Why PHP instead of HTML?** We use PHP **only for templating** — to `include` the shared navbar/footer on every page and to `foreach` loop through data arrays. The browser never sees PHP — it receives pure HTML. Without PHP, we'd have to copy-paste the navbar into 20+ files manually.

---

## 🧪 Demo Login — Test All 3 Roles

Go to `/pages/login.php` and click one of the quick-login buttons:

| Role | Button Text | Username | Password | What Opens Up |
|------|------------|----------|----------|---------------|
| Student | `ተማሪ` | `student` | `password123` | Can view "My Family" page |
| Leader | `የቤተሰብ መሪ` | `leader` | `password123` | Can view Leader Dashboard |
| Admin | `አስተዳዳሪ` | `admin` | `password123` | Can access entire `/admin/` panel |

> Login is demo-only — it uses PHP sessions + mock user arrays. No real authentication.

---

## 🎨 Design Reference

| Token | Value | Where It's Used |
|-------|-------|-----------------|
| Deep Blue | `#1A237E` | Navbar, buttons, headings, admin sidebar |
| Brand Gold | `#C9A227` | Accents, highlights, icons, logo |
| Cream Background | `#FFF8E7` | Page backgrounds |
| Body Font | `Noto Sans Ethiopic` | All Amharic text |
| Heading Font | `Noto Serif Ethiopic` | Page titles, card headings |
| Icons | Lucide Icons (CDN) | All icons |

The original Figma AI prototype is in the `design/` folder (React/TypeScript export). **Do not edit the design folder** — it's just a visual reference. Our project re-implements the design in PHP/HTML/CSS.

---

## 📁 Project Structure — What Every File Does

> **Read this carefully.** Every file is listed below with what it does and why it exists.

```
PolyCampus-Gibi-Gubaye/
│
├── index.php ·························· Landing page (homepage)
├── .gitignore ························· Git ignore rules
├── README.md ·························· THIS FILE — developer guide
│
├── includes/ ·························· SHARED COMPONENTS (not standalone pages)
│   │                                    Every public page includes these files.
│   │
│   ├── config.php ····················· All site-wide constants:
│   │                                      SITE_NAME ('ፖሊ ግቢ ጉባኤ')
│   │                                      BASE_URL (auto-detected)
│   │                                      CSS_URL, JS_URL, IMAGES_URL
│   │                                      Status codes: STATUS_OPEN, STATUS_SOON, etc.
│   │                                      Role codes: ROLE_STUDENT, ROLE_LEADER, ROLE_ADMIN
│   │                                      Color palette: THEME_COLORS array
│   │
│   ├── db.php ························· EMPTY placeholder — for future MySQL connection
│   │
│   ├── auth.php ······················· Session helpers:
│   │                                      isLoggedIn() → bool
│   │                                      requireLogin() → redirects if not logged in
│   │                                      requireAdmin() → redirects if not admin
│   │                                      getCurrentUser() → returns user array
│   │                                      loginUser($user) → sets session
│   │                                      logoutUser() → destroys session
│   │
│   ├── functions.php ·················· Utility functions:
│   │                                      getStatusLabel('open') → 'ምዝገባ ክፍት'
│   │                                      getStatusColor('open') → '#2e7d32'
│   │                                      getCourseById($id) → course array
│   │                                      getAncestorById($id) → ancestor array
│   │                                      getFamilyById($id) → family array
│   │                                      truncateText($text, $len) → shortened text
│   │
│   ├── header.php ····················· TOP NAVBAR — included at top of every public page
│   │                                    Contains: logo, nav links, login/signup buttons,
│   │                                    mobile hamburger menu
│   │                                    Usage: <?php require_once 'includes/header.php'; ?>
│   │
│   └── footer.php ····················· FOOTER — included at bottom of every public page
│                                        Contains: Bible verse, links, contact, social icons
│                                        Usage: <?php require_once 'includes/footer.php'; ?>
│
│
├── data/ ······························ MOCK DATA (PHP arrays — replaces database)
│   │                                    Each file returns a PHP array variable.
│   │                                    Pages load them with require_once.
│   │
│   │                                    ⚠️ To swap with real DB later:
│   │                                    Replace require_once 'data/courses.php'
│   │                                    with a MySQL query in each page.
│   │
│   ├── courses.php ···················· $courses → 9 courses
│   │                                    Each: id, title, description, instructor,
│   │                                    schedule, status, icon, color, lessons[], materials[]
│   │
│   ├── news.php ······················· $news → 6 news articles
│   │                                    Each: id, title, body, excerpt, date, author, category
│   │
│   ├── ancestors.php ·················· $ancestors → 8 ancestor groups
│   │                                    Each: id, name, icon, verse, saints[] (8 names)
│   │
│   ├── families.php ··················· $families → 64 families (auto-generated)
│   │                                    Each: id, name, ancestorId, father, mother,
│   │                                    members[] (5-15 per family, each with name,
│   │                                    gender, phone, department, year, joined, familyId)
│   │
│   ├── users.php ······················ $users → 3 demo accounts (student, leader, admin)
│   │
│   └── announcements.php ············· $announcements → 3 course announcements
│
│
├── pages/ ····························· PUBLIC PAGES
│   │
│   ├── courses.php ···················· Course listing — card grid + status filter + search
│   ├── course-detail.php ·············· Single course — info + 3 tabs (Lessons|Materials|Announcements)
│   │                                    URL: ?id=bible-study
│   │
│   ├── news.php ······················· News listing — card grid
│   ├── news-detail.php ················ Full article — URL: ?id=news-1
│   │
│   ├── family.php ····················· 8 ancestor cards (entry to family system)
│   ├── ancestor.php ··················· 8 families under one ancestor — URL: ?id=negestat
│   ├── family-detail.php ·············· Single family: father + mother + member table
│   │                                    URL: ?id=negestat-1
│   │
│   ├── my-family.php ·················· Student's own family (requires login as Student)
│   ├── leader.php ····················· Leader dashboard (requires login as Leader)
│   │
│   ├── login.php ······················ Login form + 3 quick-demo buttons
│   └── signup.php ····················· Registration form (name, phone, dept, year, password)
│
│
├── admin/ ····························· ADMIN PANEL (requires admin login)
│   │                                    Uses DIFFERENT layout than public pages:
│   │                                    sidebar.php instead of header.php
│   │                                    admin.css in addition to style.css
│   │                                    admin.js instead of main.js
│   │
│   ├── sidebar.php ···················· Dark blue vertical sidebar nav (included on every admin page)
│   ├── index.php ······················ Dashboard — stat cards + recent tables
│   ├── courses.php ···················· Course management table (edit/delete buttons)
│   ├── course-form.php ················ Add/Edit course form
│   ├── news.php ······················· News management table
│   ├── news-form.php ·················· Add/Edit news form
│   ├── families.php ··················· Family viewer — accordion (ancestor → families)
│   ├── students.php ··················· Searchable student table
│   └── student-detail.php ············· Full student profile cards
│                                        URL: ?id=student-id&family=family-id
│
│
├── assets/ ···························· STATIC FILES
│   ├── css/
│   │   ├── style.css ·················· Main stylesheet (52 KB) — the ENTIRE design system
│   │   ├── admin.css ·················· Admin-only styles (sidebar, dashboard, admin tables)
│   │   └── responsive.css ············· Mobile (<768px) and tablet (768-1024px) breakpoints
│   ├── js/
│   │   ├── main.js ···················· Mobile menu, smooth scroll, navbar scroll effect
│   │   ├── carousel.js ················ Hero carousel (auto-slide, prev/next, dots)
│   │   ├── filter.js ·················· Course status filter + search input
│   │   ├── tabs.js ···················· Tab switching on course detail page
│   │   ├── modal.js ··················· Modal popup dialogs (family member details)
│   │   └── admin.js ··················· Sidebar toggle, table search, accordion, form validation
│   └── images/
│       └── logo-placeholder.svg ······· Placeholder cross logo (replace with real logo later)
│
│
└── design/ ···························· DESIGN REFERENCE ONLY — DO NOT EDIT
    └── ...                              Figma AI export (React/TypeScript)
```

**Total: 44 project files**

---

## 🔗 How Files Connect — Page Loading Flow

Every page follows the same pattern. Here's what happens when a browser loads `pages/courses.php`:

```
Browser → http://localhost/.../pages/courses.php
              │
              ▼
    ┌─── pages/courses.php ─────────────────────────────┐
    │                                                     │
    │  1. require_once '../includes/config.php'           │ ← loads constants
    │  2. require_once '../includes/functions.php'        │ ← loads helper functions
    │  3. require_once '../data/courses.php'              │ ← loads $courses array
    │  4. require_once '../includes/header.php'           │ ← outputs navbar HTML
    │                                                     │
    │  5. <?php foreach ($courses as $c): ?>              │
    │        <div class="course-card">                    │ ← generates cards from data
    │            <?php echo $c['title']; ?>               │
    │        </div>                                       │
    │     <?php endforeach; ?>                            │
    │                                                     │
    │  6. require_once '../includes/footer.php'           │ ← outputs footer HTML
    └─────────────────────────────────────────────────────┘
              │
              ▼
    Browser receives → pure HTML + CSS + JS (no PHP visible)
```

### Admin pages follow a different pattern:

```
admin/courses.php
    │
    ├── require_once '../includes/config.php'
    ├── require_once '../includes/auth.php'
    ├── requireAdmin()  ← redirects to login if not admin
    ├── require_once '../data/courses.php'
    ├── require_once 'sidebar.php'  ← admin sidebar (NOT header.php)
    │
    └── <main class="admin-main"> ... </main>
```

---

## 👨‍👩‍👧‍👦 Family Hierarchy — Data Structure

This is how the family system is organized. Understand this before working on family pages:

```
ግቢ ጉባኤ (Campus Fellowship)
│
├── 🏛️ Ancestor (አያት) — 8 total
│   │   Example: ቤተ ነገስታት (House of Kings)
│   │   Data: data/ancestors.php → $ancestors array
│   │   Page: pages/family.php shows all 8
│   │
│   └── 👪 Family (ቤተሰብ) — 8 per ancestor = 64 total
│       │   Named after saints (e.g., ቅዱስ ላሊበላ)
│       │   Data: data/families.php → $families array
│       │   Page: pages/ancestor.php?id=negestat shows 8 families
│       │
│       ├── 👨 Father (አባት) — 1 male student leader
│       ├── 👩 Mother (እናት) — 1 female student leader
│       └── 👦👧 Members (ልጆች) — 5-15 student members
│               Each has: name, gender, phone, department, year, joined
│               Page: pages/family-detail.php?id=negestat-1
```

**The 8 Ancestors:**

| # | Amharic Name | English Name | ID in code |
|---|-------------|-------------|------------|
| 1 | ቤተ ነገስታት | House of Kings | `negestat` |
| 2 | ቤተ ቅዱሳን አንስት | House of Holy Women | `anst` |
| 3 | ቤተ ሐዋርያት | House of Apostles | `hawaryat` |
| 4 | ቤተ ሰማዕታት | House of Martyrs | `semaetat` |
| 5 | ቤተ መላዕክት | House of Angels | `melaekt` |
| 6 | ቤተ ጻድቃን | House of Righteous | `tsadqan` |
| 7 | ቤተ ነቢያት | House of Prophets | `nebiyat` |
| 8 | ቤተ ሊቃውንት | House of Scholars | `liqawnt` |

---

## 📚 Courses — Data Reference

| # | ID in code | Amharic Title | Status |
|---|-----------|---------------|--------|
| 1 | `bible-study` | የመጽሐፍ ቅዱስ ጥናት | ✅ open |
| 2 | `mezmur` | መዝሙር | ✅ open |
| 3 | `geez` | ግዕዝ | 🔵 ongoing |
| 4 | `timket` | ጥምቀት | 🟡 soon |
| 5 | `begena` | በገና | 🟡 soon |
| 6 | `kidase` | ቅዳሴ | 🔵 ongoing |
| 7 | `dogma` | ዶግማ | 🔴 closed |
| 8 | `church-history` | የቤተ ክርስቲያን ታሪክ | 🔴 closed |
| 9 | `sibket` | ስብከት | ✅ open |

**4 possible statuses:** `open`, `soon`, `ongoing`, `closed` — defined in `includes/config.php`

---

## 📋 Task Assignment — Who Works on What

> **Rule: Only edit your assigned files.** This prevents merge conflicts.

---

### 👤 Member 1 — Landing Page & Layout · 7 files

| File | What To Work On |
|------|----------------|
| `index.php` | Landing page sections (hero, stats, courses, family, news) |
| `includes/header.php` | Navbar links, logo, mobile menu |
| `includes/footer.php` | Footer content, links, verse |
| `assets/css/style.css` | Main stylesheet ⚠️ *coordinate with team — everyone's pages use this* |
| `assets/css/responsive.css` | Mobile and tablet breakpoints |
| `assets/js/main.js` | Mobile menu toggle, smooth scroll, navbar effects |
| `assets/js/carousel.js` | Hero carousel auto-slide, prev/next, dot navigation |

---

### 👤 Member 2 — Courses · 5 files

| File | What To Work On |
|------|----------------|
| `pages/courses.php` | Course card grid, status filter buttons, search bar |
| `pages/course-detail.php` | Course info display, 3-tab content (Lessons/Materials/Announcements) |
| `data/courses.php` | Course data array — add/modify courses here |
| `assets/js/filter.js` | Filter button click logic, search input matching |
| `assets/js/tabs.js` | Tab switching behavior on course detail page |

---

### 👤 Member 3 — News & Authentication · 7 files

| File | What To Work On |
|------|----------------|
| `pages/news.php` | News card grid layout |
| `pages/news-detail.php` | Full article display |
| `pages/login.php` | Login form UI, demo quick-login buttons |
| `pages/signup.php` | Registration form with field validation |
| `includes/auth.php` | Session handling — login, logout, role checks |
| `data/news.php` | News data array — add/modify articles here |
| `data/users.php` | Demo user accounts data |

---

### 👤 Member 4 — Family System · 8 files

| File | What To Work On |
|------|----------------|
| `pages/family.php` | 8 ancestor cards layout |
| `pages/ancestor.php` | 8 family cards under one ancestor |
| `pages/family-detail.php` | Father card, Mother card, member table |
| `pages/my-family.php` | Student's own family view (login required) |
| `pages/leader.php` | Leader dashboard with member management |
| `data/ancestors.php` | Ancestor data array |
| `data/families.php` | Family + member data array |
| `assets/js/modal.js` | Modal popup for viewing member details |

---

### 👤 Member 5 — Admin Panel · 11 files

| File | What To Work On |
|------|----------------|
| `admin/index.php` | Dashboard stat cards + recent data tables |
| `admin/sidebar.php` | Sidebar navigation links |
| `admin/courses.php` | Course management table |
| `admin/course-form.php` | Add/edit course form UI |
| `admin/news.php` | News management table |
| `admin/news-form.php` | Add/edit news form UI |
| `admin/families.php` | Family accordion viewer |
| `admin/students.php` | Student list with search |
| `admin/student-detail.php` | Student profile detail cards |
| `assets/css/admin.css` | Admin-specific styles |
| `assets/js/admin.js` | Admin-specific JS (sidebar toggle, search, accordion) |

---

## 🔀 Git Workflow

### Setting Up Your Branch

```bash
# Clone the repo
git clone https://github.com/ban-space/Poly-Gbi-Gubaye-System.git
cd Poly-Gbi-Gubaye-System

# Create YOUR branch (pick only yours)
git checkout -b feature/member-1-landing      # ← Member 1
git checkout -b feature/member-2-courses      # ← Member 2
git checkout -b feature/member-3-news-auth    # ← Member 3
git checkout -b feature/member-4-family       # ← Member 4
git checkout -b feature/member-5-admin        # ← Member 5
```

### Daily Workflow

```bash
# Before starting work — get latest changes
git checkout main
git pull origin main
git checkout feature/your-branch
git merge main

# Work on your files...

# Save and push your changes
git add .
git commit -m "Member 2: add course filter and search functionality"
git push origin feature/your-branch

# Then go to GitHub → Create Pull Request → Team lead merges
```

### ⚠️ Rules

| Rule | Why |
|------|-----|
| **Never push directly to `main`** | Use feature branches + Pull Requests |
| **Only edit your assigned files** | Prevents merge conflicts |
| **Pull latest before starting work** | Avoids working on outdated code |
| **Write clear commit messages** | Team can understand what changed |

---

## 👥 Team Members

| # | Name | Student ID | Assignment |
|---|------|------------|------------|
| 1 | _________________ | ____________ | Landing Page & Layout |
| 2 | _________________ | ____________ | Courses |
| 3 | _________________ | ____________ | News & Authentication |
| 4 | _________________ | ____________ | Family System |
| 5 | _________________ | ____________ | Admin Panel |

---

## 📜 Project Info

**Course:** Web Design — 3rd Year
**University:** Bahir Dar University — Institute of Technology, Software Engineering
**Tech Stack:** HTML5, CSS3, JavaScript (vanilla), PHP (templating only — no database)

---

> "ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።"
> — መዝሙረ ዳዊት 133፥1
