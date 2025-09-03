# Informasi Aplikasi Test Laravel

---

## Instalasi

- Clone repository
```bash
git clone https://github.com/refkinscallv/test_laravel.git ./
```
- Instal Dependensi
```bash
composer install
```
- Setup aplikasi (konfigurasi file .env, generate key Laravel dan migration database)
```bash
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh
```
- Jalankan aplikasi
```bash
php artisan serve
```
---

## Library Tambahan

### PHP
- fakerphp/faker (untuk generate random/fake data)

### Frontend
- Tailwindcss@4
- daisyUI@5
- DataTables@2
- jQuer@3
- Axios@1
