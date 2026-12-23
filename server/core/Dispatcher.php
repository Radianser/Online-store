<?php
	namespace Core;

	use \Core\Request;
	
	class Dispatcher
	{
		public function getPage(Track $track)
		{
			// $className = ucfirst($track->controller) . 'Controller';
			// $fullName = "\\Project\\Controllers\\$className";
			$fullName = "\\Project\\Controllers\\$track->controller";
			
			try {
				$controller = new $fullName;
				
				if (method_exists($controller, $track->action)) {
					$request = new Request((object)$track->post, (object)$track->get);
					$result = $controller->{$track->action}($request);
					
					if ($result) {
						return $result;
					} else {
						return new Page('empty', 'Empty page title', 'Empty page description');
					}
				} else {
					if(MODE === 'dev') {
						echo "Метод <b>{$track->action}</b> не найден в классе $fullName."; die();
					}
				}
			} catch (\Exception $error) {
				if(MODE === 'dev') {
					echo $error->getMessage(); die();
				}
			}
		}
	}
