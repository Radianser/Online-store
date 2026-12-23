<?php
	namespace Project\Validation;

    use \Project\Models\User;
	
	class RecoveryFormValidation
	{
        public function check($request) {
            $email_check = $this->check_email($request->email);
            
            $validated = (object)[];
            $validated->errors = (object)[];
            $validated->checked = true;
            
            if ($email_check !== true) {
                $validated->errors->email = $email_check;
                $validated->checked = false;
            } else {
                $validated->errors->email = null;
            }

            return $validated;
        }

        private function check_email($email) {
            preg_match('#^[a-z0-9._-]+@[a-z0-9.-]+\.[a-z]{2,}$#', $email, $match);
            $max_length = 100;

            if(!empty($match)) {
                if(mb_strlen($match[0]) > $max_length) {
                    return "Максимальная длина email - 100 символов.";
                }

                $user = User::findByEmail($match[0]);
                if (count((array)$user) > 0) {
                    return true;
                } else {
                    return "Такого пользователя не существует.";
                }
            } else {
                return "Неверный адрес электронной почты.";
            }
        }
	}