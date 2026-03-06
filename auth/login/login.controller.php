<?php

$loginError = null;
$currentUser = auth_user();
$admin = auth_is_admin();
$user = auth_is_user();
$guest = auth_is_guest();

if (empty($_SESSION['csrf_login_token'])) {
    $_SESSION['csrf_login_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    $csrfToken = $_POST['csrf_login_token'] ?? '';
    if (empty($csrfToken) || !hash_equals($_SESSION['csrf_login_token'], $csrfToken)) {
        $loginError = "Ungültige Anfrage (CSRF-Token).";
    } else {
        auth_logout();
        $_SESSION['csrf_login_token'] = bin2hex(random_bytes(32));
        $currentUser = null;
        $admin = auth_is_admin();
        $user = auth_is_user();
        $guest = auth_is_guest();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $csrfToken = $_POST['csrf_login_token'] ?? '';

    if (empty($csrfToken) || !hash_equals($_SESSION['csrf_login_token'], $csrfToken)) {
        $loginError = "Ungültige Anfrage (CSRF-Token).";
    } else {
        $_SESSION['csrf_login_token'] = bin2hex(random_bytes(32));

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $loginError = "Bitte geben Sie einen Benutzernamen und ein Passwort ein.";
        } else {
            if (auth_users_has_role_column()) {
                $sql = "SELECT id, username, email, password, role FROM users WHERE username = :username LIMIT 1";
            } else {
                $sql = "SELECT id, username, email, password FROM users WHERE username = :username LIMIT 1";
            }
            $statement = $connection->prepare($sql);
            $statement->bindParam(':username', $username);
            $statement->execute();
            $foundUser = $statement->fetch(PDO::FETCH_ASSOC);

            if ($foundUser && password_verify($password, $foundUser['password'])) {
                $rememberMe = !empty($_POST['remember_me']);
                auth_login($foundUser, $rememberMe);
                $currentUser = auth_user();
                $admin = auth_is_admin();
                $user = auth_is_user();
                $guest = auth_is_guest();
                $loginError = null;
            } else {
                $loginError = "Benutzername oder Passwort ist falsch.";
            }
        }
    }
}
