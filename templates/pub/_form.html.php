<?php
    /** @var $post ?\App\Model\Pub */
?>

<div class="form-group">
    <label for="subject">Pub</label>
    <input type="text" id="subject" name="post[subject]" value="<?= $post ? htmlspecialchars($post->getSubject() ?? '', ENT_QUOTES) : '' ?>">
</div>

<div class="form-group">
    <label for="content">Podsumowanie</label>
    <textarea id="content" name="post[content]"><?= $post ? htmlspecialchars($post->getContent() ?? '', ENT_QUOTES) : '' ?></textarea>
</div>

<div class="form-group">
    <label for="rating">Ocena</label>
    <input type="number" id="rating" name="post[rating]" min="1" max="10" step="0.1" value="<?= $post && $post->getRating() !== null ? number_format($post->getRating(), 1, '.', '') : '' ?>">
</div>

<div class="form-group">
    <label></label>
    <input type="submit" value="Submit">
</div>
