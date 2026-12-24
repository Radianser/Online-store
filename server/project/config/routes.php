<?php
	use \Core\Route;
	
	return [
		Route::get('/get-test-view', '', function() {
			$controller = new \Project\Controllers\AuthController();
			return $controller->render('SomeView', [
				'param' => $_SESSION['csrf_token']
			], [
				'layout' => 'default',
				'title' => 'My new view',
				'description' => 'This is a description for my new view',
			]);
		}),

		Route::get('/csrf-token', '', function() {
			return json_encode(['csrfToken' => $_SESSION['csrf_token']]);
		}),
		Route::post('/get-auth-user', 'AuthController', 'get_auth_user'),

		Route::get('/', 'MainController', 'index')->middlware(['online']),
		Route::get('/about', 'MainController', 'about')->middlware(['online']),

		Route::get('/courses', 'MainController', 'courses')->middlware(['online']),
		Route::get('/courses/:id', 'MainController', 'course')->middlware(['online']),
		Route::get('/courses/description', 'MainController', 'courses_description')->middlware(['online']),

		Route::get('/articles', 'MainController', 'articles')->middlware(['online']),
		Route::post('/articles/scroll', 'MainController', 'articles_scroll')->middlware(['online']),
		Route::get('/articles/:id', 'MainController', 'article')->middlware(['online']),

		Route::get('/videos', 'MainController', 'videos')->middlware(['online']),
		Route::post('/videos/scroll', 'MainController', 'videos_scroll')->middlware(['online']),
		Route::get('/library', 'MainController', 'library')->middlware(['auth', 'online']),

		Route::get('/authentication', 'AuthController', 'authentication'),
		Route::post('/login', 'AuthController', 'login'),
		Route::get('/logout', 'AuthController', 'logout'),

		Route::get('/registration', 'AuthController', 'registration'),
		Route::post('/register', 'AuthController', 'register'),
		Route::get("/verification/:id/:token", 'AuthController', 'verification'),

		Route::get('/forgot/password', 'AuthController', 'forgot_password'),
		Route::post('/recover/password', 'AuthController', 'recover_password'),
		Route::get("/reset/password/:id/:token", 'AuthController', 'reset_password'),
		Route::put("/update/password", 'AuthController', 'update_password'),

		Route::get('/offer', 'MainController', 'offer'),
		Route::get('/reviews', 'MainController', 'reviews')->middlware(['online']),
		Route::get('/education', 'MainController', 'education')->middlware(['online']),
		Route::get('/free-trial', 'MainController', 'free_trial')->middlware(['online']),

		Route::post('/purchase', 'PaymentController', 'purchase')->middlware(['auth', 'online']),

		Route::get('/update/order/status', 'PaymentController', 'update_status'),
		Route::get('/success', 'PaymentController', 'success')->middlware(['online']),
		Route::get('/fail', 'PaymentController', 'fail')->middlware(['online']),
	];