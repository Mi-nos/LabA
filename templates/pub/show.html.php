<?php

/** @var \App\Model\Pub $post */
/** @var \App\Service\Router $router */

$title = "{$post->getSubject()} ({$post->getId()})";
$bodyClass = 'show';

ob_start(); ?>
    <h1><?= htmlspecialchars($post->getSubject() ?? '', ENT_QUOTES) ?></h1>
    <p><strong>Ocena:</strong> <?= $post->getRating() !== null ? number_format($post->getRating(), 1, '.', '') : 'brak' ?></p>
    <article>
        <?= nl2br(htmlspecialchars($post->getContent() ?? '', ENT_QUOTES));?>
    </article>

    <ul class="action-list">
        <li> <a href="<?= $router->generatePath('pub-index') ?>">Powrót do listy</a></li>
        <li><a href="<?= $router->generatePath('pub-edit', ['id'=> $post->getId()]) ?>">Edycja</a></li>
    </ul>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
