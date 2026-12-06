<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Property[] $properties */
/** @var \App\Models\PropertyType[] $propertyTypes */
/** @var \Framework\Auth\AppUser $user */
?>

<main class="application-layout">

    <aside class="filters">
        <div class="filters-header">
            <h2>Filters</h2>
            <a class="reset" href="#" id="reset-filters">Reset filters</a>
        </div>

        <section class="filter-group">
            <h3>Property type</h3>

            <div class="check-list">
                <?php foreach($propertyTypes as $propertyType) { ?>
                <label>
                    <input type="checkbox" class="js-type-filter" value="<?= $propertyType->name ?>">
                    <?= $propertyType->name ?>
                </label>
                <?php } ?>
            </div>
        </section>


        <section class="filter-group">
            <h3>Style of home</h3>

            <div class="check-list">
                <label>
                    <input type="checkbox" value="A-Frame" class="js-style-filter">
                    A-Frame
                </label>

                <label>
                    <input type="checkbox" value="Bungalow" class="js-style-filter">
                    Bungalow
                </label>

                <label>
                    <input type="checkbox" value="Cottage" class="js-style-filter">
                    Cottage
                </label>

                <label>
                    <input type="checkbox" value="Dome" class="js-style-filter">
                    Dome
                </label>

                <label>
                    <input type="checkbox" class="js-style-filter" value="Spanish">
                    Spanish
                </label>
            </div>
        </section>


        <section class="filter-group">
            <h3>Price</h3>

            <div class="two-fields">

                <select class="select-field" id="min-price">
                    <option value="">Any</option>
                    <option value="100000">100 000 €</option>
                    <option value="150000">150 000 €</option>
                    <option value="250000">250 000 €</option>
                    <option value="500000">500 000 €</option>
                </select>

                <select class="select-field" id="max-price">
                    <option value="">Any</option>
                    <option value="150000">150 000 €</option>
                    <option value="250000">250 000 €</option>
                    <option value="500000">500 000 €</option>
                    <option value="1000000">1 000 000 €</option>
                </select>

            </div>
        </section>


        <section class="filter-group">
            <h3>Rooms</h3>

            <div class="two-fields">

                <select class="select-field" id="min-rooms">
                    <option value="">Any</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                </select>

                <select class="select-field" id="max-rooms">
                    <option value="">Any</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                </select>

            </div>
        </section>


        <section class="filter-group">
            <h3>Accessibility Features</h3>

            <div class="check-list">
                <label>
                    <input type="checkbox">
                    Wheelchair accessible
                </label>

                <label>
                    <input type="checkbox">
                    Elevator
                </label>

                <label>
                    <input type="checkbox">
                    Accessible parking
                </label>
            </div>
        </section>

    </aside>


    <section class="listings" aria-labelledby="results-title">

        <div class="content-header">

            <h1 id="results-title">
                Showing <?php echo count($properties) ?> search results
            </h1>

            <label class="sort">
                Sort by:

                <select id="sort-properties">
                    <option value="newest">Newest</option>
                    <option value="oldest">Oldest</option>
                    <option value="popular">Popular</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                </select>
            </label>

        </div>


        <div class="card-grid" id="property-grid">
            <?php foreach ($properties as $property) {
                $propertyType = $property->propertyType();
                ?>
            <article class="property-card" data-id="<?= $property->id ?>"
                     data-price="<?= $property->price ?>"
                     data-rooms="<?= $property->rooms ?>"
                     data-baths="<?= $property->baths ?>"
                     data-size="<?= $property->size ?>"
                     data-style="<?= $property->styleOfHome ?>"
                     data-type="<?= $propertyType->name ?? '' ?>">
                <a href="<?= $link->url('property.show', ['id' => $property->id]) ?>">
                    <div class="image-placeholder">

                    </div>

                    <div class="card-body">
                        <p class="price">
                            <?= number_format($property->price, 0, ',', ' ') ?>€
                        </p>

                        <p class="property-name">
                            <?= $property->title ?>, <?= $property->location ?>
                        </p>

                        <div class="property-meta">
                            <span>🛁 <?= $property->baths ?></span>
                            <span>🛏 <?= $property->rooms ?></span>
                            <span>↔ <?= $property->size ?> m²</span>
                        </div>
                    </div>
                </a>
                <?php if ($user->isLoggedIn()) { ?>
                <a href="<?= $link->url('property.edit', ['id' => $property->id]) ?>">
                    Upraviť
                </a>
                <form
                        action="<?= $link->url('property.delete', ['id' => $property->id]) ?>"
                        method="POST"
                >
                    <button type="submit">
                        Vymazať
                    </button>
                </form>
                <?php } ?>
        </article>
        <?php } ?>
        </div>
        <p id="no-results" hidden>
            Žiadne nehnuteľnosti nezodpovedajú zvoleným filtrom.
        </p>
    </section>


    <aside class="map-panel" aria-label="Mapa">
        <div class="map-placeholder">
            MAPA
        </div>
    </aside>

</main>