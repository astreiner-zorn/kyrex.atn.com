<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/pages/controller/RateNumbers.controller.php"); ?>

<?php if ($feedbackMessage !== null): ?>
    <div class="alert alert-<?= $feedbackType; ?> p-3 text-center">
        <p class="mb-0"><?= htmlspecialchars($feedbackMessage); ?></p>
    </div>
<?php endif; ?>

<?php if ($gameIsRunning): ?>
    <div class="alert alert-info p-3 text-center">
        <p class="mb-0">Laufendes Spiel. Bisherige Versuche: <?= $attempts; ?></p>
    </div>

    <form method="POST" class="p-3 d-flex flex-column">
        <div class="mb-2">
            <label for="yourNumber" class="form-label">Deine Zahl</label>
            <input type="number" class="form-control" id="yourNumber" name="yourNumber" required>
        </div>
        <button type="submit" class="btn btn-primary">Absenden</button>
    </form>

    <form method="POST" class="px-3 pb-3">
        <button type="submit" class="btn btn-outline-secondary" name="resetGame" value="1">Spiel zurücksetzen</button>
    </form>
<?php else: ?>
    <form method="POST" class="p-3 d-flex flex-column">
        <div class="mb-2">
            <label for="startNumber" class="form-label">Startnummer</label>
            <input type="number" class="form-control" id="startNumber" name="startNumber" value="<?= $startNumberValue; ?>"
                required>
        </div>
        <div class="mb-2">
            <label for="endNumber" class="form-label">Endnummer</label>
            <input type="number" class="form-control" id="endNumber" name="endNumber" value="<?= $endNumberValue; ?>"
                required>
        </div>
        <button type="submit" class="btn btn-primary">Spiel starten</button>
    </form>
<?php endif; ?>