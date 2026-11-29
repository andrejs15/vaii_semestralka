document.addEventListener('DOMContentLoaded', function () {
    initPropertyFilters();
});


function initPropertyFilters() {
    const propertyGrid = document.getElementById('property-grid');

    if (!propertyGrid) {
        return;
    }

    const cards = Array.from(
        propertyGrid.querySelectorAll('.property-card')
    );

    const typeFilters = Array.from(
        document.querySelectorAll('.js-type-filter')
    );

    const styleFilters = Array.from(
        document.querySelectorAll('.js-style-filter')
    );

    const minPrice = document.getElementById('min-price');
    const maxPrice = document.getElementById('max-price');

    const minRooms = document.getElementById('min-rooms');
    const maxRooms = document.getElementById('max-rooms');

    const sortSelect = document.getElementById('sort-properties');

    const resetButton = document.getElementById('reset-filters');

    const resultsTitle = document.getElementById('results-title');

    const noResults = document.getElementById('no-results');

    function getSelectedValues(filters) {
        return filters
            .filter(function (filter) {
                return filter.checked;
            })
            .map(function (filter) {
                return filter.value;
            });
    }

    function applyFilters() {
        const selectedTypes = getSelectedValues(typeFilters);

        const selectedStyles = getSelectedValues(styleFilters);

        const minimumPrice = minPrice.value === ''
            ? null
            : Number(minPrice.value);

        const maximumPrice = maxPrice.value === ''
            ? null
            : Number(maxPrice.value);

        const minimumRooms = minRooms.value === ''
            ? null
            : Number(minRooms.value);

        const maximumRooms = maxRooms.value === ''
            ? null
            : Number(maxRooms.value);

        let visibleCount = 0;

        cards.forEach(function (card) {
            const price = Number(card.dataset.price);

            const rooms = Number(card.dataset.rooms);

            const type = card.dataset.type;

            const style = card.dataset.style;

            const typeMatches =
                selectedTypes.length === 0 ||
                selectedTypes.includes(type);

            const styleMatches =
                selectedStyles.length === 0 ||
                selectedStyles.includes(style);

            const minPriceMatches =
                minimumPrice === null ||
                price >= minimumPrice;

            const maxPriceMatches =
                maximumPrice === null ||
                price <= maximumPrice;

            const minRoomsMatches =
                minimumRooms === null ||
                rooms >= minimumRooms;

            const maxRoomsMatches =
                maximumRooms === null ||
                rooms <= maximumRooms;

            const isVisible =
                typeMatches &&
                styleMatches &&
                minPriceMatches &&
                maxPriceMatches &&
                minRoomsMatches &&
                maxRoomsMatches;

            if (isVisible) {
                card.hidden = false;
                visibleCount++;
            } else {
                card.hidden = true;
            }
        });

        sortProperties();

        updateResultCount(visibleCount);
    }

    function sortProperties() {
        const sortValue = sortSelect.value;

        const sortedCards = [...cards];

        sortedCards.sort(function (firstCard, secondCard) {
            const firstId = Number(firstCard.dataset.id);
            const secondId = Number(secondCard.dataset.id);

            const firstPrice = Number(firstCard.dataset.price);
            const secondPrice = Number(secondCard.dataset.price);

            if (sortValue === 'oldest') {
                return firstId - secondId;
            }

            if (sortValue === 'price-asc') {
                return firstPrice - secondPrice;
            }

            if (sortValue === 'price-desc') {
                return secondPrice - firstPrice;
            }

            return secondId - firstId;
        });

        sortedCards.forEach(function (card) {
            propertyGrid.appendChild(card);
        });
    }

    function updateResultCount(count) {
        resultsTitle.textContent =
            'Showing ' + count + ' search results';

        if (count === 0) {
            noResults.hidden = false;
        } else {
            noResults.hidden = true;
        }
    }

    typeFilters.forEach(function (filter) {
        filter.addEventListener(
            'change',
            applyFilters
        );
    });

    styleFilters.forEach(function (filter) {
        filter.addEventListener(
            'change',
            applyFilters
        );
    });

    minPrice.addEventListener(
        'change',
        applyFilters
    );

    maxPrice.addEventListener(
        'change',
        applyFilters
    );

    minRooms.addEventListener(
        'change',
        applyFilters
    );

    maxRooms.addEventListener(
        'change',
        applyFilters
    );

    sortSelect.addEventListener(
        'change',
        applyFilters
    );

    resetButton.addEventListener('click', function (event) {
        event.preventDefault();

        typeFilters.forEach(function (filter) {
            filter.checked = false;
        });

        styleFilters.forEach(function (filter) {
            filter.checked = false;
        });

        minPrice.value = '';
        maxPrice.value = '';

        minRooms.value = '';
        maxRooms.value = '';

        sortSelect.value = 'newest';

        applyFilters();
    });
    applyFilters();
}