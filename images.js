        window.onload = function () {
            fetch('images.json')
                .then(res => res.json())
                .then(photos => {
                    const gallery = document.getElementById('gallery');
                    photos.forEach(photo => {
                        const container = document.createElement('div');
                        container.className = "gallery-container";

                        const img = document.createElement('img');
                        img.src = photo;
                        img.alt = "Gallery Image";

                        const overlay = document.createElement('div');
                        overlay.className = "gallery-overlay";
                        overlay.onclick = () => opengallery(photo);

                        container.appendChild(img);
                        container.appendChild(overlay);
                        gallery.appendChild(container);
                    });
                });
        };

        function opengallery(src) {
            document.getElementById('popupImage').src = src;
            document.getElementById('overlay').style.display = 'flex';
            document.getElementById('popup').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closePopup() {
            document.getElementById('popup').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
            document.getElementById('overlay').style.background = 'rgba(0, 0, 0, 0.7)';
            document.body.style.overflow = 'auto';
        }