<?php
	namespace Project\Models;
	
	use \Core\Model;
	
	class Video extends Model
	{
		private static $model;

		private static function set_model()
		{
			if (!self::$model) {
				self::$model = new Video;
			}
		}

		public static function find($id)
		{
			self::set_model();

			$query = "SELECT * FROM `videos` WHERE `id`=?";
            $params = [$id];
            $vartypes = 'i';

            return parent::findOne($query, $vartypes, $params);
		}

		public static function findAll()
		{
			self::set_model();

            return array_reverse(parent::findMany("SELECT * FROM videos"));
		}
	}