<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/auth/login/login.controller.php"); ?>

<div class="sidebar-section userArea mt-auto">
    <?php if (!empty($currentUser)): ?>
        <div class="section-title">Angemeldet als: <?= htmlspecialchars($currentUser['username'], ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="p-3">
            <div class="small text-muted mb-2">Rolle: <?= $admin ? 'Administrator' : 'Benutzer'; ?></div>
            <a href="/index.php?page=protected" class="btn btn-primary btn-sm w-100 mb-2">Geschützter Bereich</a>
            <?php if ($admin): ?>
                <a href="/acp/index.php" class="btn btn-warning btn-sm w-100 mb-2">Adminbereich</a>
            <?php endif; ?>
            <form method="POST" class="d-grid">
                <input type="hidden" name="csrf_login_token" value="<?= htmlspecialchars($_SESSION['csrf_login_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit" name="logout" value="1" class="btn btn-danger btn-sm">Ausloggen</button>
            </form>
        </div>
    <?php else: ?>
        <div class="section-title">Anmelden</div>
        <?php if (!empty($loginError)): ?>
            <div class="p-3 pb-0">
                <div class="alert alert-danger small mb-2"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        <?php endif; ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/auth/login/login.form.php"; ?>
    <?php endif; ?>
</div>