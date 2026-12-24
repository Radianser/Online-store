<?php
    // --- .env loading ---------------------------------------------------------------------------

    $envFile = file_get_contents('/run/config/app.env');
	if ($envFile === false) {
		throw new \Exception('Не удалось прочитать файл конфигурации');
	}

	$envContents = preg_replace('/^[ \t]*#.*$/m', '', $envFile);
	if ($envContents === null) {
		throw new \Exception('Не удалось обработать файл конфигурации');
	}

	$env = parse_ini_string($envContents, false, INI_SCANNER_RAW);
	if ($env === false) {
		throw new \Exception('Некорректный синтаксис файла конфигурации');
	}

    foreach ($env as $key => $value) {
        if (!defined($key)) {
            $normalizedValue = strtolower(trim($value));

            if (in_array($normalizedValue, ['true', 'yes', 'on'], true)) {
                $value = true;
            } elseif (in_array($normalizedValue, ['false', 'no', 'off'], true)) {
                $value = false;
            } else {
                $value = trim($value, '"');
            }

            define($key, $value);
        }
    }

    // --- class loading --------------------------------------------------------------------------

    spl_autoload_register(function($class) {
		preg_match('#(.+)\\\\(.+?)$#', $class, $match);
		
		$nameSpace = str_replace('\\', DIRECTORY_SEPARATOR, strtolower($match[1]));
		$className = $match[2];
		
		$path = $_SERVER['DOCUMENT_ROOT'] . DIRECTORY_SEPARATOR . $nameSpace . DIRECTORY_SEPARATOR . $className . '.php';
		
		if (file_exists($path)) {
			require_once $path;
			
			if (class_exists($class, false)) {
				return true;
			} else {
				if(!APP_PROD_MODE) {
					throw new \Exception("Класс $class не найден в файле $path. Проверьте правильность написания имени класса внутри указанного файла.");
				}
			}
		} else {
			if(!APP_PROD_MODE && $className !== '') {
				throw new \Exception("Для класса $class не найден файл $path. Проверьте наличие файла по указанному пути. Убедитесь, что пространство имен вашего класса совпадает с тем, которое пытается найти фреймворк для данного класса. Например, вы создаете класс модели, но забыли заюзать ее через use. В этом случае вы пытаетесь вызвать класс модели в пространстве имен контроллера, а такого файла нет.");
			}
		}
	});
?>