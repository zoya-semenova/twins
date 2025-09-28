<?php

namespace PCG\feedback;

class CrmCallBack extends Crm {
    const GET_CALLBACK_INFO = 'https://api.macro.sbercrm.com/estate/request/';


    protected function setLogin(){
      return $GLOBALS['MACRO_DOMAIN'];
    }

    protected function setPassword(){
      return $GLOBALS['MACRO_SECRET'];
    }

    protected function getToken() {
      return md5($this->login.time().$this->password);
    }

    protected $action = [
            'buy'=>'buy',
            'callback'=>'callback',
            'question'=>'question',
            'reserve'=>'reserve',
            'askprice'=>'askprice',
            'ipoteka'=>'question',
            'vacancy'=>'question',
        ];

    protected function getObjectBody($param) {
        $rez = [
            'domain'=>$this->login,
            'time'=>time(),
            'token'=>$this->getToken(),
            'action'=>$param['action'],
            'name' => $param['name'],
            'message'=>$param['message'],
        ];
        return array_merge($rez, $param);
    }

    public function setCrmFeedback($data) {
        $dataRez = $this->checkData($data);
        $json = $this->url_get_contents(self::GET_CALLBACK_INFO, $this->getObjectBody($dataRez), 'POST');
        return json_decode($json, true);
    }

    protected function checkData($data) {
        $rez['action'] = isset($this->action[$data['type']]) ? $data['type'] : "buy";

        if (!empty($data['phone'])) {
            $rez['phone'] = $data['phone'];
        }
        if (!empty($data['email'])) {
            $rez['email'] = $data['email'];
        }


        return array_merge($rez, $data);
    }
}
