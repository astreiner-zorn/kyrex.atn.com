<?php
auth_require_admin('/index.php');
$currentUser = auth_user();
?>

<div class="p-3">
    <h4 class="mb-3">Adminbereich</h4>
    <p class="mb-2">Willkommen, <?= htmlspecialchars($currentUser['username'], ENT_QUOTES, 'UTF-8'); ?>.</p>
    <p class="text-muted mb-0">Diese Seite ist nur für Administratoren sichtbar.</p>
</div>
