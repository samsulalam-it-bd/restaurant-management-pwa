# 🍽️ Modern Restaurant Management System & PWA

A full-stack solution for restaurant management featuring a robust Laravel API and a high-performance Vue.js PWA (Progressive Web App) for customers and administrators.

---

## 🚀 Features

### 🛒 Customer Interface (PWA)
- **Menu Browsing**: Dynamic categories and product listings.
- **Advanced Cart System**: Seamless order management with coupon support.
- **Order Tracking**: Real-time updates on order status.
- **Multilingual Support**: Arabic and English translations included.
- **Responsive Design**: Optimized for mobile, tablet, and desktop.

### 🛡️ Admin Dashboard
- **Real-time Analytics**: Sales data and order statistics.
- **Product Management**: CRUD for products, categories, and combos.
- **Slider Management**: Dynamic promotional sliders with direct links.
- **Order Management**: Process and track incoming orders.
- **Staff Control**: Manage administrative access.

---

## 🏗️ Tech Stack

- **Backend**: [Laravel 11](https://laravel.com) (PHP 8.2+)
- **Frontend**: [Vue.js 3](https://vuejs.org), [Vite](https://vitejs.dev), [Tailwind CSS](https://tailwindcss.com)
- **State Management**: [Pinia](https://pinia.vuejs.org)
- **Real-time**: Firebase Cloud Messaging (FCM)
- **Database**: MySQL / MariaDB

---

## 🛠️ Installation

### 1. Backend Setup (Laravel)
```bash
# Clone the repository
git clone <your-repo-url>
cd Restaurant

# Install PHP dependencies
composer install

# Configure environment
cp .env.example .env
php artisan key:generate

# Run migrations and seeders
php artisan migrate --seed
```

### 2. Frontend Setup (Vue.js)
```bash
cd frontend

# Install Node dependencies
npm install

# Build for development
npm run dev
```

---

## 🔑 Environment Variables

Make sure to configure the following in your `.env` file:
- `DB_DATABASE`: Your database name.
- `FIREBASE_SERVER_KEY`: For admin notifications.
- `APP_URL`: Your backend API URL.

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
