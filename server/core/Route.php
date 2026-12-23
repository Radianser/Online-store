<?php
	namespace Core;
	
	class Route
	{
		private $path;
		private $controller;
		private $action;
		private $method;
		private $middlwares;
		
		public function __construct($path, $controller, $action, $method)
		{
			$this->path = $path;
			$this->controller = $controller;
			$this->action = $action;
			$this->method = $method;
		}
		
		public function __get($property)
		{
			return $this->$property;
		}

		public static function get($path, $controller, $action): Route
		{
			return new Route($path, $controller, $action, 'GET');
		}

		public static function post($path, $controller, $action): Route
		{
			return new Route($path, $controller, $action, 'POST');
		}

		public static function put($path, $controller, $action): Route
		{
			return new Route($path, $controller, $action, 'PUT');
		}

		public static function patch($path, $controller, $action): Route
		{
			return new Route($path, $controller, $action, 'PATCH');
		}

		public static function delete($path, $controller, $action): Route
		{
			return new Route($path, $controller, $action, 'DELETE');
		}

		public function middlware($array = []): Route
		{
			$this->middlwares = $array;

			return $this;
		}
	}