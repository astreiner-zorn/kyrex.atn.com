<?php
$activeUrl = trim((string)($_GET['page'] ?? ''));

$stmt = $connection->prepare(
    "
        SELECT id, name, value
        FROM wissensportal_categories
        WHERE COALESCE(LOWER(value), '') IN ('templates', 'exercises', 'excersices', 'exercies')
           OR COALESCE(LOWER(name), '') IN ('vorlagen', 'übungen')
        ORDER BY id ASC
    "
);
$stmt->execute();
$rightCategories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $connection->prepare(
    "SELECT id, title, url, category FROM wissensportal_pages ORDER BY id ASC"
);
$stmt->execute();
$pages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pagesByCategory = [];
foreach ($pages as $page) {
    $categoryId = (int)($page['category'] ?? 0);
    if (!isset($pagesByCategory[$categoryId])) {
        $pagesByCategory[$categoryId] = [];
    }
    $pagesByCategory[$categoryId][] = $page;
}
?>

<!-- RECHTE SIDEBAR -->
<aside class="col-12 col-lg-3 col-xl-2 sticky-col content-fill d-none d-lg-flex flex-column">
    <?php if (empty($rightCategories)): ?>
        <div class="sidebar-section">
            <div class="section-title">Wissensportal</div>
            <div class="list-group list-group-flush">
                <div class="list-group-item">Keine Vorlagen/Übungen vorhanden.</div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($rightCategories as $category): ?>
            <?php $categoryId = (int)$category['id']; ?>
            <div class="sidebar-section">
                <div class="section-title"><?= htmlspecialchars($category['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                <div class="list-group list-group-flush">
                    <?php if (empty($pagesByCategory[$categoryId])): ?>
                        <div class="list-group-item">Keine Seiten in dieser Kategorie.</div>
                    <?php else: ?>
                        <?php foreach ($pagesByCategory[$categoryId] as $page): ?>
                            <?php
                            $pageUrl = (string)($page['url'] ?? '');
                            $isActive = ($activeUrl !== '' && $activeUrl === $pageUrl);
                            ?>
                            <a
                                class="list-group-item d-flex align-items-center gap-2<?= $isActive ? ' active' : '' ?>"
                                href="/wissensportal.php?page=<?= urlencode($pageUrl) ?>"
                                <?= $isActive ? 'aria-current="page"' : '' ?>
                            >
                                <i class="fas fa-plus-circle"></i><span><?= htmlspecialchars($page['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</aside>

<div class="offcanvas offcanvas-end d-lg-none" tabindex="-1" id="rightSidebarOffcanvas" aria-labelledby="rightSidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="rightSidebarOffcanvasLabel">Rechte Seitenleiste</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Schließen"></button>
    </div>
    <div class="offcanvas-body">
        <?php if (empty($rightCategories)): ?>
            <div class="sidebar-section">
                <div class="section-title">Wissensportal</div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item">Keine Vorlagen/Übungen vorhanden.</div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($rightCategories as $category): ?>
                <?php $categoryId = (int)$category['id']; ?>
                <div class="sidebar-section">
                    <div class="section-title"><?= htmlspecialchars($category['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="list-group list-group-flush">
                        <?php if (empty($pagesByCategory[$categoryId])): ?>
                            <div class="list-group-item">Keine Seiten in dieser Kategorie.</div>
                        <?php else: ?>
                            <?php foreach ($pagesByCategory[$categoryId] as $page): ?>
                                <?php
                                $pageUrl = (string)($page['url'] ?? '');
                                $isActive = ($activeUrl !== '' && $activeUrl === $pageUrl);
                                ?>
                                <a
                                    class="list-group-item d-flex align-items-center gap-2<?= $isActive ? ' active' : '' ?>"
                                    href="/wissensportal.php?page=<?= urlencode($pageUrl) ?>"
                                    <?= $isActive ? 'aria-current="page"' : '' ?>
                                >
                                    <i class="fas fa-plus-circle"></i><span><?= htmlspecialchars($page['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>