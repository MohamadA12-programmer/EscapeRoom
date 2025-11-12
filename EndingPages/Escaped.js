// Typewriter effect
const msg = " YOU ESCAPED...";
let i = 0;

function typeWriter() {
  if (i < msg.length) {
    document.getElementById("typewriter").innerHTML += msg.charAt(i);
    i++;
    setTimeout(typeWriter, 100);
  } else {
    fadeOutHeartbeat(); // Start fading heartbeat after typing finishes
  }
}

// Format seconds as mm:ss
function formatTime(seconds) {
  const mins = Math.floor(seconds / 60);
  const secs = seconds % 60;
  return `${mins}:${secs.toString().padStart(2, '0')}`;
}

// Fade out heartbeat audio
function fadeOutHeartbeat() {
  const heartbeat = document.getElementById("heartbeat-audio");
  let volume = 1.0;

  const fade = setInterval(() => {
    if (volume > 0.01) {
      volume -= 0.02;
      heartbeat.volume = volume;
    } else {
      heartbeat.volume = 0;
      heartbeat.pause();
      clearInterval(fade);
    }
  }, 100);
}

window.onload = function () {
  typeWriter();

  const finalTime = localStorage.getItem('finalTime');
  if (finalTime !== null) {
    document.getElementById('final-time').textContent = "Your Time: " + formatTime(finalTime);
    localStorage.removeItem('finalTime');
  } else {
    document.getElementById('final-time').textContent = "Time not found.";
  }
};
