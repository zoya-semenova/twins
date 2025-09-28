<?php

use PCG\Log;

function exec_script($url, $params = []) {
    $parts = parse_url($url);

    if (!$fp = @fsockopen($parts['host'], isset($parts['port']) ? $parts['port'] : 80)) {
        return false;
    }

    $data = http_build_query($params, '', '&');

    fwrite($fp, "POST ".(!empty($parts['path']) ? $parts['path'] : '/')." HTTP/1.1\r\n");
    fwrite($fp, "Host: ".$parts['host']."\r\n");
    fwrite($fp, "Content-Type: application/x-www-form-urlencoded\r\n");
    fwrite($fp, "Content-Length: ".strlen($data)."\r\n");
    fwrite($fp, "Connection: Close\r\n\r\n");
    fwrite($fp, $data);
    fclose($fp);

    return true;
}

function plural($n, $word1, $word2, $word_many) {
    return $n % 10 == 1 && $n % 100 != 11 ? $word1 :
                                            ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 10 || $n % 100 >= 20) ? $word2 :
                                                                                                                 $word_many);
}

/**
 * Склонение слова отностительно числа
 *
 * @param int $n - Число
 * @param array $word - из 3 элементов
 * @return void
 */
function pluralNew($n, $word) {
    $word = explode(',', $word);
    $word1 = $word[0];
    $word2 =  $word[1];
    $word_many = $word[2];
    return $n % 10 == 1 && $n % 100 != 11 ? $word1 : ($n % 10 >= 2 && $n % 10 <= 4 && ($n
        % 100 < 10 || $n % 100 >= 20) ? $word2 : $word_many);
}

function resizeImage($filename, $new_filename, $width, $height) {
    if (file_exists($new_filename)) {
        unlink($new_filename);
    }
    system('convert -auto-orient -strip -interlace Plane "'.addslashes($filename).'" -quality 82 -thumbnail '.$width.'x'.$height.' \> "'.addslashes($new_filename).'"', $ret);

    if (file_exists($new_filename)) {
        chmod($new_filename, 0755);
        return true;
    }

    return false;
}

function convertImage($filename, $new_filename) {
    if (file_exists($new_filename)) {
        unlink($new_filename);
    }
    system('convert '.$filename.' \> '.$new_filename, $ret);

    if (file_exists($new_filename)) {
        chmod($new_filename, 0755);
        return true;
    }

    return false;
}

function convertWebp($filename) {
    if (file_exists("{$filename}.webp")) {
        unlink("{$filename}.webp");
    }
    system("cwebp -lossless {$filename} -o {$filename}.webp", $ret);

    if (file_exists("{$filename}.webp")) {
        chmod("{$filename}.webp", 0755);
        return true;
    }

    return false;
}

function pcg_header($string, $replace = true, $http_response_code = null) {
    if (headers_sent($file, $line)) {
        system_message('Headers already sent in file [ '.$file.' ] on line '.$line, null, false);
        return false;
    }

    header($string, $replace, $http_response_code);
    return true;
}

// redirecting user to passed location (variable $to) by setting the Location header, cheking if headers already sent
if(!function_exists('redirect')) {
  function redirect($to, $is_301 = false) {
      if ($is_301) {
          pcg_header("HTTP/1.1 301 Moved Permanently");
      }
      pcg_header('Location: '.$to);
      exit();
  }
}

function reload() {
    redirect($_SERVER['REQUEST_URI']);
}

function detectAjax($use_param = true) {
    if ((isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH']
        == 'XMLHttpRequest') || ($use_param && isset($_GET['ajax']) && $_GET['ajax'])) {
        return true;
    }

    false;
}

function pcg_addslashes($str, $is_post = true) {
    return addslashes($str);
}

function pcg_stripslashes($str, $is_post = true) {
    return stripslashes($str);
}

function pcg_htmlspecialchars($str) {
    //return htmlspecialchars($str, ENT_COMPAT | ENT_HTML401, 'cp1251');
    return htmlspecialchars($str);
}

function getFolderByNum($num) {
    //Вместо этой функции используйте сразу метод, результат которого
    //тут возвращается.
    //
    //тк в php нет обработчика вызова несуществующих функций,
    //то приходится в устаревших функциях вызывать новую, чтобы на старых
    //проектах где она используется ничего не сломалось.
    return \PCG\Folders::getNameByNum($num);
}

function checkEmail($email) {
    $r = preg_match('/^[\w\d\.\-\_]{1,}@[\w\d\-\.\_]{1,}\.[\w]{2,5}$/', $email);

    if ($r) {
        return true;
    }

    return false;
}

function pree($param) {
    echo "<pre>";
    print_r($param);
    exit;
}

function pre($param) {
    echo "<pre>";
    print_r($param);
}

function transliterate($str) {
    $map = [
        'а'	 => 'a',
        'б'	 => 'b',
        'в'	 => 'v',
        'г'	 => 'g',
        'д'	 => 'd',
        'е'	 => 'e',
        'ё'	 => 'yo',
        'ж'	 => 'zh',
        'з'	 => 'z',
        'и'	 => 'i',
        'к'	 => 'k',
        'л'	 => 'l',
        'м'	 => 'm',
        'н'	 => 'n',
        'о'	 => 'o',
        'п'	 => 'p',
        'р'	 => 'r',
        'с'	 => 's',
        'т'	 => 't',
        'у'	 => 'u',
        'ф'	 => 'f',
        'х'	 => 'h',
        'ц'	 => 'c',
        'ч'	 => 'ch',
        'ш'	 => 'sh',
        'щ'	 => 'sh',
        'ъ'	 => '',
        'ы'	 => 'i',
        'ь'	 => '',
        'э'	 => 'e',
        'ю'	 => 'yu',
        'я'	 => 'ya',
        'й'	 => 'y',
        'А'	 => 'A',
        'Б'	 => 'B',
        'В'	 => 'V',
        'Г'	 => 'G',
        'Д'	 => 'D',
        'Е'	 => 'E',
        'Ё'	 => 'Yo',
        'Ж'	 => 'Zh',
        'З'	 => 'Z',
        'И'	 => 'I',
        'К'	 => 'K',
        'Л'	 => 'L',
        'М'	 => 'M',
        'Н'	 => 'N',
        'О'	 => 'O',
        'П'	 => 'P',
        'Р'	 => 'R',
        'С'	 => 'S',
        'Т'	 => 'T',
        'У'	 => 'U',
        'Ф'	 => 'F',
        'Х'	 => 'H',
        'Ц'	 => 'C',
        'Ч'	 => 'Ch',
        'Ш'	 => 'Sh',
        'Щ'	 => 'Sh',
        'Ъ'	 => '',
        'Ы'	 => 'Y',
        'Ь'	 => '',
        'Э'	 => 'E',
        'Ю'	 => 'Yu',
        'Я'	 => 'Ya',
        'Й'	 => 'Y',
    ];

    return str_replace(array_keys($map), $map, $str);
}

// TODO:make this function
function translate($ru_str) {
    return $ru_str;
}

function fileName($str) {
    return transliterate(str_replace(["%", "'", '"', ' '], "", $str));
}

function fileExtension($str) {
    return strtolower($str);
}

function system_message($message, $message_type = 0, $must_die = false) {
    global $MESSAGE_TYPES;
    echo("<b>".ENGINE_NAME." ::</b> ".$message."<br>");

    if ($must_die == true) {
        die();
    }
}

function str_replace_once($search, $replace, $text) {
    $pos = strpos($text, $search);
    return $pos!==false ? substr_replace($text, $replace, $pos, strlen($search)) : $text;
}

/**
 *
 * @param string $datetime   - date("Y-m-d H:i:s") // 2001-03-10 17:16:18 (формат MySQL DATETIME)
 * @param string $month_word - "y" или "n" или "short"
 * @param string $time_show  - "y" или "n"
 * @param string $year  - "y" или "n" - Убирает/Добавляет год вконце. По умолчания добавляет.
 * @return string
 */
function datePrepareToList($datetime, $month_word='y', $time_show = 'n', $year ='y') {
    $months = [
        '01' => 'января',
        '02' => 'февраля',
        '03' => 'марта',
        '04' => 'апреля',
        '05' => 'мая',
        '06' => 'июня',
        '07' => 'июля',
        '08' => 'августа',
        '09' => 'сентября',
        '10' => 'октября',
        '11' => 'ноября',
        '12' => 'декабря',
    ];
    $datetimeArray = explode(' ', $datetime);

    $dateArrayYMD = explode('-', $datetimeArray[0]);
    $day = $dateArrayYMD[2];

    if ($month_word === 'y' || $month_word === 'short') {
        if ($month_word === 'short' && mb_strlen($months[$dateArrayYMD[1]]) > 4) {
            $month = mb_substr($months[$dateArrayYMD[1]], 0, 3);
        } else {
            $month = $months[$dateArrayYMD[1]];
        }
    } else {
        $month = $dateArrayYMD[1];
    }

    if ($year == 'y') {
        $year = $dateArrayYMD[0];
    } else {
        $year = '';
    }

    if ($month_word === 'y'|| $month_word === 'short') {
        $dateword = $day.' '.$month.' '.$year;
    } else {
        $year = empty($year) ? $year : ".{$year}";
        $dateword = $day.'.'.$month.$year;
    }

    if ($time_show === 'y') {
        $timeArrayHIS = explode(':', $datetimeArray[1]);
        $dateword = trim($dateword);
        $dateword.= ' '.$timeArrayHIS[0].':'.$timeArrayHIS[1];
    }

    return $dateword;
}

function json($info = '') {
    pcg_header('Content-Type: application/json');
    pcg_header('Accept: application/json');

    if (DEVELOPER_MODE) {
        pcg_header('Access-Control-Allow-Origin:*', false);
    }

    if (!is_array($info)) {
        if (empty($info)) {
            $info = ['success' => true, 'error' => null];
        } else {
            $info = ['success' => false, 'error' => $info];
        }
    }

    exit(json_encode($info));
}

function getImgPath($generalPath, $size, $id, $format = 'unknown') {
    //Вместо этой функции используйте сразу метод, результат которого
    //тут возвращается.
    //
    //тк в php нет обработчика вызова несуществующих функций,
    //то приходится в устаревших функциях вызывать новую, чтобы на старых
    //проектах где она используется ничего не сломалось.
    return \PCG\Files::getPath($generalPath, $size, $id, $id, $format);
}

function getFilePath($generalPath, $id, $nameWithFormat, $size = 'upload') {
    //Вместо этой функции используйте сразу метод, результат которого
    //тут возвращается.
    //
    //тк в php нет обработчика вызова несуществующих функций,
    //то приходится в устаревших функциях вызывать новую, чтобы на старых
    //проектах где она используется ничего не сломалось.
    return \PCG\Files::getPath($generalPath, $size, $id, $nameWithFormat);
}

function exitJson($info = '') {
    json($info);
}

function pcg_count($data) {
    return is_array($data) && !empty($data) ? count($data) : 0;
}

function zeroingKeyArray($array, $key='') {
    foreach ($array as &$items) {
        if (!is_array($items)) {
            continue;
        }
        foreach ($items as $k=>&$item) {
            if (is_array($item) && !empty($item)) {
                if ($key == $k) {
                    continue;
                }
                $item = array_values($items[$k]);
                $item = zeroingKeyArray($item);
            }
        }
    }
    return array_values($array);
}

function setUserLogs($operation, $data, $moduleName='empty'){
  global $engine_path;
  $logClass = new Log($engine_path);

  $dataLog = [
    'date'=>date("Y-m-d H:i:s"),
    'user'=>$_SESSION['user_login'],
    'module'=>$moduleName,
    'operation'=>$operation,
    'data'=>$data
  ];

  $jsonString = json_encode($dataLog);
  $logClass->setDataFromLog($jsonString, "admin-panel.log");
}

function front_build ($engine_path, $echo_progress, $SITE_URL, $notifyError = false) {
  $packagePath = $engine_path . '/nuxt/package.json';
  $hashPath = $engine_path . '/nuxt/.package-hash';
  $build_id_path = $engine_path . '/.build-id';

  $packageContent = file_get_contents($packagePath);
  $packageHash = md5($packageContent);
  $modulesPath = $engine_path . '/nuxt/node_modules/';
  $hashContent = '';
  $isFreshRun = true;

  function print_line ($text, $echo_progress) {
      if ($echo_progress) {
          echo $text;
          echo PHP_EOL;
      }
  }

  print_line('start build', $echo_progress);
  print_line('check for package.json changes', $echo_progress);

  if (file_exists($hashPath)) {
      $hashContent = file_get_contents($hashPath);
      $isFreshRun = false;
  }

  $command = '';

  if ($hashContent !== $packageHash  || $isFreshRun || !file_exists($modulesPath)) {
      print_line($isFreshRun ? 'fresh install detected' : 'package.json change detected', $echo_progress);
      print_line('perform npm install', $echo_progress);
      $command = 'npm install --no-audit --force&&';
      file_put_contents($hashPath, $packageHash);
  } else {
      print_line('no changes detected', $echo_progress);
      print_line('perform build', $echo_progress);
  }

  $command .= "npm run build";

  $nuxt_path = realpath($engine_path . '/nuxt/');

  $env = array(
      "CONTENT_URL" => $SITE_URL,
      "NODE_PATH" => $nuxt_path . '/node_modules',
      "PATH" => getenv("PATH"),
      "BUILD" => true
  );

  $descriptorspec = array(
      0 => array("pipe", "r"),   // stdin is a pipe that the child will read from
      1 => array("pipe", "w"),   // stdout is a pipe that the child will write to
      2 => array("pipe", "w")    // stderr is a pipe that the child will write to
  );

  $process = proc_open($command, $descriptorspec, $pipes, $nuxt_path, $env);

  $read = array($pipes[0]);
  $write = array($pipes[1], $pipes[2]);
  $except = array();
  $out = '';
  if (is_resource($process)) {
      while ($buffer = fread($pipes[1], 8192)) {
          $out .= $buffer;
          if ($echo_progress) {
              echo $buffer;
          }
      }
      $exit_code = proc_close($process);
      exec("git rev-parse HEAD", $build_id);
      file_put_contents($build_id_path, $build_id);

      if ($exit_code !== 0 && $notifyError) {
          $data = array(
              'type' => 'build',
              'project' => $SITE_URL,
              'stack' => $out
          );

          $dataJson = json_encode($data);
          $dataHash = md5($dataJson);
          $url = 'https://monitor.pg-test.ru/front/api/error/?h=' . $dataHash;
          $ch = curl_init($url);
          curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
          curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
          curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
          $result = curl_exec($ch);
          curl_close($ch);
          if ($echo_progress) {
              echo $result;
          }
      }
  }
}
