<?php

namespace PCG;

/**
 * Класс для работы с папками (директориями)
 *
 * @author max
 * @package \PCG
 * @example /includes/components/classes/Folders.class.php
 */
class Folders {
    /**
     * Метод копирует папку (директорию)
     *
     * @param string $oldFolderPath
     * @param string $newFolderPath
     * @return int $rv
     */
    public static function copyFolder($oldFolderPath, $newFolderPath) {
        system("cp -r ".$oldFolderPath." ".$newFolderPath, $rv);
        return $rv;
    }

    /**
     * Метод возвращаяет путь к папке (директории)
     * в которой хранятся текстовые файлики с разными данными работы движка
     * и которые мы не захотели писать в базу
     *
     * @return string
     */
    public static function getPathToContent() {
        global $engine_path;
        return $engine_path.'/data/content/';
    }

    /**
     * Метод возвращаяет путь к папке (директории)
     * в которой хранятся текстовые файлики с хешами моделей всех модулей
     * и которые мы не захотели писать в базу
     *
     * @return string
     */
    public static function getFolderModulesModelsHashes() {
        global $engine_path;
        return $engine_path.'/data/modules_models_hashes/';
    }

    /**
     * Метод возвращает путь к папке (директории)
     * в которой должен храниться файл, прикрепленный к id
     * записи в БД. Т к в одной папке не должно быть вложенность
     * больше 1000 папок, то путь дробится по 3 символа, таким образом,
     * если в этот метод передавать только положительные числа,
     * то в папках с файлами вложенность будет меньше 1000 папок
     *
     * @param  string $num - число (обычно id)
     * @return string      - путь вида "1" или "12" или "123"
     *                             или "123/4" или "123/45" или "123/456"
     *                             или "123/456/7"
     */
    public static function getNameByNum($num) {
        return trim(chunk_split($num, 3, '/'), '/');
    }

    /**
     * Метод создает папку (директорию)
     *
     * @param string $pathToFolder
     */
    public static function createFolder($pathToFolder) {
        if (!empty($pathToFolder)
        && is_string($pathToFolder)
        && !file_exists($pathToFolder)) {
            mkdir($pathToFolder, 0776, true);
        }
    }

    /**
     * Метод выводит массив содержимого данной директори.
     *
     * @param string $dirname -
     * @return void array Папок и файлов в данной дериктории.
     */
    public static function getArrayFolderInDir($dirname) {
        if (is_dir($dirname)) {
            $subdirs = scandir($dirname);
            $rez = [];
            foreach ($subdirs as $subdir) {
                if ($subdir == '.' || $subdir == '..') {
                    continue;
                }
                $rez[$subdir] = $subdir;
            }
            return $rez;
        }
        throw new \Exception('Переданный парамерт не является директорией.');
    }

    /**
     * Удаление директории.
     *
     * @param string $dirPath - директория удаления
     * @return void
     */
    public static function deleteDir($dirPath) {
        if (!is_dir($dirPath)) {
            throw new \Exception("$dirPath Неверная директория.");
        }

        if (substr($dirPath, strlen($dirPath) - 1, 1) != '/') {
            $dirPath .= '/';
        }
        $files = glob($dirPath.'*', GLOB_MARK);
        foreach ($files as $file) {
            if (is_dir($file)) {
                self::deleteDir($file);
            } else {
                unlink($file);
            }
        }
        rmdir($dirPath);
    }
}
