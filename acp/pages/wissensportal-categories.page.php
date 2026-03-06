<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/acp/lib/wissensportal-categories.lib.php"); ?>

<?php if (empty($category)): ?>
    <div class="alert-info">Keine Kategorien vorhanden</div>
<?php else: ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Wert</th>
        </tr>
        <?php foreach ($category as $cat) { ?>
            <tr>
                <td><?php echo htmlspecialchars($cat['name']); ?></td>
                <td><?php echo htmlspecialchars($cat['value']); ?></td>
            </tr>
        <?php } ?>
    </table>
<?php endif; ?>

<form method="post" class="mt-5">
    <div class="mb-4">
        <label for="name" class="form-label">Kategorie</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Kategorie">
    </div>
    <div class="mb-4">
        <label for="value" class="form-label">Wert</label>
        <input type="text" class="form-control" id="value" name="value" placeholder="Wert">
    </div>
    <button type="submit" class="btn btn-primary">Speichern</button>
</form>