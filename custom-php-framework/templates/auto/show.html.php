<?php

/** @var \App\Model\Samochody $item */
/** @var \App\Service\Router $router */

$title = "{$item->getMarka()} ({$item->getId()})";
$bodyClass = 'show';

ob_start(); ?>
    <h1><?= $item->getMarka() ?></h1>
    <article>
        <?= $item->getModel();?>
    </article>

    <ul class="action-list">
        <li> <a href="<?= $router->generatePath('auto-index') ?>">Back to list</a></li>
        <li><a href="<?= $router->generatePath('auto-edit', ['id'=> $item->getId()]) ?>">Edit</a></li>
    </ul>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
