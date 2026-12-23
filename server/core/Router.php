<?php
	namespace Core;

	use \Core\Middlware;
	
	class Router
	{
		public function getTrack($routes, $uri, $method)
		{
			$middlware = new Middlware;

			foreach ($routes as $route) {
				if($route->method === $method) {
					$pattern = $this->createPattern($route->path); // см. описание метода
					/*
						Проверяем адрес URI на соответствие регулярке
						Если URI подойдет под регулярку, в $params будут параметры
					*/

					$get_params = [];
					$post_params = [];
					$uri_params = [];

					if(isset($_GET)) {
						$uri = explode('?', $uri)[0];
						$get_params = [...$_GET];
					}

					if (preg_match($pattern, $uri, $uri_params)) {
						$uri_params = $this->clearParams($uri_params);
						$methods = ['POST', 'PUT', 'PATCH', 'DELETE'];

						if(in_array(strtoupper($route->method), $methods, true)) {
							$post_params = json_decode(file_get_contents('php://input'), true)['data'] ?? [];
						}

						$csrf_result = $middlware->csrf_validation($route->method, $post_params);
						if($csrf_result !== true) {
							return $csrf_result;
						}

						$request_result = $middlware->request_validation($route->method, $route->middlwares);
						if($request_result !== true) {
							return $request_result;
						}

						return new Track($route->controller, $route->action, $post_params, [...$get_params, ...$uri_params]);
					}
				}
			}
			
			if($method === 'GET') {
				return new Track('ErrorController', 'page_not_found');
			} else {
				return new Track('ErrorController', 'incorrect_json');
			}
		}
		
		/*
			Метод преобразует путь из роута в регуляку,
			подставляя вместо параметров роута именованные карманы
			см. тут про такие карманы http://code.mu/ru/php/video/named-pockets-in-php-regulars/
		
			к примеру, из адреса '/test/:var1/:var2/' метод
			сделает регулярку '#^/test/(?<var1>[^/]+)/(?<var2>[^/]+)/?$#'
		*/
		private function createPattern($path)
		{
			return '#^' . preg_replace('#/:([^/]+)#', '/(?<$1>[^/]+)', $path) . '/?$#';


			// к примеру, из адреса '/test/:var1/:var2/' метод
			// сделает регулярку '#^/test/(?<var1>[^/]+)/(?<var2>[^/]+)/?$#'
			// return '#^' . preg_replace('#\/\{(.+)\}\/#', '/(?<$1>[^~]+)', $path) . '/?$#';
		}

		// к примеру, из адреса '/test/{var1}/{var2}/' метод
		
		private function clearParams($params)
		{
			$result = [];
			
			foreach ($params as $key => $param) {
				if (!is_int($key)) {
					$result[$key] = $param;
				}
			}
			
			return $result;
		}
	}