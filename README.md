# Scalable E-commerce API (Daraz Clone - Electrical & Electricians)

This is a production-ready backend system built with Laravel 11, MySQL, and Sanctum.

## Core Features
1. **Product Management**: E-commerce products with stock and category (Fans, Bulbs, etc.).
2. **Worker Booking**: Electricians (Workers) can be booked for services.
3. **Role-Based Access Control**: Admin, Customer, and Worker roles with specific permissions.
4. **Order Management**: Multi-product orders with automated stock deduction.
5. **Real-time Queue processing**: Asynchronous order processing using Laravel Jobs.
6. **Caching**: Product listings are cached for performance.
7. **Secure API**: Sanctum for token-based authentication.
8. **Payment Integration**: Stripe interaction simulation.
9. **Admin Dashboard**: Aggregated statistics.

---

## Technical Stack
- **Framework**: Laravel 11 (Latest)
- **Database**: MySQL (currently configured with SQLite for ease of demo)
- **Authentication**: Sanctum (Token-based)
- **Architecture**: MVC + Service Layer Pattern
- **Payment**: Stripe Ready (Simulation)

---

## Setup Instructions

### 1. Requirements
- PHP 8.2+
- Composer
- SQLite (or MySQL)

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Config
Copy `.env.example` to `.env` and configure your database.
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Run Migrations & Seeders
```bash
php artisan migrate:fresh --seed
```

### 5. Start Queue Worker
```bash
php artisan queue:work
```

### 6. Run Server
```bash
php artisan serve
```

---

## API Endpoints (Quick Overview)

### Auth
- `POST /api/register`: Register a new user.
- `POST /api/login`: Login for token.
- `GET /api/profile`: Get logged-in user profile with roles.

### E-commerce
- `GET /api/products`: View all products (filterable).
- `POST /api/orders`: Place a new order (stock deduction).
- `GET /api/orders/{id}`: View order details.

### Local Electricians
- `GET /api/workers`: Browse available electricians by skill/location.
- `POST /api/bookings`: Book an electrician.
- `PATCH /api/bookings/{id}`: Accept/Reject/Complete bookings (Worker only).

### Admin
- `GET /api/admin/dashboard`: Sales and user statistics.
- `POST /api/products`: Add new products.

---

## Postman JSON Collection (Import this structure)

```json
{
	"info": {
		"name": "Daraz E-commerce & Electrician Booking API",
		"schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
	},
	"item": [
		{
			"name": "Authentication",
			"item": [
				{ "name": "Register", "request": { "method": "POST", "url": "http://127.0.0.1:8000/api/register", "body": { "mode": "json", "json": "{\"name\": \"John Doe\", \"email\": \"john@example.com\", \"password\": \"password123\", \"password_confirmation\": \"password123\", \"phone\": \"9876543210\", \"role\": \"customer\"}" } } },
				{ "name": "Login", "request": { "method": "POST", "url": "http://127.0.0.1:8000/api/login", "body": { "mode": "json", "json": "{\"email\": \"admin@daraz.com\", \"password\": \"password\"}" } } }
			]
		},
		{
			"name": "Products",
			"item": [
				{ "name": "List Products", "request": { "method": "GET", "url": "http://127.0.0.1:8000/api/products" } }
			]
		},
		{
			"name": "Orders",
			"item": [
				{ "name": "Place Order", "request": { "method": "POST", "url": "http://127.0.0.1:8000/api/orders", "header": [{ "key": "Authorization", "value": "Bearer {{TOKEN}}" }], "body": { "mode": "json", "json": "{\"items\": [{\"product_id\": 1, \"quantity\": 2}]}" } } }
			]
		}
	]
}
```
