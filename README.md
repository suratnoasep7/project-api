# Laravel 12 API Project

Project API menggunakan Laravel 12 dengan best practices dan arsitektur yang terstruktur.

## 🚀 Tech Stack

- **Laravel 12**: Framework PHP terbaru
- **MySQL**: Database relational
- **Sanctum**: API authentication
- **Swagger (L5-Swagger)**: API documentation
- **PHPUnit**: Testing framework

## 📋 Fitur

- ✅ Authentication (Register, Login, Logout)
- ✅ CRUD Product dengan filtering & search
- ✅ Form Request Validation yang terisolasi
- ✅ Service Layer untuk business logic
- ✅ Exception Handling yang konsisten
- ✅ API Documentation dengan Swagger
- ✅ Comprehensive Testing (Feature & Unit)
- ✅ Soft Deletes
- ✅ Database Transaction
- ✅ Factory & Seeder

## 🔧 Instalasi

```bash
# Clone repository
git clone <repository-url>
cd api-project

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Setup database
# Edit .env dengan kredensial database Anda

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Generate Swagger documentation
php artisan l5-swagger:generate

# Start development server
php artisan serve
```

## 📖 API Documentation

Setelah instalasi, akses dokumentasi Swagger di:
```
http://localhost:8000/api/documentation
```

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test
php artisan test --filter AuthTest
```

## 📁 Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── AuthController.php
│   │       └── ProductController.php
│   └── Requests/
│       ├── Auth/
│       │   ├── LoginRequest.php
│       │   └── RegisterRequest.php
│       └── Product/
│           ├── StoreProductRequest.php
│           └── UpdateProductRequest.php
├── Models/
│   ├── User.php
│   └── Product.php
├── Services/
│   ├── AuthService.php
│   └── ProductService.php
└── Exceptions/
    └── Handler.php

tests/
├── Feature/
│   ├── AuthTest.php
│   └── ProductTest.php
└── Unit/
    └── ProductServiceTest.php
```

## 🔐 Authentication

API ini menggunakan Laravel Sanctum untuk authentication. Untuk mengakses endpoint yang dilindungi:

1. Register atau Login untuk mendapatkan token
2. Gunakan token di header request:
   ```
   Authorization: Bearer {your-token}
   ```

## 📝 API Endpoints

### Authentication
- `POST /api/auth/register` - Register user baru
- `POST /api/auth/login` - Login
- `POST /api/auth/logout` - Logout (protected)
- `GET /api/auth/me` - Get user info (protected)

### Products
- `GET /api/products` - List products (protected)
- `POST /api/products` - Create product (protected)
- `GET /api/products/{id}` - Get product detail (protected)
- `PUT /api/products/{id}` - Update product (protected)
- `DELETE /api/products/{id}` - Delete product (protected)

## 🎯 Best Practices

### 1. Form Request Validation
Semua validasi menggunakan Form Request yang terisolasi:
```php
class StoreProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
```

### 2. Service Layer
Business logic terpisah di Service classes:
```php
class ProductService
{
    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            return Product::create($data);
        });
    }
}
```

### 3. Database Transaction
Semua operasi write menggunakan transaction untuk data integrity.

### 4. Testing
- Feature tests untuk API endpoints
- Unit tests untuk service layer
- Factory untuk test data generation

## 🔒 Security

- Password hashing dengan bcrypt
- CSRF protection (untuk web routes)
- Rate limiting
- SQL injection protection (Eloquent ORM)
- XSS protection

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📄 License

This project is open-sourced software licensed under the MIT license.
