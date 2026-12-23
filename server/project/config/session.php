<?php
    ini_set('session.use_only_cookies', 1); // сессии используют в браузере только куки (не локалсторэдж, не сэшшон сторэдж и т.д.)
    ini_set('session.use_strict_mode', 1); // если включить то SID которые созданы не сервером будут отклонены

    $interval = 60 * 60;
    $delay = 60 * 60;

    // устанавливаем параметры кукам сессии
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

    // генерировать csrf_token надо только для get-запросов, предварительно проверив установлен ли он
    // проверять соответствие токена надо только для post, put, patch, delete запросов
    // как будто бы должена быть отдельная логика для $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    // здесь это не должно реализовываться
    // сделать проверку csrf токена, как миддлвар по умолчанию