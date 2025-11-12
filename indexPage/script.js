
function signin() {
    window.location.href = "../signinPage/log.php";
}
function leaderboard() {
    window.location.href = "../leaderboardPage/Lboard.php";
}
// Start game function
function startGame() {
    const isLoggedIn = document.body.dataset.loggedin === "true";

    if (!isLoggedIn) {
        document.getElementById('guest-warning-modal').style.display = 'block';
    } else {
        window.location.href = "../Room1/room1.php";
    }
}

document.getElementById("sign-in-btn").addEventListener("click", function () {
    window.location.href = "../signinPage/log.php";
});

document.getElementById("continue-btn").addEventListener("click", function () {
    window.location.href = "../Room1/room1.php";
});


// Music Control for background sound 1 (with volume)
const music1 = document.getElementById("background-music1");
const musicToggle1 = document.getElementById("volume-toggle");
const musicicon1 = document.getElementById("volume-icon");
music1.volume = 0.4;

// Volume control button toggling
musicToggle1.addEventListener("click", function() {
    if (music1.paused) {
        music1.play();
        musicicon1.src="Images/musical-note.png";
    } else {
        music1.pause();
        musicicon1.src="Images/stop.png";
    }
});


// Music Control for background sound 2 (main background music)
const music = document.getElementById("background-music");
const musicToggle = document.getElementById("music-toggle");
const musicicon = document.getElementById("music-icon");
music.volume = 0.1; 

// Music toggle button for main background music (Play/Pause)
musicToggle.addEventListener("click", function() {
    if (music.paused) {
        music.play();
        musicicon.src = "Images/volume (1).png";
    } else {
        music.pause();
        musicicon.src = "Images/volume-off-indicator.png";
    }
});

