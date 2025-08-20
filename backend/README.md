# E-Commerce Backend API

A robust Laravel-based e-commerce backend API with authentication, product management, cart functionality, and order processing.

## Features

- **User Authentication**: Register, login, logout with Laravel Sanctum
- **Product Management**: CRUD operations for products with categories
- **Category Management**: Organize products into categories
- **Shopping Cart**: Add, update, remove items from cart
- **Order Management**: Place orders and track order status
- **RESTful API**: Clean, well-structured API endpoints
- **Database Seeding**: Sample data for testing

## Requirements

- PHP 8.2+
- Laravel 12
- MySQL/PostgreSQL
- Composer

## Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy environment file:
   ```bash
   cp .env.example .env
   ```

4. Configure your database in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerce
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Run migrations and seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```

7. Start the development server:
   ```bash
   php artisan serve
   ```

## API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout (authenticated)
- `GET /api/user` - Get current user (authenticated)

### Products
- `GET /api/products` - List all products
- `GET /api/products/{id}` - Get product details
- `POST /api/products` - Create product (admin)
- `PUT /api/products/{id}` - Update product (admin)
- `DELETE /api/products/{id}` - Delete product (admin)

### Categories
- `GET /api/categories` - List all categories
- `GET /api/categories/{id}` - Get category details
- `POST /api/categories` - Create category (admin)
- `PUT /api/categories/{id}` - Update category (admin)
- `DELETE /api/categories/{id}` - Delete category (admin)

### Cart
- `GET /api/cart` - Get cart items (authenticated)
- `POST /api/cart/add` - Add item to cart (authenticated)
- `PUT /api/cart/{id}` - Update cart item quantity (authenticated)
- `DELETE /api/cart/{id}` - Remove item from cart (authenticated)
- `DELETE /api/cart` - Clear cart (authenticated)

### Orders
- `GET /api/orders` - List user orders (authenticated)
- `POST /api/orders` - Place order (authenticated)
- `GET /api/orders/{id}` - Get order details (authenticated)
- `PUT /api/orders/{id}/status` - Update order status (authenticated)

## Database Structure

- **users**: User accounts and authentication
- **categories**: Product categories
- **products**: Product information
- **cart_items**: Shopping cart items
- **orders**: Customer orders
- **order_items**: Individual items in orders

## Sample Data

The application comes with sample data including:
- 4 product categories (Electronics, Clothing, Books, Home & Garden)
- 7 sample products across different categories

## Testing

Test the API endpoints using tools like:
- Postman
- Insomnia
- cURL

## Security

- API authentication using Laravel Sanctum
- Input validation and sanitization
- CSRF protection
- Rate limiting (can be configured)

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
