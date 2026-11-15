<?php
/** @var \App\Models\Property $property */
/** @var \App\Models\PropertyType[] $propertyTypes */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="overlay">
    <section class="form-modal" aria-labelledby="form-title">
        <div class="form-top">
            <a class="close" href="<?= $link->url('home.index') ?>" aria-label="Zavrieť">×</a>
            <h1 id="form-title">Upraviť nehnuteľnosť</h1>
            <p>Upravte informácie o nehnuteľnosti</p>
        </div>

        <form class="property-form"
              action="<?= $link->url('property.update', ['id' => $property->id]) ?>"
              method="POST">
            <div class="field">
                <label for="title">Názov</label>
                <input id="title" name="title" type="text"
                       value="<?= htmlspecialchars($property->title) ?>" required>
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="price">Cena</label>
                    <input id="price" name="price" type="number" min="1"
                           value="<?= (int)$property->price ?>" required>
                </div>

                <div class="field">
                    <label for="location">Lokalita</label>
                    <input id="location" name="location" type="text"
                           value="<?= htmlspecialchars($property->location) ?>" required>
                </div>
            </div>

            <div class="field">
                <label for="description">Popis</label>
                <textarea id="description" name="description" maxlength="2000" required><?= htmlspecialchars($property->description) ?></textarea>
                <span class="counter">2000 znakov zostáva</span>
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="propertyTypeId">Typ nehnuteľnosti</label>
                    <select id="propertyTypeId" name="propertyTypeId" required>
                        <option value="">Vyberte typ</option>
                        <?php foreach ($propertyTypes as $propertyType) { ?>
                            <option value="<?= (int)$propertyType->id ?>"
                                <?= (int)$property->propertyTypeId === (int)$propertyType->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($propertyType->name) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="field">
                    <label for="styleOfHome">Štýl nehnuteľnosti</label>
                    <select id="styleOfHome" name="styleOfHome" required>
                        <?php foreach (['A-Frame', 'Bungalow', 'Cottage', 'Dome', 'Spanish'] as $style) { ?>
                            <option value="<?= $style ?>" <?= $property->styleOfHome === $style ? 'selected' : '' ?>>
                                <?= $style ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="form-row three">
                <div class="field">
                    <label for="rooms">Počet izieb</label>
                    <input id="rooms" name="rooms" type="number" min="1"
                           value="<?= (int)$property->rooms ?>" required>
                </div>

                <div class="field">
                    <label for="baths">Počet kúpeľní</label>
                    <input id="baths" name="baths" type="number" min="0"
                           value="<?= (int)$property->baths ?>" required>
                </div>

                <div class="field">
                    <label for="size">Rozloha m²</label>
                    <input id="size" name="size" type="number" min="1"
                           value="<?= (int)$property->size ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="primary-button">Uložiť zmeny</button>
            </div>
        </form>
    </section>
</main>
