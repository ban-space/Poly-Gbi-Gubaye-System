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

The team is learning HTML, CSS, JavaScript, and PHP incrementally. The current page files use `.html` so the team can build the interface step by step. HTML, CSS, and JavaScript files currently contain only one descriptive comment. Add implementation as the relevant concepts are covered.

The `data/` and `includes/` directories are intentionally empty for now. They are reserved for PHP data and reusable server-side components when the class reaches that stage. The admin pages are included as planned screens from the design; they are empty placeholders and can be implemented when assigned.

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
├── index.html                         Landing page
├── README.md                          Project guide for the team
├── pages/                             Public website pages
│   ├── courses.html                   Course catalog
│   ├── course-detail.html             One course with lessons, materials, and announcements
│   ├── news.html                      News and article listing
│   ├── news-detail.html               Full news article
│   ├── family.html                    Fellowship family tree / ancestor listing
│   ├── ancestor.html                  Families under one ancestor
│   ├── family-detail.html             Family leaders and member list
│   ├── my-family.html                 Student's own family area
│   ├── leader.html                    Family leader area
│   ├── login.html                     Sign-in screen
│   └── signup.html                    Registration screen
├── admin/                             Admin interface screens
│   ├── index.html                     Dashboard overview
│   ├── sidebar.html                   Admin navigation component reference
│   ├── courses.html                   Course management
│   ├── course-form.html               Add/edit course form
│   ├── news.html                      News management
│   ├── news-form.html                 Add/edit news form
│   ├── families.html                  Family management
│   ├── students.html                  Student directory
│   └── student-detail.html            Student details
├── data/                              Reserved for PHP data; empty for now
├── includes/                          Reserved for PHP shared includes; empty for now
└── assets/
    ├── css/
    │   ├── style.css                  Shared site styles and design tokens
    │   ├── responsive.css              Responsive layout adjustments
    │   └── admin.css                  Admin interface styles
    ├── js/
    │   ├── main.js                    Shared interface behavior and mobile navigation
    │   ├── carousel.js                 Landing page carousel controls
    │   ├── filter.js                   Course search and status filtering
    │   ├── tabs.js                     Course detail tabs
    │   ├── modal.js                    Dialog and modal behavior
    │   └── admin.js                    Admin navigation, search, and accordion behavior
    └── images/
        └── logo-placeholder.svg        Temporary fellowship logo mark
```

## What belongs in the main sections

### Public pages

- **Landing:** fellowship introduction, featured courses, family overview, and recent news.
- **Courses:** course cards, status labels, search, and filtering.
- **Course detail:** course description and lessons, materials, and announcements sections.
- **News:** article cards that lead to individual stories.
- **Family:** ancestors, families under each ancestor, and family member details.
- **Student and leader pages:** personal family information and leader tools as represented in the design.
- **Account pages:** sign-in and registration layouts.

### Admin pages

The admin area is part of the product design. Its pages cover dashboard summaries, course and news management, family browsing, and student records. Build these screens when the team reaches that part of the assignment; no admin behavior or authentication is implemented in the current skeleton.

### CSS and JavaScript

Keep common styles and interactions in the shared asset files described above. Use page-specific classes where needed, while maintaining the shared colors and typography. Add JavaScript behavior only as the team learns and implements the matching interface elements.

## Team workflow

1. Check the Figma design for the page or component you are assigned.
2. Agree on the page owner and files before editing to reduce conflicts.
3. Build the page structure in HTML, then style it with the shared visual system.
4. Add JavaScript only for interactions represented in the design and covered in class.
5. Commit a focused change with a message that explains what the team added.

> **Reminder:** Page files are currently empty placeholders. The folder structure is a work plan, not a finished website. Do not expect the PHP data/includes folders to work until those files are created during the PHP stage.
