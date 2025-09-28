<?php

namespace PCG;

/**
 * Класс для рботы с архивами
 *
 * @author  Alex
 * @package \PCG
 * @example /includes/components/classes/Archive.class.php
 */
class Archive {
    /**
     * Записывает файлы в архив Zip
     *
     * @param string $dirName Полная директория до файла.
     * @return bool
     */
    public static function createDirZip($dirName) {
        $zip = new \ZipArchive();
        $zip->open($dirName.'.zip', \ZipArchive::CREATE);
        $files = Folders::getArrayFolderInDir($dirName);

        if (is_array($files)) {
            foreach ($files as $file) {
                $zip->addFile($dirName.'/'.$file, $file);
            }
            return $zip->close();
        }
        throw new \Exception('Не удалось записать файлы в архив');
    }

    /**
     * Запись в отдельные архив папок в директории.
     *
     * @param string $dirArchive - Директория.
     * @return void
     */
    public static function setArchiveFolderInDir($dirArchive) {
        $dirs = Folders::getArrayFolderInDir($dirArchive);

        if (is_array($dirs)) {
            foreach ($dirs as $dir) {
                if (!is_dir($dirArchive.$dir)) {
                    continue;
                }

                if (self::createDirZip($dirArchive.$dir)) {
                    Folders::deleteDir($dirArchive.$dir.'/');
                } else {
                    throw new \Exception('Архив с данными не создан');
                }
            }
        }
    }
}
