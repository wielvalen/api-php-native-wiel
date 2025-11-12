# API PHP Native - Wiel

REST API PHP Native untuk Praktikum Pemrograman Jaringan

## 🚀 Quick Start

### Persyaratan
- PHP >= 8.1
- MySQL/MariaDB
- Composer

### Instalasi

1. **Clone repository**
   ```bash
   git clone <repository-url>
   cd api-php-native-wiel
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Setup database**
   - Import database schema dari file SQL
   - Konfigurasi database di `config/env.php`

4. **Jalankan server**
   ```bash
   composer run serve
   # atau
   php -S localhost:8000 -t public
   ```

## 📁 Struktur Project

```
api-php-native-wiel/
├── config/                 # Konfigurasi aplikasi
│   └── env.php            # Environment configuration
├── public/                # Public directory (entry point)
│   ├── index.php          # Main application file
│   └── .htaccess          # Apache configuration
├── src/                   # Source code
│   ├── config/            # Database configuration
│   ├── controllers/       # API controllers
│   ├── Helpers/           # Helper classes
│   ├── Middlewares/       # Authentication & CORS
│   ├── repositories/      # Data access layer
│   └── Validation/        # Input validation
├── storage/               # File storage
│   └── ratelimit/         # Rate limiting data
├── uploads/               # User uploaded files
├── API PHP Native.postman_collection.json  # Postman collection
├── api-contract.php       # API documentation
├── composer.json          # Dependencies
└── README.md             # Documentation
```

## 🔐 Authentication

API menggunakan JWT (JSON Web Token) untuk authentication.

### Login
```http
POST /api/v1/auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password123"
}
```

### Menggunakan Token
```http
Authorization: Bearer {your-jwt-token}
```

## 📚 API Endpoints

### Authentication
- `POST /api/v1/auth/login` - User login

### Users Management
- `GET /api/v1/users` - List users
- `GET /api/v1/users/{id}` - Get user by ID
- `POST /api/v1/users` - Create new user
- `PUT /api/v1/users/{id}` - Update user
- `DELETE /api/v1/users/{id}` - Delete user

### File Upload
- `POST /api/v1/upload` - Upload file
- `GET /api/v1/uploads` - List uploaded files

### System
- `GET /api/v1/health` - Health check

## 🧪 Testing

### Menggunakan Postman
1. Import `API PHP Native.postman_collection.json`
2. Setup environment variables
3. Test endpoints

### Manual Testing
```bash
# Health check
curl http://localhost:8000/api/v1/health

# Login
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password123"}'
```

## 🔧 Development

### Menambah Endpoint Baru
1. Buat controller di `src/controllers/`
2. Tambahkan route di `public/index.php`
3. Update dokumentasi di `api-contract.php`

### Database Migration
- Update schema di database
- Pastikan konfigurasi di `config/env.php` benar

## 📝 Environment Configuration

Edit `config/env.php` untuk konfigurasi:

```php
return [
    'db' => [
        'dsn' => 'mysql:host=127.0.0.1;dbname=your_db;charset=utf8mb4',
        'user' => 'your_username',
        'pass' => 'your_password'
    ],
    'app' => [
        'jwt_secret' => 'your-secret-key',
        'base_url' => 'http://localhost/api-php-native-wiel/public'
    ]
];
```

## 🤝 Contributing

1. Fork repository
2. Buat branch fitur baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## 📄 License

MIT License - lihat file LICENSE untuk detail

## 👨‍💻 Author

Wiel - ciavalen172@gmail.com

---

**Praktikum Pemrograman Jaringan**