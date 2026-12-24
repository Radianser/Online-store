<?php
	namespace Core;

	require_once $_SERVER['DOCUMENT_ROOT'] . '/project/config/session.php';
	require_once $_SERVER['DOCUMENT_ROOT'] . '/autoloader.php';

	error_reporting(E_ALL);
	if(APP_PROD_MODE) {
		ini_set('display_errors', 'off');
	} else {
		ini_set('display_errors', 'on');
	}

	$routes = require $_SERVER['DOCUMENT_ROOT'] . '/project/config/routes.php';
	$track = (new Router)->getTrack($routes, $_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
	$result  = (new Dispatcher)->getPage($track);

	if($result instanceof Page) {
		echo (new View)->render($result);
	} else {
		echo $result;
	}