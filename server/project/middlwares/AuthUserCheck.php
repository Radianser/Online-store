<?php
	namespace Project\Middlwares;

	use \Project\Models\User;
    use \Core\Track;
	
	class AuthUserCheck
	{
		public function index($method)
		{
			if(!empty($_SESSION['user'])) {
                return true;
			}

			if($method === 'GET') {
				return new Track('ErrorController', 'access_forbidden_page');
			} else {
				return new Track('ErrorController', 'access_forbidden_json');
			}
		}
	}