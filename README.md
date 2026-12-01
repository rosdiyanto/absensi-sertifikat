# Sistem Absensi Workshop & Generator Sertifikat Digital

Modul web berbasis PHP untuk pencatatan absensi workshop serta layanan Python untuk pembuatan sertifikat digital secara otomatis, dikemas lengkap menggunakan Docker.

---

## Konfigurasi Environment (`.env`)

Pastikan file `.env` sudah tersedia di direktori utama dengan isi dummy/contoh berikut:

```env
DB_HOST=db         # Mengarah ke nama service MySQL di docker-compose.yml (Docker DNS internal)
DB_NAME=db_dummy
DB_USER=dummy_user
DB_PASS=dummy_password123

DB_PORT=3308
WEB_PORT=8085
API_PORT=8092 

PYTHON_API_URL=http://python-sertifikat:8000/generate-sertifikat/

SIMASN_API_KEY=dummy_api_key_xxxxxxxxxxxxxxxxxxxxxx
SIMASN_API_URL=https://simasn.subang.go.id/simasn/umum_api/cek_nip
```

---

## Cara Instalasi ke Docker

1. Buka terminal pada direktori proyek.
2. Jalankan perintah Docker Compose untuk membangun dan menjalankan container (PHP web absensi workshop, MySQL database, dan Python API generator sertifikat):
   ```bash
   docker compose up -d --build
   ```
3. Akses aplikasi web absensi workshop melalui browser di:
   ```text
   http://localhost:8085
   ```
4. **Remote Database Info (Akses dari luar Docker / Host):**
   Database MySQL di dalam container juga diekspos ke komputer host (lokal) sehingga dapat diremote menggunakan aplikasi client seperti DBeaver, HeidiSQL, Navicat, atau phpMyAdmin:
   - **Host / IP**: `localhost` (atau IP server VPS Anda)
   - **Port**: `3308` (sesuaikan dengan nilai `DB_PORT` di `.env`)
   - **Database**: `db_dummy` (sesuaikan dengan `DB_NAME` di `.env`)
   - **Username**: `dummy_user` (sesuaikan dengan `DB_USER` di `.env`)
   - **Password**: `dummy_password123` (sesuaikan dengan `DB_PASS` di `.env`)

5. **Perintah Docker Compose Lainnya:**
   - Menghentikan container:
     ```bash
     docker compose down
     ```
   - Reset total container beserta volume database:
     ```bash
     docker compose down -v
     ```
   - Bersih total (container, volume, image, & orphaned containers):
     ```bash
     docker compose down -v --rmi all --remove-orphans
     ```
