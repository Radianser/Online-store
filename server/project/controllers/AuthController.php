<?php
	namespace Project\Controllers;
	
	use \Core\Controller;
	use \Core\Page;
	use \Core\Request;
	
	use \Project\Validation\RegFormValidation;
	use \Project\Validation\AuthFormValidation;
	use \Project\Validation\RecoveryFormValidation;
	use \Project\Validation\RestorePasswordFormValidation;
	use \Project\Models\User;
	use \Project\Models\Token;
	use \Project\Controllers\MainController;
	use \Project\Controllers\MailController;
	use \Project\Controllers\ErrorController;
	
	class AuthController extends Controller
	{
		private $minutes_to_expire = 15;


		public function get_csrf_token(Request $request): string
		{
			var_dump($request); die();

			if(!isset($_SESSION['csrf_token'])) {
				$_SESSION['csrf_token'] = $this->get_random_string(40);
			}

			return json_encode(['csrf_token' => $_SESSION['csrf_token']]);
		}

		public function get_auth_user(Request $request): string
		{
			if(isset($_SESSION['user'])) {
				return json_encode([
					'id' => $_SESSION['user']->id,
					'login' => $_SESSION['user']->login,
				]);
			}

			return json_encode(['id' => null, 'login' => null]);
		}









		public function authentication(Request $request): Page
		{
			$this->setTitle('Авторизация');
			$this->setDescription('Страница авторизации');
			// $this->setLayout('default');
			
			return $this->render();
		}

		public function login(Request $request): string
		{
			$validated = (new AuthFormValidation)->check($request);

			if($validated->checked) {
				session_regenerate_id(true);
				$_SESSION['created'] = time();
				$_SESSION['user'] = User::findByEmailWithoutPassword($request->email);
			}

			return $this->goodJson(
				['checked' => $validated->checked],
				$validated->errors
			);
		}

		public function logout(Request $request): Page
		{
			$_SESSION = [];
			session_regenerate_id(true);
			$_SESSION['created'] = time();
			$_SESSION['csrf_token'] = '';

			return (new MainController)->index($request);
		}

		public function registration(Request $request): Page
		{
			$this->setTitle('Регистрация');
			$this->setDescription('Страница регистрации');
			// $this->setLayout('default');
			
			return $this->render();
		}

		public function register(Request $request): string 
		{
			$validated = (new RegFormValidation)->check($request);

			if($validated->checked) {
				$password = password_hash($request->password, PASSWORD_DEFAULT);
				$id = User::create($request->email, $password);
				$url = $this->create_url_link('verification', $id);
				(new MailController)->send('Регистрация', $request->email, $url);
				$validated->success = "Мы отправили вам письмо на электронную почту для завершения регистрации.";

				$this->delete_expired_records();
			}

			return json_encode($validated);
		}

		public function verification(Request $request)
		{
			$value = $request->token;
			$user_id = $request->id;
			$token = Token::find($value, $user_id);

			if(!empty($token)) {
				$model = new User;
				$model->verify($user_id);
				$user = $model->find($user_id);
				
				session_regenerate_id(true);
				$_SESSION['created'] = time();
				$_SESSION['user'] = $user;
				
				return (new MainController)->index($request);
			}

			return (new ErrorController)->link_has_expired();
		}

		public function forgot_password(Request $request): Page
		{
			$this->setTitle('Забыли пароль?');
			$this->setDescription('Здесь можно восстановить свой пароль.');
			// $this->setLayout('default');
			
			return $this->render();
		}

		public function recover_password(Request $request): string 
		{
			$validated = (new RecoveryFormValidation)->check($request);

			if($validated->checked) {
				$user = User::findByEmail($request->email);
				$url = $this->create_url_link('reset/password', $user->id);
				(new MailController)->send("Сброс пароля", $request->email, $url);
				$validated->success = "Мы отправили вам письмо на электронную почту для сброса пароля.";
			}

			return json_encode($validated);
		}

		public function reset_password(Request $request): Page
		{
			$value = $request->token;
			$user_id = $request->id;
			$token = Token::find($value, $user_id);

			if(!empty($token)) {
				return $this->render([
					'reset_password_data' => [
						'token' => $token->value,
						'user_id' => $token->user_id,
					]
				]);
			}

			return (new ErrorController)->link_has_expired();
		}

		public function update_password(Request $request)
		{
			$validated = (new RestorePasswordFormValidation)->check($request);

			if($validated->checked) {
				if($request->token !== false && $request->user_id !== false) {
					$token = Token::find($request->token, $request->user_id);

					if(!empty($token)) {
						$password = password_hash($request->password, PASSWORD_DEFAULT);
						User::passwordUpdate($password, $request->user_id);

						session_regenerate_id(true);						
						$_SESSION['created'] = time();
						$_SESSION['user'] = User::find($request->user_id);

						$this->delete_expired_records();
					} else {
						return (new ErrorController)->link_has_expired();
					}
				} else {
					return (new ErrorController)->access_forbidden();
				}
			}

			return json_encode($validated);
		}

		private function create_url_link($action, $user_id): string 
		{
			$token = $this->get_random_string(40);
			Token::create($token, $user_id);
			$url = APP_DOMAIN . "/$action/$user_id/$token";

			return $url;
		}

		private function delete_expired_records()
		{
			Token::deleteExpired($this->minutes_to_expire);
			User::deleteExpired($this->minutes_to_expire);
		}

		private function get_random_string($length = 30)
		{
			$characters = '0123456789abcdefghijklmnopqrstuvwxyz0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
			$count = strlen($characters) - 1;
			$string = '';

			for ($i = 0; $i < $length; $i++) {
				$string .= $characters[rand(0, $count)];
			}

			return $string;
		}
	}