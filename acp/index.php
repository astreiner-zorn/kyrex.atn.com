<?php

require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/header.php");

$page = $_GET['page'] ?? 'index';
$filePath = $_SERVER['DOCUMENT_ROOT'] . "/acp/pages/" . $page . ".page.php";

if (file_exists($filePath)) {
    include $filePath;
} else {
    include $_SERVER['DOCUMENT_ROOT'] . "/acp/pages/index.page.php";
}

require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/footer.php");

?>

