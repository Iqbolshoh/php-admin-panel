# 📊 PHP Admin Panel

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3.2-3C8DBC?style=flat-square)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4.6-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-6.5-528DD7?style=flat-square&logo=fontawesome&logoColor=white)
![No database](https://img.shields.io/badge/database-none-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**PHP Admin Panel** is a small, ready-to-extend **admin dashboard template** written in plain **PHP** on top of **AdminLTE 3**. One PHP array describes the whole sidebar; from it the panel works out the page title, the heading, the breadcrumb trail and the active menu item on every page. There is no database, no Composer and no build step: copy the folder to any PHP server and start adding pages.

![PHP Admin Panel dashboard](./screenshots/dashboard.jpg)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#-getting-started)
- [Project Structure](#-project-structure)
- [Tech Stack](#-tech-stack)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## ✨ Features

- 🧭 **One-array sidebar** — sections, icons and pages live in `$menuItems` at the top of `header.php`; there is no menu HTML to edit.
- 🍞 **Automatic titles and breadcrumbs** — the current file name is matched against the menu, so the `<title>` (`Profile | PHP Admin Panel`), the heading, the breadcrumb, the open section and the highlighted link are always right.
- 📈 **Dashboard cards** — four AdminLTE "small box" widgets (orders, bounce rate, registrations, visitors) waiting for real numbers.
- 👤 **Profile page** — a profile card and an "Edit profile" form; the demo form shows a SweetAlert2 notice until you connect your backend.
- 🚪 **Logout confirmation** — a SweetAlert2 dialog asks first, shows a success message, then redirects to a configurable `LOGOUT_URL`.
- ↔️ **Collapsible sidebar** — the hamburger button shrinks the sidebar to icons on desktop and slides it in as a drawer on phones.
- 🔍 **Top navbar** — a search box and message / notification badges as placeholders for your own features.
- 🧩 **Shared layout** — every page is `include 'header.php'` → your content → `include 'footer.php'`.
- 🛡️ **Escaped output** — menu titles, URLs and breadcrumbs go through `htmlspecialchars()`.
- 📱 **Responsive** — tested at desktop (1440 px), tablet (820 px) and phone (390 px) widths.

## 📸 Screenshots

### 🖥️ Desktop

| Dashboard | Collapsed sidebar |
| :---: | :---: |
| ![Dashboard](./screenshots/dashboard.jpg) | ![Collapsed sidebar](./screenshots/collapsed.jpg) |
| **Settings section opened** | **Profile** |
| ![Menu expanded](./screenshots/menu-expanded.jpg) | ![Profile](./screenshots/profile.jpg) |
| **Profile form notice** | **Logout confirmation** |
| ![Profile save notice](./screenshots/profile-save.jpg) | ![Logout confirmation](./screenshots/logout.jpg) |
| **Logged out** | |
| ![Logout success](./screenshots/logout-success.jpg) | |

### 📟 Tablet

| Dashboard | Profile |
| :---: | :---: |
| <img src="./screenshots/tablet-dashboard.jpg" alt="Tablet dashboard" width="360"> | <img src="./screenshots/tablet-profile.jpg" alt="Tablet profile" width="360"> |

### 📱 Mobile

| Dashboard | Sidebar drawer | Profile |
| :---: | :---: | :---: |
| <img src="./screenshots/mobile-dashboard.jpg" alt="Mobile dashboard" width="240"> | <img src="./screenshots/mobile-menu.jpg" alt="Mobile menu" width="240"> | <img src="./screenshots/mobile-profile.jpg" alt="Mobile profile" width="240"> |
| **Profile form notice** | **Logout confirmation** | **Logged out** |
| <img src="./screenshots/mobile-profile-save.jpg" alt="Mobile profile notice" width="240"> | <img src="./screenshots/mobile-logout.jpg" alt="Mobile logout" width="240"> | <img src="./screenshots/mobile-logout-success.jpg" alt="Mobile logout success" width="240"> |

## 🧑‍💻 How to Use

### ➕ Add a page

1. Create a file, for example `users.php`:

   ```php
   <?php include './header.php'; ?>

   <div class="card">
       <div class="card-body">Your content here</div>
   </div>

   <?php include './footer.php'; ?>
   ```

2. Register it in `$menuItems` in `header.php`:

   ```php
   [
       "menuTitle" => "Users",
       "icon" => "fas fa-users",
       "pages" => [
           ["title" => "All users", "url" => "users.php"]
       ],
   ],
   ```

That is all: the sidebar link, the title, the heading and the breadcrumb appear on their own.

### 🚪 Connect logout

Set `LOGOUT_URL` in `footer.php` to your real logout script (one that destroys the session).

### 👤 Connect the profile form

Replace the demo `onsubmit` handler in `profile.php` with a real `action`/`method` that saves the data on your server.

## 🚀 Getting Started

You need PHP 7.4 or newer. The CSS and JavaScript load from public CDNs, so the browser needs internet access.

```bash
git clone https://github.com/Iqbolshoh/php-admin-panel.git
cd php-admin-panel
php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000> in your browser. Any Apache or Nginx + PHP host works the same way: copy the folder into the web root.

## 🗂 Project Structure

```text
php-admin-panel/
├── index.php          # Dashboard with four stat cards
├── profile.php        # Profile card and demo edit form
├── header.php         # $menuItems config, <head>, navbar, sidebar, breadcrumb
├── footer.php         # Footer and the logout confirmation script
├── favicon.ico
├── src/images/        # Logo, banner and default profile picture
├── screenshots/       # Images used in this README
└── LICENSE
```

## 🛠 Tech Stack

- 🐘 **PHP** — layout includes and the menu logic (no framework, no database)
- 🎨 **AdminLTE 3.2** — dashboard look, sidebar, treeview and push menu
- 🅱️ **Bootstrap 4.6** — grid and components (the version AdminLTE 3 is built for)
- 🔣 **Font Awesome 6.5** — icons
- 🔔 **SweetAlert2** — logout and form dialogs
- 💲 **jQuery 3.7** — required by AdminLTE's widgets

## 🤝 Contributing

Ideas that would fit well:

- 🔐 a real login page with PHP sessions;
- 📊 live numbers and a Chart.js chart on the dashboard;
- 🌙 a dark mode toggle;
- 🔔 working search and notification dropdowns.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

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
