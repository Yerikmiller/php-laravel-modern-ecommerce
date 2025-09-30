# Modern E-commerce Platform

A full-featured e-commerce platform built with Laravel and React, featuring a modern, responsive design and robust functionality.

## 🚀 Features

- **Frontend**: Built with React for a dynamic user experience
- **Backend**: Powered by Laravel for robust API functionality
- **Authentication**: Complete user authentication system
- **Responsive Design**: Works on all devices
- **Modern UI**: Clean and intuitive user interface

## 🛠 Prerequisites

- PHP >= 8.1
- Node.js >= 16.0
- Composer
- MySQL/PostgreSQL/SQLite
- NPM or Yarn

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone [your-repository-url]
   cd php-laravel-modern-ecommerce
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup**
   - Create a new database
   - Update `.env` with your database credentials
   ```bash
   php artisan migrate --seed
   ```

6. **Build Assets**
   ```bash
   npm run build
   # or for development
   # npm run dev
   ```

## 🚦 Running the Application

1. **Start the Laravel development server**
   ```bash
   php artisan serve
   ```

2. **Start the Vite development server** (in a new terminal)
   ```bash
   npm run dev
   ```

3. Visit `http://localhost:8000` in your browser

## 🧪 Testing

```bash
php artisan test
```

## 📂 Project Structure

- `app/` - Backend PHP code
- `resources/`
  - `js/` - React components and frontend code
  - `views/` - Blade templates
- `routes/` - Application routes
- `database/` - Migrations and seeders
- `public/` - Publicly accessible files

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- [Laravel](https://laravel.com/)
- [React](https://reactjs.org/)
- [Vite](https://vitejs.dev/)
- [Breeze](https://laravel.com/docs/starter-kits#laravel-breeze)
