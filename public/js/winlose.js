function isColliding(rect1, rect2) {
    return rect1.left < rect2.right && // rect1 di sebelah kiri rect2
        rect1.right > rect2.left && // rect1 di sebelah kanan rect2
        rect1.top < rect2.bottom && // rect1 di atas rect2
        rect1.bottom > rect2.top;   // rect1 di bawah rect2
}


setInterval(() => {

    const playerRect = player.getBoundingClientRect();

    walls.forEach((wall) => {
        const wallRect = wall.getBoundingClientRect();

        if (isColliding(playerRect, wallRect)) {
            lose();
        }
    });

}, 16);
obstacle.addEventListener("animationend", () => {
    win();
});

let duration = 60 - (level * 2);
const animDuration = obstacle.style.animation = `play ${duration}s linear forwards`;
const anim = document.getAnimations("play")
const win = () => {

    setTimeout(() => {
        swal.fire({
            'icon': 'success',
            'title': 'Selamat',
            'text': `Kamu Berhasil Memenangkan level ${level}`,

        })
    }, 1000);
}

const lose = () => {
    swal.fire({
        'icon': 'error',
        'title': 'Tidak',
        'text': `Kamu kalah di level ${level}`,
    })
    obstacle.style.animation=''
    setTimeout(() => {
        navigation.reload()
    }, 1000);
}


console.log(anim)