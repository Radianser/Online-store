<?php
	namespace Core;
	
	class Track
	{
		private $controller;
		private $action;
		private $post;
		private $get;
		
		public function __construct($controller, $action, $post_params = [], $get_params = [])
		{
			$this->controller = $controller;
			$this->action = $action;
			$this->post = $post_params;
			$this->get = $get_params;
		}
		
		public function __get($property)
		{
			return $this->$property;
		}
	}
