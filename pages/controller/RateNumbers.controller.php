<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$feedbackType = null;
$feedbackMessage = null;
$startNumberValue = 1;
$endNumberValue = 100;

if (isset($_SESSION['rateNumbers_start'])) {
    $startNumberValue = (int)$_SESSION['rateNumbers_start'];
}

if (isset($_SESSION['rateNumbers_end'])) {
    $endNumberValue = (int)$_SESSION['rateNumbers_end'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['resetGame'])) {
        unset(
            $_SESSION['rateNumbers_start'],
            $_SESSION['rateNumbers_end'],
            $_SESSION['rateNumbers_random'],
            $_SESSION['rateNumbers_attempts']
        );

        $startNumberValue = 1;
        $endNumberValue = 100;
    } elseif (isset($_POST['startNumber'], $_POST['endNumber'])) {
        $startNumber = (int)$_POST['startNumber'];
        $endNumber = (int)$_POST['endNumber'];

        $startNumberValue = $startNumber;
        $endNumberValue = $endNumber;

        if ($startNumber > $endNumber) {
            $feedbackType = 'danger';
            $feedbackMessage = 'Die Startnummer darf nicht größer als die Endnummer sein.';
        } else {
            $_SESSION['rateNumbers_start'] = $startNumber;
            $_SESSION['rateNumbers_end'] = $endNumber;
            $_SESSION['rateNumbers_random'] = rand($startNumber, $endNumber);
            $_SESSION['rateNumbers_attempts'] = 0;

            $feedbackType = 'success';
            $feedbackMessage = 'Zufallszahl wurde erstellt. Viel Glück beim Raten!';
        }
    } elseif (isset($_POST['yourNumber'], $_SESSION['rateNumbers_random'])) {
        $yourNumber = (int)$_POST['yourNumber'];
        $randomNumber = (int)$_SESSION['rateNumbers_random'];

        $_SESSION['rateNumbers_attempts'] = (int)($_SESSION['rateNumbers_attempts'] ?? 0) + 1;
        $attempts = (int)$_SESSION['rateNumbers_attempts'];

        if ($yourNumber === $randomNumber) {
            $feedbackType = 'success';
            $feedbackMessage = 'Herzlichen Glückwunsch! Du hast die Zahl in ' . $attempts . ' Versuch(en) gefunden.';
            unset(
                $_SESSION['rateNumbers_start'],
                $_SESSION['rateNumbers_end'],
                $_SESSION['rateNumbers_random'],
                $_SESSION['rateNumbers_attempts']
            );

            $startNumberValue = 1;
            $endNumberValue = 100;
        } elseif ($yourNumber < $randomNumber) {
            $feedbackType = 'warning';
            $feedbackMessage = 'Deine Zahl ist zu niedrig, versuche es erneut.';
        } else {
            $feedbackType = 'warning';
            $feedbackMessage = 'Deine Zahl ist zu hoch, versuche es erneut.';
        }
    }
}

$gameIsRunning = isset($_SESSION['rateNumbers_random']);
$attempts = (int)($_SESSION['rateNumbers_attempts'] ?? 0);


