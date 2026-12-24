<?php
    ini_set('session.use_only_cookies', 1); // сессии используют в браузере только куки (не localstorage, не sessionstorage и т.д.)
    ini_set('session.use_strict_mode', 1); // если включить то SID которые созданы не сервером будут отклонены

    $interval = 1 * 60 * 60; // sec
    $delay = 1 * 60 * 60;  // sec

    session_set_cookie_params([
        'lifetime' => $interval,
        'domain' => 'localhost',
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'strict'
    ]);

    session_start();

    if(empty($_SESSION['created'])) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
        $_SESSION['csrf_token'] = '';
    } else {
        if(!empty($_SESSION['user']) && !empty($_SESSION['user']->last_seen_at)) {
            if(time() - strtotime($_SESSION['user']->last_seen_at) > $delay) {
                session_regenerate_id(true);
                $_SESSION['created'] = time();
                $_SESSION['csrf_token'] = '';
            }
        }
    }