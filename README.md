# VALENIA

Sistem antrean Poliklinik Politeknik Negeri Malang: pendaftaran pasien, nomor antrean per poli, pemanggilan, pencatatan hasil pemeriksaan, portal pasien, dan rekap kunjungan bulanan. PHP 8.5 native, PostgreSQL 18.6, Caddy, Docker Compose.

## Menjalankan aplikasi (Docker)

Prasyarat: Docker dengan Docker Compose dan Node.js untuk build CSS.

```bash
cd apps
npm install
npm run css:build
cp .env.example .env
# ubah DB_PASSWORD, SEED_ADMIN_PASSWORD, SEED_NURSE_PASSWORD di .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php database/migrate.php up
docker compose exec app php database/seed.php
```

Aplikasi berjalan di `http://localhost:8080`. Untuk produksi, gunakan `apps/docker-compose.production.yaml` dan variabel lingkungan yang dijelaskan di `apps/README.md`. Detail struktur, opsi tanpa Docker, migrasi, dan perintah pengujian ada di `apps/README.md`.

## Akun uji

| Peran | Nama pengguna | Cara masuk |
| --- | --- | --- |
| Administrator | `admin` | `/login` |
| Perawat/petugas | `perawat` | `/login` |
| Pasien | tanpa akun | `/form` untuk mendaftar dan `/form-riwayat` untuk portal |

Kata sandi awal ditetapkan lewat variabel `SEED_ADMIN_PASSWORD` dan `SEED_NURSE_PASSWORD`; nilai di `.env.example` adalah placeholder yang harus diganti. Jangan menaruh kata sandi, kunci API, atau berkas `.env` di repositori.

## Pengujian

```bash
cd apps
RUN_DB_TESTS=1 php vendor/bin/phpunit
```

Suite memerlukan basis data `valenia_test` yang sudah dimigrasi dan di-seed; petunjuk lengkap ada di `apps/README.md`.

## Struktur repositori

```text
apps/       aplikasi web (rute, tampilan, library, migrasi, uji)
logbook/    template dan keluaran logbook mingguan
tests/      uji skrip otomasi Notion dan logbook
.github/    workflow sinkronisasi Notion dan ekspor logbook
```

## Lisensi

Apache License 2.0, lihat `LICENSE`.
