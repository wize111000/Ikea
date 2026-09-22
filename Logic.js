function changeColor() {
    let randomColor = "#" + Math.floor(Math.random() * 16777215).toString(16);
    document.body.style.backgroundColor = randomColor;
}

function quack() {
    let sound = new Audio("quack.mp3");
    sound.play();
}

let btn = document.querySelector(".press-me-btn")
btn.addEventListener("click", function() {
    changeColor()
    quack()
})