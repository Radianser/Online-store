<?php
	namespace Project\Validation;
	
	class RestorePasswordFormValidation extends FormValidation
	{
		public function check($request) {
            $password_check = $this->check_password($request->password);
            $confirm_check = $this->check_confirm($request->password, $request->confirm);
            $token_check = $this->check_token($request->token);
            $id_check = $this->check_id($request->user_id);

            $validated = (object)[];
            $validated->errors = (object)[];
            $validated->checked = true;

            if ($password_check !== true) {
                $validated->errors->password = $password_check;
                $validated->checked = false;
            } else {
                $validated->errors->password = null;
            }

            if ($confirm_check !== true) {
                $validated->errors->confirm = $confirm_check;
                $validated->checked = false;
            } else {
                $validated->errors->confirm = null;
            }

            if ($token_check !== true) {
                $validated->token = false;
            }

            if ($id_check !== true) {
                $validated->user_id = false;
            }

            return $validated;
        }
	}