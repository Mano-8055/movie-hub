<?php
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: sign_in.php");
        exit();
    }
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}
?>