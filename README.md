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
<img src="https://img.shields.io/badge/Database-Mock_Data_(No_DB)-1A237E?style=flat-square" alt="Mock Data">
<img src="https://img.shields.io/badge/Status-UI_Prototype-2e7d32?style=flat-square" alt="Prototype">
<img src="https://img.shields.io/badge/Team-5_Members-6366f1?style=flat-square" alt="Team Size">

<br><br>

> *"ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።"*
> <br>— መዝሙረ ዳዊት 133፥1

</div>

<br>

---

<br>

## ⚡ Quick Start

```bash
# 1 · Clone
git clone https://github.com/ban-space/Poly-Gbi-Gubaye-System.git

# 2 · Place in XAMPP
#     Copy folder to C:\xampp\htdocs\PolyCampus-Gibi-Gubaye\

# 3 · Start Apache in XAMPP Control Panel

# 4 · Open browser
http://localhost/PolyCampus-Gibi-Gubaye/
```

> [!NOTE]
> **Why XAMPP?** Browsers cannot run `.php` files directly. XAMPP provides Apache + PHP locally.
> **Why PHP?** Only for templating — shared `include` navbar/footer, `foreach` data loops, demo sessions. The browser receives pure HTML.

<br>

---

<br>

## 🧪 Demo Accounts

<table>
<tr>
<td align="center" width="33%">

### 🎓
### ተማሪ
**Student**

```
username: student
password: password123
```

Browse courses
View own family

</td>
<td align="center" width="33%">

### 👑
### የቤተሰብ መሪ
**Leader**

```
username: leader
password: password123
```

Manage family
View members

</td>
<td align="center" width="33%">

### ⚙️
### አስተዳዳሪ
**Admin**

```
username: admin
password: password123
```

Full admin panel
Manage everything

</td>
</tr>
</table>

> Go to `/pages/login.php` and click one of the 3 quick-login buttons to test instantly.

<br>

---

<br>

## 🎨 Design System

<table>
<tr>
<td width="50%">

| Token | Value |
|:------|:------|
| Primary | `#1A237E` · Deep Blue |
| Accent | `#C9A227` · Gold |
| Background | `#FFF8E7` · Cream |
| Ink | `#1E1E1E` · Black |

</td>
<td width="50%">

| Element | Choice |
|:--------|:-------|
| Body Font | Noto Sans Ethiopic |
| Heading Font | Noto Serif Ethiopic |
| Icons | Lucide Icons (CDN) |
| Framework | None — hand-coded |

</td>
</tr>
</table>

> [!TIP]
> The `design/` folder contains a Figma AI export (React/TypeScript) as visual reference only. **Do not edit it** — our project re-implements the design in PHP/HTML/CSS.

<br>

---

<br>

## 📁 Architecture

```
PolyCampus-Gibi-Gubaye/
│
├── 🏠 index.php                         Landing page
├── 📄 README.md                         This file
│
├── 📦 includes/                         Shared components (included by every page)
│   ├── config.php                       Constants: SITE_NAME, BASE_URL, status/role codes, colors
│   ├── db.php                           Empty — future MySQL connection placeholder
│   ├── auth.php                         isLoggedIn() · requireLogin() · requireAdmin() · loginUser()
│   ├── functions.php                    getStatusLabel() · getCourseById() · getFamilyById() · truncateText()
│   ├── header.php                       Top navbar + mobile menu (included on public pages)
│   └── footer.php                       Footer with verse + links (included on public pages)
│
├── 💾 data/                             Mock data arrays (replaces database)
│   ├── courses.php                      $courses → 9 courses with lessons[] and materials[]
│   ├── news.php                         $news → 6 articles with full body text
│   ├── ancestors.php                    $ancestors → 8 ancestor groups with saints[]
│   ├── families.php                     $families → 64 families with father, mother, members[]
│   ├── users.php                        $users → 3 demo accounts
│   └── announcements.php               $announcements → 3 course announcements
│
├── 🌐 pages/                            Public pages
│   ├── courses.php                      Course grid + status filter + search
│   ├── course-detail.php                Single course + tabs (Lessons│Materials│Announcements)
│   ├── news.php                         News card grid
│   ├── news-detail.php                  Full article view
│   ├── family.php                       8 ancestor cards
│   ├── ancestor.php                     8 families under one ancestor
│   ├── family-detail.php                Father + Mother + member table
│   ├── my-family.php                    Student's family (🔒 login required)
│   ├── leader.php                       Leader dashboard (🔒 leader required)
│   ├── login.php                        Login form + demo quick-buttons
│   └── signup.php                       Registration form
│
├── 🔒 admin/                            Admin panel (requires admin session)
│   ├── sidebar.php                      Vertical sidebar nav
│   ├── index.php                        Dashboard — stats + recent tables
│   ├── courses.php                      Course management table
│   ├── course-form.php                  Add/edit course form
│   ├── news.php                         News management table
│   ├── news-form.php                    Add/edit news form
│   ├── families.php                     Family accordion viewer
│   ├── students.php                     Student list + search
│   └── student-detail.php               Student profile cards
│
└── 🎨 assets/
    ├── css/
    │   ├── style.css                    Main design system (52 KB)
    │   ├── admin.css                    Admin-only styles
    │   └── responsive.css               Mobile + tablet breakpoints
    ├── js/
    │   ├── main.js                      Mobile menu · scroll effects · search
    │   ├── carousel.js                  Hero news carousel
    │   ├── filter.js                    Course status filter + search
    │   ├── tabs.js                      Tab switching
    │   ├── modal.js                     Modal dialogs
    │   └── admin.js                     Sidebar · table search · accordion
    └── images/
        └── logo-placeholder.svg         Placeholder cross logo
```

<br>

---

<br>

## 🔗 How Pages Load

<table>
<tr>
<td width="50%">

### Public Pages

```php
// Every public page follows this pattern:

require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'data/courses.php';     // load data
require_once 'includes/header.php';  // navbar

// ... page content with foreach loops ...

require_once 'includes/footer.php';  // footer
```

</td>
<td width="50%">

### Admin Pages

```php
// Admin pages use a different layout:

require_once 'includes/config.php';
require_once 'includes/auth.php';
requireAdmin();                      // redirect if not admin
require_once 'data/courses.php';
require_once 'admin/sidebar.php';    // sidebar (not header)

// ... admin content ...
// uses admin.css + admin.js
```

</td>
</tr>
</table>

<br>

---

<br>

## 👨‍👩‍👧‍👦 Family Hierarchy

The fellowship organizes students into a **3-level hierarchy**:

```
                        ┌─────────────────────┐
                        │     ግቢ ጉባኤ          │
                        │  Campus Fellowship   │
                        └──────────┬──────────┘
                                   │
            ┌──────────┬───────────┼───────────┬──────────┐
            ▼          ▼           ▼           ▼          ▼
       ┌─────────┐┌─────────┐┌─────────┐┌─────────┐
       │  ቤተ     ││ ቤተ ቅዱሳን ││  ቤተ     ││  ቤተ     │   × 8
       │ ነገስታት   ││  አንስት   ││ ሐዋርያት   ││ ሰማዕታት   │ ancestors
       └────┬────┘└─────────┘└─────────┘└─────────┘
            │
    ┌───────┼───────┐
    ▼       ▼       ▼
 ┌──────┐┌──────┐┌──────┐
 │ ቅዱስ  ││ አፄ   ││ ቅዱስ  │   × 8 families
 │ላሊበላ ││ካሌብ  ││ገብረ   │   per ancestor
 └──┬───┘└──────┘│መስቀል │   = 64 total
    │            └──────┘
    │
    ├── 👨 አባት (Father)
    ├── 👩 እናት (Mother)
    └── 👦👧 ልጆች (5–15 Members)
```

<details>
<summary><strong>📋 All 8 Ancestors</strong></summary>
<br>

| # | Name | English | ID |
|:-:|:-----|:--------|:---|
| 1 | ቤተ ነገስታት | House of Kings | `negestat` |
| 2 | ቤተ ቅዱሳን አንስት | House of Holy Women | `anst` |
| 3 | ቤተ ሐዋርያት | House of Apostles | `hawaryat` |
| 4 | ቤተ ሰማዕታት | House of Martyrs | `semaetat` |
| 5 | ቤተ መላዕክት | House of Angels | `melaekt` |
| 6 | ቤተ ጻድቃን | House of Righteous | `tsadqan` |
| 7 | ቤተ ነቢያት | House of Prophets | `nebiyat` |
| 8 | ቤተ ሊቃውንት | House of Scholars | `liqawnt` |

</details>

<br>

---

<br>

## 📚 Courses

<details>
<summary><strong>📋 All 9 Courses</strong></summary>
<br>

| # | ID | Title | Status |
|:-:|:---|:------|:------:|
| 1 | `bible-study` | የመጽሐፍ ቅዱስ ጥናት | 🟢 open |
| 2 | `mezmur` | መዝሙር | 🟢 open |
| 3 | `geez` | ግዕዝ | 🔵 ongoing |
| 4 | `timket` | ጥምቀት | 🟡 soon |
| 5 | `begena` | በገና | 🟡 soon |
| 6 | `kidase` | ቅዳሴ | 🔵 ongoing |
| 7 | `dogma` | ዶግማ | 🔴 closed |
| 8 | `church-history` | የቤተ ክርስቲያን ታሪክ | 🔴 closed |
| 9 | `sibket` | ስብከት | 🟢 open |

**4 statuses** defined in `config.php`: `open` · `soon` · `ongoing` · `closed`

</details>

<br>

---

<br>

## 🔀 Git Workflow

```bash
# ── Clone ──────────────────────────────────────────────
git clone https://github.com/ban-space/Poly-Gbi-Gubaye-System.git
cd Poly-Gbi-Gubaye-System

# ── Create your branch ────────────────────────────────
git checkout -b feature/your-name-your-task

# ── Before starting work (get latest) ─────────────────
git checkout main && git pull origin main
git checkout feature/your-branch && git merge main

# ── After making changes ──────────────────────────────
git add .
git commit -m "clear description of what you changed"
git push origin feature/your-branch

# ── Then: Create Pull Request on GitHub ────────────────
```

> [!IMPORTANT]
> **Never push directly to `main`** — always use feature branches + Pull Requests.

<br>

---

<br>

## 👥 Team

| # | Name | Student ID |
|:-:|:-----|:-----------|
| 1 | _________________ | ____________ |
| 2 | _________________ | ____________ |
| 3 | _________________ | ____________ |
| 4 | _________________ | ____________ |
| 5 | _________________ | ____________ |

<br>

---

<div align="center">

<br>

**Bahir Dar University · Institute of Technology · Software Engineering**

Web Design · 3rd Year

<br>

Built with ❤️ for ፖሊ ግቢ ጉባኤ

</div>
