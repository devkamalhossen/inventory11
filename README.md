## ✅ Installation Guide

This project can be run in two ways:

- **Option 1 (Recommended)**: Using Docker – Ensures consistent environment and easier setup.
- **Option 2**: Without Docker – For users who already have PHP 8.2, Composer, Node.js, and MySQL installed locally.

---

## 🚀 Option 1: Run with Docker (Recommended)

### ✅ Requirements

- Docker
- Docker Compose

### 🛠 Steps

1. **Clone or unzip the project:**
   ```bash
   git clone https://github.com/devkamalhossen/inventory11
   cd inventory11
   ```

2. **Copy the `.env.example` to `.env` and update DB credentials if needed:**
   ```bash
   cp .env.example .env
   ```

3. **Start Docker containers:**
   ```bash
   docker-compose up -d --build
   ```

4. **Enter the app container to run artisan commands:**
   ```bash
   docker exec -it pos_app bash
   ```

5. **Run migrations and seeders (inside container):**
   ```bash
   php artisan migrate --seed
   ```

6. **Generate application key (inside container):**
   ```bash
   php artisan key:generate
   ```

7. **Access the app in your browser:**
   - App: [http://localhost:8080](http://localhost:8080)
   - phpMyAdmin: [http://localhost:8082](http://localhost:8082)
     - Host: `pos_database`
     - Username: `pos`
     - Password: `pos`

---

## 🧑‍💻 Option 2: Manual Installation (No Docker)

### ✅ Requirements

- PHP >= 8.2
- Composer
- MySQL
- Node.js & npm

### 🛠 Steps

1. **Unzip the project and go to the project folder:**
   ```bash
   cd your-project
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install JS dependencies and compile assets:**
   ```bash
   npm install
   npm run build
   ```

4. **Copy `.env.example` and configure:**
   ```bash
   cp .env.example .env
   ```

5. **Set your `.env` database values:**

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pos
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run Laravel setup commands:**
   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   ```

7. **Serve the app:**
   ```bash
   php artisan serve
   ```

8. **Visit:** [http://localhost:8000](http://localhost:8000)

---

## 🧾 Admin Login (If applicable)

```
Email: admin@gmail.com
Password: 12345678
```


---

## 🛠 Developer Notes

- The Docker setup includes:
  - Laravel App (PHP 8.2 + Composer + Node)
  - MySQL 8
  - Nginx (Serving public directory)
  - phpMyAdmin for DB GUI access
- Frontend build is handled with `npm run build`
- Environment and storage permissions handled within Docker container startup


