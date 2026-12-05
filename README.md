# Talerøret på SDU

Laravel-kildekoden til Talerørets hjemmeside. Siden er bygget som en let, responsiv præsentationsside med mærkesager, kontakt og plads til egne campusbilleder.

## Krav

- PHP 8.3 eller nyere
- Composer
- Laravel 13

## Lokal opstart

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Åbn den lokale adresse, som Artisan viser. Siden bruger ikke database endnu; formularer og indhold kan udvides, når Talerøret beslutter hvilke funktioner, der skal være redigerbare.

## Indhold og visuel identitet

- `resources/views/home.blade.php` — indhold og struktur
- `public/css/taleroeret.css` — farver, typografi og responsivt layout
- `public/images/taleroeret-round.png` — det runde logo

Billedfeltet på forsiden er et bevidst markeret sted til et rigtigt foto fra Talerøret/SDU. Udskift det med et foto, I selv har rettigheder til.
