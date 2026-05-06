# RESTful API Archive (Circa Feb 2026)

### 📌 Overview
Repository ini berisi kumpulan proyek latihan dan hasil yang saya kerjakan pada Februari 2026. Fokus utama dari proyek ini adalah pengembangan struktur backend menggunakan RESTful API.

### 🚀 Tech Stack
- **Framework:** Laravel 10/11
- **Database:** MySQL
- **Authentication:** Laravel Sanctum 
- **Architecture:** RESTful API with JSON Response

### 📂 Key Features & Learning Points
- Implementasi CRUD (Create, Read, Update, Delete) untuk manajemen data.
- Validasi data menggunakan Form Request.
- Penanganan relasi database (One-to-Many / Many-to-Many).
- Implementasi Bearer Token, Scope, RateLimit.

### 📝 Note
Proyek ini diarsipkan sebagai dokumentasi perjalanan belajar saya.
Pada proyek ini, autentikasi menggunakan **Bearer Token** yang dikirim melalui JSON response dan disimpan di sisi klien (**LocalStorage**). Saya menyadari bahwa metode ini memiliki risiko terhadap **XSS (Cross-Site Scripting)** karena data di LocalStorage dapat diakses oleh skrip JavaScript.
