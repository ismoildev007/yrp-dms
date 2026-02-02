# Debt Management System

Telegram bot va Web admin panel orqali qarzlarni boshqarish tizimi.

## Texnologiyalar

- **Backend**: Laravel 12
- **Database**: PostgreSQL (yoki SQLite development uchun)
- **Telegram Bot**: Telegram Bot API
- **Frontend**: Blade Templates (Orchid dizayni)

## Xususiyatlar

### Telegram Bot
- ✅ Mijoz qo'shish
- ✅ Mijoz qidirish (ism/telefon)
- ✅ Qarz qo'shish
- ✅ To'lov qabul qilish
- ✅ Qarzni o'zgartirish (kalkulyator bilan)
- ✅ Qarzorlar ro'yxati
- ✅ Tarix ko'rish

### Web Admin Panel
- ✅ Admin autentifikatsiya
- 🔄 Mijozlar ro'yxati (qidiruv bilan)
- 🔄 Mijoz detallari va tarix
- 🔄 Qarz boshqaruvi
- 🔄 Kalkulyator widget
- 🔄 Orchid-style responsive UI

### Kalkulyator
- `+500` - qarz qo'shish
- `-200` - to'lov qilish
- `=1000` - qarzni o'zgartirish

## O'rnatish

### 1. Loyihani klonlash

```bash
cd /home/ismoil/Documents/YRP-Market/debt-management-system
```

### 2. Dependencies o'rnatish

```bash
composer install
```

### 3. Environment sozlash

`.env` faylini yarating va quyidagilarni sozlang:

```env
APP_NAME="Debt Management"
APP_URL=http://localhost:8000

# Database (PostgreSQL)
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=debt_management
DB_USERNAME=postgres
DB_PASSWORD=your_password

# Yoki SQLite (development uchun)
# DB_CONNECTION=sqlite

# Telegram Bot
TELEGRAM_BOT_TOKEN=your_bot_token_here

# Cache (file yoki database)
CACHE_STORE=file
SESSION_DRIVER=file
```

### 4. Database yaratish

PostgreSQL uchun:
```bash
createdb debt_management
```

SQLite uchun:
```bash
touch database/database.sqlite
```

### 5. Migratsiya va Seeder

```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

**Default Admin:**
- Telegram ID: `123456789` (o'zingiznikiga o'zgartiring)
- Password: `password`

### 6. Telegram Bot sozlash

1. [@BotFather](https://t.me/BotFather) orqali bot yarating
2. Bot tokenni `.env` fayliga qo'shing
3. Webhook o'rnating:

```bash
php artisan tinker
```

```php
$botService = app(\App\Services\TelegramBotService::class);
$botService->setWebhook('https://yourdomain.com/api/telegram/webhook');
```

### 7. Serverni ishga tushirish

```bash
php artisan serve
```

## Arxitektura

### Service Layer Pattern

```
Controller → Service → Model
         ↓
    Form Request (Validation)
         ↓
    Resource (Response)
```

### Asosiy Komponentlar

#### Models
- `Admin` - Adminlar
- `Customer` - Mijozlar
- `DebtHistory` - Qarzlar tarixi

#### Services
- `CustomerService` - Mijozlar bilan ishlash
- `DebtService` - Qarzlar bilan ishlash
- `CalculatorService` - Kalkulyator logikasi
- `TelegramBotService` - Bot API bilan ishlash

#### Controllers
- `Web/CustomerController` - Mijozlar CRUD
- `Web/DebtController` - Qarz operatsiyalari
- `Web/DashboardController` - Dashboard
- `Web/AuthController` - Autentifikatsiya
- `Bot/TelegramBotController` - Telegram bot webhook

## Database Schema

### admins
- id, name, telegram_id (unique), phone, password

### customers
- id, name, phone (unique), current_debt, created_by, timestamps, soft_deletes

### debt_histories
- id, customer_id, previous_amount, new_amount, change_amount, action_type, description, changed_by, created_at

## API Endpoints

### Web Routes (auth middleware)
```
GET  /                          - Dashboard
GET  /customers                 - Mijozlar ro'yxati
GET  /customers/{id}            - Mijoz detallari
POST /customers                 - Yangi mijoz
PUT  /customers/{id}            - Mijozni yangilash
POST /customers/{id}/debt/add   - Qarz qo'shish
POST /customers/{id}/debt/update - Qarzni o'zgartirish
POST /customers/{id}/debt/payment - To'lov
```

### Bot Webhook
```
POST /api/telegram/webhook      - Telegram webhook
```

## Telegram Bot Commands

- `/start` - Botni ishga tushirish
- Inline keyboards orqali barcha funksiyalar

## Development

### Testlar yozish

```bash
php artisan make:test CustomerTest
php artisan test
```

### Code Style

```bash
./vendor/bin/pint
```

## Production Deployment

1. `.env` faylida `APP_ENV=production` va `APP_DEBUG=false`
2. Database optimizatsiya: `php artisan optimize`
3. Config cache: `php artisan config:cache`
4. Route cache: `php artisan route:cache`
5. Telegram webhook sozlash
6. Queue worker ishga tushirish (agar kerak bo'lsa)

## Xavfsizlik

- ✅ CSRF protection
- ✅ Input validation (Form Requests)
- ✅ SQL injection protection (Eloquent ORM)
- ✅ XSS protection (Blade escaping)
- ✅ Password hashing
- ✅ Admin-only access

## Muallif

Senior Laravel Developer

## Litsenziya

MIT
