<?php
	namespace Project\Controllers;
	
	use \Core\Controller;
	use \Core\Page;
	use \Core\Request;
	use \Project\Models\User;
	use \Project\Models\Video;
	use \Project\Models\Article;
	use \Project\Models\Review;
	use \Project\Models\Course;
	
	class MainController extends Controller
	{
		private $user;
		private $videos_chunk_size = 10;
		private $articles_chunk_size = 20;

		public function __construct()
		{
			if (!$this->user && isset($_SESSION['user'])) {
				$this->user = $_SESSION['user'];
			}
		}

		public function index(Request $request): Page
		{
			$this->setTitle('Курсы немецкого языка | Elenelk DEUTSCH');
			$this->setDescription('Авторские курсы немецкого языка от Elenelk');
			// $this->setLayout('default');
			
			return $this->render([
				'user' => $this->user,
				'reviews' => Review::findAll()
			]);
		}

		public function about(Request $request): Page
		{
			$this->setTitle('Обо мне');
			$this->setDescription('Информация о преподавателе языка');
			// $this->setLayout('default');
			
			return $this->render([
				'user' => $this->user
			]);
		}

		public function courses(Request $request): Page
		{
			$this->setTitle('Курсы');
			$this->setDescription('Доступные курсы немецкого языка');
			// $this->setLayout('default');
			
			return $this->render([
				'user' => $this->user,
				'courses' => Course::findAll()
			]);
		}

		public function course(Request $request): Page
		{
			$course = Course::find($request->id);

			$this->setTitle($course->title);
			$this->setDescription('Описание курса немецкого языка');
			// $this->setLayout('default');
			
			return $this->render([
				'user' => $this->user,
				'course' => $course,
			]);
		}

		public function articles(Request $request): Page
		{
			$this->setTitle('Блог');
			$this->setDescription('Полезная информация в помощь к обучению');
			// $this->setLayout('default');

			$_SESSION['counter'] = 0;
			$items = array_chunk(Article::findAll(), $this->articles_chunk_size);
			$articles = (object)[];

			if(count($items) > 0) {
				$articles->data = $items[$_SESSION['counter']];
				$articles->stop = false;
			} else {
				$articles->data = $items;
				$articles->stop = true;
			}
			
			return $this->render([
				'user' => $this->user,
				'articles' => $articles
			]);
		}

		public function articles_scroll(Request $request): string
		{
			$items = array_chunk(Article::findAll(), $this->articles_chunk_size);
			$articles = (object)[];

			if(isset($items[$_SESSION['counter'] + 1])) {
				$_SESSION['counter']++;
				$articles->data = $items[$_SESSION['counter']];
			} else {
				$articles->data = [];
			}

			if(count($items) - $_SESSION['counter'] == 1) {
				$articles->stop = true;
			} else {
				$articles->stop = false;
			}

			return $this->goodJson($articles);
		}

		public function article(Request $request): Page
		{
			$article = Article::find($request->id);

			$this->setTitle($article->title);
			$this->setDescription($article->title);
			// $this->setLayout('default');
			
			return $this->render([
				'user' => $this->user,
				'article' => $article
			]);
		}

		public function videos(Request $request): Page
		{
			$this->setTitle('Видео');
			$this->setDescription('Полезные видео');
			// $this->setLayout('default');
			
			$_SESSION['counter'] = 0;
			$items = array_chunk(Video::findAll(), $this->videos_chunk_size);
			$videos = (object)[];

			if(count($items) > 0) {
				$videos->data = $items[$_SESSION['counter']];
				$videos->stop = false;
			} else {
				$videos->data = $items;
				$videos->stop = true;
			}
			
			return $this->render([
				'user' => $this->user,
				'videos' => $videos
			]);
		}

		public function videos_scroll(Request $request): string
		{
			$items = array_chunk(Video::findAll(), $this->videos_chunk_size);
			$videos = (object)[];

			if(isset($items[$_SESSION['counter'] + 1])) {
				$_SESSION['counter']++;
				$videos->data = $items[$_SESSION['counter']];
			} else {
				$videos->data = [];
			}

			if(count($items) - $_SESSION['counter'] == 1) {
				$videos->stop = true;
			} else {
				$videos->stop = false;
			}

			return $this->goodJson($videos);
		}

		public function library(Request $request): Page
		{
			$this->setTitle('Библиотека');
			$this->setDescription('Список купленных курсов');
			// $this->setLayout('default');
			
			return $this->render([
				'user' => $this->user,
				'courses' => Course::findByUser($this->user->id)
			]);
		}

		public function offer(Request $request): Page
		{
			$this->setTitle('Договор оферты');
			$this->setDescription('Договор оферты');
			// $this->setLayout('default');

			return $this->render([
				'user' => $this->user
			]);
		}

		public function reviews(Request $request): Page
		{
			$this->setTitle('Отзывы');
			$this->setDescription('Мнения учеников');
			// $this->setLayout('default');

			return $this->render([
				'user' => $this->user
			]);
		}

		public function education(Request $request): Page
		{
			$this->setTitle('Подход к обучению');
			$this->setDescription('Описание подхода к обучению');
			// $this->setLayout('default');

			return $this->render([
				'user' => $this->user
			]);
		}

		public function courses_description(Request $request): Page
		{
			$this->setTitle('Описание курсов');
			$this->setDescription('Описание курсов по немецкому языку');
			// $this->setLayout('default');

			return $this->render([
				'user' => $this->user
			]);
		}

		public function free_trial(Request $request): Page
		{
			$this->setTitle('Бесплатный пробный урок');
			$this->setDescription('Описание бесплатного пробного урока по немецкому языку');
			// $this->setLayout('default');

			return $this->render([
				'user' => $this->user
			]);
		}
	}
