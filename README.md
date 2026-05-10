Konfigurasi .env
Buka file .env dan sesuaikan pengaturan database serta Google OAuth:

Cuplikan kode
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=

# Google OAuth
GOOGLE_CLIENT_ID=your_client_id_here
GOOGLE_CLIENT_SECRET=your_client_secret_here
GOOGLE_REDIRECT_URI="${APP_URL}/api/google/callback"
4. Database & Roles
Bash
# Jalankan migrasi dan seeder (Role, Permission, & Admin User)
php artisan migrate --seed
🏗 Arsitektur Sistem & Alur Kerja
Sistem ini menggunakan Layered Architecture dengan pola Repository & Service Pattern. Berikut adalah penjelasan detail mengenai alurnya:

1. Controller Layer (The Entry Point)
Controller bertugas menerima request dari user (via API). Kami menggunakan Laravel 11 HasMiddleware untuk menjaga keamanan endpoint. Controller tidak mengandung logic bisnis; ia hanya memanggil Service yang sesuai.

2. Service Layer (The Brain)
Seluruh aturan bisnis (Business Rules) berada di sini.

Contoh Case: Saat pengajuan cuti, Service menghitung selisih hari menggunakan Carbon, mengecek sisa leave_quota pada User, dan memastikan integritas data menggunakan DB::transaction. Jika salah satu proses gagal, seluruh perubahan data dibatalkan (Rollback).

3. Repository Layer (The Data Gatekeeper)
Repository bertugas melakukan operasi CRUD ke database. Dengan layer ini, kode kita tidak bergantung langsung pada Eloquent. Jika suatu saat kita ingin berganti ke Query Builder atau Database lain, kita hanya perlu mengubah implementasi di layer ini.

4. Interface Layer (The Contract)
Setiap Service dan Repository memiliki Interface. Hal ini memungkinkan proses Dependency Injection di AppServiceProvider dan memungkinkan kita melakukan Unit Testing dengan teknik Mocking.

5. Security Architecture (RBAC)
Menggunakan Spatie Laravel-Permission.

Roles: admin, employee.

Flow: User login via Google -> Mendapatkan Sanctum Token -> Request ke API -> Middleware mengecek Role/Permission -> Response.




Publish Postman
https://documenter.getpostman.com/view/27927133/2sBXqNmdx1
