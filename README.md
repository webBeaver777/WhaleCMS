# WhaleCMS

Универсальная CMS-платформа, построенная на Laravel, для создания адаптивных административных панелей и управления данными через REST API.

## 🚀 Стек технологий

- **PHP 8.3**, **Laravel 12**
- **Vue 3 + Inertia.js (опционально)**
- **Tailwind CSS / shadcn**
- **MySQL / PostgreSQL**
- **REST API**
- **Filament Admin (по желанию)**
- **Docker-ready**
- **Role-based Access Control (RBAC)**
- **CI/CD**

## 🧩 Основной функционал

- 🔐 Авторизация, роли и разрешения
- 📄 CRUD-управление сущностями через веб или API
- 🛠 Подключаемые модули и конфигурация через UI
- 📊 Дашборды и отчёты
- 🌍 Многоязычность (i18n)
- 🔌 API-интеграции

## ⚙️ Установка

```bash
git clone https://github.com/webBeaver777/WhaleCMS.git
cd WhaleCMS
cp .env.example .env

composer install
php artisan key:generate
php artisan migrate --seed

php artisan serve
