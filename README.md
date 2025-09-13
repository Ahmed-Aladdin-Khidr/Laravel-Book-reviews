# Book Review System

A Laravel-based book review application that allows users to browse books, read reviews, and submit their own ratings and reviews.

## Features

- **Book Management**: Browse and view detailed information about books
- **Review System**: Read and submit reviews with star ratings (1-5)
- **Advanced Filtering**: Find books by popularity, rating, and time periods
- **Performance Optimizations**: Caching system for improved response times
- **Rate Limiting**: Protection against spam and abuse

## Technical Implementation

### Models & Database

- **Books**: Stores book information (title, author)
- **Reviews**: Stores user reviews with text and star ratings
- **Relationships**: One-to-many relationship between books and reviews

### Eloquent Features Used

- Custom query scopes for filtering books
- Eager loading with constraints
- Aggregation methods for statistics
- Date range filtering

### Performance Optimizations

- Query result caching
- Cache invalidation on model updates
- Efficient database queries with proper indexing

### UI Components

- Custom Blade component for star ratings
- Responsive design for all pages
- User-friendly review submission form

## Installation

1. Clone the repository
   ```
   git clone https://github.com/Ahmed-Aladdin-Khidr/Laravel-Book-reviews.git
   ```

2. Install dependencies
   ```
   composer install
   npm install
   ```

3. Set up environment file
   ```
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure database in .env file
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=book_review
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Run migrations and seeders
   ```
   php artisan migrate
   php artisan db:seed
   ```

6. Start the development server
   ```
   php artisan serve
   ```

## Usage

- Visit `/books` to browse all books
- Use filters to find popular or highly-rated books
- Click on a book to see details and reviews
- Submit your own review using the "Add Review" button

## Learning Outcomes

This project demonstrates:

1. **Eloquent Relationships**: Implementing and utilizing model relationships
2. **Query Optimization**: Using eager loading and query scopes
3. **Caching Strategies**: Implementing efficient caching with proper invalidation
4. **Rate Limiting**: Protecting against abuse with custom rate limiters
5. **Blade Components**: Creating reusable UI components
6. **Resource Controllers**: Organizing code with RESTful controllers
7. **Validation**: Implementing proper input validation

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).