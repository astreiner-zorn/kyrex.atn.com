<form method="POST" class="p-3 d-flex flex-column">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="mb-2">
        <label for="username" class="form-label">Benutzername</label>
        <input type="text" class="form-control" id="username" name="username" required>
    </div>

    <div class="my-2">
        <label for="email" class="form-label">E-Mail Adresse</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="my-2">
        <label for="password" class="form-label">Passwort</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <div class="my-2">
        <label for="password_rpt" class="form-label">Passwort wiederholen</label>
        <input type="password" class="form-control" id="password_rpt" name="password_rpt" required>
    </div>

    <div class="my-2">
        <label for="aboutYou" class="form-label">Erzähl uns etwas über dich</label>
        <textarea class="d-none" id="aboutYou" name="aboutYou"></textarea>
        <div id="editor" data-ckeditor="true" data-source-textarea="aboutYou" data-editor-height="320px"></div>
    </div>

    <div class="my-2">
        <label for="source" class="form-label">Wie bist du auf uns aufmerksam geworden?</label>
        <select class="form-select" aria-label="sourceLabel" id="source" name="source" required>
            <option value="">Bitte auswählen</option>
            <option value="sourceApplications">Bewerbungen</option>
            <option value="sourceGoogle">Google</option>
            <option value="sourceWoltlab">WoltLab Szene</option>
            <option value="sourceOther">Sonstiges</option>
        </select>
    </div>

    <button type="submit" name="register" value="1" class="mt-3 mb-2 btn btn-primary">Jetzt registrieren</button>
</form>