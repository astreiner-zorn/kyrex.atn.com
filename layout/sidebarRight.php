    <?php
    if (basename($_SERVER['SCRIPT_NAME']) === 'wissensportal.php') {
        require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarRight/sidebarRightWissensportal.php");
    } else if (strpos($_SERVER['SCRIPT_NAME'], '/acp/') !== false) {
        // Im ACP wird keine rechte Sidebar mehr angezeigt.
    } else {
        require_once($_SERVER['DOCUMENT_ROOT'] . "/layout/sidebarRight/sidebarRightIndex.php");
    }
    ?>
