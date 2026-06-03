document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.carousel-control');

    buttons.forEach(button => {
        button.addEventListener('mouseover', function() {
            button.style.transition = 'background-color 0.3s ease, transform 0.3s ease';
            button.style.backgroundColor = 'rgba(255, 255, 255, 0.8)';
            button.style.transform = 'scale(1.1)';
        });

        button.addEventListener('mouseout', function() {
            button.style.transition = 'background-color 0.3s ease, transform 0.3s ease';
            button.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
            button.style.transform = 'scale(1)';
        });
    });
});