# Talerøret på SDU

## Krav

- PHP 8.3 eller nyere
- Composer
- Laravel 13
- Docker Desktop med Docker Compose

## Lokal opstart

```bash
composer install
cp .env.example .env
php artisan key:generate
docker compose up -d --wait db
php artisan migrate
php artisan serve
```

Åbn den lokale adresse, som Artisan viser. Laravel kører på din Mac og forbinder til MySQL-containeren på `127.0.0.1:3306`. Compose gemmer databasedata i et navngivet volume, så data bliver bevaret, når containeren stoppes.

Hvis Docker starter langsomt, så vent på at `docker compose ps` viser databasen som `healthy`, og kør derefter migrationen. Stop databasen med `docker compose down`. Det sletter ikke data-volumet.

## Indhold og visuel identitet

- `resources/views/home.blade.php` — indhold og struktur
- `public/css/taleroeret.css` — farver, typografi og responsivt layout
- `public/css/fakulteter.css` — fakulteternes separate farver og sideudtryk
- `public/images/taleroeret-round.png` — det runde logo

Fakultetssiderne ligger i `resources/views/faculties/`, bruger det fælles layout i `resources/views/layouts/faculty.blade.php` og routes gennem `app/Http/Controllers/FacultyController.php`.

Billedfeltet på forsiden er et bevidst markeret sted til et rigtigt foto fra Talerøret/SDU. Udskift det med et foto, I selv har rettigheder til.
