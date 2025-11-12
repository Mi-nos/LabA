<?php

/** @var \App\Model\Pub $post */
/** @var \App\Service\Router $router */

$title = 'Dorzuć Pub';
$bodyClass = "edit";

ob_start(); ?>
    <h1>Dorzuć Pub</h1>
    <form action="<?= $router->generatePath('pub-create') ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form.html.php'; ?>
        <input type="hidden" name="action" value="pub-create">
    </form>

    <a href="<?= $router->generatePath('pub-index') ?>">Powrót do listy</a>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
