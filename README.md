<<<<<<< HEAD
# Virtual Escape Room Game 🎮

A full-stack interactive web-based escape room game featuring multiple puzzle rooms, real-time leaderboard, and competitive gameplay.

![Game Version](https://img.shields.io/badge/version-1.0.1-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4+-purple.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-yellow.svg)

## 🎯 Overview

An immersive escape room experience where players solve puzzles, collect items, and race against time to escape. The game features a competitive leaderboard system, user authentication, and dynamic puzzle mechanics that challenge players' problem-solving skills.

## ✨ Features

- **Multi-Room Puzzle System**: Navigate through different rooms with unique puzzles and challenges
- **User Authentication**: Secure registration and login system with session management
- **Real-Time Leaderboard**: AJAX-powered live leaderboard displaying top players
- **Inventory Management**: Collect and use items to solve puzzles
- **Timer-Based Scoring**: Race against the clock with your completion time tracked
- **Guest Mode**: Play without signing in (scores not saved)
- **Audio/Visual Effects**: Immersive sound effects and visual feedback
- **Responsive Design**: Works across different screen sizes
- **Smart Score Tracking**: Only updates leaderboard when you beat your previous best time

## 🛠️ Technology Stack

### Frontend
- **HTML5** - Structure and semantic markup
- **CSS3** - Styling, animations, and responsive design
- **JavaScript (ES6)** - Game logic, DOM manipulation, and interactivity
- **jQuery** - AJAX requests and simplified DOM operations

### Backend
- **PHP** - Server-side logic and API endpoints
- **MySQL** - Relational database for user data and scores
- **AJAX** - Asynchronous data communication

### Database Structure
- `users` table - Stores user credentials and registration data
- `leaderboard` table - Tracks player scores and completion times

## 📋 Prerequisites

Before running this project, make sure you have:

- **XAMPP**, **WAMP**, or **MAMP** (or any local server with PHP and MySQL)
- **PHP 7.4+**
- **MySQL 5.7+**
- Modern web browser (Chrome, Firefox, Edge, Safari)

## 🚀 Installation & Setup

### 1. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/escape-room-game.git
cd escape-room-game
```

### 2. Set Up Local Server
- Install and start XAMPP/WAMP/MAMP
- Copy the project folder to your web server's root directory:
  - XAMPP: `htdocs/`
  - WAMP: `www/`
  - MAMP: `htdocs/`

### 3. Database Setup
1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Create a new database named `escape_room`
3. Import the database:
   - Click on the `escape_room` database
   - Go to the **Import** tab
   - Choose the `escape_room.sql` file from the project root
   - Click **Go** to import

### 4. Configure Database Connection
The database configuration is already set in `BackEnd/config.php`:
```php
$servername = "localhost";
$username = "root";
$password = "";
$database = "escape_room";
```
Modify these values if your local server uses different credentials.

### 5. Launch the Game
Open your browser and navigate to:
```
http://localhost/MohamadAlayli_Project1/indexPage/index.php
```

## 🎮 How to Play

1. **Sign In / Register**: Create an account or play as a guest
2. **Read the Story**: Follow the narrative introduction
3. **Solve Puzzles**: Click on objects in the room to interact
4. **Manage Inventory**: Collect items and use them strategically
5. **Beat the Clock**: Complete the escape as fast as possible
6. **Check Leaderboard**: See how you rank against other players

## 📁 Project Structure

```
MohamadAlayli_Project1/
├── BackEnd/                    # Server-side PHP scripts
│   ├── config.php             # Database configuration
│   ├── login.php              # User login handler
│   ├── register.php           # User registration handler
│   ├── logout.php             # Session logout
│   ├── submit_score.php       # Score submission endpoint
│   ├── fetch_leaderboard.php  # Leaderboard data API
│   └── user_status.php        # User session status
├── indexPage/                  # Main landing page
│   ├── index.php              # Home page
│   ├── style.css              # Home page styles
│   └── script.js              # Home page interactions
├── signinPage/                 # Authentication pages
│   ├── log.php                # Login/register interface
│   ├── log.css                # Authentication styles
│   └── log.js                 # Form validation
├── Room1/                      # First escape room
│   ├── room1.php              # Room 1 game page
│   ├── room1.js               # Room 1 game logic
│   └── room1.css              # Room 1 styling
├── Room2/                      # Second escape room
│   ├── room2.html             # Room 2 game page
│   └── room2.css              # Room 2 styling
├── leaderboardPage/            # Leaderboard display
│   ├── Lboard.php             # Leaderboard page
│   ├── leaderboard.js         # AJAX leaderboard logic
│   └── leaderboard.css        # Leaderboard styling
├── EndingPages/                # Game conclusion screens
│   ├── Escaped.html           # Victory screen
│   ├── GameOver.html          # Game over screen
│   └── respective CSS/JS files
├── TermsAndConditions/         # Legal pages
│   ├── terms.html
│   └── terms.css
└── escape_room.sql            # Database schema and structure
```

## 🔧 Key Features Explained

### AJAX Implementation
The game uses AJAX to provide seamless interactions:
- **Score Submission**: Sends completion time to server without page reload
- **Leaderboard Updates**: Fetches latest rankings dynamically
- **User Status**: Checks authentication status in real-time

### Session Management
- Secure PHP sessions track logged-in users
- Guest mode allows gameplay without authentication
- Automatic session handling for score attribution

### Smart Scoring System
```php
// Only updates if new time is better than previous
if ($new_time < $old_time) {
    // Update leaderboard
}
```

### Inventory System
- Dynamic item collection and usage
- Visual feedback for item interactions
- Context-sensitive object interactions

## 🔐 Security Features

- Password hashing for user credentials
- SQL injection prevention using prepared statements
- Session-based authentication
- Server-side validation for all inputs

## 🎨 Customization

### Modify Game Difficulty
Edit puzzle logic in `Room1/room1.js` or `Room2/room2.js`

### Change Styling
Update CSS files in respective folders

### Add New Rooms
1. Create new folder (e.g., `Room3/`)
2. Add HTML/CSS/JS files
3. Update navigation links

## 🐛 Troubleshooting

### Database Connection Issues
- Verify MySQL is running
- Check credentials in `config.php`
- Ensure `escape_room` database exists

### Score Not Saving
- Confirm you're logged in (not guest mode)
- Check browser console for AJAX errors
- Verify `submit_score.php` has correct permissions

### Page Not Loading
- Ensure local server is running
- Check file paths are correct
- Clear browser cache

## 📝 API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/BackEnd/login.php` | POST | Authenticate user |
| `/BackEnd/register.php` | POST | Create new account |
| `/BackEnd/submit_score.php` | POST | Submit game completion time |
| `/BackEnd/fetch_leaderboard.php` | GET | Retrieve top scores |
| `/BackEnd/user_status.php` | GET | Check login status |

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👤 Author

**Mohamad Alayli**

## 🙏 Acknowledgments

- Audio and visual assets credited in respective `LINKS.txt` files
- Built as a web development project demonstrating full-stack skills

## 📧 Contact

For questions or feedback, please open an issue on GitHub.

---

**Enjoy the game and good luck escaping! 🚪🔓**
=======
# EscapeRoom
>>>>>>> b2cdf4dc81b06cab6e9b76691c25a12aba717486
