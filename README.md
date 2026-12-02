# FWS × FÉM

## Helyi telepítés Laravel Saillel

A telepítéshez futó Docker és Docker Compose, valamint a Composer-függőségek első telepítéséhez PHP 8.5 és Composer szükséges. A Node.js és az npm a Sail konténerben fut. Windowson a parancsokat WSL2-ben futtasd.

1. A projekt gyökérkönyvtárában készítsd el a helyi konfigurációt és telepítsd a PHP-függőségeket.

   ```bash
   cp .env.example .env
   composer install
   ```

   Meglévő telepítésnél tartsd meg a saját `.env` fájlodat. Az új `.env` fájlban állítsd be az alkalmazás portját, hogy egyezzen az `APP_URL` értékével.

   ```dotenv
   APP_PORT=8000
   APP_URL=http://localhost:8000
   ```

   Ha a gépen a 3306-os port már foglalt, állítsd be a `FORWARD_DB_PORT=3307` értéket. A konténerek továbbra is a `mysql:3306` címen érik el az adatbázist, ezért a `DB_HOST` és a `DB_PORT` maradjon a mintafájlban szereplő értéken.

2. Építsd meg a Sail image-et, indítsd el a szolgáltatásokat, majd készítsd elő az alkalmazást.

   ```bash
   ./vendor/bin/sail build
   ./vendor/bin/sail up -d
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan storage:link
   ./vendor/bin/sail artisan migrate --seed
   ```

   A `key:generate` és a teljes seedelés az első telepítéshez kell. A seeder létrehozza az adminfiókot, a kezdőlap hero tartalmát és a referenciaprojekteket a képeikkel együtt. A háttérfeladatokat feldolgozó worker a Saillel együtt indul.

3. Telepítsd a frontendfüggőségeket, majd készítsd el a Vite buildet.

   ```bash
   ./vendor/bin/sail npm ci
   ./vendor/bin/sail npm run build
   ```

   Fejlesztéshez futtasd a `./vendor/bin/sail npm run dev -- --host 0.0.0.0` parancsot egy külön terminálban.

### Kezdőlap és adminfelület

- **Kezdőlap** – http://localhost:8000
- **Filament admin** – http://localhost:8000/admin
- **Helyi adminbelépés** – `admin@example.com` / `123456789`

A fenti belépés a helyi fejlesztői adatbázishoz készült.

A worker naplóját a `./vendor/bin/sail logs -f queue` paranccsal követheted. A konténereket a `./vendor/bin/sail stop` állítja le.
