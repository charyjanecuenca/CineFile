# CineFile

CineFile is a premium personal movie and series watchlist application. Track what you've watched, rate your favorites, and organize your media library in one place.

![CineFile Hero](https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1200&auto=format&fit=crop)

## 🌟 Features

- **Personal Watchlist**: Add movies and series you've watched or plan to watch.
- **Advanced Filtering**: Filter your list by status (Watchlist/Watched) or type (Movie/Series).
- **Search & Sort**: Quickly find titles with the built-in search and sort by date or rating.
- **Ratings & Reviews**: Rate titles and write personal reviews to remember what you liked.
- **Poster Integration**: Keep your list visual with poster URLs.
- **Secure Authentication**: Built-in user registration and login system.
- **Responsive Design**: Modern, premium UI that works on all devices.

## 🛠️ Tech Stack

- **Backend**: [Laravel 9](https://laravel.com/) (PHP ^8.0.2)
- **Frontend**: 
    - [Tailwind CSS](https://tailwindcss.com/)
    - [Bootstrap 5](https://getbootstrap.com/)
    - [Alpine.js](https://alpinejs.dev/)
    - [Vite](https://vitejs.dev/)
- **Authentication**: [Laravel Breeze](https://laravel.com/docs/9.x/starter-kits#laravel-breeze)
- **Database**: PostgreSQL (preferred) / MySQL / SQLite

## 🚀 Getting Started

### Prerequisites

- PHP ^8.0.2
- Composer
- Node.js & NPM
- A database (PostgreSQL, MySQL, or SQLite)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/cinefile.git
   cd cinefile
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install NPM dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   Copy the example environment file and configure your database settings:
   ```bash
   cp .env.example .env
   ```
   *Edit `.env` and set your `DB_*` credentials.*

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Run Migrations**
   ```bash
   php artisan migrate
   ```

7. **Build Assets**
   ```bash
   npm run build
   ```

8. **Start the Server**
   ```bash
   php artisan serve
   ```

## 🧪 Running Tests

CineFile includes a suite of feature and unit tests to ensure stability.

```bash
php artisan test
```

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). CineFile specific code is also licensed under MIT.
