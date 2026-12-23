<?php
	namespace Project\Models;
	
	use \Core\Model;
	
	class User extends Model
	{
		private static $model;

		private static function set_model()
		{
			if (!self::$model) {
				self::$model = new User;
			}
		}

		public static function find($id)
		{
			self::set_model();

			$query = "SELECT `id`, `email`, `created_at`, `verified_at`, `last_seen_at` FROM `users` WHERE `id`=?";
            $params = [$id];
            $vartypes = 'i';

            return parent::findOne($query, $vartypes, $params);
		}

		public static function create($email, $password)
		{
			self::set_model();

			$query = "INSERT INTO `users` SET `email`=?, `password`=?";
            $params = [$email, $password];
            $vartypes = 'ss';

            return parent::createOne($query, $vartypes, $params);
		}

		public static function verify($id)
		{
			self::set_model();

			$query = "UPDATE `users` SET `verified_at`=NOW() WHERE `id`=?";
            $params = [$id];
            $vartypes = 'i';

			parent::updateOne($query, $vartypes, $params);
		}

		public static function lastSeenUpdate($id)
		{
			self::set_model();

			$query = "UPDATE `users` SET `last_seen_at`=NOW() WHERE `id`=?";
            $params = [$id];
            $vartypes = 'i';

			parent::updateOne($query, $vartypes, $params);
		}

		public static function passwordUpdate($password, $id)
		{
			self::set_model();

			$query = "UPDATE `users` SET `password`=? WHERE `id`=?";
            $params = [$password, $id];
            $vartypes = 'si';

			parent::updateOne($query, $vartypes, $params);
		}

		public static function findByEmail($email)
		{
			self::set_model();

			$query = "SELECT * FROM `users` WHERE `email`=?";
            $params = [$email];
            $vartypes = 's';

            return parent::findOne($query, $vartypes, $params);
		}

		public static function findByEmailWithoutPassword($email)
		{
			self::set_model();

			$query = "SELECT `id`, `email`, `created_at`, `verified_at`, `last_seen_at` FROM `users` WHERE `email`=?";
            $params = [$email];
            $vartypes = 's';

            return parent::findOne($query, $vartypes, $params);
		}

		public static function deleteExpired($minutes)
		{
			self::set_model();

			$query = "DELETE FROM `users` WHERE `created_at` + INTERVAL $minutes MINUTE < NOW() AND `verified_at` = NULL";

            return parent::deleteMany($query);
		}
	}