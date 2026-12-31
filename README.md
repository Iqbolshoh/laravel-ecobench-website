# 🏢 Sam Ecobench — Laravel Business Website

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3-F59E0B?style=flat-square&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Spatie Permission](https://img.shields.io/badge/Spatie-Permission-1F2937?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**Sam Ecobench** is a company website built with **Laravel 12** and a **Filament 3** admin panel. Visitors get a clean, responsive public site: a home page with a hero slider, an about page with live counters, services, a filterable product catalogue, news articles and a contact form. Behind it sits an admin panel where every text, image, product, article and contact detail on the site can be edited, with **roles and permissions** for the people who manage it.

![Sam Ecobench home page](./screenshots/home.jpg)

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

### 🌍 Public website

- 🏠 **Home** — hero slider with banners, three feature cards, the "about" block and a services overview.
- ℹ️ **About** — company story with a bullet list and animated statistics counters.
- 🛠️ **Services** — service cards plus a "skills" section with progress bars.
- 🛍️ **Products** — catalogue with an instant category filter (Isotope) and a detail page per product with an image slider.
- 📰 **News** — paginated articles, a "Latest news" sidebar and a view counter on every article.
- ✉️ **Contact** — address, e-mail and phone cards, an embedded Google Map and a validated contact form; messages are saved to the database.
- 🔗 **Contact details from the database** — the top bar, footer and contact page read the e-mail, phone and social links from the `social_links` table, so changing them in the admin updates the whole site.
- 📱 **Responsive** — Bootstrap 5 layout with a mobile menu, AOS scroll animations and Swiper sliders.
- 🔎 **SEO basics** — per-page titles and descriptions, Open Graph and Twitter card meta tags.

### 🛠️ Admin panel (`/admin`)

- 📝 **Content management** — CRUD for banners, features, about blocks and their bullet points, statistics, services, service sections and social links.
- 🛍️ **Products and categories** — products with a price, category, rich-text description and several images.
- 📰 **News** — articles with a rich-text editor and an image.
- 📥 **Message inbox** — messages from the contact form with read/unread status and an unread counter in the sidebar.
- 🔐 **Roles and permissions** — `superadmin` gets everything; `manager` is view-only by default. Permissions use the `resource.action` format (`news.view`, `product.edit`…) via Spatie Permission.
- 👤 **Profile and sessions** — edit your own profile and see or revoke active sessions.

## 👀 Screenshots

| Home | About |
| :---: | :---: |
| ![Home](./screenshots/home.jpg) | ![About](./screenshots/about.jpg) |
| **Services** | **Products (category filter)** |
| ![Services](./screenshots/services.jpg) | ![Products](./screenshots/products.jpg) |
| **Product details** | **News** |
| ![Product details](./screenshots/product-details.jpg) | ![News](./screenshots/news.jpg) |
| **News article** | **Contact (message sent)** |
| ![News article](./screenshots/news-article.jpg) | ![Contact](./screenshots/contact.jpg) |

<details>
<summary>🖼️ Full home page</summary>

![Full home page](./screenshots/home-full.jpg)

</details>

### 📱 Mobile

| Home | Menu | Products | Product | Contact |
| :---: | :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.jpg" alt="Mobile home" width="160"> | <img src="./screenshots/mobile-menu.jpg" alt="Mobile menu" width="160"> | <img src="./screenshots/mobile-products.jpg" alt="Mobile products" width="160"> | <img src="./screenshots/mobile-product.jpg" alt="Mobile product" width="160"> | <img src="./screenshots/mobile-contact.jpg" alt="Mobile contact" width="160"> |

### 🛠️ Admin panel

| Login | Dashboard |
| :---: | :---: |
| ![Admin login](./screenshots/admin-login.jpg) | ![Admin dashboard](./screenshots/admin-dashboard.jpg) |
| **Products** | **Edit product** |
| ![Admin products](./screenshots/admin-products.jpg) | ![Edit product](./screenshots/admin-product-edit.jpg) |
| **Edit news article** | **Contact messages** |
| ![Edit news](./screenshots/admin-news-edit.jpg) | ![Messages](./screenshots/admin-messages.jpg) |
| **Role permissions** | |
| ![Role permissions](./screenshots/admin-role-permissions.jpg) | |

## 🧭 How to Use

1. Open the site and browse **Home → About → Services → News → Products → Contact**.
2. On **Products**, click a category (App, Product, Branding, Book) to filter the grid, then **Read More** for the details page.
3. On **Contact**, fill in name, e-mail, subject and message and press **Send Message** — the message lands in the admin inbox.
4. Go to **`/admin/login`** and sign in with a demo account:

   | Email | Password | Role |
   | --- | --- | --- |
   | `admin@iqbolshoh.uz` | `IQBOLSHOH` | Super Admin — full access |
   | `manager@iqbolshoh.uz` | `IQBOLSHOH` | Manager — view-only |

   > These accounts come from `RolePermissionSeeder` for local demos only. Change the passwords before putting the site online.

5. Edit any banner, product, article or social link — the public pages change immediately.
6. Under **Roles**, choose which permissions a role has; under **Users**, create staff accounts and give them a role.

### Public routes

| Method | URL | Page |
| --- | --- | --- |
| GET | `/` | Home |
| GET | `/about` | About |
| GET | `/services` | Services |
| GET | `/products` | Product catalogue |
| GET | `/products/{id}` | Product details |
| GET | `/news` | News list (paginated) |
| GET | `/news/{id}` | News article |
| GET | `/contact` | Contact page |
| POST | `/send_message` | Save a contact message |

## 🛠️ Getting Started

### Requirements

- PHP **8.2 – 8.4** with `pdo_mysql` (or `pdo_sqlite`), `intl`, `gd`, `mbstring`, `zip`
- Composer
- Node.js 18+ and npm (to build the Vite assets — the pages need `public/build`)
- MySQL / MariaDB, or SQLite for a quick start

> The committed `composer.lock` was resolved for PHP up to 8.4. On a newer PHP run `composer update` once.

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/sam-ecobench.uz.git
cd sam-ecobench.uz
```

### 2️⃣ Install dependencies

```bash
composer install
npm install
npm run build
```

### 3️⃣ Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

The default `.env` uses MySQL with the database `business_website` — create it and set `DB_USERNAME` / `DB_PASSWORD`. For SQLite instead:

```env
DB_CONNECTION=sqlite
# remove or comment out DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

```bash
touch database/database.sqlite   # only for SQLite
```

### 4️⃣ Create the tables with demo content

```bash
php artisan migrate --seed
php artisan storage:link
```

The seeders fill every section (banners, products with images, news, services, statistics, social links, demo messages) and create the two demo accounts. The demo images live in `storage/app/public`, so `storage:link` is required.

### 5️⃣ Run it

```bash
php artisan serve
```

Open <http://localhost:8000> for the site and <http://localhost:8000/admin> for the admin panel.

### ⚡ One-command setup (optional)

`optimizer.sh` installs Composer and npm dependencies (without dev packages), builds the assets, rebuilds Laravel's caches and can start the dev server:

```bash
bash optimizer.sh
```

> ⚠️ If you answer **yes** to the database question it runs `migrate:fresh`, which **drops every table**. Answer **no** on a site with real data.

## 📂 Project Structure

```
sam-ecobench.uz/
├── app/
│   ├── Filament/
│   │   ├── Pages/                 # Dashboard, Profile
│   │   └── Resources/             # One admin resource per table (Products, News, Roles, Users…)
│   ├── Http/Controllers/          # Home, About, Service, Products, News, Contact
│   ├── Models/                    # Banner, Product, ProductImage, News, Message, SocialLink…
│   └── Providers/
│       ├── Filament/AdminPanelProvider.php   # /admin panel setup
│       └── ViewServiceProvider.php           # Shares social links with every page
├── database/
│   ├── migrations/                # Content tables + Spatie permission tables
│   └── seeders/                   # Demo content, roles, permissions and users
├── public/
│   ├── css/, js/                  # Site styles and scripts
│   └── vendor/                    # Bootstrap, AOS, Swiper, GLightbox, Isotope, PureCounter
├── resources/views/
│   ├── layouts/app.blade.php      # Page shell and meta tags
│   ├── components/                # header, footer
│   ├── pages/                     # home, about, services, products, news, contact
│   └── filament/pages/            # Custom admin pages
├── routes/web.php                 # Public routes
├── storage/app/public/            # Demo images (banners, products, news…)
├── screenshots/                   # Images used in this README
└── optimizer.sh                   # Setup and cache helper
```

## 🖥 Technologies Used

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-F59E0B?style=for-the-badge&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4E56A6?style=for-the-badge&logo=livewire&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=for-the-badge&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)

- **Backend:** Laravel 12, Filament 3 (Livewire), Spatie Laravel Permission
- **Frontend:** Blade, Bootstrap 5, Bootstrap Icons, AOS, Swiper, GLightbox, Isotope, PureCounter
- **Database:** MySQL / MariaDB or SQLite

## 🤝 Contributing

Contributions are welcome! Some ideas:

- multi-language content (Uzbek / Russian / English) for every section;
- an e-mail or Telegram notification when a new contact message arrives;
- spam protection (rate limit or honeypot) on the contact form;
- slugs instead of numeric ids in product and news URLs;
- dashboard widgets with message and news-view statistics;
- feature tests for the public pages and the contact form.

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
