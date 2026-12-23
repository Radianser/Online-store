<?php
	namespace Project\Controllers;

	use \Core\Controller;
	use \Core\Request;
	use \Project\Models\User;
	use \Project\Models\Token;
	
	class TestController extends Controller
	{
		public function index(Request $request)
		{
			// $email = "gluhovblad@yandex.ru";
			// preg_match('#^[a-z0-9]+@[a-z]+\.[a-z]+$#', $email, $match);

            // if(!empty($match)) {
            //     $user = User::findByEmail($match[0]);

			// 	var_dump(count([]));
        
            //     if (count((array)$user) > 0) {
            //         return "Такой пользователь уже существует.";
            //     } else {
            //         return "Такого пользователя нет.";
            //     }
            // } else {
            //     return "Неверный адрес электронной почты.";
            // }

			// $user = User::findByEmailWithoutPassword($match[0]);

			// var_dump($user);
			// echo "<br><br>";
			// var_dump($_SESSION['user']);

			$this->setTitle('Фреймворк работает!');
			$this->setDescription('Описание сайта');
			// $this->setLayout('default');
			// на концах не должно быть массивов из-за функции extract() в файле View.php, либо они должны быть строками (не получится, мы получим ассоциативный массив в js)
			return $this->render([
				'APP_NAME' => APP_NAME,
				'date' => date('Y'),
				'hash' => password_hash('111111aA', PASSWORD_DEFAULT)
			]);
		}
	}
