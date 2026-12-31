# 📊 PHP Admin Panel

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3.2-3C8DBC?style=flat-square)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-6.5-528DD7?style=flat-square&logo=fontawesome&logoColor=white)
![No database](https://img.shields.io/badge/database-none-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**PHP Admin Panel** is a lightweight, ready-to-extend **admin dashboard template** built with plain **PHP**, **AdminLTE 3** and **Bootstrap**. The whole sidebar is driven by one PHP array, the page title, breadcrumb and active menu item are worked out automatically, and every page shares the same header and footer. It needs no database, no Composer and no build step — drop it on any PHP server and start adding your own pages.

![PHP Admin Panel dashboard](./screenshots/dashboard.jpg)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#️-getting-started)
- [Project Structure](#-project-structure)
- [Technologies Used](#-technologies-used)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## 🚀 Features

- 🧭 **Data-driven sidebar** — sections, icons and pages come from the `$menuItems` array in `header.php`; no menu HTML to edit.
- 🍞 **Automatic breadcrumbs and titles** — the current file name is matched against the menu, so the `<title>`, page heading, breadcrumb trail, open section and highlighted link are always right.
- 📈 **Dashboard stat cards** — four AdminLTE "small box" widgets (orders, bounce rate, registrations, visitors) ready to be wired to real numbers.
- 👤 **Profile page** — a profile card plus an "Edit profile" form (a demo form you connect to your own backend).
- 🚪 **Logout confirmation** — a SweetAlert2 dialog asks before logging out, then redirects to a configurable `LOGOUT_URL`.
- ↔️ **Collapsible sidebar** — the hamburger button shrinks the sidebar to icons on desktop and slides it in on mobile.
- 🔍 **Top navbar** — search box and message / notification badges as placeholders for your own features.
- 🧩 **Shared layout** — every page is just `include header.php` → your content → `include footer.php`.
- 🛡️ **Escaped output** — menu titles, URLs and breadcrumbs go through `htmlspecialchars()`.
- 📱 **Responsive** — works on phones, tablets and desktops.

## 👀 Screenshots

| Dashboard | Profile |
| :---: | :---: |
| ![Dashboard](./screenshots/dashboard.jpg) | ![Profile](./screenshots/profile.jpg) |
| **Logout confirmation** | **Collapsed sidebar** |
| ![Logout confirmation](./screenshots/logout.jpg) | ![Collapsed sidebar](./screenshots/collapsed.jpg) |

### 📱 Mobile

| Dashboard | Sidebar menu | Profile | Logout dialog |
| :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-dashboard.jpg" alt="Mobile dashboard" width="180"> | <img src="./screenshots/mobile-menu.jpg" alt="Mobile sidebar menu" width="180"> | <img src="./screenshots/mobile-profile.jpg" alt="Mobile profile" width="180"> | <img src="./screenshots/mobile-logout.jpg" alt="Mobile logout dialog" width="180"> |

## 🧭 How to Use

### Add a new page

1. Create a file, for example `users.php`:

   ```php
   <?php include './header.php'; ?>

   <div class="row">
       <div class="col-12">
           <div class="card">
               <div class="card-body">Your content here</div>
           </div>
       </div>
   </div>

   <?php include './footer.php'; ?>
   ```

2. Register it in the `$menuItems` array at the top of `header.php`:

   ```php
   $menuItems = [
       [
           "menuTitle" => "Dashboard",
           "icon" => "fas fa-tachometer-alt",
           "pages" => [
               ["title" => "Home", "url" => "index.php"]
           ],
       ],
       [
           "menuTitle" => "Users",          // section name in the sidebar
           "icon" => "fas fa-users",        // any Font Awesome 6 icon
           "pages" => [
               ["title" => "All users", "url" => "users.php"]
           ],
       ],
   ];
   ```

3. Open `users.php` — the sidebar section opens, the link is highlighted, and the heading and breadcrumb show **Users / All users**.

| Key | Meaning |
| --- | --- |
| `menuTitle` | Section name in the sidebar and first breadcrumb item |
| `icon` | Font Awesome class for the section icon |
| `pages` | List of pages; each has a `title` (heading + breadcrumb) and a `url` (file name) |

> A page is matched by its **file name** (`basename($_SERVER['SCRIPT_NAME'])`), so every page must live in the project root and be listed exactly once.

### Connect the logout button

The template has no authentication of its own. Set `LOGOUT_URL` in `footer.php` to your real logout script (one that calls `session_destroy()`), and protect your pages with your own login check at the top of `header.php`.

### Change the branding

- Logo: `src/images/logo.svg`
- Profile picture: `src/images/profile_picture/default.png`
- Panel name, user name and footer link: `header.php` and `footer.php`

## 🛠️ Getting Started

### Requirements

- PHP **7.4+** (PHP 8.x recommended)
- Any web server (Apache, Nginx, XAMPP/WAMP/MAMP) or PHP's built-in server
- An internet connection — AdminLTE, Bootstrap, jQuery, Font Awesome and SweetAlert2 load from CDNs

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-admin-panel.git
cd php-admin-panel
```

### 2️⃣ Run it

```bash
php -S localhost:8000
```

Or copy the folder into your server's web root (`htdocs`, `www`, …).

### 3️⃣ Open it in your browser

<http://localhost:8000>

## 📂 Project Structure

```
php-admin-panel/
├── header.php                   # <head>, CDN assets, navbar, sidebar, page header and the $menuItems config
├── footer.php                   # Closing markup, footer and the logout confirmation (LOGOUT_URL)
├── index.php                    # Dashboard page with stat cards
├── profile.php                  # Profile card and edit-profile demo form
├── favicon.ico
├── src/images/
│   ├── logo.svg                 # Sidebar logo
│   ├── banner.png               # Project banner
│   └── profile_picture/default.png
├── screenshots/                 # Images used in this README
└── LICENSE
```

## 🖥 Technologies Used

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3C8DBC?style=for-the-badge)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)
![SweetAlert2](https://img.shields.io/badge/SweetAlert2-7066E0?style=for-the-badge)

## 🤝 Contributing

Contributions are welcome! Some ideas:

- a login page with PHP sessions and a real logout script;
- a MySQL-backed users page (CRUD with prepared statements);
- live numbers and a chart (Chart.js) on the dashboard;
- a dark mode toggle;
- working search and notification dropdowns.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📜 License

This project is open-source and available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
