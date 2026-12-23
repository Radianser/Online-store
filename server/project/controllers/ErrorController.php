<?php
	namespace Project\Controllers;

	use \Core\Controller;
	use \Core\Request;
	
	class ErrorController extends Controller
	{
		public function page_not_found(Request $request)
		{
			$this->setTitle('Страница не найдена');
			$this->setDescription('Данная страница не существует.');
			// $this->setLayout('error');
			
			return $this->render([
				'error' => [
					'message' => 'Данная страница не существует.',
					'code' => 404
				]
			]);
		}

		public function link_has_expired(Request $request)
		{
			$this->setTitle('Ссылка устарела');
			$this->setDescription('Данная ссылка устарела.');
			// $this->setLayout('error');
			
			return $this->render([
				'error' => [
					'message' => 'Данная ссылка устарела.',
					'code' => 410
				]
			]);
		}

		public function access_forbidden_page(Request $request)
		{
			$this->setTitle('Доступ запрещен');
			$this->setDescription('У вас нет прав на посещение данной страницы.');
			// $this->setLayout('error');
			
			return $this->render([
				'error' => [
					'message' => 'У вас нет прав на посещение данной страницы.',
					'code' => 403
				]
			]);
		}
		
		public function access_forbidden_json(Request $request)
		{
			return $this->badJson([
				'Access forbidden.'
			]);
		}

		public function incorrect_json(Request $request)
		{
			// если в routes не было адреса для post запроса
			return $this->badJson([
				'An error occurred. The server returned an invalid response. Check your request url.'
			]);
		}

		public function invalid_csrf_token(Request $request)
		{
			return $this->badJson([
				'CSRF token is invalid.'
			]);
		}
	}