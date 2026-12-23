<?php
	namespace Project\Middlwares;

	use \Project\Models\User;
	
	class MarkUserOnline
	{
		public function index(): bool
		{
			if(isset($_SESSION['user'])) {
				$model = new User;
				$model->lastSeenUpdate($_SESSION['user']->id);
				$user = $model->find($_SESSION['user']->id);
				$_SESSION['user']->last_seen_at = $user->last_seen_at;
			}

			return true;
		}
	}