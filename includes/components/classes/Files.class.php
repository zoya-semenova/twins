<?php

namespace PCG;

/**
 * Класс для рботы с файлами
 *
 * @author  max
 * @package \PCG
 * @example /includes/components/classes/Files.class.php
 */
class Files {

    const UPLOAD_DIRECTORY = 'upload';

    const FORMAT_DIR = 'format';
    
    /*
     * метод преобразует изображение
     *  - ужмет по качеству                     -quality 82
     *  - сделает прогресивным                  -interlace Plane
     *  - удаляет метаданные                    -strip
     *  - что-то делает, кто знает напишите что -thumbnail (насколько я знаю он нужен для ресайза)
     *
     * @param string $pathToIMG
     */
    public static function transformationIMG($pathToIMG) {
        system('convert -strip -interlace Plane '.$pathToIMG.' -quality 82 -thumbnail \>  '.$pathToIMG.' &');
    }

    /*
     * Метод записи в файл. Если файла или
     * дириктории файла не существует, она создастся.
     *
     * @param string $pathToFile
     * @param string $str
     */
    public static function writeInFile($pathToFile, $str) {
        $pathToFolder = substr($pathToFile, 0, strripos($pathToFile, '/'));

        if (!file_exists($pathToFolder)) {
            Folders::createFolder($pathToFolder);
        }

        file_put_contents($pathToFile, $str);
    }

    /*
     * Метод возвращаяет путь к файлу в котором храниться список
     * больших изображений. Можно было бы вынести в константу, но все завязано
     * на переменной $engine_path которая не даст нам это сделать.
     *
     * @return string $pathToIMG
     */
    public static function getPathToLogBigImgs() {
        return Folders::getPathToContent().'big_imgs_in_resources.txt';
    }

    /**
     * Метод возвращает путь к файлу в котором храниться хеш модели (массива
     * таблиц) модуля, название папки которого переданно в качестве аргумента.
     * Можно было бы вынести в константу, но все завязано на переменной
     * $engine_path которая не даст нам это сделать.
     *
     * @param  string $moduleFolder - название папки модуля
     * @return string
     */
    public static function getPathToModelHash($moduleFolder) {
        return Folders::getFolderModulesModelsHashes().$moduleFolder.'.txt';
    }

    /**
     * Метод возвращает содержимое файла, путь к которому передан в качестве
     * аргумента. Или false в случае если файл отсутствует или возникла ошибка
     * чтения файла.
     *
     * @param  string/boolean $pathToFile - путь к файлу
     * @return string
     */
    public static function getContents($pathToFile) {
        $content = false;

        if (is_file($pathToFile)) {
            $content = file_get_contents($pathToFile);
        }
        return $content;
    }

    /**
     * Метод возвращает путь к файлу, если он существует,
     * или false, если файл не найден
     *
     * @global string           $engine_path
     * @param  string           $generalPath - обычно это путь к папке, в которой
     *                                         лежат загруженный файлы модуля
     * @param  string           $size        - обычно это размер изображений
     *                                         формата 200_200
     * @param  string           $id          - обычно это идентификатор записи в БД
     *                                         к которой крепится файл
     * @param  string           $name        - имя файла, если не передано, то
     *                                         равно $id
     * @param  string           $format      - формат файла
     *
     * @param  boolean          $fullPath    - полный/относительный путь до файла
     *
     * @return string/boolean
     */
    public static function getPath($generalPath, $size, $id, $name = '', $format = '', $fullPath = null) {
        global $engine_path;
        $imgFormats = ['png', 'jpg', 'jpeg', 'svg', 'bmp', 'gif', 'webp'];
        $name = $name === '' ? $id : $name;
        $sizeDir = $size == self::FORMAT_DIR ? self::FORMAT_DIR.'/' : self::UPLOAD_DIRECTORY.'/';

        if ($format === '') {
            if (is_file($engine_path.$generalPath.$sizeDir.Folders::getNameByNum($id).'/'.$name)) {
                $generalPath = self::checkFullPath($generalPath, $fullPath);
                return $generalPath.$size.'/'.Folders::getNameByNum($id).'/'.$name;
            }
        } else {
            if ($format === 'unknown') {
                foreach ($imgFormats as $oneFormat) {
                    if (is_file($engine_path.$generalPath.$sizeDir.Folders::getNameByNum($id).'/'.$name.'.'.$oneFormat)) {
                        $generalPath = self::checkFullPath($generalPath, $fullPath);
                        return $generalPath.$size.'/'.Folders::getNameByNum($id).'/'.$name.'.'.$oneFormat;
                    }
                }
            } else {
                if (is_file($engine_path.$generalPath.$sizeDir.Folders::getNameByNum($id).'/'.$name.'.'.$format)) {
                    $generalPath = self::checkFullPath($generalPath, $fullPath);
                    return $generalPath.$size.'/'.Folders::getNameByNum($id).'/'.$name.'.'.$format;
                }
            }
        }

        return false;
    }

    /**
     * Метод проверяет настройки отображения пули для изображений.
     *
     * @param string $path - отоносительный путь для выделенных изображений.
     * @param boolean $fullPath
     * @return string - Путь до изображения в зависимости от выбранных настроек. (Полный или относительный)
     */
    protected static function checkFullPath($path, $fullPath) {
        if ((!isset($fullPath) &&
                (defined('DEVELOPER_MODE') && DEVELOPER_MODE == true) &&
                (defined('FULL_PATH_MODE') && FULL_PATH_MODE == true)) || ($fullPath === true)) {

            return $GLOBALS['SITE_URL'].$path;
        }

        return $path;
    }

    /*
     * Метод удаляющий файл
     *
     * @param string $pathToFile
     */
    public static function rm($pathToFile) {
        if (file_exists($pathToFile)) {
            system("rm ".$pathToFile);
        }
    }

    /**
     * Метод возвращает относительный путь до файла.
     *
     * @param string $generalPath - Путь до папки с файлом
     * @param integer|null $fileId - ID файла
     * @param string|null $fileName - имя файла включая его расширение.
     * @return string|null
     */
    public static function getRelativePathFile(string $generalPath, ?int $fileId, ?string $fileName): ?string {
        global $engine_path;

        $filePath = $engine_path.$generalPath.'upload/'.Folders::getNameByNum($fileId).'/'.$fileName;

        if (is_file($filePath)) {
            return $filePath;
        }

        return null;
    }
}
