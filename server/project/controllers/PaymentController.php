<?php
	namespace Project\Controllers;
	
	use \Core\Controller;
	use \Core\Request;
	use \Core\Page;
	use \Project\Models\Order;
	use \Project\Models\Course;
	use \Project\Models\User;
	
	class PaymentController extends Controller
	{
		private $user;

		public function __construct()
		{
			if (!$this->user && isset($_SESSION['user'])) {
				$this->user = $_SESSION['user'];
			}
		}

		public function purchase(Request $request): string
		{
			$course = Course::find($request->course_id);
			$id = Order::create($request->user_id, $request->course_id);
			$payment_link = '/';

			// Шаблон ссылки
			// md5("$mrh_login:$out_summ:$inv_id:$mrh_pass1")

			// Для тестовой оплаты
			// $course->cost может быть integer
			// нужно добавить параметр Istest в url

			// Для реальной оплаты
			// $course->cost должен быть float с 6 цифрами после запятой

			if(MERCHANT_MODE === 'test') {
				$payment_link =	'https://auth.robokassa.ru/Merchant/Index.aspx?' . 
								'MerchantLogin=' . MERCHANT_ID . 
								'&OutSum=' . $course->cost .
								'&Description=' . urlencode($course->title) .
								'&InvoiceID=' . $id .
								'&Istest=1' .
								'&Shp_id=' . $request->user_id .
								'&SignatureValue=' . md5(MERCHANT_ID . ':' . $course->cost . ':' . $id . ':' . MERCHANT_TEST_PASSWORD_1 . ':' . "Shp_id=$request->user_id");
			} 
			if(MERCHANT_MODE === 'prod') {
				$payment_link =	'https://auth.robokassa.ru/Merchant/Index.aspx?' . 
								'MerchantLogin=' . MERCHANT_ID . 
								'&OutSum=' . number_format($course->cost, 6, '.', '') .
								'&Description=' . urlencode($course->title) .
								'&InvoiceID=' . $id .
								'&Shp_id=' . $request->user_id .
								'&SignatureValue=' . md5(MERCHANT_ID . ':' . number_format($course->cost, 6, '.', '') . ':' . $id . ':' . MERCHANT_PASSWORD_1 . ':' . "Shp_id=$request->user_id");
			}
							
			return $payment_link;
		}

		public function update_status(Request $request)
		{
			$order = Order::find($request->get()->InvId);

			if($order->status == 'pending') {
				if($request->get()->SignatureValue === $request->get()->crc) {
					Order::update($request->get()->InvId, 'success', $request->get()->PaymentMethod, $request->get()->EMail, $request->get()->Fee);

					return 'OK' . $request->get()->InvId;
				} else {
					Order::update($request->get()->InvId, 'fail', $request->get()->PaymentMethod, $request->get()->EMail, $request->get()->Fee);
				}
			}
		}

		public function success(Request $request): page
		{
			$this->setTitle('Успех!');
			$this->setDescription('Страница успеха');
			// $this->setLayout('default');

			$user = User::find($request->get()->Shp_id);
			session_regenerate_id(true);
			$_SESSION['created'] = time();
			$_SESSION['user'] = $user;
			
			return $this->render([
				'user' => $user
			]);
		}

		public function fail(Request $request): page
		{
			$this->setTitle('Неудача');
			$this->setDescription('Страница неудачи');
			// $this->setLayout('default');
			
			$user = User::find($request->get()->Shp_id);
			session_regenerate_id(true);
			$_SESSION['created'] = time();
			$_SESSION['user'] = $user;
			
			return $this->render([
				'user' => $user
			]);
		}
	}
