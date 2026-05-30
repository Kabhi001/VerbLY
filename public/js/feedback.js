document.addEventListener('DOMContentLoaded', function() {
    const ratingStars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('rating');
    const ratingText = document.getElementById('rating-text');

    console.log('Rating stars found:', ratingStars.length);
    console.log('Rating input:', ratingInput);

    ratingStars.forEach(star => {
        star.addEventListener('click', function(e) {
            e.preventDefault();
            const rating = parseInt(this.dataset.rating);
            ratingInput.value = rating;
            
            console.log('Star clicked, rating:', rating);
            
            // Update rating text
            if (ratingText) {
                if (rating === 0) {
                    ratingText.textContent = 'No rating selected';
                    ratingText.classList.add('text-red-600');
                    ratingText.classList.remove('text-green-600');
                } else {
                    ratingText.textContent = rating + ' star' + (rating != 1 ? 's' : '') + ' selected';
                    ratingText.classList.add('text-green-600');
                    ratingText.classList.remove('text-red-600');
                }
            }
            
            // Update star colors - only for actual star buttons (not the "No rating" button)
            ratingStars.forEach(s => {
                const starIcon = s.querySelector('svg');
                if (!starIcon) return; // Skip if no SVG (like the "No rating" button)
                
                const starRating = parseInt(s.dataset.rating);
                
                if (rating === 0 || starRating > rating) {
                    // Gray out stars
                    starIcon.classList.remove('text-yellow-400');
                    starIcon.classList.add('text-gray-300');
                } else {
                    // Highlight stars up to the selected rating
                    starIcon.classList.remove('text-gray-300');
                    starIcon.classList.add('text-yellow-400');
                }
            });
        });

        // Hover effects - only for star buttons with SVG
        const starIcon = star.querySelector('svg');
        if (starIcon) {
            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.dataset.rating);
                ratingStars.forEach(s => {
                    const icon = s.querySelector('svg');
                    if (!icon) return;
                    
                    const starRating = parseInt(s.dataset.rating);
                    
                    if (starRating <= rating) {
                        icon.classList.add('text-yellow-400');
                        icon.classList.remove('text-gray-300');
                    }
                });
            });

            star.addEventListener('mouseleave', function() {
                const currentRating = parseInt(ratingInput.value) || 0;
                ratingStars.forEach(s => {
                    const icon = s.querySelector('svg');
                    if (!icon) return;
                    
                    const starRating = parseInt(s.dataset.rating);
                    
                    if (currentRating === 0 || starRating > currentRating) {
                        icon.classList.remove('text-yellow-400');
                        icon.classList.add('text-gray-300');
                    } else {
                        icon.classList.add('text-yellow-400');
                        icon.classList.remove('text-gray-300');
                    }
                });
            });
        }
    });
}); 