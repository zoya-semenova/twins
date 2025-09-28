<?php

namespace PCG\feedback;

use PCG\Log;

abstract class Crm {

    protected $login;
    protected $password;
    protected $logClass;

    public function __construct() {
        global $engine_path;
        $this->login = $this->setLogin();
        $this->password = $this->setPassword();
        $this->logClass = new Log($engine_path);

    }

    abstract protected function setLogin();
    abstract protected function setPassword();
    abstract protected function getToken();

    protected function url_get_contents($url, $body, $httpMethods='GET', $headers=[], $useragent='cURL',  $follow_redirects=true, $debug=false) {

        // initialise the CURL library
        $ch = curl_init();

        // specify the URL to be retrieved
        switch ($httpMethods) {
          case 'GET':
            $bobbyGet = http_build_query($body, '', '&');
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

          default:
            $bobbyGet = http_build_query($body, '', '&');
            curl_setopt($ch, CURLOPT_URL, $url.'?'.$bobbyGet);
          break;
        }
/*         if ($post) {
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            if($headers && !empty($headers) && in_array("Content-Type: application/json", $headers)){
              curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            }else{
              $bobyGet = http_build_query($body, '', '&');
              curl_setopt($ch, CURLOPT_POSTFIELDS, $bobyGet);
            }
        } else {
            //var_dump($url.'?'.$bobyGet);
            $bobyGet = http_build_query($body, '', '&');
            curl_setopt($ch, CURLOPT_URL, $url.'?'.$bobyGet);
        } */
        // we want to get the contents of the URL and store it in a variable

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        // specify the useragent: this is a required courtesy to site owners
        curl_setopt($ch, CURLOPT_USERAGENT, $useragent);

        // ignore SSL errors
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        if(!empty($headers) && is_array($headers)){
          curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        // follow redirects - note this is disabled by default in most PHP installs from 4.4.4 up
        if ($follow_redirects==true) {
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        }

        // if debugging, return an array with CURL debug info and the URL contents
        if ($debug==true) {
            $result['contents']=curl_exec($ch);
            $result['info']=curl_getinfo($ch);
        }

        // otherwise just return the contents as a variable
        else {
            $result=curl_exec($ch);
        }

        // free resources
        curl_close($ch);

        $crmData =json_encode(
          [
            'CrmUrl'=>$url,
            'CrmBody'=>$body,
            'Response'=>$result
          ]
        );
        $this->logClass->setDataFromLog($crmData, 'crmFeedback.log');
        // send back the data
        return $result;
    }

}
