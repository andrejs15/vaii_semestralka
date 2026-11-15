<?php
/** @var \App\Models\PropertyType $propertyType */
/** @var \App\Models\Property[] $properties */
/** @var int[] $selectedPropertyIds */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="entity-page">
    <section class="entity-card entity-form-card">
        <div class="entity-header">
            <div>
                <a class="back-link"
                   href="<?= $link->url('propertyType.show', ['id' => $propertyType->id]) ?>">
                    ← Späť
                </a>
                <h1>Upraviť typ nehnuteľnosti</h1>
            </div>
        </div>

        <form class="property-form"
              action="<?= $link->url('propertyType.update', ['id' => $propertyType->id]) ?>"
              method="POST">
            <div class="field">
                <label for="name">Názov typu</label>
                <input id="name" name="name" type="text"
                       value="<?= htmlspecialchars($propertyType->name) ?>" required>
            </div>

            <div class="field">
                <label for="description">Popis</label>
                <textarea id="description" name="description"><?= htmlspecialchars($propertyType->description ?? '') ?></textarea>
            </div>

            <section class="relation-section">
                <h2>Prepojenie na nehnuteľnosti</h2>
                <p>Zaškrtnutím alebo odškrtnutím upravíte vzťah 1:N medzi typom a nehnuteľnosťami.</p>

                <div class="relation-list">
                    <?php foreach ($properties as $property) { ?>
                        <label>
                            <input type="checkbox"
                                   name="propertyIds[]"
                                   value="<?= (int)$property->id ?>"
                                <?= in_array((int)$property->id, $selectedPropertyIds, true) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($property->title) ?>
                            <span><?= htmlspecialchars($property->location) ?></span>
                        </label>
                    <?php } ?>
                </div>
            </section>

            <div class="form-actions">
                <button class="primary-button" type="submit">Uložiť zmeny</button>
            </div>
        </form>
    </section>
</main>
