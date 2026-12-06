<?php
/** @var \App\Models\Property[] $properties */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="entity-page">
    <section class="entity-card">
        <div class="entity-header">
            <div>
                <h1>Moje ponuky</h1>
                <p>Nehnuteľnosti vytvorené aktuálne prihláseným používateľom.</p>
            </div>

            <a class="primary-button" href="<?= $link->url('property.create') ?>">
                + Add Listing
            </a>
        </div>

        <?php if ($properties === []) { ?>
            <p>Zatiaľ nemáte vytvorenú žiadnu ponuku.</p>
        <?php } else { ?>
            <div class="entity-table-wrap">
                <table class="entity-table">
                    <thead>
                    <tr>
                        <th>Názov</th>
                        <th>Lokalita</th>
                        <th>Cena</th>
                        <th>Akcie</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($properties as $property) { ?>
                        <tr>
                            <td>
                                <a class="text-link"
                                   href="<?= $link->url('property.show', ['id' => $property->id]) ?>">
                                    <?= htmlspecialchars($property->title) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($property->location) ?></td>
                            <td><?= number_format((int)$property->price, 0, ',', ' ') ?> €</td>
                            <td>
                                <div class="inline-actions">
                                    <a class="secondary-button"
                                       href="<?= $link->url('property.edit', ['id' => $property->id]) ?>">
                                        Upraviť
                                    </a>

                                    <form
                                        action="<?= $link->url('property.delete', ['id' => $property->id]) ?>"
                                        method="POST"
                                    >
                                        <button class="danger-button" type="submit">
                                            Vymazať
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </section>
</main>
