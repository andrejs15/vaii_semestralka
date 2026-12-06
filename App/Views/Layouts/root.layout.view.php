<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= App\Configuration::APP_NAME ?></title>
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
    <script src="<?= $link->asset('js/script.js') ?>"></script>
</head>
<body>
<div class="page-shell">
    <header class="site-header">
        <a class="brand" href="<?= $link->url('home.index') ?>">
            <strong>Real</strong><span>Estate</span>
        </a>

        <nav class="main-nav">
            <a href="<?= $link->url('home.index') ?>">Buy</a>
            <a href="<?= $link->url('propertyType.index') ?>">Typy</a>

            <?php if ($user->isLoggedIn()) { ?>
                <a href="<?= $link->url('property.mine') ?>">Moje ponuky</a>
            <?php } ?>

            <?php if ($isAdmin) { ?>
                <a href="<?= $link->url('admin.index') ?>">Admin</a>
            <?php } ?>
        </nav>

        <div class="header-actions">
            <?php if ($user->isLoggedIn()) { ?>

                <a
                    class="primary-button"
                    href="<?= $link->url('property.create') ?>"
                >
                    + Add Listing
                </a>

                <span>
                    <?= e($user->getName()) ?>
                    <?php if ($isAdmin) { ?>
                        (admin)
                    <?php } ?>
                </span>

                <a href="<?= $link->url('auth.logout') ?>">
                    Odhlásiť
                </a>

            <?php } else { ?>

                <a href="<?= $link->url('auth.login') ?>">
                    Prihlásiť
                </a>

                <a
                    class="primary-button"
                    href="<?= $link->url('auth.register') ?>"
                >
                    Registrovať
                </a>

            <?php } ?>
        </div>
    </header>

    <?= $contentHTML ?>

    <footer class="site-footer">
        <section class="footer-column footer-intro">
            <h3>RealEstate</h3>
            <p>Jednoduchá platforma na prehliadanie a správu ponúk nehnuteľností.</p>
        </section>

        <section class="footer-column">
            <h3>Navigácia</h3>
            <a href="<?= $link->url('home.index') ?>">Buy</a>
            <a href="<?= $link->url('propertyType.index') ?>">Typy nehnuteľností</a>

            <?php if ($user->isLoggedIn()) { ?>
                <a href="<?= $link->url('property.mine') ?>">Moje ponuky</a>
            <?php } ?>
        </section>

        <section class="footer-column">
            <h3>Môj účet</h3>

            <?php if ($user->isLoggedIn()) { ?>

                <p>
                    <?= e($user->getName()) ?>
                    <?php if ($isAdmin) { ?>
                        (admin)
                    <?php } ?>
                </p>

                <?php if ($isAdmin) { ?>
                    <a href="<?= $link->url('admin.index') ?>">
                        Administrácia
                    </a>
                <?php } ?>

                <a href="<?= $link->url('auth.logout') ?>">
                    Odhlásiť
                </a>

            <?php } else { ?>

                <a href="<?= $link->url('auth.login') ?>">
                    Prihlásenie
                </a>

                <a href="<?= $link->url('auth.register') ?>">
                    Registrácia
                </a>

            <?php } ?>
        </section>

        <section class="footer-column">
            <h3>Kontakt</h3>
            <p>info@realestate.sk</p>
            <p>+421 900 000 000</p>
        </section>
    </footer>
</div>
</body>
</html>
