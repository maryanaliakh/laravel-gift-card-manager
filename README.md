# Gift Card Manager

Laravel application for managing gift cards.

The application includes authentication and full CRUD functionality for gift cards — creating, viewing, editing and deleting cards. It also includes form validation and pagination.
## Technologies

* PHP 8.3+
* Laravel
* MySQL
* Blade
* CSS
* Vite
* Docker

## Running with Docker

Clone the repository:

```bash
git clone https://github.com/YOUR_USERNAME/laravel-gift-card-manager.git
cd laravel-gift-card-manager
```

Create the Docker environment file:

```bash
cp .env.docker.example .env.docker
```

Build and start the containers:

```bash
docker compose up --build
```

Run database migrations:

```bash
docker compose exec app php artisan migrate
```

The application will be available at:

```text
http://localhost:8000
```

To stop the application:

```bash
docker compose down
```
