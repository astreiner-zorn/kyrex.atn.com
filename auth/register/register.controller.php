<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (empty($csrfToken) || !hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        http_response_code(403);
        echo "Ungültige Anfrage (CSRF-Token).";
        exit;
    }

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    // Werte aus dem Formular holen
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password']  ?? '';
    $password_rpt = $_POST['password_rpt'] ?? '';
    $aboutYou = $_POST['aboutYou'] ?? '';
    $source = trim($_POST['source'] ?? '');

    $allowedSources = ['sourceApplications', 'sourceGoogle', 'sourceWoltlab', 'sourceOther'];
    if (!in_array($source, $allowedSources, true)) {
        $source = '';
    }

    if (empty($username) || empty($email) || empty($password) || empty($password_rpt)) {
        echo "Bitte füllen Sie alle Pflichtfelder aus.";
        exit;
    } else if ($password !== $password_rpt) {
        echo "Die Passwörter stimmen nicht überein.";
        exit;
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Bitte geben Sie eine gültige E-Mail-Adresse ein.";
        exit;
    } else {
        // Passwort hashen
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Benutzer in die Datenbank einfügen
        $sql = "INSERT INTO users (username, email, password, aboutYou, source) VALUES (:username, :email, :password, :aboutYou, :source)";
        $statement = $connection->prepare($sql);
        $statement->bindParam(':username', $username);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':password', $hashedPassword);
        $statement->bindParam(':aboutYou', $aboutYou);
        $statement->bindParam(':source', $source);

        try {
            $statement->execute();
            header("Location: /index.php?page=index");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                echo "Der Benutzername oder die E-Mail-Adresse ist bereits vergeben.";
            } else {
                echo "Fehler bei der Registrierung: " . $e->getMessage();
            }
            exit;
        }
    }
}