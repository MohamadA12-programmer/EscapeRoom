document.getElementById('back-to-home').addEventListener('click', function () {
    window.location.href = "../indexPage/index.php";
  });
  
  window.onload = () => {
    setTimeout(() => {
      document.getElementById('game-over').classList.add('visible');
    }, 100);
  
    const audio = new Audio("audio/gameoveraudio.mp3");
    audio.loop = true;
    audio.volume = 1;
  
    // Try to autoplay
    audio.play()
  };
  