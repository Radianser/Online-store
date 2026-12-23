<?php
	namespace Project\Controllers;

	use \Core\Controller;
    use \Core\Request;
	
	class MailController extends Controller
	{
		public function send($subject, $email, $url)
		{
			$to = $email;
			$message = $this->get_template($subject, $url);
            $subject = '=?UTF-8?B?'.base64_encode($subject).'?=';

			$headers = array(
				'From' => "no-reply@gmail.com",
				'Reply-To' => "no-reply@gmail.com",
				'MIME-Version' => 'MIME-Version: 1.0',
				'Content-type' => 'text/html',
				'X-Mailer' => 'PHP/' . phpversion()
			);

			mail($to, $subject, $message, $headers);
		}

        private function get_template($subject, $url)
        {
            switch ($subject) {
                case 'Регистрация':
                    $template = $this->get_registration_template($subject, $url);
                break;
                case 'Сброс пароля':
                    $template = $this->get_reset_template($subject, $url);
                break;
            }
            
            return $template;
        }

        private function get_registration_template($subject, $url)
        {
            $app_name = APP_NAME;
            $app_domain = APP_DOMAIN;
            $date = date('Y');

            $template = "<div style='background-color:#edf2f7;'>
                <div style='font-size:16px;box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);'>
                    <div style='text-align:center;padding:20px 0;'>
                        <a href='$app_domain' style='font-weight:bold;font-size:22px;color:#2d3748;text-decoration:none;'>$app_name</a>
                    </div>
                    <div style='width:55%;margin: 0 auto;background-color:#ffffff;padding:40px;border-radius:10px;'>
                        <div style='font-weight:bold;margin-bottom:20px;color:#2d3748;'>
                            Привет!
                        </div>
                        <div style='margin-bottom:40px;'>
                            Пожалуйста, нажмите кнопку ниже, чтобы подтвердить свой адрес электронной почты.
                        </div>
                        <div style='text-align:center;margin-bottom:40px;'>
                            <a href='$url' style='display:inline-block;background-color:#2d3748;padding:10px 15px;border-radius:10px;color:white;text-decoration:none;'>
                                Подтвердить email
                            </a>
                        </div>
                        <div style='margin-bottom:20px;'>
                            Если вы не создавали учетную запись, никаких дальнейших действий не требуется.
                        </div>
                        <div>С уважением,</div>
                        <div>
                            $app_name
                        </div>
                        <hr style='margin:20px 0;'>
                        <span style='font-size:14px;'>
                            Если у Вас возникли проблемы с нажатием кнопки 'Подтвердить email', скопируйте и вставьте приведенный ниже URL-адрес в свой браузер: 
                            <a href='$url' style='word-break:break-all;'>$url</a>
                        </span>
                    </div>
                    <div style='font-size:12px;text-align:center;padding:40px;'>
                        © $date $app_name. Все права защищены.
                    </div>
                </div>
            </div>";
            
            return $template;
        }

        private function get_reset_template($subject, $url)
        {
            $app_name = APP_NAME;
            $app_domain = APP_DOMAIN;
            $date = date('Y');

            $template = "<div style='background-color:#edf2f7;'>
                <div style='font-size:16px;box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);'>
                    <div style='text-align:center;padding:20px 0;'>
                        <a href='$app_domain' style='font-weight:bold;font-size:22px;color:#2d3748;text-decoration:none;'>$app_name</a>
                    </div>
                    <div style='width:55%;margin: 0 auto;background-color:#ffffff;padding:40px;border-radius:10px;'>
                        <div style='font-weight:bold;margin-bottom:20px;color:#2d3748;'>
                            Привет!
                        </div>
                        <div style='margin-bottom:40px;'>
                            Вы получили это письмо, потому что мы получили запрос на сброс пароля для Вашей учётной записи.
                        </div>
                        <div style='text-align:center;margin-bottom:40px;'>
                            <a href='$url' style='display:inline-block;background-color:#2d3748;padding:10px 15px;border-radius:10px;color:white;text-decoration:none;'>
                                Сбросить пароль
                            </a>
                        </div>
                        <div style='margin-bottom:20px;'>
                            Срок действия ссылки для сброса пароля истекает через 15 минут.
                        </div>
                        <div style='margin-bottom:20px;'>
                            Если Вы не запрашивали восстановление пароля, никаких дополнительных действий не требуется.
                        </div>
                        <div>С уважением,</div>
                        <div>
                            $app_name
                        </div>
                        <hr style='margin:20px 0;'>
                        <span style='font-size:14px;'>
                            Если у Вас возникли проблемы с нажатием кнопки 'Сбросить пароль', скопируйте и вставьте приведенный ниже URL-адрес в свой браузер: 
                            <a href='$url' style='word-break:break-all;'>$url</a>
                        </span>
                    </div>
                    <div style='font-size:12px;text-align:center;padding:40px;'>
                        © $date $app_name. Все права защищены.
                    </div>
                </div>
            </div>";
            
            return $template;
        }
	}