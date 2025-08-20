# Bhebha E-Commerce Platform

A full-stack e-commerce solution built with Laravel backend and React frontend.

## 🚀 Features

- **User Authentication**: Secure user registration, login, and logout
- **Product Management**: Complete CRUD operations for products and categories
- **Shopping Cart**: Add, update, and remove items from cart
- **Order Management**: Place orders and track order status
- **Responsive Design**: Mobile-first design with Tailwind CSS
- **RESTful API**: Clean, well-structured API endpoints
- **Real-time Updates**: Live cart and order updates

## 🏗️ Architecture

- **Backend**: Laravel 12 with MySQL database
- **Frontend**: React 18 with TypeScript and Tailwind CSS
- **Authentication**: Laravel Sanctum for API authentication
- **Database**: MySQL with comprehensive migrations and seeders

## 📁 Project Structure

```
bhebha_business/
├── backend/                 # Laravel API backend
│   ├── app/
│   │   ├── Http/Controllers/Api/  # API controllers
│   │   ├── Models/                # Eloquent models
│   │   └── Http/Middleware/       # Custom middleware
│   ├── database/
│   │   ├── migrations/            # Database migrations
│   │   └── seeders/               # Database seeders
│   ├── routes/
│   │   └── api.php                # API routes
│   └── README.md                  # Backend documentation
├── frontend/                # React frontend
│   ├── src/
│   │   ├── components/            # Reusable components
│   │   ├── pages/                 # Page components
│   │   ├── contexts/              # React contexts
│   │   ├── services/              # API services
│   │   └── types/                 # TypeScript types
│   └── README.md                  # Frontend documentation
└── README.md               # This file
```

## 🛠️ Prerequisites

- **Backend**: PHP 8.2+, Composer, MySQL
- **Frontend**: Node.js 16+, npm/yarn
- **Database**: MySQL 8.0+

## 🚀 Quick Start

### 1. Clone the Repository
```bash
git clone <repository-url>
cd bhebha_business
```

### 2. Backend Setup
```bash
cd backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Generate application key
php artisan key:generate

# Run migrations and seeders
php artisan migrate:fresh --seed

# Start development server
php artisan serve
```

### 3. Frontend Setup
```bash
cd frontend

# Install dependencies
npm install

# Create environment file
echo "REACT_APP_API_URL=http://localhost:8000/api" > .env

# Start development server
npm start
```

### 4. Access the Application
- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8000/api

## 📚 API Documentation

### Authentication Endpoints
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout (authenticated)
- `GET /api/user` - Get current user (authenticated)

### Product Endpoints
- `GET /api/products` - List all products
- `GET /api/products/{id}` - Get product details
- `POST /api/products` - Create product (admin)
- `PUT /api/products/{id}` - Update product (admin)
- `DELETE /api/products/{id}` - Delete product (admin)

### Category Endpoints
- `GET /api/categories` - List all categories
- `GET /api/categories/{id}` - Get category details
- `POST /api/categories` - Create category (admin)
- `PUT /api/categories/{id}` - Update category (admin)
- `DELETE /api/categories/{id}` - Delete category (admin)

### Cart Endpoints
- `GET /api/cart` - Get cart items (authenticated)
- `POST /api/cart/add` - Add item to cart (authenticated)
- `PUT /api/cart/{id}` - Update cart item quantity (authenticated)
- `DELETE /api/cart/{id}` - Remove item from cart (authenticated)
- `DELETE /api/cart` - Clear cart (authenticated)

### Order Endpoints
- `GET /api/orders` - List user orders (authenticated)
- `POST /api/orders` - Place order (authenticated)
- `GET /api/orders/{id}` - Get order details (authenticated)
- `PUT /api/orders/{id}/status` - Update order status (authenticated)

## 🗄️ Database Schema

- **users**: User accounts and authentication
- **categories**: Product categories
- **products**: Product information
- **cart_items**: Shopping cart items
- **orders**: Customer orders
- **order_items**: Individual items in orders

## 🔐 Authentication

The application uses Laravel Sanctum for API authentication:

1. User registers/logs in via `/api/register` or `/api/login`
2. Returns a Bearer token
3. Include token in subsequent requests: `Authorization: Bearer {token}`
4. Protected routes require valid token

## 🎨 Frontend Features

- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **TypeScript**: Full type safety and better development experience
- **Context API**: State management for authentication and cart
- **Protected Routes**: Route protection for authenticated users
- **Form Validation**: Client-side and server-side validation
- **Error Handling**: Comprehensive error handling and user feedback

## 🧪 Testing

### Backend Testing
```bash
cd backend
php artisan test
```

### Frontend Testing
```bash
cd frontend
npm test
```

## 📦 Sample Data

The application comes with sample data including:
- 4 product categories (Electronics, Clothing, Books, Home & Garden)
- 7 sample products across different categories
- Test user account (email: test@example.com)

## 🔧 Configuration

### Backend Configuration
- Database settings in `.env`
- CORS configuration for frontend access
- File upload settings for product images

### Frontend Configuration
- API endpoint configuration
- Environment variables for different environments

## 🚀 Deployment

### Backend Deployment
1. Configure production database
2. Set production environment variables
3. Run `php artisan config:cache`
4. Deploy to your hosting provider

### Frontend Deployment
1. Build production version: `npm run build`
2. Deploy `build` folder to your hosting provider
3. Configure API endpoint for production

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 Support

For support and questions:
- Check the documentation in each directory
- Review existing issues
- Create a new issue with detailed information

## 🙏 Acknowledgments

- Laravel team for the excellent framework
- React team for the frontend library
- Tailwind CSS team for the utility-first CSS framework
- All contributors and supporters

---

**Happy coding! 🎉**
