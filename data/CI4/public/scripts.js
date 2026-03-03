document.addEventListener('DOMContentLoaded', () => {

    /* =========================
       Hamburger menu (header)
    ========================== */
    const hamburger = document.getElementById("hamburger");
    const menu = document.getElementById("menu");

    if (hamburger && menu) {
        hamburger.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    }

    /* =========================
       Dialog store (filters)
    ========================== */
    const dialogStore = document.getElementById("dialogStore");
    const filtersToggle = document.getElementById("filtersToggle");

    if (dialogStore && filtersToggle) {
        filtersToggle.addEventListener("click", () => {
            dialogStore.classList.toggle("hidden");          
        });
    }



    /* =========================
       Update quantity in cart
    ========================== */
    document.querySelectorAll('.qtyForm input[name="quantity"]').forEach(input => {
        input.addEventListener('change', function () {
            this.form.submit();
        });
    });

    /* =========================
       Star rating
    ========================== */
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('rating');
    const ratingForm = ratingInput?.closest('form');

    if (ratingInput && stars.length && ratingForm) {

        let currentRating = parseInt(ratingInput.value) || 0;

        const updateStars = (rating) => {
            stars.forEach(star => {
                const value = parseInt(star.dataset.value);
                star.classList.toggle('text-yellow-400', value <= rating);
                star.classList.toggle('text-gray-300', value > rating);
            });
        };

        stars.forEach(star => {
            const value = parseInt(star.dataset.value);

            star.addEventListener('mouseover', () => updateStars(value));
            star.addEventListener('mouseout', () => updateStars(currentRating));

            star.addEventListener('click', () => {
                currentRating = value;
                ratingInput.value = value;
                updateStars(value);
            });
        });

        ratingForm.addEventListener('submit', (e) => {
            if (currentRating < 1) {
                e.preventDefault();
                alert('Please select a rating.');
            }
        });

        updateStars(currentRating);
    }

    // Store price slider

    const minSlider = document.getElementById('minPrice');
    const maxSlider = document.getElementById('maxPrice');
    const minLabel = document.getElementById('minPriceLabel');
    const maxLabel = document.getElementById('maxPriceLabel');

    const minInput = document.getElementById('minPriceInput');
    const maxInput = document.getElementById('maxPriceInput');

    // Initialize labels
    minLabel.textContent = minSlider.value;
    maxLabel.textContent = maxSlider.value;

    // ----- Slider events -----
    minSlider.addEventListener('input', () => {
        let minVal = parseInt(minSlider.value);
        let maxVal = parseInt(maxSlider.value);

        if (minVal > maxVal) {
            maxSlider.value = minVal;
            maxVal = minVal;
        }

        minLabel.textContent = minVal;
        maxLabel.textContent = maxVal;

        // Update manual inputs
        minInput.value = minVal;
        maxInput.value = maxVal;
    });

    maxSlider.addEventListener('input', () => {
        let minVal = parseInt(minSlider.value);
        let maxVal = parseInt(maxSlider.value);

        if (maxVal < minVal) {
            minSlider.value = maxVal;
            minVal = maxVal;
        }

        minLabel.textContent = minVal;
        maxLabel.textContent = maxVal;

        // Update manual inputs
        minInput.value = minVal;
        maxInput.value = maxVal;
    });

    // ----- Manual input events -----
    minInput.addEventListener('input', () => {
        let minVal = parseInt(minInput.value) || 0;
        let maxVal = parseInt(maxInput.value) || 100;

        if (minVal > maxVal) {
            maxVal = minVal;
            maxInput.value = maxVal;
        }

        // Update sliders and labels
        minSlider.value = minVal;
        maxSlider.value = maxVal;

        minLabel.textContent = minVal;
        maxLabel.textContent = maxVal;
    });

    maxInput.addEventListener('input', () => {
        let minVal = parseInt(minInput.value) || 0;
        let maxVal = parseInt(maxInput.value) || 100;

        if (maxVal < minVal) {
            minVal = maxVal;
            minInput.value = minVal;
        }

        // Update sliders and labels
        minSlider.value = minVal;
        maxSlider.value = maxVal;

        minLabel.textContent = minVal;
        maxLabel.textContent = maxVal;
    });


});
