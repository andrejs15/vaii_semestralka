<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">

                    <h5 class="card-title text-center">
                        Registrácia
                    </h5>

                    <?php if (!empty($message)) { ?>
                        <div class="text-center text-danger mb-3">
                            <?= e($message) ?>
                        </div>
                    <?php } ?>

                    <form
                        method="post"
                        action="<?= $link->url('auth.storeRegister') ?>"
                    >

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Meno
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">
                                Username
                            </label>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Heslo
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="passwordConfirmation" class="form-label">
                                Potvrdenie hesla
                            </label>

                            <input
                                type="password"
                                id="passwordConfirmation"
                                name="passwordConfirmation"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="text-center">
                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Registrovať
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>