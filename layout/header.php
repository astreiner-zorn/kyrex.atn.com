<?php ob_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/includes/session.php");
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/page-rights.php');
?>

<!DOCTYPE HTML>
<html lang="de">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kyrex.de</title>
    <link rel="stylesheet" href="https://utensils.samwilliam.de/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/css/style.css" />
    <link rel="stylesheet" href="https://utensils.samwilliam.de/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="https://utensils.samwilliam.de/ckeditor/ckeditor5.css" />
    <link rel="stylesheet" href="https://utensils.samwilliam.de/ckeditor/ckeditor5-content.css" />
    <link rel="stylesheet" href="https://utensils.samwilliam.de/highlight/styles/github.min.css" />

</head>

<body>
    <div class="app">
        <!-- HEADER + NAVBAR -->
        <header class="px-3 pt-3">
            <nav class="navbar navbar-expand-lg ui-box px-3">
                <a class="navbar-brand fw-semibold" href="#">CodeVoyage</a>
                <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/navbar.php"); ?>
            </nav>
        </header>


        <main class="d-flex flex-column flex-grow-1">
            <div class="container-fluid flex-grow-1">
                <div class="row layout-wrap flex-grow-1">
                    <div class="col-12 d-lg-none buttons-offcanvas">
                        <div class="ui-box p-2 d-flex gap-2">
                            <button class="btn btn-outline-primary btn-sm flex-fill" type="button" data-bs-toggle="offcanvas" data-bs-target="#leftSidebarOffcanvas" aria-controls="leftSidebarOffcanvas">
                                Linke Seitenleiste
                            </button>
                            <?php if (strpos($_SERVER['SCRIPT_NAME'], '/acp/') === false): ?>
                                <button class="btn btn-outline-primary btn-sm flex-fill" type="button" data-bs-toggle="offcanvas" data-bs-target="#rightSidebarOffcanvas" aria-controls="rightSidebarOffcanvas">
                                    Rechte Seitenleiste
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeft.php"); ?>

                    <!-- CONTENT -->
                    <section class="col-12 col-lg ui-box p-3 content-fill d-flex flex-grow-1 flex-column">