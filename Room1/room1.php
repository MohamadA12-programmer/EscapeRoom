<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escape Room - Basement</title>
  <link rel="stylesheet" href="room1.css">
</head>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<body>

  <!-- Story Overlay (Appears at the Start) -->
  <div id="overlay">
    <div class="story">
      <p>You wake up in a dark basement... Your hands are tied.</p>
      <p>Someone has kidnapped you. You need to escape before they return!</p>
      <a id="continue">Continue</a>
    </div>
  </div>
  <audio id="background-music" loop>
    <source src="../Room1/Audio/flickerlight.mp3" type="audio/mp3">
    Your browser does not support the audio element.
</audio>
  <!-- Game Room Layout -->
  <div id="game-room" class="flicker-effect">
    <!-- Single background image with an image map -->
    <img src="../Room1/Images/room1.png" id="room-bg" class="flicker-image"   alt="Basement Room" usemap="#room-map">
    
     
    <map name="room-map">
      <area shape="rect" coords="515,300,615,350" href="#" alt="Desk" onclick="clickDesk()">
      <area shape="rect" coords="225,370,295,450" href="#" alt="Trashcan" onclick="clickTrashcan()">
      <area shape="rect" coords="780,300,850,360" href="#" alt="Couch" onclick="clickCouch()">
      <button id="Next-button" onclick="Next()" style="display:none;">
        <img src="../Room1/Images/arrow.png" alt="Next" width="24" height="24">
    </button> 
    </map>
  </div>

  <!-- Trashcan Overlay -->
  <div id="overlay1" class="hidden">
    <div class="overlay-content">
      <img id="drag-img" class="draggable" src="../Room1/Images/boxcuter.png" alt="Draggable Item 1">
      <img id="drag-img7" class="draggable" src="../Room1/Images/CARD.png" alt="Draggable Item 8">
      <img id="drag-img1" class="draggable" src="../Room1/Images/paper.png" alt="Draggable Item 2">
      <img id="drag-img2" class="draggable" src="../Room1/Images/paper.png" alt="Draggable Item 3">
      <img id="drag-img3" class="draggable" src="../Room1/Images/paper.png" alt="Draggable Item 4">
      <img id="drag-img4" class="draggable" src="../Room1/Images/paper2.png" alt="Draggable Item 5">
      <img id="drag-img5" class="draggable" src="../Room1/Images/paper3.png" alt="Draggable Item 6">
      <img id="drag-img6" class="draggable" src="../Room1/Images/paper 5.png" alt="Draggable Item 7">
      <button id="close1">Back</button>
    </div>
  </div>

  <!-- Desk Overlay -->
  <div id="overlay2" class="hidden">
    <div class="overlay-content">
      <h1 id="desk-text">Find the key to leave the Basement</h1>
      <img id="drag-im" class="draggable" src="../Room1/Images/keyroom1.png" alt="Draggable Item ">
      <img id="drag-im1" class="draggable" src="../Room1/Images/CARD.png" alt="Draggable Item 1">
      <img id="drag-im2" class="draggable" src="../Room1/Images/paper2.png" alt="Draggable Item 2">
      <img id="drag-im3" class="draggable" src="../Room1/Images/paper3.png" alt="Draggable Item 3">
      <img id="drag-im4" class="draggable" src="../Room1/Images/glasses.png" alt="Draggable Item 4">
      <img id="drag-im5" class="draggable" src="../Room1/Images/pictures.png" alt="Draggable Item 5">
      <button id="close2">Back</button>
    </div>
  </div>

  <!-- Corridor Overlay -->
  <div id="overlay3" class="hidden">
    <div class="story">
      <button id="continue1" onclick="Continue()">
        <img src="../Room1/Images/arrow.png" alt="Next" width="24" height="24">
      </button>
      <img src="../Room1/Images/Corridor.jpg" id="Corridor" class="Corridor-img"   alt="Corridor" >
    </div>
  </div>

  

  <!-- Pop-up Clues -->
  <div id="popup" class="hidden">
    <p id="popup-text"></p>
    <button id="close-popup">Close</button>
  </div>

  
  
  <button id="home-button" onclick="goHome()">
    <img src="../Room1/Images/house.png" alt="Home" width="24" height="24">
  </button>   


  <!-- Inventory Section -->
  <div id="inventory">
  <div id="timer" class="timer-display">03:00</div>

    <h3>Inventory:</h3>
    <ul id="inventory-list">
      <!-- Items will appear here -->
    </ul>
  </div>



  <script src="room1.js"></script>
</body>
</html>
