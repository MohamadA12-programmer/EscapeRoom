document.addEventListener("DOMContentLoaded", () => {
    const wrapper = document.querySelector(".wrapper");
    const signUpLink = document.querySelector(".signUpBtn-link");
    const signInLink = document.querySelector(".signInBtn-link");

    signUpLink.addEventListener("click", (event) => {
        event.preventDefault();
        wrapper.classList.add("active");
    });

    signInLink.addEventListener("click", (event) => {
        event.preventDefault();
        wrapper.classList.remove("active");
    });

    // creepy background sound effect
    const audio = new Audio ("Audio/drip.mp3");
    audio.loop = true;
    audio.volume = 1;
    audio.play();
});
