<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Nosifer&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body data-loggedin="<?php echo isset($_SESSION['username']) ? 'true' : 'false'; ?>">
    
    <header>
        <h1 class="glitch">ESCAPE ROOM</h1> 
        <a class="start-game-btn" onclick="startGame()">Start</a>

    <!-- Warning Message for New Users in case of not having an account and clicking start game  -->
        <div id="guest-warning-modal" class="modal">
  <div class="modal-content">
    <p>You are not signed in. Your score will not be saved on the leaderboard.</p>
    <div class="modal-buttons">
      <button id="sign-in-btn">Sign In</button>
      <button id="continue-btn">Play as Guest</button>
    </div>
  </div>
</div>
        <!-- Control Panel (Top-Right) -->
        <div class="control-panel">
            <button id="music-toggle"><img id ="music-icon" src="../indexPage/Images/volume (1).png" alt="Music"></button>
            <button id="volume-toggle"><img id="volume-icon" src="../indexPage/Images/musical-note.png" alt="Volume"></button>
        </div>
        <div class="control-panel1">
            <button id="leaderboard" onclick="leaderboard()">Leaderboard</button>
            <span id="userStatus">
            <?php if (isset($_SESSION['username'])): ?>
            <form method="POST" action="logout.php" style="display:inline;">
                <button type="submit" class="signin-btn">Log Out</button>
            </form>
            <?php else: ?>
            <button class="signin-btn" onclick="signin()">Sign In</button>
            <?php endif; ?>
        </span>
        </div>        
    </header>
    <main>
        <div class="web-description">
            <h4>About:</h4>
            <p>You’ve been kidnapped by a serial killer and locked in a mysterious room. Time is running out solve the puzzles, find a way to escape.</p>
        </div>
    </main>

    <footer>
        <p id="version">Version 1.0.1</p>
    
        <nav>
            <p>&copy; 2025 Virtual Escape Room | All Rights Reserved</p>
            <a href="mailto:EscapeRoom@gmail.com?subject=Escape Room Inquiry">Contact Us</a> | 
            <a href="../TermsAndConditons/terms.html">Terms & Conditions</a>
        </nav>
    
        <div class="social-icons">
            <a href="https://www.instagram.com" target="_blank">
                <img src="Images/instagram.png" alt="Instagram" />
            </a>
            <a href="https://www.facebook.com" target="_blank">
                <img src="Images/facebook.png" alt="Facebook" />
            </a>
            <a href="https://www.twitter.com" target="_blank">
                <img src="Images/twitter.png" alt="Twitter" />
            </a>
            <a href="https://www.reddit.com" target="_blank">
                <img src="Images/reddit.png" alt="Reddit" />
            </a>
        </div>
    </footer>
    
    <!-- Background Video -->
    <video autoplay muted loop id="background-video">
        <source src="../indexPage/Images/index_V2.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <!-- Background Music -->
    <audio id="background-music" loop>
        <source src="../indexPage/Audio/rain.mp3" type="audio/mp3">
        Your browser does not support the audio element.
    </audio>
    <audio id="background-music1" loop>
        <source src="../indexPage/Audio/welcomeMusic.mp3" type="audio/mp3">
        Your browser does not support the audio element.
    </audio>

    <script src="script.js"></script>
</body>
</html>
