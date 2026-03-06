<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/acp/lib/app-categorys.lib.php"); ?>

<?php if (!empty($_GET['saved'])): ?>
    <div class="alert alert-success">Kategorie wurde erstellt.</div>
<?php endif; ?>

<?php if (!empty($_GET['updated'])): ?>
    <div class="alert alert-success">Kategorie wurde aktualisiert.</div>
<?php endif; ?>

<?php if (!empty($appCategoryError)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($appCategoryError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if(empty($category)): ?>
    <div class="alert-info">Keine Kategorien vorhanden</div>
<?php else: ?>
    <table class="table table-borderless">
        <thead>
            <tr>
                <th>Name</th>
                <th>Aktion</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($category as $cat): ?>
                <tr>
                    <td class="align-middle"><?php echo htmlspecialchars((string)$cat['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form method="POST" class="d-flex gap-2 align-items-center">
                            <input type="hidden" name="category_id" value="<?= (int)$cat['id'] ?>">
                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars((string)$cat['name'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <button type="submit" name="updateCategory" value="1" class="btn btn-outline-primary btn-sm">Speichern</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

    <form method="POST" class="mt-5 d-flex flex-column">
        <input type="text" class="form-control" id="name" name="name" placeholder="Name der Kategorie" required>
        <button type="submit" name="createCategory" value="1" class="mt-3 mb-2 btn btn-primary">Absenden</button>
    </form>

