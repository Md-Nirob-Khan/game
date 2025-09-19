# Super Ace Style Slot Game

A complete Laravel-based slot machine game with admin panel, user authentication, and real-time gameplay.

## Features

### 🎰 Game Features
- **5-Reel Slot Machine** with configurable symbols (A, K, Q, J, 10, 9, 8, 7)
- **Real-time Spinning** with animated reels
- **Win Calculation** based on symbol combinations
- **Multiplier System** for consecutive wins
- **Bonus Spins** for special combinations
- **Responsive Design** for desktop and mobile

### 👥 User Management
- **Phone-based Authentication** (Bangladesh format: 01XXXXXXXXX or +8801XXXXXXXXX)
- **JWT Token Authentication** for secure API access
- **User Registration & Login**
- **Balance Management** with transaction history
- **Role-based Access** (Admin/Player)

### 🛡️ Admin Panel
- **User Management** - View all users and their balances
- **Game Statistics** - Total users, spins, bets, wins, house edge
- **Transaction History** - Complete audit trail
- **Game Settings** - Configure reels, symbols, and payouts
- **Balance Adjustment** - Add/subtract user balances
- **Real-time Monitoring** - Recent spins and activity

### 🔒 Security Features
- **Password Hashing** using bcrypt
- **JWT Token Authentication**
- **Input Validation** and sanitization
- **SQL Injection Protection**
- **XSS Protection**
- **Rate Limiting** on authentication
- **Admin-only Access** for sensitive operations

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- SQLite (or MySQL/PostgreSQL)
- Node.js (for frontend assets)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd super-ace-slot
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed --class=GameSettingsSeeder
   ```

5. **Start the server**
   ```bash
   php artisan serve
   ```

6. **Access the application**
   - Game Interface: `http://localhost:8000`
   - Admin Panel: `http://localhost:8000/admin`

## Default Credentials

### Admin User
- **Phone:** 01700000000
- **Password:** admin123

### Test Player
- **Phone:** 01711111111
- **Password:** player123
- **Balance:** $1000.00

## API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `POST /api/refresh` - Refresh JWT token
- `GET /api/me` - Get current user

### Game
- `POST /api/spin` - Spin the slot machine
- `GET /api/spins` - Get user's spin history
- `GET /api/transactions` - Get user's transaction history
- `GET /api/game-settings` - Get game configuration
- `GET /api/user-profile` - Get user profile and balance

### Admin (Requires Admin Role)
- `GET /api/admin/users` - Get all users
- `GET /api/admin/spins` - Get all spins
- `GET /api/admin/transactions` - Get all transactions
- `POST /api/admin/adjust-balance` - Adjust user balance
- `POST /api/admin/game-settings` - Update game settings
- `GET /api/admin/stats` - Get game statistics
- `POST /api/admin/create-admin` - Create new admin user

## Game Rules

### Symbols and Payouts
- **A (Ace):** 3x = 50x, 4x = 100x, 5x = 500x
- **K (King):** 3x = 30x, 4x = 60x, 5x = 300x
- **Q (Queen):** 3x = 20x, 4x = 40x, 5x = 200x
- **J (Jack):** 3x = 15x, 4x = 30x, 5x = 150x
- **10:** 3x = 10x, 4x = 20x, 5x = 100x
- **9:** 3x = 8x, 4x = 16x, 5x = 80x
- **8:** 3x = 5x, 4x = 10x, 5x = 50x
- **7:** 3x = 3x, 4x = 6x, 5x = 30x

### Multipliers
- **5 of a kind:** 5x multiplier
- **4 of a kind:** 2x multiplier
- **3 of a kind:** 1.5x multiplier
- **Less than 3:** 1x multiplier

### Bonus Features
- **All symbols same:** Triggers bonus spin
- **Cascading wins:** Multiplier increases with consecutive wins

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User's name (optional)
- `phone_number` - Unique phone number
- `password` - Hashed password
- `role` - 'admin' or 'player'
- `balance` - Current balance
- `created_at`, `updated_at` - Timestamps

### Spins Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `bet_amount` - Amount wagered
- `spin_result` - JSON array of symbols
- `win_amount` - Amount won
- `multiplier` - Win multiplier
- `is_bonus` - Boolean for bonus spins
- `created_at` - Timestamp

### Transactions Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `type` - 'bet', 'win', 'admin_adjustment', 'deposit', 'withdrawal'
- `amount` - Transaction amount
- `balance_after` - Balance after transaction
- `note` - Optional note
- `created_at` - Timestamp

### Settings Table
- `id` - Primary key
- `key` - Setting key
- `value` - JSON value
- `description` - Setting description
- `created_at`, `updated_at` - Timestamps

## Configuration

### Game Settings
The game can be configured through the admin panel or by updating the settings table:

- **reels:** Number of reels (3-10)
- **symbols:** Array of available symbols
- **payouts:** Payout multipliers for each symbol combination

### JWT Configuration
JWT settings are configured in `config/jwt.php`:
- Token expiration time
- Secret key
- Algorithm

## Security Considerations

1. **Password Security:** All passwords are hashed using bcrypt
2. **Token Security:** JWT tokens are used for API authentication
3. **Input Validation:** All inputs are validated and sanitized
4. **SQL Injection:** Eloquent ORM prevents SQL injection
5. **XSS Protection:** Output is properly escaped
6. **Rate Limiting:** Login attempts are rate-limited
7. **Admin Access:** Admin functions require proper authentication

## Performance

- **Database Indexing:** Proper indexes on frequently queried columns
- **Pagination:** All list endpoints support pagination
- **Caching:** Settings are cached for better performance
- **Optimized Queries:** Efficient database queries with proper relationships

## Testing

### Manual Testing
1. Register a new user
2. Login with credentials
3. Place bets and spin
4. Check transaction history
5. Test admin functions

### API Testing
Use tools like Postman or curl to test API endpoints:

```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"phone_number":"01711111111","password":"player123"}'

# Spin
curl -X POST http://localhost:8000/api/spin \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"bet_amount":10}'
```

## Deployment

### Production Setup
1. Set up a web server (Apache/Nginx)
2. Configure SSL certificates
3. Set up database (MySQL/PostgreSQL)
4. Configure environment variables
5. Run migrations and seeders
6. Set up monitoring and logging

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password
JWT_SECRET=your-jwt-secret
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions, please contact the development team or create an issue in the repository.

---

**Note:** This is a demo application. For production use, ensure proper security measures, compliance with local gambling laws, and thorough testing.