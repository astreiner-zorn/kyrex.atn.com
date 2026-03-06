<form method="POST" class="p-3 d-flex flex-column">
    <input type="hidden" name="csrf_login_token" value="<?= htmlspecialchars($_SESSION['csrf_login_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <div class="mb-3">
        <label for="username" class="form-label">Benutzername</label>
        <input type="text" class="form-control" id="username" name="username" required="">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Passwort</label>
        <input type="password" class="form-control" id="password" name="password" required="">
    </div>
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" value="1" id="remember_me" name="remember_me">
        <label class="form-check-label" for="remember_me">
            Eingeloggt bleiben
        </label>
    </div>
    <button type="submit" name="login" value="1" class="mb-2 btn btn-primary">Einloggen</button>
    <button type="reset" class="mb-2 btn btn-secondary">Passwort vergessen</button>
    <a href="index.php?page=register" class="mb-2 btn btn-danger">Registrieren</a>
</form>