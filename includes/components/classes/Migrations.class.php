<?php

namespace PCG;

/**
 * Класс для работы с миграциями
 *
 * @author max
 * @package \PCG
 * @example /includes/components/classes/Migrations.class.php
 */
class Migrations {
    const FOLDER_MIGRATIONS = 'migrations';

    const TABLE_MIGRATIONS = 'migrations';

    const COLUMN_NAME_MIGRATION = 'migration';

    /**
     *
     * Этот метод возвращает массив строк (имена всех миграций в папке './migrations'.$dir)
     *
     * @param  string $engine_path
     * @param  string $dir             - Если передать этой строкой название папки (например '/test'),
     *                                   то будут возвращены имена всех миграций в папке ./migrations/test
     *                                   проекта и вложенных в нее папках
     * @param  String[] $allMigrations - Нужен только для рекурсивного вызова функции,
     *                                   поэтому используя этот метод в пользовательском
     *                                   коде, этот аргумент передавать не нужно
     * @return String[] $allMigrations - Имена всех миграций в папке './migrations'.$dir
     */
    public static function getAllMigrations($engine_path, $dir = '', $allMigrations = [], $recurse=true) {
        $migrationDir = $engine_path.'/'.self::FOLDER_MIGRATIONS.$dir;
        $migrationFileOrFolderNames = scandir($migrationDir);
        foreach ($migrationFileOrFolderNames as $k=>$migrationFileOrFolderName) {
            if ($migrationFileOrFolderName === '.' || $migrationFileOrFolderName === '..') {
                continue;
            }

            if (strripos($migrationFileOrFolderName, '.php') !== false) {
                $migrationFileOrFolderName = str_replace('.php', '', $migrationFileOrFolderName);
                $migrationTitle = $dir === '' ? $migrationFileOrFolderName : $dir.'/'.$migrationFileOrFolderName;
                $allMigrations[$migrationTitle]['title'] = $migrationTitle;
                $allMigrations[$migrationTitle]['hash'] = md5(file_get_contents("{$migrationDir}/{$migrationFileOrFolderName}.php"));
            } elseif($recurse) {
                $allMigrations = self::getAllMigrations($engine_path, $dir.'/'.$migrationFileOrFolderName, $allMigrations);
            }
        }

        foreach ($allMigrations as $oneMigration) {
            require_once $engine_path.'/'.self::FOLDER_MIGRATIONS.'/'.$oneMigration['title'].'.php';
        }
        return $allMigrations;
    }

    public function checkAllModules(){
        global $engine_path, $pcgCore, $db;
        $moduleDir = $engine_path.'/modules';
        $moduleArray = Folders::getArrayFolderInDir($moduleDir);
        if(is_array($moduleArray)){
            $GLOBALS['MIGRATION_SCRIPT'] = true;
            foreach($moduleArray AS $module){
                if(is_file("{$moduleDir}/{$module}/module.php")){
                    include_once "{$moduleDir}/{$module}/module.php";
                }
                
            }
            $GLOBALS['MIGRATION_SCRIPT'] = false;
        }
    }

    public static function checkEmptyMigrationsHash(){
        global $db, $engine_path;
        $select = $db->getOne('SELECT COUNT(*) AS count
                                    FROM information_schema.COLUMNS
                                    WHERE TABLE_SCHEMA = ?s 
                                        AND TABLE_NAME = ?s 
                                        AND COLUMN_NAME = ?s',
                                    $GLOBALS['db_database'], 'migrations','hash');

        if(!$select){
            self::createTableForMigrations($db);
            $db->query('ALTER TABLE `migrations` ADD `hash` VARCHAR(255) NOT NULL AFTER `migration`');
            $db->query('ALTER TABLE migrations ADD UNIQUE (migration)');
            $migrationFile = self::getAllMigrations($engine_path);
            $migrationDb = self::getDbAllMigrations($engine_path);
            foreach($migrationFile AS $one){
                if (in_array($one['title'], $migrationDb)) {
                    $db->query('UPDATE `migrations` 
                                    SET ?u 
                                    WHERE `migration` = ?s', 
                                    ['hash' => $one['hash']], $one['title']);
                }
            }
        }
    }

    protected static function getDbAllMigrations(){
        global $db;
        $appliedMigrations = $db->getCol(
            "SELECT ?n FROM ?n",
            self::COLUMN_NAME_MIGRATION,
            self::TABLE_MIGRATIONS
        );
        return $appliedMigrations;
    }

    /**
     * Этот метод возвращает массив строк (имена всех непримененных миграций в папке './migrations'.)
     *
     * @param  string    $engine_path
     * @param  SafeMySQL $db                   - экземпляр класса  (./includes/components/db/safemysql.php)
     * @return String[]  $notAppliedMigrations - имена всех непримененных миграций в папке './migrations'
     */
    public static function getNotAppliedMigrations($engine_path, $db) {
        self::checkEmptyMigrationsHash();
        if (defined('ADMIN_PANEL') || DEVELOPER_MODE) {
            $migrationClass = new Migrations();
            $migrationClass->checkAllModules();
          
        }

        $notAppliedMigrations = [];
        $allMigrations = self::getAllMigrations($engine_path);


        $tables = $db->getCol('SHOW TABLES');

        if (in_array(self::TABLE_MIGRATIONS, $tables)) {
            $appliedMigrations = 
            $db->getInd(self::COLUMN_NAME_MIGRATION,
                "SELECT ?n, `hash` FROM ?n",
                self::COLUMN_NAME_MIGRATION,
                self::TABLE_MIGRATIONS
            );
            foreach ($allMigrations as $migration) {
                if(empty($appliedMigrations[$migration['title']])){
                    $migration['type'] = 'new';
                    $notAppliedMigrations[] = $migration;
                }
                elseif($appliedMigrations[$migration['title']]['hash'] != $migration['hash']){
                    $migration['type'] = 'old';
                    $notAppliedMigrations[] = $migration;
                }
            }
        } else {
            self::createTableForMigrations($db);
        }

        return $notAppliedMigrations;
    }

    /**
     * Этот метод применяет миграции, имена которых переданны в аргументе $notAppliedMigrations
     *
     * @param String[]  $notAppliedMigrations - Массив строк с именами миграций которые нужно применить
     * @param SafeMySQL $db                   - Экземпляр класса  (./includes/components/db/safemysql.php)
     * @param string    $SITE_URL             - задается в ./config.php
     */
    public static function applyMigrations($notAppliedMigrations, $db, $SITE_URL) {
        foreach ($notAppliedMigrations as $pathToMigration) {
            if($pathToMigration['type'] == 'new'){
                $base = self::getInstance($pathToMigration['title'], $db, $SITE_URL);
            }
            if($pathToMigration['type'] == 'old'){
                $base = self::getInstance($pathToMigration['title'], $db, $SITE_URL);
                $base->cancel();
            }
            
            if ($base->apply()) {
                $db->query(
                    'INSERT INTO ?n 
                    SET ?u
                    ON DUPLICATE KEY UPDATE
                    ?u',
                    self::TABLE_MIGRATIONS,
                    [self::COLUMN_NAME_MIGRATION=>$pathToMigration['title'],
                    'hash'=>$pathToMigration['hash']],
                    ['hash'=>$pathToMigration['hash']]
                );
                echo "Applied: {$pathToMigration['title']}\r\n";
            }
        }
    }

    /**
     * Этот метод возвращает экземпляр класса миграции
     * (Планируется сделать приватным, когда все места его использования в файле
     * ./pcgMigrate.php будут перенесены в данный класс)
     *
     * @param  string    $pathToMigration - путь из папки ./migrations до самой миграции
     * @param  SafeMySQL $db              - Экземпляр класса  (./includes/components/db/safemysql.php)
     * @param  string    $SITE_URL        - задается в ./config.php
     * @return           $nameMigration   - экзепляр класса миграции, который наследуется от
     *                                      pcgMigrate (./includes/components/settings/migrate.class.php)
     */
    public static function getInstance($pathToMigration, $db, $SITE_URL) {
        $arrayPathToMigration = explode('/', $pathToMigration);
        $nameMigration = array_pop($arrayPathToMigration);
        return new $nameMigration($db, $SITE_URL);
    }

    /**
     * Этот метод создает таблицу для хранения названий примененных миграций
     *
     * @param SafeMySQL $db - Экземпляр класса  (./includes/components/db/safemysql.php)
     */
    private static function createTableForMigrations($db) {
        $query = 'CREATE TABLE IF NOT EXISTS ?n (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        ?n varchar(255) NOT NULL,
                        PRIMARY KEY (`id`)
                      ) ENGINE=MyISAM DEFAULT CHARSET=utf8;';
        $db->query($query, self::TABLE_MIGRATIONS, self::COLUMN_NAME_MIGRATION);
    }

    public function testEngine(){
        global $pcgCore;
        return $pcgCore->testEngine();
    }
    public function getRouter(){
        global $pcgCore;
        return $pcgCore->getRouter();
    }
}
