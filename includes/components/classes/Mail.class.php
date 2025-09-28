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

abstract class Mail {
    protected $db;

    protected $setEmail = 'applications@phoenix-cg.ru';

    protected $typeEmail = 'Обратная связь';

    protected $typeEmailId;

    protected $massageEmail = 'Сообщение письма не заполнено';

    protected $emails = [];

    protected $postData = [];

    protected $fileData = [];

    const DEFAULT_TYPE = 'callback';

    /**
     * При наследовании нужно переопределить данный конструктор в дочернем классу.
     *
     * @param array $postData
     * @param array $fileData
     * @return boolean
     */
    public function __construct(array $postData, array $fileData) {
        global $db;
        $this->db = $db;

        $this->postData = $postData;
        $this->fileData = $fileData;

        if (!empty($GLOBALS['SITE_EMAIL']) && is_string($GLOBALS['SITE_EMAIL'])) {
            $this->setEmail = $GLOBALS['SITE_EMAIL'];
        }

        $this->getData();
        $this->massageEmail = $this->getMassage() ?? $this->massageEmail;
        $this->getFiles();
        $this->setApplications();
    }

    /**
     * Метод отправки почты.
     *
     * @return boolean
     */
    public function sendMail(): bool {
        if (!$this->checkSpamFilter()) {
            return false;
        }
        return $this->sendMailerMail();
    }

    /**
     * Метод минимальной проверки на спам
     *
     * @return boolean
     */
    protected function checkSpamFilter(): bool {
        $data = $this->postData;

        if (!empty($data['text']) || !isset($data['text'])) {
            return false;
        }
        return true;
    }

    /**
     * Записывает полученные данные в базу.
     *
     * @return void
     */
    protected function setApplications(): void {
        $data = $this->postData;
        $date = date('Y-m-d H:i:s');
        $jsonData = json_encode($data);
        $this->db->query(
            'INSERT INTO
                            `feedback_applications` (`feedback_type_id`, `title`, `date`, `json_content`)
                        VALUES (?i, ?s, ?s, ?s)',
            $this->typeEmailId,
            $this->typeEmail,
            $date,
            $jsonData
        );
    }

    /**
     * Абстрактный метод который формирует сообщение для письма.
     *
     * @return string
     */
    abstract protected function getMassage();

    /**
     * Тип формы отправления
     *
     * @param array $data
     * @return string
     */
    protected function getTypeMail(array $data): string {
        return $data[0]['type'];
    }

    /**
     * Идентификатор типа формы отправления
     *
     * @param array $data
     * @return string
     */
    protected function getTypeMailId(array $data) {
        return $data[0]['type_id'];

    }

    /**
     * Почты для рассылки сообщений
     *
     * @param array $data
     * @return array
     */
    protected function getEmails(array $data): array {
        $emailArray = [];
        foreach ($data as $email) {
            $emailArray[] = $email['email'];
        }
        return $emailArray;
    }

    /**
     * Отправка закрепленных файлов.
     * Файлы всегда должны отправляться в массиве.
     * Форма-дата должна быть в виде file[] = test.jpg
     *
     * @return void
     */
    protected function getFiles(): void {
        $data = $this->fileData;

        if (!empty($data) && is_array($data)) {
            foreach ($data as $key=>$files) {
                if (!empty($files['tmp_name']) && is_array($files['tmp_name'])) {
                    foreach ($files['tmp_name'] as $num=>$file) {
                        $uploadFile = tempnam(sys_get_temp_dir(), hash('sha256', $files['name'][$num]));
                        $fileName = $files['name'][$num];

                        if (move_uploaded_file($file, $uploadFile)) {
                            $this->filesEmail[$num]['uploadFile'] = $uploadFile;
                            $this->filesEmail[$num]['fileName'] = $fileName;
                        }
                    }
                }
            }
        }
    }

    /**
     * Получение данных для отправки формы обратной связи
     *
     * @return void
     */
    protected function getData(): void {
        $postData = $this->postData;

        $postTYpe = !empty($postData['type']) ? $postData['type'] : self::DEFAULT_TYPE;

        $select = $this->db->getAll('SELECT
                                        `fe`.`title` AS `email`,
                                        `ft`.`title` AS `type`,
                                        `ft`.`id` AS `type_id`
                                        FROM `feedback_type_view` AS `ftv`
                                        LEFT JOIN `feedback_type` AS `ft`
                                            ON `ft`.`id` = `ftv`.`feedback_type_id`
                                        LEFT JOIN `feedback_email` AS `fe`
                                            ON `fe`.`id` = `ftv`.`feedback_email_id`
                                        WHERE `ft`.`type` = ?s', $postTYpe);

        if ($select) {
            $this->typeEmail = $this->getTypeMail($select);
            $this->typeEmailId = $this->getTypeMailId($select);
            $this->emails = $this->getEmails($select);
        }
    }

    /**
     * Возвращает булево значение при отправки формы.
     *
     * @return boolean
     */
    protected function sendMailerMail(): bool {
        $m = new PHPMailer();
        $m->isHTML(true);
        $m->Body = $this->massageEmail;
        $m->Subject = $this->typeEmail;
        $m->setFrom($this->setEmail);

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
