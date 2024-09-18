let dots = document.querySelectorAll('.catalog-section-carousel-dot');
if (dots) {
    document.querySelectorAll('.catalog-section-carousel-dot').forEach((dot) => {
        dot.addEventListener('mouseenter', () => {
            dot.parentElement.parentElement.querySelectorAll('.catalog-section-carousel-images img').forEach((image) => {
                image.style.display = 'none';
            });

            document.querySelector('[data-image="' + dot.dataset.key + '"]').style.display = 'block';
        });
    });
}