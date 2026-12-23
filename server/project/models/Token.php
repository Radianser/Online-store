<?php
	namespace Project\Models;
	
	use \Core\Model;
	
	class Token extends Model
	{
		private static $model;

		private static function set_model()
		{
			if (!self::$model) {
				self::$model = new Token;
			}
		}

		public static function find($value, $user_id)
		{
			self::set_model();

			$query = "SELECT * FROM `tokens` WHERE `value`=? AND `user_id`=?";
            $params = [$value, $user_id];
            $vartypes = 'si';

            return parent::findOne($query, $vartypes, $params);
		}

		public static function create($value, $user_id)
		{
			self::set_model();

			$query = "INSERT INTO `tokens` SET `value`=?, `user_id`=?";
            $params = [$value, $user_id];
            $vartypes = 'si';

            return parent::createOne($query, $vartypes, $params);
		}

		public static function deleteExpired($minutes)
		{
			self::set_model();

			$query = "DELETE FROM `tokens` WHERE `created_at` + INTERVAL $minutes MINUTE < NOW()";

            return parent::deleteMany($query);
		}
	}