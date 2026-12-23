<?php
	namespace Project\Models;
	
	use \Core\Model;
	
	class Course extends Model
	{
		private static $model;

		private static function set_model()
		{
			if (!self::$model) {
				self::$model = new Course;
			}
		}

		public static function find($id)
		{
			self::set_model();

			$query = "SELECT * FROM `courses` WHERE `id`=?";
            $params = [$id];
            $vartypes = 'i';

            return parent::findOne($query, $vartypes, $params);
		}

		public static function findByUser($user_id)
		{
			self::set_model();

			$query = "SELECT `courses`.*
						FROM `orders` 
						LEFT JOIN `courses` ON `courses`.`id`=`orders`.`course_id` 
						WHERE `user_id`=? AND `status` = 'success'";
		
            $params = [$user_id];
            $vartypes = 'i';

            return parent::findMany($query, $vartypes, $params);
		}

		public static function findAll()
		{
			self::set_model();

            return parent::findMany("SELECT * FROM courses");
		}
	}