<?php
	namespace Core;
	
	class Controller
	{
		protected $layout = 'default';
		protected $title = '';
		protected $description = '';
		
		protected function render($data = []) {
			$data['csrf_token'] = $_SESSION['csrf_token'];
			$data['date'] = date('Y');
			$view = null;

			return new Page($this->layout, $this->title, $this->description, $view, $data);
		}

		protected function setTitle($title) {
			$this->title = $title;
		}

		protected function setDescription($description) {
			$this->description = $description;
		}

		protected function setLayout($layout) {
			$this->layout = $layout;
		}

		protected function goodJson($data, $errors = []) {
			return json_encode(['data' => $data, 'errors' => (object)$errors]);
		}

		protected function badJson($errors, $data = []) {
			return json_encode(['data' => (object)$data, 'errors' => $errors]);
		}
	}
