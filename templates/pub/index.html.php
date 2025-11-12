<?php

/** @var \App\Model\Pub[] $posts */
/** @var \App\Service\Router $router */

$title = 'Pub List';
$bodyClass = 'index';

ob_start(); ?>
    <h1>Lista ulubionych pubów</h1>

    <a href="<?= $router->generatePath('pub-create') ?>">Nowy pub</a>

    <ul class="index-list">
        <?php foreach ($posts as $post): ?>
            <li>
                <h3><?= htmlspecialchars($post->getSubject() ?? '', ENT_QUOTES) ?>
                    <?php if ($post->getRating() !== null): ?>
                        <small>[<?= number_format($post->getRating(), 1, '.', '') ?>]</small>
                    <?php endif; ?>
                </h3>
                <ul class="action-list">
                    <li><a href="<?= $router->generatePath('pub-show', ['id' => $post->getId()]) ?>">Szczegóły</a></li>
                    <li><a href="<?= $router->generatePath('pub-edit', ['id' => $post->getId()]) ?>">Edycja</a></li>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>

<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
