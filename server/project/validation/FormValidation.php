<?php
	namespace Project\Validation;
	
	class FormValidation
	{
        protected function check_password($password) {
            preg_match('#[a-z]#', $password, $small_letter);
            preg_match('#[A-Z]#', $password, $big_letter);
            preg_match('#[0-9]#', $password, $digit);
            preg_match('#^(.){6,}$#', $password, $length);
    
            if (empty($small_letter[0]) || empty($big_letter[0]) || empty($digit[0]) || empty($length[0])) {
                return "Пароль должен быть не менее 6 символов, содержать цифры, заглавные и строчные буквы.";
            }

            return true;
        }

        protected function check_confirm($password, $confirm) {
            if ($password === $confirm) {
                return true;
            } else {
                return "Пароль не подтвержден.";
            }
        }

        protected function check_token($token) {
            preg_match('#^[0-9a-zA-Z]+$#', $token, $match);

            if (!empty($match[0])) {
                return true;
            } else {
                return false;
            }
        }

        protected function check_id($id) {
            preg_match('#^[0-9]+$#', $id, $match);

            if (!empty($match[0])) {
                return true;
            } else {
                return false;
            }
        }
	}