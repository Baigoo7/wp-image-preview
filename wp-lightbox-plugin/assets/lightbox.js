document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img');
    const lightboxOverlay = document.createElement('div');
    const lightboxImage = document.createElement('img');
    const closeButton = document.createElement('button');

    lightboxOverlay.id = 'lightbox-overlay';
    lightboxImage.id = 'lightbox-image';
    closeButton.id = 'lightbox-close';
    closeButton.innerText = 'Close';

    lightboxOverlay.appendChild(lightboxImage);
    lightboxOverlay.appendChild(closeButton);
    document.body.appendChild(lightboxOverlay);

    images.forEach(image => {
        image.addEventListener('click', function() {
            lightboxImage.src = this.src;
            lightboxOverlay.style.display = 'flex';
        });
    });

    closeButton.addEventListener('click', function() {
        lightboxOverlay.style.display = 'none';
    });

    lightboxOverlay.addEventListener('click', function(event) {
        if (event.target === lightboxOverlay) {
            lightboxOverlay.style.display = 'none';
        }
    });
});