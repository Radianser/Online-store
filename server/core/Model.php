<?php
	namespace Core;
	
	class Model
	{
		private static $link;
		
		public function __construct()
		{
			if (!self::$link) {
				self::$link = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
				mysqli_query(self::$link, "SET NAMES 'utf8'");
			}
		}
		
		protected static function findOne($query, $vartypes, $params)
		{
			$stmt = self::$link->prepare($query);
            $stmt->bind_param($vartypes, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();

			if(!$result && MODE === 'dev') {
				die(mysqli_error(self::$link));
			}

			return (object)mysqli_fetch_assoc($result);
		}
		
		protected static function findMany($query, $vartypes = null, $params = null)
		{
			if($params !== null && $vartypes !== null) {
				$stmt = self::$link->prepare($query);
				$stmt->bind_param($vartypes, ...$params);
				$stmt->execute();
				$result = $stmt->get_result();

				if(!$result && MODE === 'dev') {
					die(mysqli_error(self::$link));
				}

				for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);
				return $data;
			} else {
				$result = mysqli_query(self::$link, $query);

				if(!$result && MODE === 'dev') {
					die(mysqli_error(self::$link));
				}

				for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);
				return $data;
			}
		}

		protected static function createOne($query, $vartypes, $params)
		{
			$stmt = self::$link->prepare($query);
            $stmt->bind_param($vartypes, ...$params);
            $stmt->execute();
            $result = $stmt->insert_id;

			if(!$result && MODE === 'dev') {
				die(mysqli_error(self::$link));
			}

			return $result;
		}

		protected static function updateOne($query, $vartypes, $params)
		{
			$stmt = self::$link->prepare($query);
            $stmt->bind_param($vartypes, ...$params);
            $stmt->execute();
		}

		protected static function deleteMany($query)
		{
			mysqli_query(self::$link, $query);
		}
	}