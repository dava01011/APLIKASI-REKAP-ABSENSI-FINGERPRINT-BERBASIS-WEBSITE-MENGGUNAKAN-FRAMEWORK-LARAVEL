// Animasi untuk elemen
document.addEventListener('DOMContentLoaded', function() {
    const animatedElements = document.querySelectorAll('.fade-in');

    animatedElements.forEach(el => {
        el.style.opacity = 0;
    });

    setTimeout(function() {
        animatedElements.forEach(el => {
            el.style.opacity = 1;
        });
    }, 100);
});
