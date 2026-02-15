# API Authentication & Authorization Guide

## Sistem Keamanan API

Implementasi sistem autentikasi dengan session token dan role-based authorization untuk keamanan API.

---

## Fitur Keamanan

### 1. **Session Token Authentication**
- Token berbasis SHA-256 hash
- Token berlaku selama 30 hari
- Automatic token expiration check
- Track IP address dan user agent per token
- Last used timestamp tracking

### 2. **Role-Based Authorization**
Terdapat 3 role yang tersedia:
- `admin` - Administrator dengan akses penuh
- `user` - User regular dengan akses chat
- `viewer` - Viewer dengan akses read-only

### 3. **User Status Management**
- Users dapat diaktifkan/dinonaktifkan
- Status diverifikasi setiap request
- Logout otomatis untuk user tidak aktif

---

## Endpoints

### PUBLIC ENDPOINTS (Tanpa autentikasi)

#### Health Check
```
GET /api/health
```

#### Register User
```
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}

Response (201):
{
  "success": true,
  "message": "User berhasil didaftarkan",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user"
  }
}
```

#### Login & Get Token
```
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response (200):
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "user"
    },
    "token": "random_token_string_here",
    "expires_at": "2026-02-28T10:30:00Z"
  }
}
```

---

### PROTECTED ENDPOINTS (Memerlukan Bearer Token)

Tambahkan header pada semua protected request:
```
Authorization: Bearer {token}
```

#### Get Current User Info
```
GET /api/auth/me
Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user",
    "is_active": true
  }
}
```

#### Refresh Token
```
POST /api/auth/refresh
Authorization: Bearer {old_token}

Response (200):
{
  "success": true,
  "message": "Token berhasil di-refresh",
  "data": {
    "token": "new_token_string_here",
    "expires_at": "2026-02-28T10:30:00Z"
  }
}
```

#### Logout
```
POST /api/auth/logout
Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "message": "Logout berhasil"
}
```

---

### CHAT ENDPOINTS (user|admin roles)

#### Send Chat Message
```
POST /api/chat
Authorization: Bearer {token}
Content-Type: application/json

{
  "message": "Halo, bagaimana kabarmu?",
  "session_id": "optional-session-id",
  "model": "llama-3.3-70b-versatile",
  "temperature": 0.7,
  "max_tokens": 8000,
  "api_key": "optional-groq-api-key"
}

Response (200):
{
  "success": true,
  "data": {
    "response": "Halo! Aku baik-baik saja...",
    "usage": {...}
  },
  "timestamp": "2026-01-29T10:30:00Z"
}
```

#### Stream Chat Response
```
POST /api/chat/stream
Authorization: Bearer {token}
Content-Type: application/json

{
  "message": "Halo",
  "session_id": "optional-session-id"
}

Response (200):
Content-Type: text/event-stream

data: {"content": "Halo"}
data: {"content": "! "}
data: {"content": "Aku"}
...
data: [DONE]
```

#### Get Available Models
```
GET /api/chat/models
Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "data": [
    {
      "id": "llama-3.3-70b-versatile",
      "name": "Llama 3.3 70B"
    },
    ...
  ]
}
```

#### Get Chat History
```
POST /api/chat/history
Authorization: Bearer {token}
Content-Type: application/json

{
  "session_id": "optional-session-id",
  "limit": 20
}

Response (200):
{
  "success": true,
  "data": [...]
}
```

#### Clear Chat History
```
DELETE /api/chat/history
Authorization: Bearer {token}
Content-Type: application/json

{
  "session_id": "optional-session-id"
}

Response (200):
{
  "success": true,
  "message": "History cleared"
}
```

---

### ADMIN ENDPOINTS (admin role only)

#### List All Users
```
GET /api/admin/users
Authorization: Bearer {admin_token}

Response (200):
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "user",
        "is_active": true,
        "created_at": "2026-01-29T10:30:00Z"
      }
    ],
    "pagination": {...}
  }
}
```

#### Update User Role
```
PATCH /api/admin/users/{id}/role
Authorization: Bearer {admin_token}
Content-Type: application/json

{
  "role": "admin|user|viewer"
}

Response (200):
{
  "success": true,
  "message": "Role user berhasil diperbarui",
  "data": {
    "id": 1,
    "name": "John Doe",
    "role": "admin"
  }
}
```

#### Update User Status
```
PATCH /api/admin/users/{id}/status
Authorization: Bearer {admin_token}
Content-Type: application/json

{
  "is_active": true|false
}

Response (200):
{
  "success": true,
  "message": "Status user berhasil diperbarui",
  "data": {
    "id": 1,
    "name": "John Doe",
    "is_active": true
  }
}
```

---

## Error Responses

### Unauthorized (401)
```json
{
  "success": false,
  "message": "Token tidak ditemukan"
}
```

### Forbidden (403)
```json
{
  "success": false,
  "message": "Akses ditolak. Role tidak sesuai."
}
```

### Validation Error (422)
```json
{
  "success": false,
  "message": "Validasi gagal",
  "errors": {
    "email": ["Email sudah terdaftar"]
  }
}
```

### Server Error (500)
```json
{
  "success": false,
  "message": "Gagal memproses request",
  "error": "Error details"
}
```

---

## Setup & Instalasi

### 1. Jalankan migrations
```bash
php artisan migrate
```

### 2. Buat Admin User (Optional)
```bash
php artisan tinker
```

```php
$user = App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password123'),
    'role' => 'admin',
    'is_active' => true
]);
```

---

## Testing dengan cURL

### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123"
  }'
```

### Access Protected Endpoint
```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Send Chat
```bash
curl -X POST http://localhost:8000/api/chat \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "message": "Halo!",
    "model": "llama-3.3-70b-versatile"
  }'
```

---

## Security Best Practices

1. **Token Management**
   - Simpan token secara aman di client
   - Jangan expose token di logs atau error messages
   - Gunakan HTTPS untuk semua komunikasi

2. **Password Security**
   - Passwords harus minimal 8 karakter
   - Use strong hashing (Laravel default: Bcrypt)

3. **Session Management**
   - Tokens auto-expire setelah 30 hari
   - Track user agent dan IP address
   - Invalidate token saat logout

4. **Rate Limiting**
   - Implement rate limiting untuk login endpoints
   - Monitor suspicious activities

5. **CORS Configuration**
   - Configure CORS properly di middleware
   - Whitelist trusted domains

---

## Database Structure

### users table
```
id, name, email, password, role, is_active, email_verified_at, remember_token, created_at, updated_at
```

### user_tokens table
```
id, user_id, token, ip_address, user_agent, last_used_at, expires_at, created_at, updated_at
```

---

## Troubleshooting

### Token expired
- Response akan return 401 dengan pesan "Token sudah kadaluarsa"
- User harus login ulang atau gunakan refresh endpoint

### User inactive
- Response akan return 403 dengan pesan "User tidak aktif"
- Admin harus mengaktifkan user terlebih dahulu

### Invalid role
- Response akan return 403 dengan pesan "Akses ditolak. Role tidak sesuai."
- Pastikan user memiliki role yang tepat

---

**Last Updated:** January 29, 2026
