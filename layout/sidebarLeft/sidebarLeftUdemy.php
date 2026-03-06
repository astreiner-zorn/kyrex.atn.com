<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/acp/lib/app-boxes.lib.php"); ?>
<?php $sidebarSections = appBoxesGetSectionsByCategory($connection, 'udemy'); ?>

<?php if (empty($sidebarSections)): ?>
    <div class="sidebar-section">
        <div class="section-title">Eigene Werke</div>
        <div class="list-group list-group-flush">
            <div class="list-group-item">Noch keine Einträge vorhanden.</div>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($sidebarSections as $section): ?>
        <div class="sidebar-section">
            <div class="section-title"><?= htmlspecialchars((string)$section['title'], ENT_QUOTES, 'UTF-8') ?></div>
            <div class="list-group list-group-flush">
                <?php foreach ($section['links'] as $link): ?>
                    <a class="list-group-item d-flex align-items-center gap-2" href="<?= htmlspecialchars((string)$link['link_url'], ENT_QUOTES, 'UTF-8') ?>">
                        <i class="fas fa-plus-circle"></i><span><?= htmlspecialchars((string)$link['link_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?><?php
