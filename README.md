# ፖሊ ግቢ ጉባኤ — PolyCampus Gibi Gubaye

> **Ethiopian Orthodox Tewahedo Church · Poly Campus Fellowship Management System**
> የኢትዮጵያ ኦርቶዶክስ ተዋሕዶ ቤተ ክርስቲያን · ፖሊ ካምፓስ ግቢ ጉባኤ አስተዳደር ሥርዓት

---

## 📌 What Is This Project?

**PolyCampus Gibi Gubaye** is a **website** that helps manage an Ethiopian Orthodox Tewahedo Church campus fellowship at Bahir Dar University – Poly Campus. Think of it like a small school management system, but for a church fellowship.

**What the website does:**

- **Courses (ትምህርቶች)** — Students can browse and register for fellowship courses (Bible Study, Mezmur, Ge'ez, etc.)
- **Family System (ቤተሰብ)** — The fellowship organizes students into "families." Each family has a Father (leader), Mother (leader), and Children (members). Families are grouped under 8 Ancestors.
- **News (ዜናዎች)** — Admins post news articles for students to read
- **Student Members (ተማሪዎች)** — Students register, get assigned to a family, and can view their profile
- **Admin Panel (አስተዳደር)** — Admins manage everything (courses, news, families, students) from a dashboard

**Important:** The entire UI is in **Amharic (አማርኛ)**. Every button, label, heading, and message is written in Amharic using the Ge'ez/Fidel (ግዕዝ/ፊደል) script.

---

## ⚠️ Important — Read This First

### This is a UI-Only Prototype (No Real Database)

This project does **NOT** connect to any database. Instead, we use **mock data** — fake data stored as PHP arrays inside the `data/` folder. This means:

- ❌ No MySQL, no database setup needed
- ❌ Forms don't actually save data (they just show the UI)
- ❌ Login doesn't really authenticate (it uses demo accounts from arrays)
- ✅ All pages display correctly with realistic-looking data
- ✅ All navigation, filters, search, tabs, and modals work
- ✅ The design is fully complete and responsive

**Why PHP files instead of HTML?** PHP is used **only for templating** — it lets us:
1. `include` a shared header/footer instead of copy-pasting into 20+ files
2. `foreach` loop through data arrays instead of manually writing 64 family cards
3. Use `$_SESSION` for a simple demo login system

The browser **never sees PHP code** — it only receives pure HTML/CSS/JS.

---

## ✨ Features

| Feature | Description |
|---------|-------------|
| 🏠 Landing Page | Hero news carousel, stats counter, course cards, family banner |
| 📚 Course Browser | Filter courses by status (open/soon/ongoing/closed), search by name |
| 📰 News Section | News card grid with full article view |
| 👨‍👩‍👧‍👦 Family System | Hierarchical: 8 Ancestors → 64 Families → Members (Father, Mother, Children) |
| 🔐 Demo Login | 3 roles with quick-login buttons (Student, Leader, Admin) |
| 📝 Registration | Student sign-up form (UI only — doesn't save to DB) |
| 👑 Leader Dashboard | View and manage assigned family members |
| ⚙️ Admin Panel | Full admin dashboard with course/news/family/student management |
| 📱 Responsive | Works on mobile, tablet, and desktop |
| 🇪🇹 100% Amharic UI | All text in Amharic — no English in the user interface |

---

## 🛠️ Tech Stack

| Technology | What We Use It For |
|------------|-------------------|
| **HTML5** | Structure of every page (headings, forms, tables, cards) |
| **CSS3** | All styling — colors, layout, animations, responsive design |
| **JavaScript (vanilla)** | Interactivity — carousel slider, course filters, tabs, modals, search, mobile menu |
| **PHP** | Templating only — `include` shared components, `foreach` loops for data, demo sessions |

> **We do NOT use:** React, Angular, Vue, Bootstrap, jQuery, Tailwind, MySQL, or any framework. Everything is hand-coded from scratch.

### Design Colors & Fonts

| Element | Value | Usage |
|---------|-------|-------|
| Deep Blue | `#1A237E` | Navbar, buttons, headings, sidebar |
| Brand Gold | `#C9A227` | Accents, highlights, icons, logo |
| Cream Background | `#FFF8E7` | Page backgrounds |
| Body Font | `Noto Sans Ethiopic` | All Amharic text |
| Heading Font | `Noto Serif Ethiopic` | Page titles, card headings |
| Icons | Lucide Icons | All icons (loaded from CDN) |

---

## 📁 Project Structure — Full File Tree

Below is **every file** in the project. Read the description carefully to understand what each file does.

```
PolyCampus-Gibi-Gubaye/
│
├── index.php                        ← 🏠 LANDING PAGE (the homepage)
│                                       Hero carousel, stats, course preview, family banner, news
├── .gitignore                       ← Git ignore rules (what NOT to commit)
├── README.md                        ← 📄 THIS FILE — project documentation
│
│
├── includes/                        ← ⚙️ SHARED COMPONENTS (used by every page)
│   │                                   These files are NOT standalone pages.
│   │                                   They are "included" into other pages with require_once.
│   │
│   ├── config.php                   ← Site-wide settings: site name, colors, constants,
│   │                                   status codes (open/soon/ongoing/closed), role names,
│   │                                   auto-detected BASE_URL, file path constants
│   │
│   ├── db.php                       ← Database placeholder (EMPTY — for future MySQL connection)
│   │
│   ├── auth.php                     ← Login/logout session helpers:
│   │                                   isLoggedIn(), requireLogin(), requireAdmin(),
│   │                                   getCurrentUser(), loginUser(), logoutUser()
│   │
│   ├── functions.php                ← Utility functions used across pages:
│   │                                   getStatusLabel(), getStatusColor(), getCourseById(),
│   │                                   getAncestorById(), getFamilyById(), truncateText(),
│   │                                   formatDate(), generateBreadcrumb()
│   │
│   ├── header.php                   ← 🔝 TOP NAVIGATION BAR — included at the top of every
│   │                                   public page. Contains: logo, nav links (ትምህርቶች,
│   │                                   ዜናዎች, ቤተሰብ, ስለ እኛ), login/signup buttons,
│   │                                   mobile hamburger menu
│   │
│   └── footer.php                   ← 🔽 FOOTER — included at the bottom of every public page.
│                                       Contains: Bible verse, quick links, contact info,
│                                       social media icons, copyright
│
│
├── data/                            ← 📊 MOCK DATA (fake data that replaces a database)
│   │                                   Each file exports a PHP array ($courses, $news, etc.)
│   │                                   Pages load these arrays with require_once.
│   │
│   ├── courses.php                  ← 9 courses, each with: id, title, description, instructor,
│   │                                   schedule, status, icon, color, lessons[], materials[]
│   │
│   ├── news.php                     ← 6 news articles, each with: id, title, body (full text),
│   │                                   excerpt, date, author, category, image description
│   │
│   ├── ancestors.php                ← 8 ancestor groups, each with: id, name, icon, verse,
│   │                                   saints[] (8 saint names per ancestor)
│   │
│   ├── families.php                 ← 64 families auto-generated from ancestors × saints.
│   │                                   Each family has: id, name, ancestorId, father, mother,
│   │                                   members[] (5-15 members with name, gender, phone,
│   │                                   department, year, joined date)
│   │
│   ├── users.php                    ← 3 demo accounts:
│   │                                   Student: username "student" / password "password123"
│   │                                   Leader:  username "leader"  / password "password123"
│   │                                   Admin:   username "admin"   / password "password123"
│   │
│   └── announcements.php            ← 3 course announcements (title, body, courseId, date)
│
│
├── pages/                           ← 📄 PUBLIC PAGES (what visitors and students see)
│   │
│   ├── courses.php                  ← COURSE LISTING — grid of course cards with:
│   │                                   status filter buttons (All/Open/Soon/Ongoing/Closed),
│   │                                   search bar, responsive card grid
│   │
│   ├── course-detail.php            ← SINGLE COURSE VIEW — accessed via ?id=bible-study
│   │                                   Course hero banner, info grid (instructor, schedule,
│   │                                   status, students), registration button,
│   │                                   3 tabs: Lessons | Materials | Announcements
│   │
│   ├── news.php                     ← NEWS LISTING — grid of news article cards
│   │
│   ├── news-detail.php              ← SINGLE NEWS ARTICLE — accessed via ?id=news-1
│   │                                   Full article with title, date, author, body text
│   │
│   ├── family.php                   ← FAMILY ENTRY PAGE — shows 8 Ancestor cards
│   │                                   (ቤተ ነገስታት, ቤተ ሐዋርያት, etc.)
│   │                                   Click an ancestor to see its families
│   │
│   ├── ancestor.php                 ← ANCESTOR PAGE — accessed via ?id=negestat
│   │                                   Shows the 8 families under one ancestor
│   │                                   Each family card shows father, mother, member count
│   │
│   ├── family-detail.php            ← SINGLE FAMILY — accessed via ?id=negestat-1
│   │                                   Shows: Father card, Mother card, member table
│   │                                   with name, gender, phone, department, year
│   │
│   ├── my-family.php                ← MY FAMILY (login required, role: Student)
│   │                                   Shows the logged-in student's own family info
│   │
│   ├── leader.php                   ← LEADER DASHBOARD (login required, role: Leader)
│   │                                   Shows the leader's assigned family with full
│   │                                   member details and management controls
│   │
│   ├── login.php                    ← LOGIN PAGE — email/phone + password form
│   │                                   Has 3 "quick demo login" buttons for fast testing:
│   │                                   [ተማሪ] [የቤተሰብ መሪ] [አስተዳዳሪ]
│   │
│   └── signup.php                   ← REGISTRATION PAGE — full form with:
│                                       name, gender, phone, email, department (dropdown),
│                                       year (dropdown), password, confirm password
│
│
├── admin/                           ← 🔒 ADMIN PANEL (requires admin login to access)
│   │                                   Uses a different layout: sidebar + main content area
│   │
│   ├── sidebar.php                  ← ADMIN SIDEBAR — dark blue vertical nav with sections:
│   │                                   Dashboard, Courses, News, Families, Students
│   │                                   Included on every admin page
│   │
│   ├── index.php                    ← ADMIN DASHBOARD — stat cards (total students,
│   │                                   families, courses, news), recent students table,
│   │                                   recent news table
│   │
│   ├── courses.php                  ← COURSE LIST TABLE — all courses with status badge,
│   │                                   student count, edit/delete buttons
│   │
│   ├── course-form.php              ← ADD/EDIT COURSE FORM — title, description,
│   │                                   instructor, schedule, status dropdown, icon
│   │
│   ├── news.php                     ← NEWS LIST TABLE — all articles with date, category,
│   │                                   edit/delete buttons
│   │
│   ├── news-form.php                ← ADD/EDIT NEWS FORM — title, body (textarea),
│   │                                   category, image URL
│   │
│   ├── families.php                 ← FAMILY MANAGEMENT — accordion view:
│   │                                   Ancestor name (click to expand) → family list
│   │                                   with father, mother, member count
│   │
│   ├── students.php                 ← STUDENT LIST — searchable table with columns:
│   │                                   Name, Gender, Phone, Department, Year, Family, Date
│   │                                   Click "ዝርዝር" button → goes to student-detail.php
│   │
│   └── student-detail.php           ← STUDENT PROFILE — full info cards:
│                                       Personal info, Academic info, Family info,
│                                       Enrolled courses
│
│
├── assets/                          ← 🎨 STATIC FILES (CSS, JavaScript, Images)
│   │
│   ├── css/
│   │   ├── style.css                ← 📐 MAIN STYLESHEET (52 KB) — the complete design system:
│   │   │                               CSS variables (colors, fonts, spacing), reset/base,
│   │   │                               navbar, hero, cards, buttons, forms, tables, badges,
│   │   │                               modals, tabs, grids, footer — ALL pages use this
│   │   │
│   │   ├── admin.css                ← Admin-only styles: sidebar, dashboard cards,
│   │   │                               admin tables, admin forms, admin header
│   │   │
│   │   └── responsive.css           ← Media queries for mobile (< 768px) and
│   │                                   tablet (768px - 1024px) breakpoints
│   │
│   ├── js/
│   │   ├── main.js                  ← Core JS used on all pages: mobile menu toggle,
│   │   │                               smooth scrolling, navbar scroll effect, search
│   │   │
│   │   ├── carousel.js              ← Hero news carousel on the landing page:
│   │   │                               auto-slide, prev/next buttons, dot indicators
│   │   │
│   │   ├── filter.js                ← Course filter buttons + search input on courses.php
│   │   │
│   │   ├── tabs.js                  ← Tab switching on course-detail.php
│   │   │                               (Lessons | Materials | Announcements)
│   │   │
│   │   ├── modal.js                 ← Modal popup dialogs (member details in family pages)
│   │   │
│   │   └── admin.js                 ← Admin panel JS: sidebar toggle, table search,
│   │                                   accordion expand/collapse, form validation
│   │
│   └── images/
│       └── logo-placeholder.svg     ← Placeholder cross logo (replace with real logo)
│
│
└── design/                          ← 🎨 DESIGN REFERENCE (DO NOT EDIT OR DEPLOY)
    └── ...                             Figma AI prototype exported as React/TypeScript.
                                        Use this as a visual reference only.
                                        Our project re-implements the design in PHP/HTML/CSS.
```

**Total: 44 project files** (not counting the design reference folder)

---

## 🚀 How to Run the Project (Setup)

### What You Need

1. **XAMPP** — Download from [https://www.apachefriends.org](https://www.apachefriends.org)
   - XAMPP gives you Apache (web server) + PHP — that's all we need
   - We do **NOT** need MySQL from XAMPP (no database in this project)
2. **A web browser** — Chrome, Firefox, or Edge
3. **Git** — To clone the repository

### Step-by-Step Setup

**Step 1: Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/PolyCampus-Gibi-Gubaye.git
```

**Step 2: Copy the project folder into XAMPP's htdocs**
```
Windows: C:\xampp\htdocs\PolyCampus-Gibi-Gubaye\
Mac:     /Applications/XAMPP/htdocs/PolyCampus-Gibi-Gubaye/
```

Or if you cloned directly into htdocs, you're already set.

**Step 3: Start Apache**
1. Open XAMPP Control Panel
2. Click **Start** next to **Apache**
3. Apache status should turn green

**Step 4: Open in browser**
```
http://localhost/PolyCampus-Gibi-Gubaye/
```

You should see the landing page with the hero carousel, stats, and course cards.

**Step 5: Test login**
1. Click **ግባ** (Login) in the navbar
2. Click one of the 3 demo buttons: **[ተማሪ]** or **[የቤተሰብ መሪ]** or **[አስተዳዳሪ]**
3. You'll be logged in as that role

> **Troubleshooting:** If you see PHP code instead of a rendered page, make sure Apache is running in XAMPP. PHP files must be served by Apache — they cannot be opened directly as local files.

---

## 📄 All Pages — Where They Are and What They Show

### Public Pages (Anyone Can Visit)

| # | Page Name (Amharic) | File Path | URL in Browser | What It Shows |
|---|---------------------|-----------|----------------|---------------|
| 1 | 🏠 ዋና ገጽ (Home) | `index.php` | `/` | Hero carousel, stats, course cards, family banner, news cards |
| 2 | 📚 ትምህርቶች (Courses) | `pages/courses.php` | `/pages/courses.php` | All 9 courses in a grid. Filter by status, search by name |
| 3 | 📖 ትምህርት ዝርዝር (Course Detail) | `pages/course-detail.php` | `/pages/course-detail.php?id=bible-study` | One course — info, tabs (Lessons, Materials, Announcements) |
| 4 | 📰 ዜናዎች (News) | `pages/news.php` | `/pages/news.php` | All 6 news articles in a card grid |
| 5 | 📄 ዜና ዝርዝር (News Detail) | `pages/news-detail.php` | `/pages/news-detail.php?id=news-1` | Full news article text |
| 6 | 👨‍👩‍👧‍👦 ቤተሰብ (Family) | `pages/family.php` | `/pages/family.php` | 8 Ancestor cards (ቤተ ነገስታት, ቤተ ሐዋርያት...) |
| 7 | 🏛️ አያት (Ancestor) | `pages/ancestor.php` | `/pages/ancestor.php?id=negestat` | 8 families under one ancestor |
| 8 | 👪 ቤተሰብ ዝርዝር (Family Detail) | `pages/family-detail.php` | `/pages/family-detail.php?id=negestat-1` | Father, Mother, member table |
| 9 | 🔑 ግባ (Login) | `pages/login.php` | `/pages/login.php` | Login form + 3 demo quick-login buttons |
| 10 | ✍️ ተመዝገብ (Sign Up) | `pages/signup.php` | `/pages/signup.php` | Registration form (name, phone, department, etc.) |

### Protected Pages (Login Required)

| # | Page Name | File Path | Required Role | What It Shows |
|---|-----------|-----------|---------------|---------------|
| 11 | 🏠 የኔ ቤተሰብ (My Family) | `pages/my-family.php` | ተማሪ (Student) | The student's own family — father, mother, siblings |
| 12 | 👑 መሪ ዳሽቦርድ (Leader Dashboard) | `pages/leader.php` | የቤተሰብ መሪ (Leader) | Full list of family members with management controls |

### Admin Pages (Admin Login Required)

| # | Page Name | File Path | What It Shows |
|---|-----------|-----------|---------------|
| 13 | 📊 ዳሽቦርድ (Dashboard) | `admin/index.php` | Stat cards (totals), recent students table, recent news |
| 14 | 📚 ትምህርቶች (Courses) | `admin/courses.php` | Table of all courses with edit/delete buttons |
| 15 | ➕ ትምህርት ቅጽ (Course Form) | `admin/course-form.php` | Add or edit a course (form UI) |
| 16 | 📰 ዜናዎች (News) | `admin/news.php` | Table of all news articles with edit/delete |
| 17 | ➕ ዜና ቅጽ (News Form) | `admin/news-form.php` | Add or edit a news article (form UI) |
| 18 | 👨‍👩‍👧‍👦 ቤተሰቦች (Families) | `admin/families.php` | Accordion: click ancestor → see families |
| 19 | 👤 ተማሪዎች (Students) | `admin/students.php` | Searchable student table |
| 20 | 👤 ተማሪ ዝርዝር (Student Detail) | `admin/student-detail.php` | Full student profile (personal, academic, family, courses) |

---

## 👤 User Roles & Demo Accounts

There are 3 user roles. To test, go to the login page and click the demo buttons:

| Role | Amharic Name | Demo Username | Demo Password | What They Can Do |
|------|-------------|---------------|---------------|------------------|
| **Student** | ተማሪ | `student` or `meron` | `password123` | Browse courses, view own family, register for courses |
| **Leader** | የቤተሰብ መሪ | `leader` | `password123` | Everything a student can do + manage their assigned family |
| **Admin** | አስተዳዳሪ | `admin` | `password123` | Full admin panel — manage courses, news, families, students |

**How login works (demo):**
1. User clicks a demo button → `auth.php` sets `$_SESSION` variables
2. Protected pages call `requireLogin()` or `requireAdmin()` to check the session
3. This is **not secure** — it's just for demonstration purposes

---

## 👨‍👩‍👧‍👦 Family Hierarchy System — How It Works

The fellowship organizes all students into a **family structure**. Here's how it works from top to bottom:

```
ግቢ ጉባኤ (Campus Fellowship)
│
├── 🏛️ ቤተ ነገስታት (House of Kings) ← "Ancestor" — 1 of 8 groups
│   │
│   ├── 👪 ቅዱስ ላሊበላ ← "Family" — named after a saint
│   │   ├── 👨 አባት (Father) — male student leader
│   │   ├── 👩 እናት (Mother) — female student leader
│   │   ├── 👦 ልጅ 1 (Member) — student member
│   │   ├── 👧 ልጅ 2 (Member)
│   │   └── ... (5-15 members per family)
│   │
│   ├── 👪 አፄ ካሌብ ← another family under the same ancestor
│   ├── 👪 ቅዱስ ገብረ መስቀል
│   ├── 👪 አብርሃ ወአጽብሐ
│   ├── 👪 ቅዱስ ይምርሐነ ክርስቶስ
│   ├── 👪 ቅዱስ ነአኲቶ ለአብ
│   ├── 👪 አፄ ዘርዐ ያዕቆብ
│   └── 👪 ቅዱስ ሐርቤ
│
├── 🏛️ ቤተ ቅዱሳን አንስት (House of Holy Women) — 8 families
├── 🏛️ ቤተ ሐዋርያት (House of Apostles) — 8 families
├── 🏛️ ቤተ ሰማዕታት (House of Martyrs) — 8 families
├── 🏛️ ቤተ መላዕክት (House of Angels) — 8 families
├── 🏛️ ቤተ ጻድቃን (House of Righteous) — 8 families
├── 🏛️ ቤተ ነቢያት (House of Prophets) — 8 families
└── 🏛️ ቤተ ሊቃውንት (House of Scholars) — 8 families
```

**Summary: 8 Ancestors × 8 Families each = 64 Families total**

Each family has:
- **1 አባት (Father)** — a male student who leads the family
- **1 እናት (Mother)** — a female student who leads the family
- **5-15 ልጆች (Members/Children)** — regular student members

**How it appears in the website:**
1. `pages/family.php` → Shows 8 ancestor cards
2. Click an ancestor → `pages/ancestor.php?id=negestat` → Shows 8 family cards
3. Click a family → `pages/family-detail.php?id=negestat-1` → Shows father, mother, and member table

---

## 📊 Mock Data — What's Inside Each Data File

Since we have no database, all data lives in the `data/` folder as PHP arrays:

### `data/courses.php` — 9 Courses

| # | Amharic Name | English | Status |
|---|-------------|---------|--------|
| 1 | የመጽሐፍ ቅዱስ ጥናት | Bible Study | ✅ ምዝገባ ክፍት (Open) |
| 2 | መዝሙር | Mezmur (Hymns) | ✅ ምዝገባ ክፍት (Open) |
| 3 | ግዕዝ | Ge'ez Language | 🔵 በመካሄድ ላይ (Ongoing) |
| 4 | ጥምቀት | Timket (Epiphany) | 🟡 በቅርብ ይጀምራል (Coming Soon) |
| 5 | በገና | Begena (Harp) | 🟡 በቅርብ ይጀምራል (Coming Soon) |
| 6 | ቅዳሴ | Kidase (Liturgy) | 🔵 በመካሄድ ላይ (Ongoing) |
| 7 | ዶግማ | Dogma (Doctrine) | 🔴 ምዝገባ ተዘግቷል (Closed) |
| 8 | የቤተ ክርስቲያን ታሪክ | Church History | 🔴 ምዝገባ ተዘግቷል (Closed) |
| 9 | ስብከት | Sibket (Preaching) | ✅ ምዝገባ ክፍት (Open) |

Each course includes: `id`, `title`, `description`, `instructor`, `schedule`, `status`, `icon`, `color`, `lessons[]`, `materials[]`

### `data/ancestors.php` — 8 Ancestors

Each ancestor has: `id`, `name`, `icon`, `verse`, `saints[]` (8 saint names)

### `data/families.php` — 64 Families

Auto-generated from ancestors × saints. Each family has:
- `id` (e.g., `negestat-1`)
- `name` (saint name, e.g., `ቅዱስ ላሊበላ`)
- `ancestorId` (links to ancestor)
- `father` (Amharic name)
- `mother` (Amharic name)
- `members[]` — each member has: `id`, `name`, `gender`, `phone`, `email`, `department`, `year`, `joined`, `familyId`

### `data/users.php` — 3 Demo Users
### `data/announcements.php` — 3 Announcements

---

## 🔧 How the Code Connects — Architecture

Here's how a typical page loads (example: `pages/courses.php`):

```
Browser requests → http://localhost/PolyCampus-Gibi-Gubaye/pages/courses.php
                                     │
                                     ▼
                        ┌─── courses.php ───┐
                        │                    │
                        │  require_once      │
                        │  '../includes/     │
                        │   config.php'      │──→ Loads constants (SITE_NAME, colors, paths)
                        │                    │
                        │  require_once      │
                        │  '../data/         │
                        │   courses.php'     │──→ Loads $courses array (9 courses)
                        │                    │
                        │  require_once      │
                        │  '../includes/     │
                        │   header.php'      │──→ Outputs the navbar HTML
                        │                    │
                        │  foreach($courses) │──→ Loops through data, generates course cards
                        │                    │
                        │  require_once      │
                        │  '../includes/     │
                        │   footer.php'      │──→ Outputs the footer HTML
                        │                    │
                        └────────────────────┘
                                     │
                                     ▼
                        Browser receives pure HTML + CSS + JS
                        (no PHP code is visible to the user)
```

### Key `includes/` files every page uses:

| File | What It Provides | Used By |
|------|-----------------|---------|
| `config.php` | `SITE_NAME`, `BASE_URL`, `CSS_URL`, `JS_URL`, status/role constants | Every page |
| `header.php` | The top navbar HTML | All public pages |
| `footer.php` | The footer HTML | All public pages |
| `auth.php` | `isLoggedIn()`, `requireLogin()`, `requireAdmin()` | Protected pages |
| `functions.php` | Helper functions like `getStatusLabel()`, `getCourseById()` | Pages that need lookups |

### Admin pages use a different layout:

| Instead of... | Admin uses... |
|---------------|--------------|
| `header.php` (navbar) | `admin/sidebar.php` (vertical sidebar) |
| `style.css` only | `style.css` + `admin.css` |
| `main.js` | `admin.js` |

---

## 👥 Team Members

| # | Name | Student ID | Assigned Area |
|---|------|------------|---------------|
| 1 | _________________ | ____________ | Landing Page & Layout |
| 2 | _________________ | ____________ | Courses Pages |
| 3 | _________________ | ____________ | News & Authentication |
| 4 | _________________ | ____________ | Family System |
| 5 | _________________ | ____________ | Admin Panel |

---

## 📋 Task Assignment — Who Works on Which Files

Each member works **only** on their assigned files. This prevents merge conflicts when everyone pushes to Git.

### 👤 Member 1 — Landing Page & Layout (7 files)

Responsible for the homepage and shared layout components.

| File | What To Do |
|------|-----------|
| `index.php` | Build/refine the landing page content and sections |
| `includes/header.php` | Navbar links, mobile menu, logo |
| `includes/footer.php` | Footer content, links, verse |
| `assets/css/style.css` | Main stylesheet — shared by all pages (coordinate with team) |
| `assets/css/responsive.css` | Mobile and tablet breakpoints |
| `assets/js/main.js` | Mobile menu, smooth scroll, navbar effects |
| `assets/js/carousel.js` | Hero carousel auto-slide, navigation |

### 👤 Member 2 — Courses (5 files)

Responsible for the course browsing and detail experience.

| File | What To Do |
|------|-----------|
| `pages/courses.php` | Course card grid layout, filter buttons, search |
| `pages/course-detail.php` | Course info display, tab content (lessons, materials) |
| `data/courses.php` | Course data — add/modify course entries |
| `assets/js/filter.js` | Filter buttons logic, search input matching |
| `assets/js/tabs.js` | Tab switching on course detail page |

### 👤 Member 3 — News & Authentication (7 files)

Responsible for news pages and the login/signup system.

| File | What To Do |
|------|-----------|
| `pages/news.php` | News card grid layout |
| `pages/news-detail.php` | Full article display |
| `pages/login.php` | Login form UI, demo button behavior |
| `pages/signup.php` | Registration form with validation |
| `includes/auth.php` | Session logic — login, logout, role checks |
| `data/news.php` | News data — add/modify articles |
| `data/users.php` | User account data |

### 👤 Member 4 — Family System (8 files)

Responsible for the entire family hierarchy browsing experience.

| File | What To Do |
|------|-----------|
| `pages/family.php` | 8 ancestor cards layout |
| `pages/ancestor.php` | 8 family cards under one ancestor |
| `pages/family-detail.php` | Father, Mother cards + member table |
| `pages/my-family.php` | Student's own family view (requires login) |
| `pages/leader.php` | Leader dashboard with member management |
| `data/ancestors.php` | Ancestor data |
| `data/families.php` | Family and member data |
| `assets/js/modal.js` | Modal popup for member details |

### 👤 Member 5 — Admin Panel (11 files)

Responsible for the entire admin dashboard and management pages.

| File | What To Do |
|------|-----------|
| `admin/index.php` | Dashboard stats, recent tables |
| `admin/sidebar.php` | Sidebar navigation |
| `admin/courses.php` | Course management table |
| `admin/course-form.php` | Add/edit course form |
| `admin/news.php` | News management table |
| `admin/news-form.php` | Add/edit news form |
| `admin/families.php` | Family management accordion |
| `admin/students.php` | Student list with search |
| `admin/student-detail.php` | Student profile cards |
| `assets/css/admin.css` | Admin-specific styles |
| `assets/js/admin.js` | Admin-specific JavaScript |

---

## 🔀 Git Workflow — How to Collaborate

### Step 1: One person pushes the initial project (already done)

```bash
git init
git add .
git commit -m "Initial project structure with mock data"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/PolyCampus-Gibi-Gubaye.git
git push -u origin main
```

### Step 2: Each team member clones and creates their branch

```bash
# Clone the repository
git clone https://github.com/YOUR_USERNAME/PolyCampus-Gibi-Gubaye.git
cd PolyCampus-Gibi-Gubaye

# Create YOUR branch (pick the one that matches your assignment)
git checkout -b feature/member-1-landing      # Member 1
git checkout -b feature/member-2-courses      # Member 2
git checkout -b feature/member-3-news-auth    # Member 3
git checkout -b feature/member-4-family       # Member 4
git checkout -b feature/member-5-admin        # Member 5
```

### Step 3: Work on your files, commit, and push

```bash
# After making changes to your assigned files
git add .
git commit -m "Member 2: Added course filter functionality"
git push origin feature/member-2-courses
```

### Step 4: Create a Pull Request on GitHub

1. Go to the repository on GitHub
2. Click "Pull requests" → "New pull request"
3. Select your branch → Click "Create pull request"
4. Team lead reviews and merges

### ⚠️ Important Git Rules

1. **NEVER push directly to `main`** — always use your feature branch
2. **ONLY edit your assigned files** — this avoids merge conflicts
3. **Pull latest changes before starting work:**
   ```bash
   git checkout main
   git pull origin main
   git checkout feature/your-branch
   git merge main
   ```
4. **Write clear commit messages** — describe what you changed

---

## 🔮 Future Improvements (Phase 2)

After the UI is complete and graded, these are the next steps to make it a real working system:

| # | Improvement | What To Do |
|---|-------------|-----------|
| 1 | 🗄️ MySQL Database | Create tables for courses, news, families, students. Replace `data/*.php` arrays with SQL queries |
| 2 | 🔐 Real Authentication | Use `password_hash()` and `password_verify()`. Validate against database |
| 3 | 📸 File Uploads | Let admins upload news images, course materials, profile photos |
| 4 | 📧 Email Notifications | Send confirmation on registration, announcement notifications |
| 5 | 📊 Attendance | Track course and meeting attendance |
| 6 | 📋 Reports | Generate PDF reports for leaders and admins |
| 7 | 📱 Mobile App | Build a mobile version using the same API |
| 8 | 🌐 Multi-language | Add English language toggle alongside Amharic |

---

## 📜 License

This project is developed as a class assignment for:

**Bahir Dar University — Institute of Technology**
Software Engineering Department
Web Design Course — 3rd Year

---

## 🙏 Acknowledgement

> "ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።"
>
> "How good and pleasant it is when God's people live together in unity!"
>
> — መዝሙረ ዳዊት 133፥1 (Psalm 133:1)

---

**Built with ❤️ for ፖሊ ግቢ ጉባኤ**
