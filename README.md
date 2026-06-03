# Hôtel Neptune

Site web de réservation pour l'Hôtel Neptune (PHP, MySQL).

## Prérequis

- PHP 8+ (`pdo_mysql`, `gd`, `zlib`)
- MySQL ou MariaDB
- [Composer](https://getcomposer.org/)

## Installation

```bash
composer install
mysql -u root < includes/init_db.sql
# Colonnes équipements (si base déjà créée) :
mysql -u root < includes/migrate_rooms_equipment.sql
```

Configurer la base dans `includes/db/Dao.php` si besoin (`DB_HOST`, `DB_NAME`, `DB_LOGIN`, `DB_PASSWORD`).

## Lancer en local

```bash
php -S localhost:8000
```

Puis ouvrir [http://localhost:8000/public/](http://localhost:8000/public/)

## Structure

- `public/` — pages publiques (accueil, assets)
- `includes/` — pages applicatives (chambres, réservation, compte)
- `admin/` — interface administration
- `includes/db/` — accès données (DAO)
