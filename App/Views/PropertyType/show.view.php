<?php
/** @var \App\Models\PropertyType $propertyType */
/** @var \App\Models\Property[] $properties */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>

<main class="entity-page">
    <section class="entity-card">
        <div class="entity-header">
            <div>
                <a class="back-link" href="<?= $link->url('propertyType.index') ?>">← Všetky typy</a>
                <h1><?= htmlspecialchars($propertyType->name) ?></h1>
                <p><?= nl2br(htmlspecialchars($propertyType->description ?? '')) ?></p>
            </div>

            <?php if ($isAdmin) { ?>
                <a class="primary-button"
                   href="<?= $link->url('propertyType.edit', ['id' => $propertyType->id]) ?>">
                    Upraviť typ
                </a>
            <?php } ?>
        </div>

        <section class="relation-section">
            <h2>Priradené nehnuteľnosti (<?= count($properties) ?>)</h2>

            <?php if ($properties === []) { ?>
                <p>K tomuto typu zatiaľ nie je priradená žiadna nehnuteľnosť.</p>
            <?php } else { ?>
                <div class="related-properties">
                    <?php foreach ($properties as $property) { ?>
                        <a href="<?= $link->url('property.show', ['id' => $property->id]) ?>">
                            <strong><?= htmlspecialchars($property->title) ?></strong>
                            <span><?= htmlspecialchars($property->location) ?></span>
                            <span><?= number_format((int)$property->price, 0, ',', ' ') ?> €</span>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </section>
</main>
