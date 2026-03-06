<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/header.php"); ?>

<?php
$page = trim((string)($_GET['page'] ?? 'index'));

$stmt = $connection->prepare(
        "SELECT *
     FROM wissensportal_pages
     WHERE url = :url
     LIMIT 1"
);
$stmt->execute([':url' => $page]);
$wissensportalPage = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$wissensportalPage) {
    http_response_code(404);
    ?>
    <div class="alert alert-danger" role="alert">
        Die angeforderte Wissensportal-Seite wurde nicht gefunden (404).
    </div>
    <?php
} else {
    ?>
    <div class="p-3">
        <h1 class="h3 mb-5"><?= htmlspecialchars($wissensportalPage['title']) ?></h1>
        <div class="mb-4">
            <div class="ck-content"><?= $wissensportalPage['content'] ?></div>
        </div>
        <?php for ($i = 1; $i <= 5; $i++):
            $snippetTitle = trim((string)($wissensportalPage["snippet_{$i}_title"] ?? ''));
            $snippetContent = trim((string)($wissensportalPage["snippet_{$i}"] ?? ''));
            if ($snippetTitle === '' && $snippetContent === '') {
                continue;
            }
            ?>
            <article class="mb-5">
                <?php if ($snippetTitle !== ''): ?>
                    <h3 class="snippet-title"><?= htmlspecialchars($snippetTitle) ?></h3>
                <?php endif; ?>
                <div class="ck-content"><?= $snippetContent ?></div>
            </article>
        <?php endfor; ?>
    </div>
    <div class="d-flex mt-auto justify-content-end mt-4">
        <?php if (auth_is_admin()): ?>
            <a href="/acp/index.php?page=wissensportal-page-edit&id=<?= (int)$wissensportalPage['id'] ?>" class="btn btn-primary">Seite bearbeiten</a>
        <?php endif; ?>
    </div>
    <?php
}
?>

<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/footer.php"); ?>
