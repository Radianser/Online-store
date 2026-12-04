<?php
    require_once __DIR__ . '/connect.php';
    require_once __DIR__ . '/functions.php';
    session_start();

    if (!empty($_SESSION['user']['id'])) {
        save_session($link);
        unset($_SESSION['user']);
    }

    header("Location: /");
?>