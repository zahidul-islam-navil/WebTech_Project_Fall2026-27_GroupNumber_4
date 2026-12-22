<div align="center">

<img src="/FINAL/EMSync/index/Images/ems-logo.jpg" alt="EMSync Logo" width="120" />

# ⚡ EMSync

**One workforce. Four portals. Zero friction.**<br/>
A multi-role Employee Management System built with pure HTML5, CSS3 & Vanilla JavaScript.

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![No Frameworks](https://img.shields.io/badge/Frameworks-None-success?style=for-the-badge)

![Status](https://img.shields.io/badge/status-frontend%20prototype-orange?style=flat-square)
![Course](https://img.shields.io/badge/course-Web%20Technologies-blueviolet?style=flat-square)
![Semester](https://img.shields.io/badge/semester-Fall%202026--27-informational?style=flat-square)
![Group](https://img.shields.io/badge/group-4-ff69b4?style=flat-square)

[🚀 Quick Start](#-quick-start) • [🧭 Portals](#-role-portals) • [🔑 Demo Logins](#-demo-credentials) • [📁 Structure](#-project-structure) • [🎯 Roadmap](#-roadmap) • [👥 Team](#-meet-the-team)

</div>

---

## ✨ What is EMSync?

EMSync models how an organization's internal workforce actually runs. From a single landing page, users step into a portal built for their role, each with its own theme, dashboard, forms, and workflows.

### 💡 Highlights
- 🎭 **4 role-based portals** from one unified entry point
- ✅ **Client-side form validation** (NID, phone, DOB, password strength, file type/size, and more)
- 🔄 **Live DOM updates:** approve leaves, check in/out, update task statuses, and switch departments without a reload
- 📱 **Responsive layouts** powered by Flexbox, CSS Grid & media queries
- 🪶 **Zero dependencies:** no build tools, no frameworks, just open and run

---

## 🧱 Tech Stack

| Layer | Technology | Used For |
| :--- | :--- | :--- |
| 🏗️ **Markup** | HTML5 | Multi-page structure |
| 🎨 **Styling** | CSS3 (Flexbox, Grid, Media Queries) | Custom per-portal themes & responsive design |
| ⚙️ **Scripting** | Vanilla JavaScript | DOM manipulation & form validation |
| 🧩 **Architecture** | Static multi-page frontend | No backend or database yet |

---

## 🗺️ How It Fits Together

```mermaid
flowchart LR
    A(["🏠 index.html<br/>Landing Page"]) --> B["🛡️ Admin Portal"]
    A --> C["🧑‍💼 Dept Manager Portal"]
    A --> D["👤 Employee Portal"]
    A -.-> E["🧑‍💻 HR Manager Portal<br/>pending integration"]
    B --> B1["Dashboard · Users · Tasks · Notices · Reports · Settings"]
    C --> C1["Attendance · Leaves · Task Board · Performance · HR Requests"]
    D --> D1["Check-in · Leave · Tasks · Payslips · Notices"]
    style E stroke-dasharray: 5 5
```

---

<!--
📸 SCREENSHOTS (uncomment once you add images to an Images/screenshots/ folder)

## 📸 Screenshots

| Landing Page | Admin Dashboard |
| :---: | :---: |
| ![Landing](Images/screenshots/landing.png) | ![Admin](Images/screenshots/admin-dashboard.png) |

| Dept Manager | Employee |
| :---: | :---: |
| ![Manager](Images/screenshots/manager-dashboard.png) | ![Employee](Images/screenshots/employee-dashboard.png) |

---
-->

## 🧭 Role Portals

<details open>
<summary><b>🏠 1. Landing Page</b> &nbsp;<code>index.html</code></summary>

The central entry point, featuring EMSync branding and portal cards for **Admin**, **HR Manager**, **Department Manager**, and **Employee** roles (styled by `Design/common.css`).

</details>

<details>
<summary><b>🛡️ 2. Admin Portal</b> &nbsp;<code>Pages/admin_pages/</code></summary>

Styled with `Design/admin_design/admin.css` and validated with `JS/admin_js/`.

| Page | What It Does |
| :--- | :--- |
| 🔐 **Login** `admin-login.html` | Credential validation via `admin-login.js` |
| 📝 **Register** `admin-register.html` | Multi-section form validated by `admin-register.js` (details below) |
| 📊 **Dashboard** `admin-dashboard.html` | Sidebar-shell layout with org KPIs (Total Employees, Active Departments, Attendance Rate, Open Manager Tasks), Department Task Overview & Needs Immediate Attention alerts |
| 👥 **User Accounts** `admin-users.html` | Invitation form (name, email, role, department) and an accounts & invitations table with role filter UI |
| 📇 **Employee Directory** `admin-employee-directory.html` | Directory table with department filter (Engineering & IT, Human Resources, Finance & Accounts, Marketing & Sales) |
| 📌 **Task Assignments** `admin-tasks.html` | Assign tasks to dept managers with priority, deadline & attachment, plus an active task tracker |
| 📢 **Notice Management** `admin-notices.html` | Publish organization-wide or targeted announcements, with an HR notice moderation queue |
| 📈 **Reports Center** `admin-reports.html` | Report generator UI: category, department filter, date range, PDF/CSV export & preview table |
| ⚙️ **Company Settings** `admin-settings.html` | Working days, office hours, annual/sick leave quotas, late grace period |
| 🪪 **Profile & Security** `admin-profile.html` | Admin profile (`ADM-01`) and password update form |

> **🔎 Admin registration validation covers:** full name · alphanumeric username · past date of birth · gender · 10-digit NID · photo upload · work email · 11-digit mobile starting with `0` · password complexity (`8+` chars, uppercase, digit, and one of `_ @ & $`) · secret code · security recovery question & answer.

</details>

<details>
<summary><b>🧑‍💼 3. Department Manager Portal</b> &nbsp;<code>Pages/dept-manager/</code></summary>

Styled with `Design/dept-manager/` and powered by `JS/dept-manager/`.

| Page | What It Does |
| :--- | :--- |
| 🔐 **Login** `login.html` | Form validation via `login.js` |
| 📝 **Registration** `registration.html` | Validates name, email, BD phone (`01[3-9]XXXXXXXX`), gender, DOB (age `18–100`), citizenship, photo (`JPG/JPEG/PNG`, max `2 MB`), Dept Manager ID (`DM-XXXX`), department, username (`4–15` chars), strong password & terms |
| 📊 **Dashboard** `dashboard.html` | Cards for Team Attendance, Admin Task Alerts, Pending Leaves & Notice Alerts, plus Notifications and Team Calendar tables |
| 🗓️ **Attendance & Leaves** `attendance.html` | Team attendance table and an interactive leave review table: `updateLeave()` flips rows to `Approved` / `Rejected` live |
| 📋 **Task Board** `tasks.html` | Incoming admin tasks, a validated sub-task assignment form (`validateTaskAssignment()`), and progress reporting (`reportProgress()`) |
| ⭐ **Performance** `performance.html` | Team member evaluation with a `1–5` rating scale and review comments |
| 🤝 **HR Requests** `hr-requests.html` | Submit New Hire or Internal Transfer requests to HR |
| 📢 **Notices** `notices.html` | Notices and department report documents |
| 🪪 **My Profile** `profile.html` | Profile (`DM-5845`), live department switcher (`validateChangeDeptForm()`), and password change form |

</details>

<details>
<summary><b>👤 4. Employee Portal</b> &nbsp;<code>Pages/employee/</code></summary>

Styled with `Design/employee/` and powered by `JS/employee/`.

| Page | What It Does |
| :--- | :--- |
| 🔐 **Login** `emp_login.html` | Employee ID & password validation (`emp_portal.js`) |
| 📝 **Registration** `emp_registration.html` | Validates employee info, department/position, gender, DOB, blood group, address, profile image, password (`8+` chars) & terms |
| 📊 **Dashboard** `emp_dashboard.html` | Cards for Attendance, Available Leave, Assigned Tasks & Latest Payslip; employee card (`EMP-1042`) with Check In / Check Out, task snapshot & latest notice |
| ⏱️ **Attendance** `emp_attendance.html` | Live `Checked In` / `Checked Out` toggle (`emp_main.js`) and attendance history |
| 🌴 **Leave** `emp_leave.html` | `validateLeave()` checks type, start date, `endDate >= startDate` & reason; plus leave history |
| ✅ **Tasks** `emp_tasks.html` | Per-row status dropdowns (`Pending` → `In Progress` → `Completed`) that update live |
| 💸 **Payslips** `emp_payslips.html` | Monthly breakdown: Basic, Allowance, Deduction & Net Salary in `৳` |
| 🏆 **Performance** `emp_performance.html` | Latest quarterly review and manager feedback |
| 📢 **Notices** `emp_notices.html` | Notice feed with interactive `Mark as Read` buttons |
| 🪪 **My Profile** `emp_profile.html` | Personal info card, Update Contact Details (live DOM update) & Change Password |

</details>

<details>
<summary><b>🧑‍💻 5. HR Manager Portal</b> &nbsp;<code>🚧 pending</code></summary>

🚧 **Not on `main` yet.** The previous `HR_MANAGER/` folder was removed in commit `5cad0ac`. HR Manager work lives on the `hr_manager` / `dept_manager` branches and is awaiting integration.

</details>

---

## 🔑 Demo Credentials

This is a client-side prototype with no backend, so logins validate against hardcoded or non-empty values.

| Portal | Login Page | 👤 Username / ID | 🔒 Password |
| :--- | :--- | :--- | :--- |
| 🛡️ **Admin** | `Pages/admin_pages/admin-login.html` | `admin` | `admin` |
| 🧑‍💼 **Dept Manager** | `Pages/dept-manager/login.html` | `anik` | `0000` |
| 👤 **Employee** | `Pages/employee/emp_login.html` | Any non-empty ID (e.g. `EMP-1042`) | Any non-empty password |

---

## 📁 Project Structure

```text
WebTech_Project_Fall2026-27_GroupNumber_4/
├── 🏠 index.html                   # Main EMSync portal selector
├── 📘 README.md
│
├── 🎨 Design/
│   ├── common.css                  # Landing page styles
│   ├── admin_design/
│   │   └── admin.css               # Admin auth & dashboard shell
│   ├── dept-manager/
│   │   ├── common.css
│   │   ├── dashboard.css
│   │   ├── login.css
│   │   └── registration.css
│   └── employee/
│       ├── emp_main.css            # Dashboard & inner pages
│       └── emp_portal.css          # Login & registration
│
├── 🖼️ Images/
│   ├── ems-logo.jpg                # EMSync brand logo
│   ├── admin.png / hr-manager.png / manager.png / employee.png
│   ├── admin_images/               # Admin profile image
│   ├── dept-manager/               # Dept Manager assets
│   └── employee_image/             # Employee profile image
│
├── ⚙️ JS/
│   ├── admin_js/
│   │   ├── admin-login.js          # Admin login validation
│   │   └── admin-register.js       # Admin registration validation
│   ├── dept-manager/
│   │   ├── dashboard.js            # Forms, leave actions & reporting
│   │   ├── login.js                # Login validation
│   │   └── registration.js         # Registration validation
│   └── employee/
│       ├── emp_main.js             # Attendance, tasks, leave, notices & profile
│       └── emp_portal.js           # Login & registration validation
│
└── 📄 Pages/
    ├── admin_pages/                # 10 Admin HTML pages
    ├── dept-manager/               # 9 Dept Manager HTML pages
    └── employee/                   # 10 Employee HTML pages
```

---

## 🚀 Quick Start

1️⃣ **Clone the repo**
```bash
git clone https://github.com/zahidul-islam-navil/WebTech_Project_Fall2026-27_GroupNumber_4.git
cd WebTech_Project_Fall2026-27_GroupNumber_4
```

2️⃣ **Run it.** Pick your flavor:

| Option | How |
| :--- | :--- |
| 🖱️ **Just open it** | Double-click `index.html` in any modern browser |
| 🔌 **Live Server** | Right-click `index.html` in VS Code → *Open with Live Server* |
| 🐍 **Python** | Run `python -m http.server 8000`, then visit `http://localhost:8000` |

3️⃣ **Pick a portal** and log in using the [demo credentials](#-demo-credentials). 🎉

---

## 🎮 Try These Flows

Not sure where to start? These show off the interactive parts of the prototype.

| 🎬 Flow | Steps |
| :--- | :--- |
| ⏱️ **Check in & out** | Employee login → Dashboard → click **Check In**, then open **Attendance** to see the status toggle |
| 🌴 **Apply for leave** | Employee → **Leave** → submit with an end date *before* the start date to see validation fire |
| ✅ **Update a task** | Employee → **Tasks** → change a row's status dropdown to `Completed` |
| 🗓️ **Review a leave request** | Log in as `anik` → **Attendance & Leaves** → click Approve / Reject |
| 🏢 **Switch department** | Log in as `anik` → **My Profile** → change department and watch the profile update |
| 🛡️ **Break the registration form** | Admin → **Register** → try a 9-digit NID or a weak password |

---

## 📌 Current Status & Known Notes

> [!NOTE]
> **Frontend prototype.** Dashboards use static sample data with client-side validation and DOM updates. Changes do not persist across reloads without a backend or storage layer.

> [!WARNING]
> **Landing page links need a fix:**
> - **HR Manager card** → `Pages/hr-manager-register.html` (pending HR integration on `main`)
> - **Dept Manager card** → `Pages/dept-manager-register.html`, but the pages on `main` are at `Pages/dept-manager/login.html` and `Pages/dept-manager/registration.html`

> [!TIP]
> Admin inner pages (`admin-users`, `admin-employee-directory`, `admin-tasks`, `admin-notices`, `admin-reports`, `admin-settings`, `admin-profile`) currently ship as HTML/CSS templates, ready for JS and backend wiring.

---

## 🎯 Roadmap

- [x] Landing page with role-based portal cards
- [x] Admin, Department Manager & Employee portals
- [x] Client-side validation on auth flows and the Dept Manager & Employee forms
- [ ] 🧑‍💻 Merge the HR Manager portal into `main`
- [ ] 🔗 Fix landing page links for HR and Dept Manager
- [ ] ⚡ Wire up JavaScript for the remaining Admin pages
- [ ] 💾 Add persistence (e.g. `localStorage`) as a first step
- [ ] 🗄️ Add a real backend & database

---

## 👥 Meet the Team

**Group 4 · Web Technologies · Fall 2026–27**

| | Contributor | Role |
| :---: | :--- | :--- |
| 🛡️ | **Md. Zahidul Islam Navil** ([@zahidul-islam-navil](https://github.com/zahidul-islam-navil)) | Landing Page & Admin Portal |
| 🧑‍💼 | **MD Afsan Abid** | Department Manager Portal |
| 👤 | **Kazi Shafiqul Alam** | Employee Portal |
| 🧑‍💻 | **Md. Arafat Hossain** | HR Manager Portal |

<br/>

<div align="center">

Built with ☕, 💻 and a lot of `console.log()` by **Group 4**<br/>
⭐ If you like this project, give it a star! ⭐

</div>
