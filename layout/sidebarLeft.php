<!-- LINKE SIDEBAR -->
<aside class="col-12 col-lg-3 col-xl-2 sticky-col p-0 content-fill d-none d-lg-flex flex-column">
    <?php
    if (basename($_SERVER['SCRIPT_NAME']) === 'wissensportal.php') {
        include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeft/sidebarLeftWissensportal.php";
    } else if (strpos($_SERVER['SCRIPT_NAME'], '/acp/') !== false) {
        include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeft/sidebarLeftACP.php";
    } else if (basename($_SERVER['SCRIPT_NAME']) === 'udemy.php') {
        include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeft/sidebarLeftUdemy.php";
    } else {
        include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeft/sidebarLeftIndex.php";
    }
    ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeftUserArea.php"; ?>
</aside>

<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="leftSidebarOffcanvas" aria-labelledby="leftSidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="leftSidebarOffcanvasLabel">Linke Seitenleiste</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Schließen"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-3">
        <?php
        if (basename($_SERVER['SCRIPT_NAME']) === 'wissensportal.php') {
            include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeft/sidebarLeftWissensportal.php";
        } else if (strpos($_SERVER['SCRIPT_NAME'], '/acp/') !== false) {
            include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeft/sidebarLeftACP.php";
        } else {
            include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeft/sidebarLeftIndex.php";
        }
        ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarLeftUserArea.php"; ?>
    </div>
</div>