# Informacioni sistem proizvodnje i prodaje meda

Semestralni projekat za predmet **Uvod u softversko inženjerstvo** (Laravel, SQLite, Breeze, Blueprint, PHPUnit/Artisan testovi i GitHub Actions CI).

## Sadržaj sistema
- **Model podataka (3NF)**: `users`, `honey_batches`, `products`, `orders`, `order_items`
- **Glavni slučajevi upotrebe**:
  - `UC-01`: Kreiranje porudžbine uz proveru zaliha, obračun i transakciju (`OrderService`)
  - `UC-02`: Evidentiranje šarže meda i generisanje proizvoda (`HoneyProductionService`)
  - `UC-03`: Promena statusa porudžbine i vraćanje zaliha pri otkazivanju
- **UI**: Breeze autentifikacija i osnovni Blade pregledi (`/honey-batches`, `/products`, `/orders`)

## Pokretanje lokalno
```bash
git clone https://github.com/ahelc9123it-max/med-sistem /tmp/med-sistem
composer install
cp .env.example .env
php artisan key:generate
npm ci && npm run build
php artisan migrate:fresh --seed
php artisan serve

Demo nalozi (seed podaci)
Pčelar: pcelar@med.rs / password
Kupac: kupac@med.rs / password
