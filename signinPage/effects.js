
    // Creepy Messages on Input Fields
    const creepyMessages = [
        "He's watching you...",
        "Do you hear that?",
        "Don't look behind you...",
        "You might not escape this...",
        "The shadows move when you blink..."
    ];

    document.querySelectorAll(".input-group input").forEach(input => {
        input.addEventListener("mouseenter", function() {
            const randomMessage = creepyMessages[Math.floor(Math.random() * creepyMessages.length)];
            const messageBox = document.createElement("div");
            messageBox.classList.add("creepy-message");
            messageBox.innerText = randomMessage;

            messageBox.style.left = `${this.getBoundingClientRect().left}px`;
            messageBox.style.top = `${this.getBoundingClientRect().bottom + 5}px`;

            document.body.appendChild(messageBox);

            this.addEventListener("mouseleave", function() {
                messageBox.remove();
            });
        });
    });

