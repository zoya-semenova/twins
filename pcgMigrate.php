<?php

use PCG\Folders;
use PCG\Migrations;

define('IN_ENGINE', true);
define('PCG_MIGRATE', true);

ini_set("display_errors", 1);
error_reporting(E_ALL);

$engine_path = '.';

include $engine_path.'/config.php';
include $engine_path.'/includes/loadComponents.php';

loadComponents('includes.components.traits.*');
loadComponents('includes.components.settings.*');
loadComponents('includes.components.db.*');
loadComponents('includes.components.core.*');

$router = new Router($SITE_URL);
$pcgCore = new pcgCore($router, [
    'db_interface' => $db_interface,
    'db_host'      => $db_host,
    'db_database'  => $db_database,
    'db_username'  => $db_username,
    'db_password'  => $db_password,
    'db_port'      => $db_port,
]);

$db = $pcgCore->db;

$allMigrations = \PCG\Migrations::getAllMigrations($engine_path);

$notAppliedMigrations = \PCG\Migrations::getNotAppliedMigrations($engine_path, $pcgCore->db);

$action = isset($argv[1]) ? $argv[1] : '';

if ($action == 'all') {
    \PCG\Migrations::applyMigrations($notAppliedMigrations, $pcgCore->db, $SITE_URL);
} elseif (!empty($notAppliedMigrations) && !empty($action) && !empty($allMigrations[$action])) {
    if (!isset($argv[2]) || $argv[2] != 'down') {
            foreach($notAppliedMigrations AS $notAppliedMigration){
                if($notAppliedMigration['title'] == $action){
                    $base = \PCG\Migrations::getInstance($action, $pcgCore->db, $SITE_URL);
                    if ($base->apply()) {
                        $db->query(
                            'INSERT INTO migrations 
                            SET ?u
                            ON DUPLICATE KEY UPDATE
                            ?u',
                            ['migration'=>$notAppliedMigration['title'],
                            'hash'=>$notAppliedMigration['hash']],
                            ['hash'=>$notAppliedMigration['hash']]
                        );
                    }
                }
            }
    }
} elseif (!empty($allMigrations[$action])) {
    
    if (isset($argv[2]) && $argv[2] == 'down') {
        $base = \PCG\Migrations::getInstance($action, $pcgCore->db, $SITE_URL);
        if ($base->cancel()) {
            $pcgCore->db->query('DELETE FROM `migrations` WHERE `migration`=?s', $action);
            echo "Disapplied: $action\r\n";
        }
    }
} elseif($action == 'history') {
    if (!empty($allMigrations)) {
        foreach ($allMigrations as $migration) {
            if(!empty($notAppliedMigrations) && is_array($notAppliedMigrations)){
                foreach($notAppliedMigrations AS $notAppliedMigration){
                    if($notAppliedMigration['title'] == $migration['title']){
                        echo  "New: ";
                    }
                }
            }
            
            echo $migration['title']."\r\n";
        }
    } else {
        
        echo "Migrations not found\r\n";
    }
} elseif ($action == 'create') {
    if (isset($argv[2])) {
        $arrayPathToMigration = explode('/', $argv[2]);
        if (count($arrayPathToMigration) === 1) {
            $migrationFileName = $file = 'm'.time().'_'.$argv[2];
        } else {
            $migrationFileName = 'm'.time().'_'.array_pop($arrayPathToMigration);
            $file = implode('/', $arrayPathToMigration).'/'.$migrationFileName;
        }
        $data = file_get_contents($engine_path.'/includes/default_migration');
        $data = str_replace('###', $migrationFileName, $data);
        \PCG\Files::writeInFile($engine_path.'/migrations/'.$file.'.php', $data);
        echo "Create migration file: $file.php'\r\n";
    }
}elseif ($action == 'group') {
    echo "### Group migration ### \r\n";
    $migrationPath = $engine_path.'/'.Migrations::FOLDER_MIGRATIONS;
    $test = Folders::getArrayFolderInDir($migrationPath);
    $groupArray = ['/'];
    if(is_array($test)){
        foreach($test AS $t){
            if(is_dir("{$migrationPath}/{$t}")){
                $groupArray = array_merge($groupArray, [$t]);
            }
        }
    }
    if (empty($argv[2])) {
        if(is_array($test)){
            $i = 1;
            echo "{$i}. / \r\n";
            foreach($test AS $t){
                if(is_dir("{$migrationPath}/{$t}")){
                    $i++;
                    $groupArray = array_merge($groupArray, [$t]);
                    echo "{$i}. $t\r\n";
                }
            }
        }
    }elseif(!empty($argv[2]) && in_array($argv[2],$groupArray)){
        $groupDir = $argv[2] == '/' ? '' : '/'.$argv[2];
        
            $migrationGroupDown = \PCG\Migrations::getAllMigrations($engine_path,$groupDir,[],false);
            if(!empty($migrationGroupDown) && is_array($migrationGroupDown)){
                foreach($migrationGroupDown AS $migrationForeach){
                    $base = \PCG\Migrations::getInstance($migrationForeach['title'], $pcgCore->db, $SITE_URL);
                    if(isset($argv[3]) && $argv[3] == 'down') {
                        if ($base->cancel()) {
                            $pcgCore->db->query('DELETE FROM `migrations` WHERE `migration`=?s', $migrationForeach['title']);
                        }
                    }elseif(isset($argv[3]) && $argv[3] == 'refresh') {
                        if ($base->cancel()) {
                            $pcgCore->db->query('DELETE FROM `migrations` WHERE `migration`=?s', $migrationForeach['title']);
                        }
                        if ($base->apply()) {
                            $db->query(
                                'INSERT INTO migrations 
                                SET ?u
                                ON DUPLICATE KEY UPDATE
                                ?u',
                                ['migration'=>$migrationForeach['title'],
                                'hash'=>$migrationForeach['hash']],
                                ['hash'=>$migrationForeach['hash']]
                            );
                        }

                    }else{
                        if ($base->apply()) {
                            $db->query(
                                'INSERT INTO migrations 
                                SET ?u
                                ON DUPLICATE KEY UPDATE
                                ?u',
                                ['migration'=>$migrationForeach['title'],
                                'hash'=>$migrationForeach['hash']],
                                ['hash'=>$migrationForeach['hash']]
                            );
                        }
                    }
                }
                if(isset($argv[3]) && $argv[3] == 'down') {
                    echo "DOWN: {$argv[2]} \r\n";
                }else{
                    echo "APPLIED: {$argv[2]} \r\n";
                }
            }
        
    }else{
        echo "Group not found\r\n";
    }

}else {
    if (!empty($notAppliedMigrations)) {
        foreach ($notAppliedMigrations as $migration) {
            echo $migration['title']."\r\n";
        }
        echo "\r\nIn order to apply all do:\r\n";
        echo "php -f pcgMigrate.php all\r\n";
    } else {
        echo "New migrations not found\r\n";
    }
}
