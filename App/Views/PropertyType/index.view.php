<?php
/** @var \App\Models\PropertyType[] $propertyTypes */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>

<main class="entity-page">
    <section class="entity-card">
        <div class="entity-header">
            <div>
                <h1>Typy nehnuteľností</h1>
            </div>

            <?php if ($isAdmin) { ?>
                <a class="primary-button" href="<?= $link->url('propertyType.create') ?>">
                    + Pridať typ
                </a>
            <?php } ?>
        </div>

        <div class="entity-table-wrap">
            <table class="entity-table">
                <thead>
                <tr>
                    <th>Názov</th>
                    <th>Popis</th>
                    <th>Počet nehnuteľností</th>
                    <?php if ($isAdmin) { ?>
                        <th>Akcie</th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($propertyTypes as $propertyType) { ?>
                    <tr>
                        <td>
                            <a class="text-link"
                               href="<?= $link->url('propertyType.show', ['id' => $propertyType->id]) ?>">
                                <?= htmlspecialchars($propertyType->name) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($propertyType->description ?? '') ?></td>
                        <td><?= count($propertyType->properties()) ?></td>

                        <?php if ($isAdmin) { ?>
                            <td>
                                <div class="inline-actions">
                                    <a class="secondary-button"
                                       href="<?= $link->url('propertyType.edit', ['id' => $propertyType->id]) ?>">
                                        Upraviť
                                    </a>

                                    <form
                                        action="<?= $link->url('propertyType.delete', ['id' => $propertyType->id]) ?>"
                                        method="POST"
                                    >
                                        <button class="danger-button" type="submit">
                                            Vymazať
                                        </button>
                                    </form>
                                </div>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
