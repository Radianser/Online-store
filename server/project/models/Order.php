<?php
	namespace Project\Models;
	
	use \Core\Model;
    use \Project\Models\Order;
	
	class Order extends Model
	{
		private static $model;

		private static function set_model()
		{
			if (!self::$model) {
				self::$model = new Order;
			}
		}

		public static function find($id)
		{
			self::set_model();

			$query = "SELECT * FROM `orders` WHERE `id`=?";
            $params = [$id];
            $vartypes = 'i';

            return parent::findOne($query, $vartypes, $params);
		}

		public static function create($user_id, $course_id)
		{
			self::set_model();

			$query = "INSERT INTO `orders` SET `user_id`=?, `course_id`=?";
            $params = [$user_id, $course_id];
            $vartypes = 'ii';

            return parent::createOne($query, $vartypes, $params);
		}

		public static function update($id, $status, $payment_method, $email_for_receipt, $cashbox_fee)
		{
			self::set_model();

			$query = "UPDATE `orders` 
						SET `status`=?, `payment_method`=?, `email_for_receipt`=?, `cashbox_fee`=?, `updated_at`=NOW()
						WHERE `id`=?";
            $params = [$status, $payment_method, $email_for_receipt, $cashbox_fee, $id];
            $vartypes = 'ssssi';

            return parent::updateOne($query, $vartypes, $params);
		}
	}