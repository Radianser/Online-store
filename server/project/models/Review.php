<?php
	namespace Project\Models;
	
	use \Core\Model;
	
	class Review extends Model
	{
		private static $model;

		private static function set_model()
		{
			if (!self::$model) {
				self::$model = new Review;
			}
		}

		public static function find($id)
		{
			self::set_model();

			$query = "SELECT * FROM `reviews` WHERE `id`=?";
            $params = [$id];
            $vartypes = 'i';

            return parent::findOne($query, $vartypes, $params);
		}

		public static function findAll()
		{
			self::set_model();

            return parent::findMany("SELECT * FROM reviews");
		}
	}