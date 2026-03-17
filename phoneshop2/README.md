# 📱 PhoneShop v2 — Bootstrap Edition

Fully recoded PhoneShop using Bootstrap 5 + FontAwesome. Every page is self-contained with inline CSS — no path issues.

## 🚀 Setup

1. Copy `phoneshop2/` → `C:\xampp\htdocs\phoneshop2\`
2. Start Apache + MySQL in XAMPP
3. phpMyAdmin → Import → `database.sql` → Go
4. Visit: `http://localhost/phoneshop2/`

## 🔐 Admin Login

URL: `http://localhost/phoneshop2/admin/login.php`
- Username: `admin`
- Password: `admin123`

## 📁 Pages

| Page | URL |
|------|-----|
| Home | `/phoneshop2/index.php` |
| Products | `/phoneshop2/pages/products.php` |
| Contact | `/phoneshop2/pages/contact.php` |
| Admin Login | `/phoneshop2/admin/login.php` |
| Admin Dashboard | `/phoneshop2/admin/dashboard.php` |
| Products Mgmt | `/phoneshop2/admin/products.php` |
| Add/Edit Product | `/phoneshop2/admin/add_product.php` |
| Orders | `/phoneshop2/admin/orders.php` |
| Messages | `/phoneshop2/admin/messages.php` |

## ✨ What Changed

- **Bootstrap 5** for all layout and components
- **FontAwesome 6** for all icons  
- **PDO** instead of mysqli for database
- **Self-contained pages** — no header/footer includes, no CSS path issues
- **CDN links** — Bootstrap and FontAwesome load from internet (no local files needed)
- Fully responsive navbar, cards, tables
- Sidebar admin panel with badge counters
