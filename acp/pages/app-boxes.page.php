<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/acp/lib/app-boxes.lib.php"); ?>

<?php
$error = '';
$action = (string)($_POST['action'] ?? 'create_box');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'update_link') {
        $tableName = (string)($_POST['table_name'] ?? '');
        $linkId = (int)($_POST['link_id'] ?? 0);
        $linkName = trim((string)($_POST['link_name'] ?? ''));
        $linkUrl = trim((string)($_POST['link_url'] ?? ''));

        if ($tableName === '' || $linkId <= 0 || $linkName === '' || $linkUrl === '') {
            $error = 'Bitte alle Felder für den Link ausfüllen.';
        } else {
            try {
                appBoxesUpdateLink($connection, $tableName, $linkId, $linkName, $linkUrl);
                header('Location: /acp/index.php?page=app-boxes&updated=1');
                exit;
            } catch (Throwable $e) {
                $error = 'Link konnte nicht aktualisiert werden: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'delete_link') {
        $tableName = (string)($_POST['table_name'] ?? '');
        $linkId = (int)($_POST['link_id'] ?? 0);

        if ($tableName === '' || $linkId <= 0) {
            $error = 'Link konnte nicht gelöscht werden.';
        } else {
            try {
                appBoxesDeleteLink($connection, $tableName, $linkId);
                header('Location: /acp/index.php?page=app-boxes&deleted=1');
                exit;
            } catch (Throwable $e) {
                $error = 'Link konnte nicht gelöscht werden: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'add_link') {
        $tableName = (string)($_POST['table_name'] ?? '');
        $linkName = trim((string)($_POST['link_name'] ?? ''));
        $linkUrl = trim((string)($_POST['link_url'] ?? ''));

        if ($tableName === '' || $linkName === '' || $linkUrl === '') {
            $error = 'Bitte Name und URL für den neuen Link ausfüllen.';
        } else {
            try {
                appBoxesAddLink($connection, $tableName, $linkName, $linkUrl);
                header('Location: /acp/index.php?page=app-boxes&added=1');
                exit;
            } catch (Throwable $e) {
                $error = 'Link konnte nicht hinzugefügt werden: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'update_box') {
        $sourceTableName = (string)($_POST['source_table_name'] ?? '');
        $boxName = trim((string)($_POST['box_name'] ?? ''));
        $categoryId = (int)($_POST['category_id'] ?? 0);

        $categories = getCategories($connection);
        $categoryName = '';
        foreach ($categories as $category) {
            if ((int)$category['id'] === $categoryId) {
                $categoryName = (string)$category['name'];
                break;
            }
        }

        if ($sourceTableName === '' || $boxName === '' || $categoryName === '') {
            $error = 'Box konnte nicht aktualisiert werden. Bitte Name und Kategorie prüfen.';
        } else {
            $targetTableName = appBoxesBuildTableName($categoryName, $boxName);

            try {
                appBoxesRenameTable($connection, $sourceTableName, $targetTableName);
                header('Location: /acp/index.php?page=app-boxes&boxUpdated=1');
                exit;
            } catch (Throwable $e) {
                $error = 'Box konnte nicht aktualisiert werden: ' . $e->getMessage();
            }
        }
    } else {
        $boxName = trim((string)($_POST['boxName'] ?? ''));
        $categoryId = (int)($_POST['category'] ?? 0);

        $categories = getCategories($connection);
        $categoryName = '';
        foreach ($categories as $category) {
            if ((int)$category['id'] === $categoryId) {
                $categoryName = (string)$category['name'];
                break;
            }
        }

        if ($boxName === '' || $categoryName === '') {
            $error = 'Bitte Boxname und Kategorie angeben.';
        } else {
            $tableName = appBoxesBuildTableName($categoryName, $boxName);

            try {
                if (appBoxesTableExists($connection, $tableName)) {
                    throw new RuntimeException('Diese Box existiert bereits. Bitte über die Bearbeitung anpassen.');
                }

                appBoxesEnsureTable($connection, $tableName);

                $links = [];
                $firstLinkName = trim((string)($_POST['linkName'] ?? ''));
                $firstLinkUrl = trim((string)($_POST['linkURL'] ?? ''));
                if ($firstLinkName !== '' && $firstLinkUrl !== '') {
                    $links[] = ['name' => $firstLinkName, 'url' => $firstLinkUrl];
                }

                foreach ($_POST as $key => $value) {
                    if (!preg_match('/^linkName_(\d+)$/', (string)$key, $matches)) {
                        continue;
                    }

                    $index = (int)$matches[1];
                    $extraName = trim((string)$value);
                    $extraUrl = trim((string)($_POST['linkURL_' . $index] ?? ''));

                    if ($extraName === '' || $extraUrl === '') {
                        continue;
                    }

                    $links[] = ['name' => $extraName, 'url' => $extraUrl];
                }

                if (empty($links)) {
                    $error = 'Mindestens ein Link wird benötigt.';
                } else {
                    foreach ($links as $sortOrder => $link) {
                        appBoxesInsertLink(
                            $connection,
                            $tableName,
                            (string)$link['name'],
                            (string)$link['url'],
                            $sortOrder
                        );
                    }

                    header('Location: /acp/index.php?page=app-boxes&saved=1');
                    exit;
                }
            } catch (Throwable $e) {
                $error = 'Speichern fehlgeschlagen: ' . $e->getMessage();
            }
        }
    }
}

$categories = getCategories($connection);
$boxes = appBoxesGetAllBoxes($connection);
?>

<?php if (!empty($_GET['saved'])): ?>
    <div class="alert alert-success">Box und Links wurden gespeichert.</div>
<?php endif; ?>

<?php if (!empty($_GET['updated'])): ?>
    <div class="alert alert-success">Link wurde aktualisiert.</div>
<?php endif; ?>

<?php if (!empty($_GET['deleted'])): ?>
    <div class="alert alert-success">Link wurde gelöscht.</div>
<?php endif; ?>

<?php if (!empty($_GET['added'])): ?>
    <div class="alert alert-success">Link wurde hinzugefügt.</div>
<?php endif; ?>

<?php if (!empty($_GET['boxUpdated'])): ?>
    <div class="alert alert-success">Box wurde aktualisiert.</div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if (!empty($boxes)): ?>
    <div class="card border-0 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">Boxname</th>
                        <th scope="col">Kategorie</th>
                        <th scope="col">Box bearbeiten</th>
                        <th scope="col" class="pe-3">Links bearbeiten</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($boxes as $box): ?>
                        <tr>
                            <td class="ps-3"><?= htmlspecialchars((string)$box['box_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$box['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-2 align-items-center">
                                    <input type="hidden" name="action" value="update_box">
                                    <input type="hidden" name="source_table_name" value="<?= htmlspecialchars((string)$box['table_name'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="text" class="form-control form-control-sm" name="box_name" value="<?= htmlspecialchars((string)$box['box_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    <select class="form-select form-select-sm" name="category_id" required>
                                        <option value="">Kategorie</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= (int)$category['id'] ?>" <?= ((int)$box['category_id'] === (int)$category['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars((string)$category['name'], ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Speichern</button>
                                </form>
                            </td>
                            <td class="pe-3">
                                <?php if (empty($box['links'])): ?>
                                    <div class="small text-muted">Keine Links vorhanden.</div>
                                <?php else: ?>
                                    <?php foreach ($box['links'] as $link): ?>
                                        <div class="d-flex gap-2 mb-2 align-items-center">
                                            <form method="POST" class="d-flex gap-2 flex-grow-1">
                                                <input type="hidden" name="action" value="update_link">
                                                <input type="hidden" name="table_name" value="<?= htmlspecialchars((string)$box['table_name'], ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="link_id" value="<?= (int)$link['id'] ?>">
                                                <input type="text" class="form-control form-control-sm" name="link_name" value="<?= htmlspecialchars((string)$link['link_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                                                <input type="text" class="form-control form-control-sm" name="link_url" value="<?= htmlspecialchars((string)$link['link_url'], ENT_QUOTES, 'UTF-8') ?>" required>
                                                <button type="submit" class="btn btn-outline-primary btn-sm">Speichern</button>
                                            </form>
                                            <form method="POST" onsubmit="return confirm('Diesen Link wirklich löschen?');">
                                                <input type="hidden" name="action" value="delete_link">
                                                <input type="hidden" name="table_name" value="<?= htmlspecialchars((string)$box['table_name'], ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="link_id" value="<?= (int)$link['id'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Löschen</button>
                                            </form>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <form method="POST" class="d-flex gap-2 mt-2">
                                    <input type="hidden" name="action" value="add_link">
                                    <input type="hidden" name="table_name" value="<?= htmlspecialchars((string)$box['table_name'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="text" class="form-control form-control-sm" name="link_name" placeholder="Neuer Linkname" required>
                                    <input type="text" class="form-control form-control-sm" name="link_url" placeholder="/neue-url.php" required>
                                    <button type="submit" class="btn btn-outline-success btn-sm">Hinzufügen</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<form method="POST" class="d-flex flex-column">
    <input type="hidden" name="action" value="create_box">
    <div id="entriesContainer">
        <div class="mb-4">
            <label for="boxName" class="form-label">Box anlegen</label>
            <input type="text" class="form-control" id="boxName" name="boxName" required>
        </div>
        <div class="mb-4">
            <label for="linkName" class="form-label">Name des Links</label>
            <input type="text" class="form-control" id="linkName" name="linkName" required>
        </div>
        <div class="mb-4">
            <label for="linkURL" class="form-label">URL</label>
            <input type="text" class="form-control" id="linkURL" name="linkURL" required>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Kategorie</label>
            <select class="form-select" aria-label="category" id="category" name="category" required>
                <option value="">Bitte wählen</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id'] ?>">
                        <?= htmlspecialchars((string)$category['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="addMore" name="addMore">
            <label class="form-check-label" for="addMore">
                Weiteren Link hinzufügen
            </label>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Speichern</button>
</form>

<script>
    const addMoreCheckbox = document.getElementById('addMore');
    const entriesContainer = document.getElementById('entriesContainer');
    let entryCount = 1;

    function createEntryBlock(index) {
        const wrapper = document.createElement('div');
        wrapper.dataset.index = String(index);

        wrapper.innerHTML = `
            <div class="mb-4">
                <label for="linkName_${index}" class="form-label">Name des Links</label>
                <input type="text" class="form-control" id="linkName_${index}" name="linkName_${index}" required>
            </div>
            <div class="mb-4">
                <label for="linkURL_${index}" class="form-label">URL</label>
                <input type="text" class="form-control" id="linkURL_${index}" name="linkURL_${index}" required>
            </div>
        `;

        return wrapper;
    }

    if (addMoreCheckbox && entriesContainer) {
        addMoreCheckbox.addEventListener('change', function() {
            if (!this.checked) {
                return;
            }

            const newEntry = createEntryBlock(entryCount);
            entriesContainer.appendChild(newEntry);
            entryCount += 1;

            this.checked = false;
        });
    }
</script>