<?php
	namespace Core;

    use \Project\Middlwares\MarkUserOnline;
	use \Project\Middlwares\AuthUserCheck;
	
	class Middlware
	{
		public function csrf_validation($method)
		{
            if($method === 'GET') {
                if(empty($_SESSION['csrf_token'])) {
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                }
            } else {
                ['X-Csrf-Token' => $csrf_token] = getallheaders();

                if(empty($csrf_token) || $csrf_token !== $_SESSION['csrf_token']) {
                    return new Track('ErrorController', 'invalid_csrf_token');
                }
            }

            return true;
		}

        public function request_validation($method, $middlwares)
        {
            // middlwares должны возвращать либо true, либо Track со страницей ошибки, либо Track с json с ошибкой

            if($middlwares != null) {
                foreach($middlwares as $middlware) {
                    switch ($middlware) {
                        case 'online':
                            $result = (new MarkUserOnline)->index();
                        break;
                        case 'auth':
                            $result = (new AuthUserCheck)->index($method);
                        break;
                    }

                    if($result !== true) {
                        return $result;
                    }
                }
            }

            return true;
        }
	}
