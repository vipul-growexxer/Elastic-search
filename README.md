# Laravel + Elasticsearch Demo (PHP 7.4, Composer 1, Laravel 8, MySQL 5.7)

## Setup

1. Clone this repo and run:

   ```bash
   docker-compose up -d
   ```

2. Enter the app container and install dependencies:

   ```bash
   docker-compose exec app composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```

3. Setup Elasticsearch index and seed data:

   ```bash
   bash scripts/setup_elastic.sh
   ```

4. Open in browser:
   - Laravel: [http://localhost](http://localhost)
   - Kibana: [http://localhost:5601](http://localhost:5601)
   - Elasticsearch: [http://localhost:9200](http://localhost:9200)
