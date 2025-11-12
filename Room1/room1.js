function goHome() {
    window.location.href = "../indexPage/index.php";
}
function Continue() {
    gameWon(); // Call the function to handle game completion
}

document.addEventListener("DOMContentLoaded", function () {
    const overlay = document.getElementById("overlay");
    const overlay1 = document.getElementById("overlay1");
    const overlay3 = document.getElementById("overlay3");
    const continueButton = document.getElementById("continue");
    const gameRoom = document.getElementById("game-room");
    const popup = document.getElementById("popup");
    const popupText = document.getElementById("popup-text");
    const closePopup = document.getElementById("close-popup");
    const inventory = document.getElementById("inventory-list");
    const closeTrashcan = document.getElementById("close1");
    const closeDesk = document.getElementById("close2");
    const boxcutter = document.getElementById("drag-img");
    const keyroom1 = document.getElementById("drag-im"); 
    const keyImg = "../Room1/Images/key1.png"; 
    const Next = document.getElementById("Next-button");
    const audio = document.getElementById('background-music');


    let hasBoxcutter = false; // Track if boxcutter is collected
    let hasKey = false; // Track if key is collected
    let selectedItem = null;  // Track currently selected item in inventory
    
    document.getElementById('continue').addEventListener('click', function() {
        startCountdown(); // Start the countdown when the continue button is clicked
        audio.play(); 
        audio.volume = 0.8; 
        audio.PlaybackRate = 2; 
    });

    // 1. Hide Story Overlay on Continue
    continueButton.addEventListener("click", function () {
        overlay.style.opacity = "0";
        setTimeout(() => {
            overlay.style.display = "none";
            gameRoom.style.display = "block";
        }, 2000);
    });

    // 2. Clickable Object Functions
    window.clickTrashcan = function () {
        overlay1.style.display = "flex";
    };



    window.Next = function () {
        // Check if the selected item is the correct one (keyroom1)
        if (selectedItem && selectedItem.getAttribute("data-name") === "keyroom1") {
            overlay3.style.display = "flex";
            gameRoom.style.display = "none";
            audio.pause(); // Pause the audio
            removeFromInventory("keyroom1");
            hasKey = false;  // Set hasKey to false or manage as needed
        } else {
            // If the key is not selected, show a popup message
            popupText.textContent = "The door is locked. You need a key to open it.";
            popup.style.display = "block";
        }
    };
    

    window.clickDesk = function () {
        if (selectedItem && selectedItem.src.includes("key1.png")) {
            // Use the key to unlock the desk
            removeFromInventory("key");

            // Show overlay2 with multiple items inside
            overlay2.style.display = "flex";
            popupText.textContent = "The desk is unlocked! There's something inside...";
        } else {
            popupText.textContent = "The desk is locked. You need a key to open it.";
        }
        popup.style.display = "block";
    };

    window.clickCouch = function () {
        if (selectedItem && selectedItem.getAttribute("data-name") === "boxcutter") {
            popupText.textContent = "You use the box cutter to rip open the couch! Something is inside... You found a key!";
            
            // Remove the boxcutter and use it on the couch
            removeFromInventory("boxcutter");

            // Add the key to the inventory
            addToInventory(keyImg, "key");

            hasBoxcutter = false; // Boxcutter is no longer available
        } else {
            popupText.textContent = "The couch looks worn out. Maybe I can cut it open with something...";
        }
        popup.style.display = "block";
    };

    window.clickShelf = function () {
        popupText.textContent = "There’s a dusty book. Something is inside!";
        popup.style.display = "block";
    };

    // 3. Close Popup
    closePopup.addEventListener("click", function () {
        popup.style.display = "none";
    });

    // 4. Add item to Inventory
    function addToInventory(itemSrc, itemName) {
        if (!document.querySelector(`.inventory-item[data-name="${itemName}"]`)) {
            let newItem = document.createElement("img");
            newItem.src = itemSrc;
            newItem.setAttribute("data-name", itemName);
            newItem.classList.add("inventory-item");
            
            // Set small dimensions for inventory
            newItem.style.width = "100px";  
            newItem.style.height = "50px";  
            newItem.style.borderRadius = "15px";
            newItem.style.cursor = "pointer"; 

            // Handle hover and click events
            newItem.addEventListener("mouseover", function () {
                if (selectedItem !== newItem) {
                    newItem.style.backgroundColor = "lightgray"; // Gray on hover
                }
            });

            newItem.addEventListener("mouseout", function () {
                if (selectedItem !== newItem) {
                    newItem.style.backgroundColor = ""; // Remove hover effect if not selected
                }
            });

            newItem.addEventListener("click", function () {
                if (selectedItem !== newItem) {
                    if (selectedItem) {
                        selectedItem.style.backgroundColor = ""; // Reset previous selection
                    }
                    selectedItem = newItem;
                    newItem.style.backgroundColor = "darkgray"; // Dark gray when selected
                }
            });

            inventory.appendChild(newItem);
        }
    }

    // 5. Remove item from Inventory
    function removeFromInventory(itemName) {
        const item = document.querySelector(`.inventory-item[data-name="${itemName}"]`);
        if (item) {
            inventory.removeChild(item);
        }
    }

    // 6. Close Trashcan Overlay (Back button)
    closeTrashcan.addEventListener("click", function () {
        overlay1.style.display = "none";
    });

    closeDesk.addEventListener("click", function () {
        overlay2.style.display = "none";
        showNextButton();
    });

    // 7. Boxcutter Interaction
    boxcutter.addEventListener("click", function () {
        addToInventory(boxcutter.src, "boxcutter"); // Add boxcutter image to inventory
        boxcutter.style.display = "none"; // Hide boxcutter from trashcan overlay
        hasBoxcutter = true; // Mark that the boxcutter has been added
    });

    // Key Interaction
    keyroom1.addEventListener("click", function () {
        addToInventory(keyroom1.src, "keyroom1"); // Add key image to inventory
        keyroom1.style.display = "none"; // Hide key from available items
        hasKey = true; // Mark that the key has been added
        showNextButton(); // Show the "Next" button when the key is collected
    });

    function showNextButton() {
        if (hasKey) {
            Next.style.display = "block"; // Show the "Next" button if the key is collected
        }
    }
});

// Handle drag  functionality for items
document.addEventListener("DOMContentLoaded", function () {
    let draggedElement = null;
    let offsetX = 0, offsetY = 0;

    // Select all draggable images
    document.querySelectorAll(".draggable").forEach(img => {
        img.addEventListener("mousedown", function (e) {
            if (e.button !== 0) return;
            
            draggedElement = this;
            const rect = draggedElement.getBoundingClientRect();
            offsetX = e.clientX - rect.left;
            offsetY = e.clientY - rect.top;

            draggedElement.style.cursor = "grabbing";
        });
    });

    document.addEventListener("mousemove", function (e) {
        if (!draggedElement) return;

        draggedElement.style.position = "absolute";
        draggedElement.style.left = `${e.clientX - offsetX}px`;
        draggedElement.style.top = `${e.clientY - offsetY}px`;
    });

    document.addEventListener("mouseup", function () {
        if (draggedElement) {
            draggedElement.style.cursor = "grab";
            draggedElement = null;
        }
    });
});

let countdown;
let timeLeft = 3 * 60; // 3 minute (adjust as needed)

function startCountdown() {
    updateTimerDisplay(timeLeft);

    countdown = setInterval(() => {
        timeLeft--;

        if (timeLeft <= 0) {
            clearInterval(countdown);
            timeLeft = 0;
            updateTimerDisplay(timeLeft);
            onTimeUp(); // Handle when time is up
        } else {
            updateTimerDisplay(timeLeft);
        }
    }, 1000);
}

function updateTimerDisplay(seconds) {
    const mins = String(Math.floor(seconds / 60)).padStart(2, '0');
    const secs = String(seconds % 60).padStart(2, '0');
    const formatted = `${mins}:${secs}`;
    document.getElementById("timer").textContent = formatted;
}

function gameWon() {
    clearInterval(countdown); // Stop the timer
    const finalTimeInSeconds = 3 * 60 - timeLeft;
    localStorage.setItem('finalTime', finalTimeInSeconds);


    $.ajax({
        url: '../BackEnd/submit_score.php',
        type: 'POST',
        data: { time: finalTimeInSeconds }, // send time as number
        success: function(response) {
            console.log("Score submitted:", response);
            window.location.href = "../EndingPages/Escaped.html"; // Redirect to the win page
        },
        error: function() {
            window.location.href = "../EndingPages/Escaped.html"; // Redirect to the win page
            alert("Failed to submit score.");  // Reminder that the score was not submitted 

        }
    });
}

function onTimeUp() {
    window.location.href = "../EndingPages/GameOver.html";
}
