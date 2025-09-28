<?php

namespace PCG;

/**
 * Отправка почты.
 * При использовании данного класса установить через композер библиотеку
 * "phpmailer/phpmailer": "^6.1" и выше.
 *
 * @author  Alex
 * @package \PCG
 * @example /includes/components/classes/Mail.class.php
 */

use PHPMailer\PHPMailer\PHPMailer;

trait SmtpMailTrait{

    /**
     * Возвращает булево значение при отправки формы.
     *
     * @return boolean
     */
    protected function sendMailerMail(){
        $m = new PHPMailer();
        $m->isHTML(true);

        $m->isSMTP();
        $m->Host       = 'smtp.yandex.ru';
        $m->SMTPAuth   = true;
        $m->Username   = 'info@phoenix-cg.ru';
        $m->Password   = 'kjamenjahomhnjnv';
        $m->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $m->Port       = 465;
        $m->setFrom('info@phoenix-cg.ru');

        $m->Body = $this->massageEmail;
        $m->Subject = $this->typeEmail;

        if (!empty($this->filesEmail)) {
            foreach ($this->filesEmail as $file) {
                $m->addAttachment($file['uploadFile'], $file['fileName']);
            }
        }

        if (is_array($this->emails)) {
            foreach ($this->emails as $email) {
                $m->addAddress($email);
            }
            $m->CharSet = "UTF-8";
            return $m->send();
        }
        return false;
    }
}
