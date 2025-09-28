<?php

namespace PCG\feedback;

use PCG\Mail;
use PCG\SmtpMailTrait;

class Feedback extends Mail {

    protected $db;

    protected $router;

    protected $flatCrmId;

    public function __construct($postData, $fileData) {
        global $db, $router;
        $this->db = $db;
        $this->router = $router;
        parent::__construct($postData, $fileData);
    }

    protected function getFlatInfo($flatId) {
        $selectFlat = $this->db->getRow('SELECT
                                          `cc`.`num` AS `complex_title`,
                                          `cf`.`id` AS `floor_id`,
                                          `cfa`.`id` AS `flat_id`,
                                          `cfa`.`num` AS `flat_num`,
                                          IF(`cfa`.`price_action` > 0, `cfa`.`price_action`, `cfa`.`price`) AS `flat_price`,
                                          `cfa`.`cat_view_id` AS `view_id`,
                                          `cfa`.`crm`
                                      FROM `cat_flat` AS `cfa`
                                      LEFT JOIN `cat_floor` AS `cf`
                                          ON `cf`.`id` = `cfa`.`cat_floor_id`
                                      LEFT JOIN `cat_section` AS `cs`
                                        ON `cs`.`id` = `cf`.`cat_section_id`
                                      LEFT JOIN `cat_turn` AS `ct`
                                          ON `cs`.`cat_turn_id` = `ct`.`id`
                                      LEFT JOIN `cat_complex` AS `cc`
                                          ON `ct`.`cat_complex_id` = `cc`.`id`
                                      WHERE `cfa`.`id` = ?i', $flatId);
        switch ($selectFlat['view_id']) {
            case '1':
                $buildType = 'Квартира';
                break;
            case '2':
                $buildType = 'Машиноместо';
                break;
            case '3':
                $buildType = 'Коммерческое помещение';
                break;
            case '4':
                $buildType = 'Кладовая';
                break;
        }
        $flat = "<p>{$selectFlat['complex_title']}</p>";
        $flat .= "<p>{$buildType} №{$selectFlat['flat_num']}</p>";
        $flat .= "<p>Стоимость: {$selectFlat['flat_price']}</p>";
        $linkFlat = "{$this->router->SITE_URL}/catalog/{$selectFlat['floor_id']}/{$selectFlat['flat_id']}/";
        if ($selectFlat['view_id'] == '1') {
            $flat .= "<p>Ссылка: <a href='{$linkFlat}'>{$selectFlat['complex_title']}, кв. № {$selectFlat['flat_num']}</a></p>";
        }

        $this->flatCrmId = $selectFlat['crm'];


        return $flat;
    }


    protected function getMassage() {
        $post = $this->postData;
        $crm = new CrmCallBack();

        $message = "<p>Заявка с сайта {$GLOBALS['SITE_TITLE']}</p>\r\n";
        $message .= "<p>Дата/время: ".date('d.m.Y H:i')."</p>\r\n";
        if (!empty($post['name'])) {
            $message .= "<p>Имя отправителя: {$post['name']}</p>\r\n";
        }
        if (!empty($post['phone'])) {
            $message .= "<p>Телефон: {$post['phone']}</p>\r\n";
        }
        if (!empty($post['email'])) {
            $message .= "<p>Email: {$post['email']}</p>\r\n";
        }
        if (isset($post['comment'])) {
            $message .= "<p>Комментарий: {$post['comment']}</p>\r\n";
        }
        if(!empty($post['utmData'])){
            mb_parse_str($post['utmData'], $utmData);
            $message .= "<p>UTM:</p>\r\n";
            foreach($utmData AS $key =>$item){
                $message .= "<p>{$key}: {$item}</p>\r\n";
            }
        }
        if (!empty($post['flatId'])) {
            $message .= $this->getFlatInfo($post['flatId'])."\r\n";
        }
        if(!empty($this->flatCrmId)){
          $post['id'] = $this->flatCrmId;
        }

        if (!empty($post['url'])) {
          $message .= "<p>Страница сайта: {$post['url']}</p> \r\n";
        }


        $crm->setCrmFeedback(array_merge($post,['message'=>$message]));

        return $message;
    }

}
