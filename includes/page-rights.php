<?php

if (strpos($_SERVER['SCRIPT_NAME'], '/acp/') !== false) {
    auth_require_admin('/index.php');
    $currentUser = auth_user();
}