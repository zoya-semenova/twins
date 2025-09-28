<?php

namespace App\Helper;

class FunctionHelper{

    public static function arrayValues($array) {
        foreach ($array as $k => $val) {
            if (is_array($val))
                $array[$k] = self::arrayValues($val);
        }
        return isset($k) && (is_numeric($k) || empty($k)) ? array_values($array) : $array;
    }

    public static function getLink($section, $param) {
        $link = !empty($param->url) ? $param->url : (!empty($param->id) ? $param->id : '');
        return $section.($link ? $link."/" : '');
    }

    public static function curl($url, array $body, $httpMethods='GET', $headers=[], $useragent='cURL',  $follow_redirects=true, $debug=false){
                $ch = curl_init();

                $bobbyGet = http_build_query($body, '', '&');

                //dd($url.'?'.$bobbyGet);
                switch ($httpMethods) {
                  case 'GET':
                    curl_setopt($ch, CURLOPT_URL, $url.'?'.$bobbyGet);
                  break;

                  case 'POST':
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    if($headers && !empty($headers) && in_array("Content-Type: application/json", $headers)){
                      curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
                    }else{
                      $bobyGet = http_build_query($body, '', '&');
                      curl_setopt($ch, CURLOPT_POSTFIELDS, $bobyGet);
                    }
                  break;

                  case 'DELETE':
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
                  break;

                  default:;
                    curl_setopt($ch, CURLOPT_URL, $url.'?'.$bobbyGet);
                  break;
                }

                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_USERAGENT, $useragent);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

                if(!empty($headers) && is_array($headers)){
                  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                }

                if ($follow_redirects==true) {
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
                }

                if ($debug==true) {
                    $result['contents']=curl_exec($ch);
                    $result['info']=curl_getinfo($ch);
                }else {
                    $result=curl_exec($ch);
                }

                curl_close($ch);
                return $result;
    }

    /**
     * Перевод первой буквы в строке в верхний регистр
     *
     * @param string $str - строка
     * @param string $encoding - кодировка, по-умолчанию UTF-8
     * @return string
     */
    public static function pcgUcfirst($str, $encoding='UTF-8'){
      $str = mb_ereg_replace('^[\ ]+', '', $str);
      $str = mb_strtoupper(mb_substr($str, 0, 1, $encoding), $encoding).
          mb_substr($str, 1, mb_strlen($str), $encoding);
      return $str;
	  }

    public static function fileImagePath($id, $name, $filePath='files'){
      $img = \PCG\Files::getPath("/data/images/{$filePath}/", 'upload', $id, $name);
      return $img == false ? '' : $img;
    }
}
