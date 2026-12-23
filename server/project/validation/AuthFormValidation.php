<?php
	namespace Project\Validation;

    use \Project\Models\User;
	
	class AuthFormValidation
	{
        public function check($request) {
            $email_check = $this->check_email($request->email);
            $password_check = $this->check_password($request);

            $validated = (object)[];
            $validated->errors = (object)[];
            $validated->checked = true;
            
            if ($email_check !== true) {
                $validated->errors->email = $email_check;
                $validated->checked = false;
            } else {
                $validated->errors->email = null;
            }

            if ($password_check !== true) {
                $validated->errors->password = $password_check;
                $validated->checked = false;
            } else {
                $validated->errors->password = null;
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
                    if(!empty($user->verified_at)) {
                        return true;
                    } else {
                        return "Пользователь не подтвердил почту.";
                    }
                } else {
                    return "Такого пользователя не существует.";
                }
            } else {
                return "Неверный адрес электронной почты.";
            }
        }

        private function check_password($request) {
            $user = User::findByEmail($request->email);

            if (count((array)$user) > 0) {
                if (password_verify($request->password, $user->password)) {
                    return true;
                }
            }

            return "Неверный пароль.";
        }
	}