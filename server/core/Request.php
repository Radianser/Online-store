<?php
	namespace Core;
	
	class Request
	{
        private $get;
        private $post;
        private $user;

        public function __construct($post, $get)
		{
            $this->get = (object) [];
            $this->post = (object) [];

            if(isset($_SESSION['user'])) {
                $this->user = $_SESSION['user'];
            }

            foreach($post as $key => $item) {
                $this->post->$key = $item;
            }

            $this->get = (object) $get;
		}

        public function method() {
            return $_SERVER['REQUEST_METHOD'];
        }

        public function uri() {
            return $_SERVER['REQUEST_URI'];
        }

        public function url() {
            return "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        }

        public function headers() {
            return getallheaders();
        }

        public function get() {
            return $this->get;
        }

        public function post() {
            return $this->post;
        }
	}
