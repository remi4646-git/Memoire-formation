document.addEventListener('DOMContentLoaded', () => {
    // 1. Sélection des éléments DOM
    const slider = document.getElementById('carouselSlider');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    const slides = document.querySelectorAll('.hero-carousel .slide');

    if (!slider || slides.length === 0) return; // Sécurité si les éléments n'existent pas

    let currentSlideIndex = 0; // Index de la slide actuellement visible
    const totalSlides = slides.length;

    // 2. Fonction pour mettre à jour la position du carrousel
    function updateCarousel() {
        // Déplace le 'slider' horizontalement
        // La valeur de 'transform' est calculée par : -(index actuel * 100%)
        const offset = -currentSlideIndex * 100;
        slider.style.transform = `translateX(${offset}%)`;
    }

    // 3. Gestionnaire d'événement pour le bouton SUIVANT
    function nextSlide() {
        currentSlideIndex++;
        if (currentSlideIndex >= totalSlides) {
            currentSlideIndex = 0; // Retour au début (boucle infinie)
        }
        updateCarousel();
    }

    // 4. Gestionnaire d'événement pour le bouton PRÉCÉDENT
    function prevSlide() {
        currentSlideIndex--;
        if (currentSlideIndex < 0) {
            currentSlideIndex = totalSlides - 1; // Aller à la dernière slide
        }
        updateCarousel();
    }

    // 5. Attacher les événements aux boutons
    if (nextBtn) {
        nextBtn.addEventListener('click', nextSlide);
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', prevSlide);
    }
    
    
    const autoSlideInterval = 5000; // Changer de slide toutes les 5 secondes (5000ms)
    setInterval(nextSlide, autoSlideInterval);

    // Initialisation
    updateCarousel(); 
});

