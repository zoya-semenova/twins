<?php

namespace PCG;

/**
 * Класс для логирования любых событий на сайте
 *
 * @example /includes/components/classes/Log.class.php
 */
class Log {

    protected $db;
    protected $engine_path;
    /**
     * Директория для расположения логов данного класса.
     *
     * @var string
     */
    const LOG_DIR_PATH = '/data/log/';

    /**
     * Формат даты для папки
     */
    const DATE_FORMAT = 'd_m_Y';

    const LINK_BREAK = "\n\r";

    /**
     * Папка в которой будут располагаться логи.
     * По умолчанию имя папки соответствует сегодняшнему дню.
     * И данные задаются в конструкторе и изменяются в публичном методе (getCurentLogDirFolder)
     *
     * @var string
     */
    protected $curentLogDir;

    /**
     * Период через который будут очищаться логи.
     *
     * @var string
     */
    protected $clearPeriod = '-1 month';

    protected $logFileName = 'log';

    protected $logString = '';

    protected $logDateDir;

    public function __construct($engine_path) {
        global $db;
        $this->curentLogDir = date(self::DATE_FORMAT);
        $this->db = $db;
        $this->engine_path = $engine_path;
    }

    /**
     * Публичный метод задает папку в значении периода. Так же данный принимает значения в strtotime.
     *
     * @param string $rangeTime
     */
    public function getCurentLogDirFolder($rangeTime = '') {
        if (!empty($rangeTime)) {
            if (strtotime($rangeTime)) {
                $this->curentLogDir = date(self::DATE_FORMAT, strtotime($rangeTime));
            } else {
                $this->curentLogDir = $rangeTime;
            }
        }
    }

    /**
     * Метод задает период после которого старые логи будут удаляться.
     * По умолчанию логи хранятся в течении месяца.
     * Вызов метода без значения отключает функционал удаления логов.
     * Все периоды времени должны задаваться в прошедшем времени.
     * Небольшой список примеров периодов.
     * -1 week | -10 day | -2 month | last day of the previous month
     *
     * @param string $rangeTime
     * @return void
     */
    public function setCleanupPeriod($rangeTime = ''){
        $this->clearPeriod = $rangeTime;
    }

    /**
     * Метод очищает директорию от устаревших логов.
     *
     * @return void
     */
    protected function clearOldLog(){
        $dirs = Folders::getArrayFolderInDir($this->engine_path.self::LOG_DIR_PATH);
        $this->checkClearPeriod();

        if (is_array($dirs)) {
            foreach ($dirs as $dir) {
                $lastModified = filemtime($this->engine_path.self::LOG_DIR_PATH.$dir);
                if(strtotime($this->clearPeriod) > $lastModified){
                    if(is_dir($this->engine_path.self::LOG_DIR_PATH.$dir)){
                        Folders::deleteDir($this->engine_path.self::LOG_DIR_PATH.$dir.'/');
                    }
                    else{
                        unlink($this->engine_path.self::LOG_DIR_PATH.$dir);
                    }
                }
            }
        }
    }

    /**
     * Метод проверяет корректность введенного периода для очистки логов.
     *
     * @return void
     */
    protected function checkClearPeriod(){
        if(strtotime($this->clearPeriod) >= strtotime('now')){
            throw new \Exception('Период очистки логов задан на текущую дату или в будущее.');
        }
        if(strtotime($this->clearPeriod) == false){
            throw new \Exception('Неверный формат периода удаления логов.');
        }
    }

    /**
     * Публичный метод записи строки в указанный файл.
     * Если данный файл не указан, то файл именуется по умолчанию
     *
     * @param [type] $string
     * @param string $fileName
     * @return void
     */
    public function setDataFromLog($string, $fileName='') {
        if (!empty($fileName)) {
            $this->setFileName($fileName);
        }

        if (!empty($string)) {
            $this->logString = $string;
        }
        $this->writeInFile();
    }

    protected function setFileName($fileName) {
        $this->logFileName = $fileName;
    }



    /**
     * Основной метод записи логов.
     *
     */
    protected function writeInFile() {
        $this->logDateDir = self::LOG_DIR_PATH.$this->curentLogDir.'/';

        if (!file_exists($this->engine_path.$this->logDateDir)) {
            if (!file_exists($this->engine_path.self::LOG_DIR_PATH)) {
                Folders::createFolder($this->engine_path.self::LOG_DIR_PATH);
            }

            $this->clearOldLog();

            Folders::createFolder($this->engine_path.$this->logDateDir);
        }
        file_put_contents($this->engine_path.$this->logDateDir.$this->logFileName, $this->logString.self::LINK_BREAK, FILE_APPEND);
    }
}
