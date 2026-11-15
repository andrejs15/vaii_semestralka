<?php
/** @var \App\Models\Property[] $properties */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="entity-page">
    <section class="entity-card entity-form-card">
        <div class="entity-header">
            <div>
                <a class="back-link" href="<?= $link->url('propertyType.index') ?>">← Späť</a>
                <h1>Pridať typ nehnuteľnosti</h1>
            </div>
        </div>

        <form class="property-form" action="<?= $link->url('propertyType.store') ?>" method="POST">
            <div class="field">
                <label for="name">Názov typu</label>
                <input id="name" name="name" type="text" placeholder="Napr. Townhouse" required>
            </div>

            <div class="field">
                <label for="description">Popis</label>
                <textarea id="description" name="description" placeholder="Krátky popis typu nehnuteľnosti"></textarea>
            </div>

            <section class="relation-section">
                <h2>Priradené nehnuteľnosti</h2>
                <p>Voliteľne vyberte existujúce nehnuteľnosti, ktoré majú patriť do tohto typu.</p>

                <div class="relation-list">
                    <?php foreach ($properties as $property) { ?>
                        <label>
                            <input type="checkbox" name="propertyIds[]" value="<?= (int)$property->id ?>">
                            <?= htmlspecialchars($property->title) ?>
                            <span><?= htmlspecialchars($property->location) ?></span>
                        </label>
                    <?php } ?>
                </div>
            </section>

            <div class="form-actions">
                <button class="primary-button" type="submit">Uložiť typ</button>
            </div>
        </form>
    </section>
</main>
