<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/acp/lib/wissensportal-pages.lib.php"); ?>

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <h1 class="h4 mb-0">Wissensportal-Seiten</h1>
    <a href="/acp/index.php?page=wissensportal-pages-add" class="btn btn-primary">Neue Seite hinzufügen</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger mb-3"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0">
    <div class="card-body p-0">
        <?php if (empty($pages)): ?>
            <div class="alert alert-info m-3 mb-0">Keine Seiten vorhanden.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Kategorie</th>
                        <th scope="col" class="pe-3">URL</th>
                        <th scope="col" class="pe-3">Aktion</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($pages as $page): ?>
                        <tr>
                            <td class="ps-3"><?= htmlspecialchars($page['id']) ?></td>
                            <td><a class="text-decoration-none" href="/wissensportal.php?page=<?= htmlspecialchars($page['url']) ?>"><?= htmlspecialchars($page['title']) ?></a></td>
                            <td><?= htmlspecialchars($page['category_name'] ?? '-') ?></td>
                            <td class="pe-3"><?= htmlspecialchars($page['url']) ?></td>
                            <td class="pe-3"><a class="text-decoration-none" href="/acp/index.php?page=wissensportal-page-edit&id=<?= $page['id'] ?>">Bearbeiten</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
