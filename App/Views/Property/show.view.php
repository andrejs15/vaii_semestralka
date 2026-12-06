<?php
/** @var \App\Models\Property $property */
/** @var \App\Models\PropertyType|null $propertyType */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$canManage = false;

if ($user->isLoggedIn()) {
    $canManage = $user->isAdmin()
        || (int)$property->userId === $user->getId();
}
?>

<main class="entity-page">
    <section class="entity-card">
        <div class="entity-header">
            <div>
                <a class="back-link" href="<?= $link->url('home.index') ?>">← Späť na ponuky</a>
                <h1><?= htmlspecialchars($property->title) ?></h1>
            </div>

            <?php if ($canManage) { ?>
                <a class="primary-button"
                   href="<?= $link->url('property.edit', ['id' => $property->id]) ?>">
                    Upraviť
                </a>
            <?php } ?>
        </div>

        <p class="price"><?= number_format((int)$property->price, 0, ',', ' ') ?> €</p>

        <div class="detail-grid">
            <p><strong>Lokalita:</strong> <?= htmlspecialchars($property->location) ?></p>
            <p>
                <strong>Typ:</strong>
                <?php if ($propertyType !== null) { ?>
                    <a class="text-link"
                       href="<?= $link->url('propertyType.show', ['id' => $propertyType->id]) ?>">
                        <?= htmlspecialchars($propertyType->name) ?>
                    </a>
                <?php } else { ?>
                    Bez typu
                <?php } ?>
            </p>
            <p><strong>Štýl:</strong> <?= htmlspecialchars($property->styleOfHome) ?></p>
            <p><strong>Izby:</strong> <?= (int)$property->rooms ?></p>
            <p><strong>Kúpeľne:</strong> <?= (int)$property->baths ?></p>
            <p><strong>Rozloha:</strong> <?= (int)$property->size ?> m²</p>
        </div>

        <section class="property-description">
            <h2>Popis</h2>
            <p><?= nl2br(htmlspecialchars($property->description)) ?></p>
        </section>
    </section>
</main>
