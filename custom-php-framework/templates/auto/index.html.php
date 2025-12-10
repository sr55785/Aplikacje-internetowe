<?php

/** @var \App\Model\Samochody[] $items */
/** @var \App\Service\Router $router */

$title = 'Lista samochodów';
$bodyClass = 'index';

ob_start(); ?>
    <h1>Samochody</h1>

    <a href="<?= $router->generatePath('auto-create') ?>">Create new</a>

    <ul class="index-list">
        <?php foreach ($items as $item): ?>
            <li><h3><?= $item->getMarka() ?></h3>
                <h4><?= $item->getModel() ?></h4>
                <ul class="action-list">
                    <li><a href="<?= $router->generatePath('auto-show', ['id' => $item->getId()]) ?>">Details</a></li>
                    <li><a href="<?= $router->generatePath('auto-edit', ['id' => $item->getId()]) ?>">Edit</a></li>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>

<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
