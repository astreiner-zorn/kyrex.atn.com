<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/header.php"); ?>

<?php
$page = $_GET['page'] ?? 'index';
$filePath = $_SERVER['DOCUMENT_ROOT'] . "/udemy/" . $page . ".page.php";

if (file_exists($filePath)) {
    include $filePath;
} else {
    include $_SERVER['DOCUMENT_ROOT'] . "/udemy/index.page.php";
}
?>

<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/footer.php"); ?>
