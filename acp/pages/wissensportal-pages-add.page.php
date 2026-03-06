<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/acp/lib/wissensportal-pages.lib.php"); ?>

<form method="POST" class="d-flex flex-column">
    <div class="mb-4">
        <label for="name" class="form-label">Name der Seite</label>
        <input type="text" class="mb-3 form-control" id="name" name="name" required>
    </div>
    <div class="mb-4">
        <label for="url" class="form-label">URL der Seite</label>
        <input type="text" class="mb-3 form-control" id="url" name="url" required>
    </div>
    <div class="mb-4">
        <label for="content" class="form-label">Allgemeiner Inhalt</label>
        <textarea data-ckeditor="true" id="content" name="content"></textarea>
    </div>
    <?php for($i = 1; $i <= 5; $i++): ?>
        <div class="mb-4">
            <label for="snippet_<?= $i ?>_title" class="form-label">Name des Abschnitts <?= $i ?></label>
            <input type="text" class="mb-3 form-control" id="snippet_<?= $i ?>_title" name="snippet_<?= $i ?>_title"<?= $i === 1 ? ' required' : '' ?>>
            <label for="snippet_<?= $i ?>" class="form-label">Inhalt des Abschnitts <?= $i ?></label>
            <textarea data-ckeditor="true" id="snippet_<?= $i ?>" name="snippet_<?= $i ?>"<?= $i === 1 ? ' required' : '' ?>></textarea>
        </div>
    <?php endfor; ?>

    <div class="mb-4">
        <label for="category" class="form-label">Kategorie</label>
        <select class="form-select" id="category" name="category" required>
            <option value="">Bitte wählen</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>">
                    <?= htmlspecialchars($category['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Speichern</button>
</form>