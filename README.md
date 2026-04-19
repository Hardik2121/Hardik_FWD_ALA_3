# Advanced Shop

A modern PHP-based e-commerce platform with user authentication, shopping cart functionality, and admin panel.

## Features

- **User Authentication**: Login and registration system with role-based access (admin/customer)
- **Product Catalog**: Browse products with images, descriptions, and prices
- **Shopping Cart**: Add/remove products from cart with session management
- **Admin Panel**: Manage products (add, edit, delete) and view users
- **Responsive Design**: Clean, modern UI with CSS styling
- **Database Integration**: MySQL database with automatic table creation
- **Image Upload**: Support for product images with file upload functionality

## Technologies Used

- **Backend**: PHP 7.0+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (via XAMPP)
- **Session Management**: PHP Sessions

## Installation

### Prerequisites

- XAMPP (or any Apache + MySQL server)
- PHP 7.0 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Clone/Download the project**:
   ```bash
   # Place the project files in your web server directory
   # For XAMPP, this is typically: C:\xampp\htdocs\
   ```

2. **Start XAMPP**:
   - Start Apache and MySQL services from XAMPP Control Panel

3. **Database Setup**:
   - The database and tables are created automatically when you first access the site
   - Default database name: `advanced_shop`
   - Default admin credentials: `admin` / `admin123`

4. **Access the Application**:
   - Open your browser and go to: `http://localhost/advanced_shop/`

## Usage

### For Customers

1. **Browse Products**: View the product catalog on the homepage
2. **Register/Login**: Create an account or login to access cart functionality
3. **Add to Cart**: Click "Add to Cart" on any product
4. **View Cart**: Access your cart to see items and proceed to checkout
5. **Checkout**: Complete your purchase (checkout functionality implemented)

### For Admins

1. **Login**: Use admin credentials (admin/admin123)
2. **Access Admin Panel**: Click "Admin Panel" in the navigation
3. **Manage Products**: Add, edit, or delete products
4. **View Users**: See registered users and their roles

## File Structure

```
advanced_shop/
├── index.php          # Main product catalog page
├── login.php          # User login page
├── register.php       # User registration page
├── cart.php           # Shopping cart page
├── checkout.php       # Checkout page
├── add_cart.php       # Add product to cart handler
├── admin.php          # Admin panel
├── db.php             # Database connection and setup
├── style.css          # Main stylesheet
├── database.sql       # Database schema and sample data
├── uploads/           # Directory for uploaded product images
└── README.md          # This file
```

## Database Schema

### Users Table
- `id`: Primary key
- `username`: Unique username
- `password`: Hashed password
- `role`: User role (admin/customer)
- `created_at`: Registration timestamp

### Products Table
- `id`: Primary key
- `name`: Product name
- `price`: Product price (decimal)
- `description`: Product description
- `image_url`: Product image URL/path
- `created_at`: Product creation timestamp

## Security Features

- Password hashing using PHP's password_hash()
- SQL injection prevention with prepared statements
- XSS protection with htmlspecialchars()
- Session-based authentication
- Role-based access control

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.

## Support

For issues or questions, please check the code comments or create an issue in the repository.