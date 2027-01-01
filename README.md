# 🌿 Laravel EcoBench Website — Sam Ecobench Company Site

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3-F59E0B?style=flat-square&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-SQLite-4479A1?style=flat-square&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> 🌱 A company website for an eco-technology business (solar smart benches, solar pillars, green energy) with a product catalogue, news, a contact inbox and a full **Filament 3** admin panel.

Every block on the public site — banners, features, about texts, statistics, services, products, news and contact links — is stored in the database and edited from `/admin`. Visitors browse the catalogue, read news and send messages; staff answer them from an inbox with role-based access.

![Home page](./screenshots/home.jpg)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [👥 Roles and Demo Accounts](#-roles-and-demo-accounts)
- [🚀 Getting Started](#-getting-started)
- [🧪 Tests](#-tests)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

### 🌍 Public website

- 🏠 **Home** — hero slider, feature cards, an "about" block and a services overview.
- ℹ️ **About** — company story, bullet points and animated statistics counters.
- 🛠️ **Services** — service cards and a skills section with progress bars.
- 🛍️ **Product catalogue** — instant category filter and a detail page with an image slider.
- 📰 **News** — paginated articles, a "recent news" sidebar and a view counter.
- ✉️ **Contact form** — validated, rate-limited (5 per minute), keeps your input and shows clear errors; messages land in the admin inbox.
- 🔗 **Contacts from the database** — top bar, footer and contact page read the e-mail, phone and social links from one table.
- 📱 **Responsive** — Bootstrap 5, mobile menu, AOS animations and Swiper sliders.
- 🔎 **SEO basics** — per-page titles, descriptions, Open Graph and Twitter cards.

### 🛠️ Admin panel (`/admin`)

- 📝 **Content management** — banners, features, about blocks, statistics, services, service sections, social links.
- 🛍️ **Products and categories** — price, category, rich-text description and several images per product.
- 📰 **News editor** — rich text with image uploads.
- 📥 **Message inbox** — read/unread status and an unread counter in the sidebar.
- 🔐 **Roles and permissions** — `resource.action` permissions (`news.view`, `product.edit` …) via Spatie Permission; only users with a role can enter the panel.
- 👤 **Profile and sessions** — edit your profile, see and revoke active sessions.
- 🌗 **Light and dark mode** from Filament.

## 📸 Screenshots

### 🌍 Public website

| Home | About |
| :---: | :---: |
| ![Home](./screenshots/home.jpg) | ![About](./screenshots/about.jpg) |
| **Services** | **Products (category filter)** |
| ![Services](./screenshots/services.jpg) | ![Products](./screenshots/products.jpg) |
| **Product details** | **Product image slider** |
| ![Product details](./screenshots/product-details.jpg) | ![Product details 2](./screenshots/product-details-2.jpg) |
| **News** | **News article** |
| ![News](./screenshots/news.jpg) | ![News article](./screenshots/news-article.jpg) |
| **Contact** | **404 page** |
| ![Contact](./screenshots/contact.jpg) | ![Not found](./screenshots/not-found.jpg) |
| **Contact — validation errors** | **Contact — message sent** |
| ![Contact errors](./screenshots/contact-error.jpg) | ![Contact success](./screenshots/contact-success.jpg) |

<details>
<summary>🖼️ Full home page</summary>

![Full home page](./screenshots/home-full.jpg)

</details>

### 📱 Mobile

| Home | Menu | About | Services | Products |
| :---: | :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.jpg" alt="Mobile home" width="150"> | <img src="./screenshots/mobile-menu.jpg" alt="Mobile menu" width="150"> | <img src="./screenshots/mobile-about.jpg" alt="Mobile about" width="150"> | <img src="./screenshots/mobile-services.jpg" alt="Mobile services" width="150"> | <img src="./screenshots/mobile-products.jpg" alt="Mobile products" width="150"> |
| **Product** | **News** | **Article** | **Contact** | **Admin** |
| <img src="./screenshots/mobile-product.jpg" alt="Mobile product" width="150"> | <img src="./screenshots/mobile-news.jpg" alt="Mobile news" width="150"> | <img src="./screenshots/mobile-news-article.jpg" alt="Mobile article" width="150"> | <img src="./screenshots/mobile-contact.jpg" alt="Mobile contact" width="150"> | <img src="./screenshots/mobile-admin-products.jpg" alt="Mobile admin" width="150"> |

### 🛠️ Admin panel

| Login | Wrong password |
| :---: | :---: |
| ![Admin login](./screenshots/admin-login.jpg) | ![Login error](./screenshots/admin-login-error.jpg) |
| **Dashboard** | **Dashboard (dark mode)** |
| ![Dashboard](./screenshots/admin-dashboard.jpg) | ![Dashboard dark](./screenshots/admin-dashboard-dark.jpg) |
| **Banners** | **Edit banner** |
| ![Banners](./screenshots/admin-banners.jpg) | ![Edit banner](./screenshots/admin-banner-edit.jpg) |
| **Features** | **About blocks** |
| ![Features](./screenshots/admin-features.jpg) | ![About](./screenshots/admin-about.jpg) |
| **Statistics** | **Services** |
| ![Statistics](./screenshots/admin-statistics.jpg) | ![Services](./screenshots/admin-services.jpg) |
| **Categories** | **Products** |
| ![Categories](./screenshots/admin-categories.jpg) | ![Products](./screenshots/admin-products.jpg) |
| **New product** | **Edit product** |
| ![New product](./screenshots/admin-product-create.jpg) | ![Edit product](./screenshots/admin-product-edit.jpg) |
| **News** | **Edit news** |
| ![News](./screenshots/admin-news.jpg) | ![Edit news](./screenshots/admin-news-edit.jpg) |
| **Message inbox** | **Social links** |
| ![Messages](./screenshots/admin-messages.jpg) | ![Social links](./screenshots/admin-social-links.jpg) |
| **Users** | **Roles** |
| ![Users](./screenshots/admin-users.jpg) | ![Roles](./screenshots/admin-roles.jpg) |
| **Role permissions** | **Sessions** |
| ![Role permissions](./screenshots/admin-role-permissions.jpg) | ![Sessions](./screenshots/admin-sessions.jpg) |
| **Profile** | **Manager (view-only menu)** |
| ![Profile](./screenshots/admin-profile.jpg) | ![Manager dashboard](./screenshots/admin-manager-dashboard.jpg) |
| **Manager — read-only form** | |
| ![Manager read-only](./screenshots/admin-manager-read-only.jpg) | |

## 👥 Roles and Demo Accounts

| Role | E-mail | Password | Access |
| --- | --- | --- | --- |
| 👑 `superadmin` | `admin@iqbolshoh.uz` | `IQBOLSHOH` | Everything, including users and roles |
| 👀 `manager` | `manager@iqbolshoh.uz` | `IQBOLSHOH` | View-only content, profile, sessions, messages |

> ⚠️ These accounts come from the seeder. Change the passwords before you deploy.

## 🚀 Getting Started

### ✅ Requirements

- PHP 8.2+ with `pdo_mysql` or `pdo_sqlite`, `intl`, `gd`
- Composer 2, Node.js 18+ and npm
- MySQL / MariaDB, or SQLite for a quick try

### 1️⃣ Clone and install

```bash
git clone https://github.com/Iqbolshoh/laravel-ecobench-website.git
cd laravel-ecobench-website
composer install
npm ci && npm run build
```

### 2️⃣ Configure

```bash
cp .env.example .env
php artisan key:generate
```

For MySQL create a database and set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. For SQLite:

```env
DB_CONNECTION=sqlite
# comment out DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

```bash
touch database/database.sqlite
```

### 3️⃣ Tables, demo content and images

```bash
php artisan migrate --seed
php artisan storage:link
```

The demo images live in `storage/app/public`, so `storage:link` is required.

### 4️⃣ Run

```bash
php artisan serve
```

Open <http://localhost:8000> for the site and <http://localhost:8000/admin> for the admin panel.

> 💡 `bash optimizer.sh` installs dependencies, builds assets and rebuilds caches in one go. If you answer **yes** to its database question it runs `migrate:fresh`, which **drops every table**.

## 🧪 Tests

```bash
php artisan test
```

Feature tests cover every public page, the contact form (validation, storage, rate limit) and admin access per role. They run on an in-memory SQLite database.

## 🗂 Structure

```
├── app/
│   ├── Filament/Pages/            # Dashboard, Profile
│   ├── Filament/Resources/        # One admin resource per table
│   ├── Http/Controllers/          # Home, About, Service, Products, News, Contact
│   ├── Models/                    # Banner, Product, ProductImage, News, Message, SocialLink …
│   └── Providers/                 # Filament panel, shared view data, superadmin gate
├── database/
│   ├── migrations/                # Content tables + Spatie permission tables
│   └── seeders/                   # Demo content, roles, permissions, users
├── public/                        # Site CSS/JS and vendor libraries
├── resources/views/
│   ├── layouts/app.blade.php      # Page shell and meta tags
│   ├── components/                # Header, footer
│   └── pages/                     # home, about, services, products, news, contact
├── routes/web.php                 # Public routes
├── storage/app/public/            # Demo images
├── tests/Feature/                 # Pages, contact form, admin access
└── screenshots/                   # Images used in this README
```

## 🛠 Tech Stack

- ⚙️ **Backend:** Laravel 12, Filament 3 (Livewire), Spatie Laravel Permission
- 🎨 **Frontend:** Blade, Bootstrap 5, Bootstrap Icons, AOS, Swiper, GLightbox, Isotope, PureCounter, Vite
- 🗄️ **Database:** MySQL / MariaDB or SQLite
- 🧪 **Testing:** PHPUnit 11

## 🤝 Contributing

Ideas that would help:

- 🌐 multi-language content (Uzbek / Russian / English);
- 🔔 a Telegram notification for every new contact message;
- 🔗 slugs instead of numeric ids in product and news URLs;
- 📊 dashboard widgets for messages and news views.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit and push, then open a pull request.

## 📄 License

Released under the [MIT License](./LICENSE).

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
