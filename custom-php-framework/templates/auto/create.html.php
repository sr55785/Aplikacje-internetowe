<?php

/** @var \App\Model\Samochody $item */
/** @var \App\Service\Router $router */

$title = 'Dodaj samochód';
$bodyClass = "edit";

ob_start(); ?>
    <h1>Dodaj samochód</h1>
    <form action="<?= $router->generatePath('auto-create') ?>" method="post" class="edit-form">
        <input type="hidden" name="action" value="auto-create">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form.html.php'; ?>
    </form>

    <a href="<?= $router->generatePath('auto-index') ?>">Back to list</a>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
