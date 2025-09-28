<?php
/**
 * Класс получение скомпелированного файла из внешнего апи.
 * Принимает на вход изображение формата SVG и при помощи API
 * приабразует в заданный формат.
 * Принемает форматы PNG, JPG, JPEG, GIF.
 *
 * По умолчанию использует формат PNG
 *
 * @author Alexey
 */

namespace PCG;

class ConvertFile {
    protected $engine_path;

    protected $hash = 'Oy0BblDWLkh6';

    protected $urlApi = 'https://all_complexes.phoenix-cg.ru/img/api/';

    protected $hashSumm;

    protected $filePath;

    protected $fileName;

    protected $form;

    protected $newFileName;

    protected $margin;

    /**
     *
     * @param string $engine_path путь до директории
     * @param string $filePath Путь до файла
     * @param string $fileName Имя файла
     * @param string $format Вормат в который надо приобразовать SVG
     * @param string $newFileName Именования файла при записи на сревере
     * @param string $margin Отступ от основного размера. Одинаковый со всех сторон.
     */
    public function __construct($engine_path, $filePath, $fileName, $format='', $newFileName='', $margin='') {
        $this->engine_path = $engine_path;
        $this->filePath = $filePath;
        $this->fileName = $fileName;
        $this->format = $format;
        $this->margin = $margin;
        $this->newFileName = $newFileName;
        $this->checkHash();

        $this->setFile();
    }

    /**
     * Метод возврат ответ от апи. с файлом.
     * @return type
     */
    protected function setFile() {
        $rezArray = json_decode($this->curlMetod(), true);

        try {
            $checkJson = $this->checkJson($rezArray);

            if ($checkJson && !is_array($checkJson)) {
                $addFile = file_get_contents($rezArray['img']);

                if (empty($this->newFileName)) {
                    $this->newFileName = $rezArray['file'];
                }
                file_put_contents($this->engine_path.$this->filePath.$this->newFileName, $addFile);
            } else {
                throw new \Exception($checkJson['error']);
            }
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }

    protected function checkJson($json) {
        if (is_array($json) && !empty($json)) {
            if (!empty($json['img']) && !empty($json['file'])) {
                return true;
            }
            return $json;
        }
    }

    /**
     * Метод формирует пост для отпрпавки на апи
     * @return array
     */
    protected function setPostArray() {
        $cfile = new \CURLFile(realpath($this->engine_path.$this->filePath.$this->fileName));
        return [
            'hash'=>$this->hashSumm,
            'img'=>$cfile,
            'format'=>$this->format,
            'margin'=>$this->margin,
        ];
    }

    /**
     * Формирует хеш сумму для проверки авторизации
     *
     */
    protected function checkHash() {
        if (!empty($this->hash) && !empty($this->fileName)) {
            $this->hashSumm = hash('sha256', $this->hash.$this->fileName);
        }
    }

    /**
     * Формирует и отсылает пост и файл
     *
     * @return array ответ от сервера
     */
    protected function curlMetod() {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->urlApi);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible;)");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: multipart/form-data']);
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, 1);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 100);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $this->setPostArray());

        return curl_exec($ch);
    }
}
