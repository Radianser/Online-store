<?php
	namespace Core;
	
	class Controller
	{
		protected $layout = 'default';
		protected $title = '';
		protected $description = '';
		
		public function render($view = '', $data = [], $options = []): Page
		{
			[
				'layout' => $layout,
				'title' => $title,
				'description' => $description,
			] = $options + [
				'layout' => $this->layout,
				'title' => $this->title,
				'description' => $this->description,
			];

			$data['csrf_token'] = $_SESSION['csrf_token'];
			$data['date'] = date('Y');

			$this->layout = $layout ?? $this->layout;
			$this->title = $title ?? $this->title;
			$this->description = $description ?? $this->description;

			return new Page($this->layout, $this->title, $this->description, $view, $data);
		}

		public function setLayout($layout) {
			$this->layout = $layout;
		}

		public function setTitle($title) {
			$this->title = $title;
		}

		public function setDescription($description) {
			$this->description = $description;
		}

		public function setView($view) {
			$this->view = $view;
		}

		public function goodJson($data, $errors = []) {
			return json_encode(['data' => $data, 'errors' => (object)$errors]);
		}

		public function badJson($errors, $data = []) {
			return json_encode(['data' => (object)$data, 'errors' => $errors]);
		}
	}
