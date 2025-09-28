<?php

/**
 * This class supports simple modules.
 * It contains data structure and checks it. If there are any mistakes, this class creates DB tables or creates an exception.
 * Every module can contain children class, which supports ADD and EDIT functions.
 *
 * $tables = array(
 *      'table_name' => array(
 *          'field1' => array(  'type'=>'int|float|varchar|textarea|text|yesno|date|enum',
 *                              'default' => 'default_value',
 *                              'key' => 'primary|no',
 *                              'null' => true|false,
 *                              'values' => array(),
 *                              'assoc' => array('table' => 'table_name',
 *                                               'field' => 'field_name',
 *                                               'title' => 'title_field_name'
 *                              )
 *          )
 *      )
 * );
 *
 * @author viktor
 */
use PCG\Files;

class dataModel {
    use \PCG\traits\CallNoExistMethods;

    private static $checkStuctureWasCalled = false;

    protected $db;

    protected $tables = [];

    protected $types = [
        'int' => 'INT(11)',
        'float' => 'FLOAT',
        'double' => 'DOUBLE',
        'varchar' => 'VARCHAR(255)',
        'textarea' => 'TEXT',
        'text' => 'TEXT',
        'yesno' => 'ENUM(\'y\',\'n\')',
        'date' => 'DATETIME',
        'datetime' => 'DATETIME',
        'enum' => 'ENUM',
        'color' => 'VARCHAR(255)',
        'image' => 'INT(11)',
        'file' => 'INT(11)',
    ];

    protected $types_values = [
        'int' => 'int',
        'float' => 'float',
        'double' => 'double',
        'varchar' => 'varchar',
        'textarea' => 'text',
        'text' => 'text',
        'yesno' => 'enum',
        'date' => 'datetime',
        'datetime' => 'datetime',
        'enum' => 'enum',
        'color' => 'varchar',
        'image' => 'int',
        'file' => 'int',
    ];

    protected $months = [
        '01' => 'января',
        '02' => 'февраля',
        '03' => 'марта',
        '04' => 'апреля',
        '05' => 'мая',
        '06' => 'июня',
        '07' => 'июля',
        '08' => 'августа',
        '09' => 'сентября',
        '10' => 'октября',
        '11' => 'ноября',
        '12' => 'декабря',
    ];

    public function __construct($db, $tables) {
        $this->db = $db;
        $this->tables = $tables;
        $this->checkStucture('amd');
    }

    public function getData($table, $id, $fields = []) {
        $data = $this->db->getRow('SELECT * FROM ?n WHERE ?n=?i', $table, $this->getPrimary($table), $id);
        $result = [];
        foreach ($this->tables[$table] as $field => $v) {
            if ($v['type'] == 'file' || $v['type'] == 'image') {
                $file = $data[$field] ? $this->db->getRow('SELECT id, `name` FROM files WHERE id=?i', $data[$field]) : null;

                $folderName = 'files'.(!empty($fields[$field]['addition_path']) ? $fields[$field]['addition_path'] : '').'/';

                if ($file && ($path = Files::getPath('/data/images/'.$folderName, 'upload', $data[$field], $file['name']))) {
                    $data[$field] = [
                        'name' => $file['name'],
                        'id' => $data[$field],
                    ];
                } else {
                    $data[$field] = [
                        'name' => '',
                        'id' => 0,
                    ];
                }
            }

            if (isset($data[$field])) {
                $result[$field] = $data[$field];
            }
        }
        return $result;
    }

    public function getValue($table, $id, $fieldNameOrValue) {
        if (!empty($this->tables[$table][$fieldNameOrValue])
        && is_array($this->tables[$table][$fieldNameOrValue])) {
            $isField = true;
            $value = $this->db->getOne(
                'SELECT ?n FROM ?n WHERE ?n = ?i',
                $fieldNameOrValue,
                $table,
                $this->getPrimary($table),
                $id
            );
        } else {
            $isField = false;
            $value = $fieldNameOrValue;
        }

        return [$isField, $value];
    }

    public function getAllData($table) {
        if (in_array($table, array_keys($this->tables))) {
            return $this->db->getAll('SELECT * FROM ?n', $table, $this->getPrimary($table));
        }
        return false;
    }

    public function getRowsByValueField($table, $field, $value) {
        if (in_array($table, array_keys($this->tables))) {
            return $this->db->getAll('SELECT * FROM ?n WHERE ?n = ?s', $table, $field, $value);
        }
        return false;
    }

    public function getMax($table, $primary='') {
        if (in_array($table, array_keys($this->tables))) {
            if (empty($primary)) {
                $primary = $this->getPrimary($table);
            }
            $max = $this->db->getOne('SELECT MAX(?n) FROM ?n', $primary, $table);
            return $max ? $max : 0;
        }
        return false;
    }

    public function getChildData($table, $assocTable, $parent_id, $order_field, $order, $fields) {
        if (in_array($table, array_keys($this->tables))) {
            $fieldForeignKey = $this->getFieldForeignKey($table, $assocTable);
            $items = $this->db->getAll(
                'SELECT * FROM ?n WHERE ?n = ?i ORDER BY `'.$order_field.'` '.$order,
                $table,
                $fieldForeignKey,
                $parent_id
            );
            $result = [];
            foreach ($items as $data) {
                $row = [];
                foreach ($this->tables[$table] as $field => $v) {
                    if ($v['type'] == 'file' || $v['type'] == 'image') {
                        $file = $data[$field] ? $this->db->getRow('SELECT id, `name` FROM files WHERE id=?i', $data[$field]) : null;

                        $folderName = 'files'.(!empty($fields[$field]['addition_path']) ? $fields[$field]['addition_path'] : '').'/';

                        if ($file && ($path = Files::getPath('/data/images/'.$folderName, 'upload', $data[$field], $file['name']))) {
                            $data[$field] = [
                                'name' => $file['name'],
                                'id' => $data[$field],
                            ];
                        } else {
                            $data[$field] = [
                                'name' => '',
                                'id' => 0,
                            ];
                        }
                    }

                    if (isset($data[$field])) {
                        $row[$field] = $data[$field];
                    }
                }
                $result[] = $row;
            }

            return $result;
        }
        return [];
    }

    protected function getFieldForeignKey($table, $assocTable) {
        //наверное при $table = files и $table с additionalPath
        //вообще не должно сюда заходить, но это можно потом поправить
        //if($table !== 'files'){
        if (!empty($this->tables[$table]) && is_array($this->tables[$table])) {
            foreach ($this->tables[$table] as $field_name => $field) {
                if (!empty($field['assoc']['table']) && ($field['assoc']['table'] == $assocTable)) {
                    return $field_name;
                }
            }
        }

        return false;
    }

    public function getAssocData($table, $key, $value, $where='') {
        if (!empty($where)) {
            $where = $this->db->parse(' WHERE ?p', $where);
        }
        return $this->db->getIndCol($key, 'SELECT ?n, ?n FROM ?n ?p', $key, $value, $table, $where);
        return false;
    }

    public function removeData($table, $id) {
        $this->db->query('DELETE FROM ?n WHERE ?n=?i', $table, $this->getPrimary($table), $id);
        if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){
          $moduleName = !empty($_REQUEST['load']) ? $_REQUEST['load'] : 'empty';
          setUserLogs('delete',array_merge(['post'=>['table'=>$table,'id'=>$id]]), $moduleName);
        }
    }

    public function setData(array $post, $parent_id = 0, $files = []) {
        $parent_id = (is_numeric($parent_id) && ($parent_id > 0)) ? $parent_id : 0;

        if(isset($_SESSION['access']['admin']['logs']) && $_SESSION['access']['admin']['logs']){
          $moduleName = !empty($_REQUEST['load']) ? $_REQUEST['load'] : 'empty';
          if($parent_id != 0){
            setUserLogs('update',array_merge(['post'=>$post,'files'=>$files, 'id'=>$parent_id]), $moduleName);
          }else{
            setUserLogs('insert',array_merge(['post'=>$post,'files'=>$files, 'id'=>$parent_id]), $moduleName);
          }
        }

        $data = $this->concatenatePostAndFiles($post, $files, $parent_id);
        //$data обычно всегда будет массивом из одного элемента,
        //тоесть будет всегда одна основная обратываемая таблица,
        //id записи которой мы и передаем в пременной $parent_id
        foreach ($data as $table => $params) {
            $primary = $this->getPrimary($table);
            $fieldsParam = !empty($params['fields']) ? $params['fields'] : [];
            $filesParam = !empty($params['files']) ? $params['files'] : [];
            $parent_id = $this->setFieldsAndFiles($fieldsParam, $filesParam, $table, $primary, $parent_id);

            if (!empty($params['childs'])) {
                foreach ($params['childs'] as $chieldTable => $items) {
                    $primary = $this->getPrimary($chieldTable);
                    $fieldForeignKey = $this->getFieldForeignKey($chieldTable, $table);

                    foreach ($items as $itemId => $childParams) {
                        if (!is_numeric($itemId) || $itemId <= 0) {
                            continue;
                        }

                        if (!empty($fieldForeignKey) && is_string($fieldForeignKey)) {
                            $childParams['fields'][$fieldForeignKey] = $parent_id;
                        }
                        $this->setFieldsAndFiles($childParams['fields'], $childParams['files'], $chieldTable, $primary, $itemId);
                    }
                }
            }
        }

        return $parent_id;
    }

    private function setFieldsAndFiles($fieldsValues, $files, $table, $primary, $itemId) {
        foreach ($files as $field => $filesDatas) {
            foreach ($filesDatas as $fileData) {
                if ($field === 'id') {
                    $maxId = $this->db->getOne('SELECT MAX(`id`) FROM ?n', $table);
                    $dateInsert = array_merge(['id' => $itemId], $fieldsValues);

                    if ((int) $itemId  > (int) $maxId) {
                        $this->db->query('INSERT INTO ?n SET ?u', $table, $dateInsert);
                    }

                    if ($itemId == 0) {
                        $this->db->query('INSERT INTO ?n SET ?u', $table, $dateInsert);
                        $itemId = $this->db->insert_id();
                    }

                    $this->removeFile($fileData['table'].$fileData['additionPath'], $itemId);
                    $this->setFile($itemId, $fileData);
                } else {
                    $itemFile = $this->db->getRow('SELECT `id`, `name` FROM `files` WHERE `id` = ?i', $fileData[$fileData['field']]);
                    $fullFileInfo = pathinfo($fileData['name']);
                    $fileData['name'] = md5($fileData['name'].time()).".{$fullFileInfo['extension']}";
                    if ($itemFile) {
                        $this->db->query('UPDATE `files` SET ?u WHERE `id` = ?i', ['name' => $fileData['name']], $itemFile['id']);
                        $file_id = $itemFile['id'];
                    } else {
                        $this->db->query('INSERT INTO `files` SET ?u', ['name' => $fileData['name']]);
                        $file_id = $this->db->insertId();
                    }

                    $fieldsValues[$field] = $file_id;

                    $this->removeFile($fileData['table'].$fileData['additionPath'], $file_id);
                    $this->setFile($file_id, $fileData);
                }
            }
        }

        if (!empty($fieldsValues)) {
            $multiselectChek = false;

            if (is_array($fieldsValues)) {
                foreach ($fieldsValues as $fild=>$value) {
                    if (strpos($fild, 'del_item') !== false) {
                        return true;
                    } elseif (strpos($fild, 'multiselectPCG') !== false) {
                        $fildReplace = str_replace('multiselectPCG_', '', $fild);
                        $fieldsValues[$fildReplace] = $value;
                        $multiselectChek = true;
                        unset($fieldsValues[$fild]);
                    }
                }
            }

            $maxId = $this->db->getOne('SELECT MAX(`id`) FROM ?n', $table);

            if ($itemId === 0 || (int) $itemId  > (int) $maxId || $multiselectChek == true) {
                $this->db->query('INSERT INTO ?n SET ?u', $table, $fieldsValues);
                $itemId = $this->db->insertId();
            } else {
                $this->db->query('UPDATE ?n SET ?u WHERE ?n=?i', $table, $fieldsValues, $primary, $itemId);
            }
        }

        return $itemId;
    }

    public function getMonths() {
        return $this->months;
    }

    protected function removeFile($folder, $id) {
        global $engine_path;

        $dir = '/data/images/'.$folder;

        if (is_dir($engine_path.$dir)) {
            $subdirs = scandir($engine_path.$dir);

            foreach ($subdirs as $subdir) {
                if ($subdir == '.' || $subdir == '..') {
                    continue;
                }
                $dirName = $dir.'/'.$subdir.'/'.getFolderByNum($id).'/';
                $this->clearDir($dirName);
            }
        }
    }

    protected function clearDir($dirName) {
        global $engine_path;

        if (is_dir($engine_path.$dirName)) {
            $subdirs = scandir($engine_path.$dirName);
            foreach ($subdirs as $subdir) {
                if ($subdir == '.' || $subdir == '..') {
                    continue;
                }

                if (is_dir($engine_path.$dirName.$subdir)) {
                    continue;
                }
                unlink($engine_path.$dirName.$subdir);
            }
            rmdir($engine_path.$dirName);
        }
    }

    protected function setFile($id, $file) {
        global $engine_path;

        $dirname = '/data/images/'.$file['table'].$file['additionPath'];

        $filename = isset($file['defauldFile']) && $file['defauldFile'] == false ? $file['name'] : $id.'.'.$file['format'];

        if (!is_dir($engine_path.$dirname.'/upload/'.getFolderByNum($id))) {
            mkdir($engine_path.$dirname.'/upload/'.getFolderByNum($id), 0755, true);
        }

        move_uploaded_file($file['tmp_name'], $engine_path.$dirname.'/upload/'.getFolderByNum($id).'/'.$filename);
        $this->removeOldCache($file['table'].$file['additionPath'], $id);
    }

    protected function removeOldCache($folder, $id) {
        global $engine_path;
        $dir = '/data/images/'.$folder;
        $subdirs = scandir($engine_path.$dir);
        foreach ($subdirs as $subdir) {
            if ($subdir == '.' || $subdir == '..' || $subdir == 'upload') {
                continue;
            }
            $filename = $engine_path.$dir.'/'.$subdir.'/'.getFolderByNum($id).'/';
            $this->clearDir($filename);
        }
    }

    public function getTables() {
        return $this->tables;
    }

    public function checkStucture($amd='') {
        if (self::$checkStuctureWasCalled === false) {
            $currentModelHash = md5(json_encode($this->tables));

            if (defined('CURRENT_MODULE_FOLDER')) {
                $pathToModelHash = \PCG\Files::getPathToModelHash(CURRENT_MODULE_FOLDER);
                $recordedModelHash = \PCG\Files::getContents($pathToModelHash);

                if ($currentModelHash !== $recordedModelHash) {
                    \PCG\Files::writeInFile($pathToModelHash, $currentModelHash);
                    foreach ($this->tables as $table_name => $table) {
                        $this->checkTable($table_name, $table);
                    }
                }
            }

             if (!empty($pathToModelHash) || defined('ADMIN_PANEL')) {
                foreach ($this->tables as $table_name => $table) {
                    $this->checkTable($table_name, $table);
                }

            }

            if (empty($amd) && defined('ADMIN_PANEL')) {
                self::$checkStuctureWasCalled = true;
            }
        }
    }

    public function getList($template, $params) {
        global $engine_path;
        $block = (isset($params['block']) && !empty($params['block'])) ? $params['block'].'.' : '';
        $block .= 'list';
        $template->assign_block_vars($block, ['TITLE' => $params['title']]);

        if (is_array($params['actions']) && isset($params['actions']['list']) && is_array($params['actions']['list'])) {
            foreach ($params['actions']['list'] as $action => $data) {
                if ($data['access']) {
                    $template->assign_block_vars($block.'.'.$action, ['LINK' => $data['link']]);
                }
            }
        }

        if ($this->testTable($params['table'])) {
            foreach ($this->getListData($params) as $sel) {
                $template->assign_block_vars($block.'.item', $this->prepareListArray($sel, $params));

                if (isset($params['actions']) && is_array($params['actions']) && isset($params['actions']['item']) && is_array($params['actions']['item'])) {
                    foreach ($params['actions']['item'] as $action => $data) {
                        if (!empty($data['access'])) {
                            $link = !empty($data['link']) ? str_replace('{ID}', $sel['id'], $data['link']) : '';
                            $title = !empty($data['title'])
                                ? isset($sel[$data['title']]) ? $sel[$data['title']] : ' отсутствует '
                                : '';
                            $template->assign_block_vars($block.'.item.'.$action, [
                                'LINK' => $link,
                                'TITLE' => $title, ]);
                        }
                    }
                }

                if (isset($params['activity']) && is_array($params['activity'])) {
                    if ((time() > strtotime($sel[$params['activity']['begin_field']]))
                        && (time() < strtotime($sel[$params['activity']['end_field']]))) {
                        $template->assign_block_vars(
                            $block.'.item.active',
                            ['TOOLTIPE' => $params['activity']['active_tooltip']]
                        );
                    } else {
                        $template->assign_block_vars(
                            $block.'.item.not_active',
                            ['TOOLTIPE' => $params['activity']['not_active_tooltip']]
                        );
                    }
                }

                /*                 $this->getYesNoToList($sel, $params, $template);
                                $this->getEnumToList($sel, $params, $template); */

                if (isset($params['img'])) {
                    $this->getImgToList(
                        $params['img'],
                        $params['img_size'],
                        $params['img_format'],
                        $sel[$this->getPrimary($params['table'])],
                        $template,
                        $block
                    );
                }
            }

            if (isset($params['paging']) && $params['paging']) {
                $this->getPaging($template, $params['paging']);
            }
        }
    }

    public function getPage($get_page = 'page') {
        if (!isset($_GET[$get_page])) {
            $_GET[$get_page] = 0;
        }
        $page = (int) $_GET[$get_page] - 1;
        $page = ($page > 0) ? $page : 0;
        return $page;
    }

    public function getPaging($template, $perpage, $count = 0, $block = 'paging', $get_page = 'page') {
        if (empty($count)) {
            $query_count = 'SELECT FOUND_ROWS() as `count`';
            $result_count = $this->db->query($query_count);
            $count = $this->db->fetch_assoc($result_count);
            $count = $count['count'];
        }

        $page = $this->getPage($get_page);

        $pages_count = ceil($count / $perpage);

        if ($pages_count > 1) {
            $link = '?';
            foreach ($_GET as $k => $v) {
                if ($k == $get_page || $k == 'ajax') {
                    continue;
                }

                if (!is_array($v)) {
                    $link .= $k.'='.urlencode($v).'&amp;';
                } else {
                    foreach ($v as $l => $m) {
                        $link .= $k.'['.$l.']='.urlencode($m).'&amp;';
                    }
                }
            }
            $link .= $get_page.'=';

            $start = $page - 4;
            $end = $page + 5;

            if ($start < 1) {
                $start = 1;
            }

            if ($end > $pages_count) {
                $end = $pages_count;
            }

            $template->assign_block_vars($block, []);

            if ($page + 1 != 1) {
                $template->assign_block_vars($block.'.prev', ['LINK' => $link.($page)]);
            } else {
                $template->assign_block_vars($block.'.prev_inactive', []);
            }

            if ($page + 1 != $pages_count) {
                $template->assign_block_vars($block.'.next', ['LINK' => $link.($page + 2)]);
            } else {
                $template->assign_block_vars($block.'.next_inactive', []);
            }

            if ($start > 1) {
                $template->assign_block_vars($block.'.page', [
                    'LINK' => $link.'1',
                    'NUM' => '1',
                ]);
                $template->assign_block_vars($block.'.page.inactive', []);
            }

            if ($start > 3) {
                $template->assign_block_vars($block.'.page', [
                    'LINK' => $link.($start - 1),
                    'NUM' => '&hellip;',
                ]);
                $template->assign_block_vars($block.'.page.inactive', []);
            }

            if ($start == 3) {
                $template->assign_block_vars($block.'.page', [
                    'LINK' => $link.($start - 1),
                    'NUM' => ($start - 1),
                ]);
                $template->assign_block_vars($block.'.page.inactive', []);
            }

            for ($display_page = $start; $display_page <= $end; $display_page++) {
                $template->assign_block_vars($block.'.page', [
                    'LINK' => $link.$display_page,
                    'NUM' => $display_page,
                ]);

                if ($display_page - 1 != $page) {
                    $template->assign_block_vars($block.'.page.inactive', []);
                } else {
                    $template->assign_block_vars($block.'.page.active', []);
                }
            }

            if ($end < $pages_count - 2) {
                $template->assign_block_vars($block.'.page', [
                    'LINK' => $link.($end + 1),
                    'NUM' => '&hellip;',
                ]);
                $template->assign_block_vars($block.'.page.inactive', []);
            }

            if ($end == $pages_count - 2) {
                $template->assign_block_vars($block.'.page', [
                    'LINK' => $link.($pages_count - 1),
                    'NUM' => ($pages_count - 1),
                ]);
                $template->assign_block_vars($block.'.page.inactive', []);
            }

            if ($end < $pages_count) {
                $template->assign_block_vars($block.'.page', [
                    'LINK' => $link.$pages_count,
                    'NUM' => $pages_count,
                ]);
                $template->assign_block_vars($block.'.page.inactive', []);
            }
        }
    }

    protected function getImgToList($folder, $size, $format, $id, $template, $block) {
        global $engine_path, $SITE_URL;

        $img = null;

        if (is_file($engine_path.$folder.$id.'.png')) {
            $img = $folder.$id.'.png';
        } else {
            if (is_string($format)) {
                if (is_file($engine_path.'/data/images/'.$folder.'/upload/'.getFolderByNum($id).'/'.$id.'.'.$format)) {
                    $img = '/data/images/'.$folder.'/'.$size.'/'.getFolderByNum($id).'/'.$id.'.'.$format;
                }
            } elseif (is_array($format)) {
                foreach ($format as $oneFormat) {
                    if (is_file($engine_path.'/data/images/'.$folder.'/upload/'.getFolderByNum($id).'/'.$id.'.'.$oneFormat)) {
                        $img = '/data/images/'.$folder.'/'.$size.'/'.getFolderByNum($id).'/'.$id.'.'.$oneFormat;
                        break;
                    }
                }
            }
        }

        if ($img !== null) {
            $template->assign_block_vars($block.'.item.img', ['SRC' => $img]);
        }
    }

    protected function getYesNoToList($sel, $params, $template) {
        $arr = [];
        $block = (isset($params['block']) && !empty($params['block'])) ? $params['block'].'.' : '';
        $block .= 'list';
        foreach ($params['data'] as $field) {
            $type = $this->tables[$params['table']][$field]['type'];

            if ($type == 'yesno') {
                if ($sel[$field] == 'y') {
                    $template->assign_block_vars($block.'.item.'.$field, []);
                } else {
                    $template->assign_block_vars($block.'.item.no_'.$field, []);
                }
            }
        }
    }

    protected function getEnumToList($sel, $params, $template) {
        $arr = [];
        $block = (isset($params['block']) && !empty($params['block'])) ? $params['block'].'.' : '';
        $block .= 'list';
        foreach ($params['data'] as $field) {
            $type = $this->tables[$params['table']][$field]['type'];

            if ($type == 'enum') {
                $template->assign_block_vars($block.'.item.'.$field.'_'.$sel[$field], []);
            }
        }
    }

    protected function prepareListArray($sel, $params) {
        $arr = [];
        foreach ($params['data'] as $k=>$field) {
            if (isset($this->tables[$params['table']][$field])) {
                $type = $this->tables[$params['table']][$field]['type'];

                if ($type != 'yesno' && $type != 'enum') {
                    $type .= 'PrepareToList';

                    if (is_numeric($k)) {
                        $arr[strtoupper($field)] = $this->$type($sel[$field]);
                    } else {
                        $arr[strtoupper($k)] = $this->$type($sel[$field]);
                    }

                    if ($type == 'datePrepareToList') {
                        $addition_arr = $this->additionDatePrepareToList($sel[$field], $field);
                        $arr = array_merge($arr, $addition_arr);
                    }
                }
            }
        }
        $arr['LINK'] = $this->getLink($sel, $params);
        return $arr;
    }

    protected function getLink($sel, $params) {
        $link = isset($params['section']) ? $params['section'] : '/';

        if (isset($params['link']) && !empty($params['link'])
            && $this->testField($params['link'], $params['table'])
            && !empty($sel[$params['link']])) {
            $link .= $sel[$params['link']];
        } else {
            $link .= $sel[$this->getPrimary($params['table'])];
        }
        return $link;
    }

    protected function intPrepareToList($data) {
        return $data;
    }

    protected function varcharPrepareToList($data) {
        return htmlspecialchars($data);
    }

    protected function textPrepareToList($data) {
        return nl2br($data);
    }

    protected function textareaPrepareToList($data) {
        return nl2br($data);
    }

    protected function datePrepareToList($data) {
        $data = explode(' ', $data);

        $date = explode('-', $data[0]);
        $day = $date[2];
        $month = $this->months[$date[1]];
        $year = $date[0];

        $now[0] = date('d');
        $now[1] = date('m');
        $now[2] = date('Y');
        $dateword = '';

        if ($date == $now) {
            $dateword = 'сегодня';
        }
        $now[0]++;

        if ($date == $now) {
            $dateword = 'вчера';
        }

        if ($dateword == '') {
            $dateword = $day.' '.$month;

            if ($now[2] != $year) {
                $dateword .= ' '.$year;
            }
        }

        return $dateword;
    }

    protected function additionDatePrepareToList($data, $field) {
        $data = explode(' ', $data);

        $date = explode('-', $data[0]);
        $time = explode(':', $data[1]);

        $day = $date[2];
        $month_n = $date[1];
        $month_w = $this->months[$date[1]];
        $year = $date[0];

        $hours = $time[0];
        $minutes = $time[1];
        $seconds = $time[2];

        $addition_arr[strtoupper($field).'_DAY'] = $day;
        $addition_arr[strtoupper($field).'_MONTH_W'] = $month_w;
        $addition_arr[strtoupper($field).'_MONTH_N'] = $month_n;
        $addition_arr[strtoupper($field).'_YEAR'] = $year;

        $addition_arr[strtoupper($field).'_HOURS'] = $hours;
        $addition_arr[strtoupper($field).'_MINUTES'] = $minutes;
        $addition_arr[strtoupper($field).'_SECONDS'] = $seconds;

        return $addition_arr;
    }

    protected function getListData($params) {
        if (!empty($params['join']) && is_array($params['join'])) {
            $dataRez =[];
            foreach ($params['data'] as $pr=>$dataFild) {
                $prefix = is_string($pr) ? $pr : $params['table'];
                $aliasString = "{$prefix}__{$dataFild}";
                $alias = $prefix != $params['table']
                    ? $this->db->parse(' AS ?n', $aliasString)
                    : '';

                $dataRez[] = $this->db->parse('?n.?n ?p', $prefix, $dataFild, $alias);
            }
            $query = 'SELECT '.$this->db->parse('?p ', implode(',', $dataRez)).' FROM ?n ';
            foreach ($params['join'] as $join) {
                $query .= " LEFT JOIN  {$join[0]} ON {$join[0]}.{$join[1]} = {$params['table']}.{$join[2]} ";
            }
        } else {
            $query = 'SELECT SQL_CALC_FOUND_ROWS * FROM ?n ';
        }

        if (isset($params['where']) && !empty($params['where'])) {
            $query .= 'WHERE '.$this->db->parse($params['where']);
        }

        if ($params['order'] && $params['order_field']) {
            $query .= ' ORDER BY `'.$params['table'].'`.`'.$params['order_field'].'` '.$params['order'].' ';
        }

        if (isset($params['paging']) && $params['paging']) {
            $page = $this->getPage();
            $query .= " LIMIT ".$page * $params['paging'].",".$params['paging']."  ";
        }
        return $this->db->getInd($this->getPrimary($params['table']), $query, $params['table']);
    }

    protected function testTable($table) {
        return is_array($this->tables[$table]);
    }

    protected function testFields($fields, $table) {
        $result = true;
        foreach ($fields as $field) {
            $result = $result && $this->testField($field, $table);
        }
        return $result;
    }

    protected function testField($field, $table) {
        return is_array($this->tables[$table][$field]);
    }

    protected function concatenatePostAndFiles(array $post, array $files, $parent_id) {
        $tables_data = [];

        foreach ($post as $k => $value) {
            if (is_array($value)) {
                if (isset($value['day'], $value['month']) && $value['day']) {
                    $value = $value['year'].'-'.$value['month'].'-'.$value['day'].' '.$value['hour'].':'.$value['minute'].":00";
                }
            }

            $k = explode('__', $k);

            if (count($k) == 2) {
                $parentTable = '';
                //$table в посте всегда без additionalPath
                $table       = isset($k[0]) ? $k[0] : '';
                $field       = isset($k[1]) ? $k[1] : '';
            } elseif (count($k) == 3) {
                $parentTable = isset($k[0]) ? $k[0] : '';
                //$table в посте всегда без additionalPath
                $table       = isset($k[1]) ? $k[1] : '';
                $field       = isset($k[2]) ? $k[2] : '';
            } else {
                continue;
            }

            if (isset($this->tables[$table][$field]['type'])) {
                if ($this->tables[$table][$field]['type'] == 'date') {
                    if (is_array($value)) {
                        foreach ($value as $key=>$oneValue) {
                            $value_parts = explode('/', $oneValue);
                            $value[$key] = implode('-', array_reverse($value_parts));
                        }
                    } else {
                        $value_parts = explode('/', $value);
                        $value = implode('-', array_reverse($value_parts));
                    }
                }

                if ($this->tables[$table][$field]['type'] == 'datetime') {
                    if (is_array($value)) {
                        foreach ($value as $key=>$oneValue) {
                            $oneValue = explode(' ', $oneValue);
                            $date = explode('/', $oneValue[0]);
                            $value[$key] = implode('-', array_reverse($date)).' '.$oneValue[1];
                        }
                    } else {
                        $value = explode(' ', $value);
                        $date = explode('/', $value[0]);
                        $value = implode('-', array_reverse($date)).' '.$value[1];
                    }
                }

                if ($this->tables[$table][$field]['type'] == 'float') {
                    $value = str_replace(',', '.', $value);
                }
            }

            if ($parentTable !== '' && is_array($value)) {
                $primary = $this->getPrimary($table);
                $fieldForeignKey = $this->getFieldForeignKey($table, $parentTable);
                $currentItems = null;

                if (!empty($this->tables[$table]) && is_array($this->tables[$table])) {
                    $currentItems = $this->db->getIndCol(
                        $primary,
                        'SELECT ?n FROM ?n WHERE ?n=?i',
                        $primary,
                        $table,
                        $fieldForeignKey,
                        $parent_id
                    );
                }
                foreach ($value as $key => $v) {
                    if (is_numeric($key)) {
                        if (!isset($tables_data[$parentTable]['childs'][$table][$key]['fields'])) {
                            $tables_data[$parentTable]['childs'][$table][$key]['fields'] = [];
                        }

                        if (strpos($field, 'del_img') !== false) {
                            $this->removeFile($table, $key);
                        } elseif (strpos($field, 'del_file') !== false) {
                            $this->db->query('DELETE FROM `files` WHERE `id` = ?i', $v);
                            $this->removeFile($table, $key);
                        } else {
                            $tables_data[$parentTable]['childs'][$table][$key]['fields'][$field] = $v;
                        }

                        if (!isset($tables_data[$parentTable]['childs'][$table][$key]['files'])
                        || empty($tables_data[$parentTable]['childs'][$table][$key]['files'])) {
                            //была идея сокращать массив $files, но чето начало ломаться, а разбиратсья не было времени
                            //list($files, $tables_data[$parentTable]['childs'][$table][$key]['files']) = $this->getFilesTable($files, $table, $key);
                            $tables_data[$parentTable]['childs'][$table][$key]['files'] = $this->getFilesTable($files, $table, $key);

                            /*if (isset($currentItems[$key])) {
                                unset($currentItems[$key]);
                            }*/
                        }
                        //Почему-то это быо внутри блока с файлом, т.е. не срабатывало, если пришел файлик. Из-за этого удалялся весь блок.
                        if (strpos(key($tables_data[$parentTable]['childs'][$table][$key]['fields']), 'del_item') === false) {
                            if (isset($currentItems[$key])) {
                                unset($currentItems[$key]);
                            }
                        }
                    }
                }

                if (!empty($currentItems)) {
                    foreach ($currentItems as $itemId => $qwer) {
                        $this->db->query('DELETE FROM ?n WHERE ?n=?i', $table, $primary, $itemId);
                    }
                }
            } elseif ($parentTable !== '' && !is_array($value)) {
                if (strpos($field, 'del_img') !== false) {
                    $this->removeFile($table, $parent_id);
                } elseif (strpos($field, 'del_file') !== false) {
                    $this->db->query('DELETE FROM `files` WHERE `id` = ?i', $value);
                    $this->removeFile($table, $parent_id);
                }
            } else {
                if (!isset($tables_data[$table]['fields'])) {
                    $tables_data[$table]['fields'] = [];
                }

                if (strpos($field, 'del_img') !== false) {
                    $this->removeFile($table, $parent_id);
                } else {
                    $tables_data[$table]['fields'][$field] = $value;
                }

                if (!isset($tables_data[$table]['files'])
                || empty($tables_data[$table]['files'])) {
                    //была идея сокращать массив $files, но чето начало ломаться, а разбиратсья не было времени
                    //list($files, $tables_data[$table]['files']) = $this->getFilesTable($files, $table);
                    $tables_data[$table]['files'] = $this->getFilesTable($files, $table);
                }
            }
        }

        return $tables_data;
    }

    private function getFilesTable($files, $table, $id = null) {
        $tableFiles = [];
        //была идея сокращать массив $files, но чето начало ломаться, а разбиратсья не было времени
        //$otherTablesFiles = [];

        foreach ($files as $k => $value) {
            if (is_array($value)) {
                if (isset($value['day'], $value['month'])   && $value['day']) {
                    $value = $value['year'].'-'.$value['month'].'-'.$value['day'].' '.$value['hour'].':'.$value['minute'].":00";
                }
            }
            $kArray = explode('__', $k);

            if (count($kArray) == 3) {
                $parent = '';
                $tableWithAdditionPath = isset($kArray[0]) ? $kArray[0] : '';
                $val = isset($kArray[1]) ? $kArray[1] : '';
                $field = isset($kArray[2]) ? $kArray[2] : '';
            } elseif (count($kArray) == 4) {
                $parent = isset($kArray[0]) ? $kArray[0] : '';
                $tableWithAdditionPath = isset($kArray[1]) ? $kArray[1] : '';
                $val = isset($kArray[2]) ? $kArray[2] : '';
                $field = isset($kArray[3]) ? $kArray[3] : '';
            } else {
                continue;
            }

            if ($tableWithAdditionPath === 'files') {
                $tableForFiles = $tableWithAdditionPath;
                $additionPath = '';
            } elseif (strpos($tableWithAdditionPath, 'files') !== false) {
                $tableForFiles = 'files';
                $additionPath = substr($tableWithAdditionPath, 5);
            } elseif (isset($this->tables[$tableWithAdditionPath])) {
                $tableForFiles = $tableWithAdditionPath;
                $additionPath = '';
            } elseif (strpos($tableWithAdditionPath, $table) !== false) {
                $tableForFiles = $table;
                $additionPath = substr($tableWithAdditionPath, mb_strlen($table));
            } else {
                $tableForFiles = $tableWithAdditionPath;
                $additionPath = '';
            }

            if (($parent !== '' && $parent === $table && $tableForFiles === 'files')
            || ($parent !== '' && $parent !== $table && $field === 'id')
            || ($parent === '' && $tableForFiles === $table)) {
                if (is_array($value['name'])) {
                    foreach ($value['name'] as $key => $v) {
                        if ($key == $id && $value['error'][$key] == 0) {
                            $tableFiles[$field][] = self::getFileData($tableForFiles, $additionPath, $field, $val, $value, $key);
                        }
                    }
                } else {
                    if ($value['error'] == 0) {
                        $tableFiles[$field][] = self::getFileData($tableForFiles, $additionPath, $field, $val, $value);
                    }
                }
            }
//          была идея сокращать массив $files, но чето начало ломаться, а разбиратсья не было времени
//            else{
//                $otherTablesFiles[$k] = $value;
//            }
        }

        //была идея сокращать массив $files, но чето начало ломаться, а разбиратсья не было времени
        //return [$otherTablesFiles, $tableFiles];
        return $tableFiles;
    }

    private static function getFileData($tableForFiles, $additionPath, $field, $val, $value, $key = null) {
        return [
            $field => $val,
            //'defauldFile' => self::isDefauldFile($tableForFiles, $additionPath, $tableWithAdditionPath),
            'defauldFile' => $tableForFiles === 'files' ? false : true,
            //'parent' => $parent,
            'table' => $tableForFiles,
            'additionPath' => $additionPath,
            'field' => $field,
            'format' => fileExtension($val),
            'name' => $key === null ? fileName($value['name']) : fileName($value['name'][$key]),
            'type' => $key === null ? $value['type'] : $value['type'][$key],
            'tmp_name' => $key === null ? $value['tmp_name'] : $value['tmp_name'][$key],
            'error' => $key === null ? $value['error'] : $value['error'][$key],
            'size' => $key === null ? $value['size'] : $value['size'][$key],
        ];
    }

    protected function getPrimary($table) {
        //видимо тут надо пробегать по всем таблицам проекта, а не только по
        //таблицам модуля, чтобы else не делать. Либо сюда не должны попадать
        //таблицы files и таблицы с additionalPath (щас попадают, поэтому
        //else и стоит)
        if (!empty($this->tables[$table]) && is_array($this->tables[$table])) {
            foreach ($this->tables[$table] as $field_name => $field) {
                if ($field['key'] == 'primary') {
                    return $field_name;
                }
            }
        } else {
            return 'id';
        }
    }

    protected function checkTable($table_name, $table) {
        //$status = $this->db->getRow('CHECK TABLE ?n', $table_name);
        $issetTable = $this->db->getOne('SHOW TABLES LIKE ?s', $table_name);

        if (!$issetTable) {
            $fields = [];
            foreach ($table as $field_name => $field) {
                $field_query = '?n '.$this->types[$field['type']];

                if ($field['type'] == 'enum') {
                    $field_query .= '(\''.implode('\',\'', $field['values']).'\') ';
                }

                //Если поле описано в модели как внешний ключ
                if ($this->fieldIsForeignKeyInModel($field)) {
                    $fields[] = " KEY `$field_name` (`$field_name`) ";
                    $fields[] = " FOREIGN KEY (`$field_name`) "
                              ." REFERENCES `{$field['assoc']['table']}` (`{$field['assoc']['field']}`) "
                              ." ON DELETE CASCADE ON UPDATE CASCADE";
                }
                $field_query .= (isset($field['null']) && $field['null']) ? ' NULL' : ' NOT NULL ';
                $field_query .= isset($field['default']) ? ' DEFAULT ?s ' : '';
                $field_query .= (isset($field['key']) && $field['key'] == 'primary') ? 'AUTO_INCREMENT PRIMARY KEY' : '';
                $fields[] = isset($field['default']) ? $this->db->parse(
                    $field_query,
                    $field_name,
                    $field['default']
                ) : $this->db->parse($field_query, $field_name);
            }
            $engine = $this->checkEngineFromDB($GLOBALS['db_database']);
            $this->db->query(
                'CREATE TABLE IF NOT EXISTS ?n (?p) ENGINE=?s DEFAULT CHARACTER SET = utf8 COLLATE = utf8_general_ci',
                $table_name,
                implode(' , ', $fields),
                $engine
            );
        } else {
            $this->checkFields($table_name, $table);
        }
    }

    /**
     * Проверяет структуру ДБ. И берет 1 вхождение.
     *
     * @param string $table - имя таблицы
     * @return ENGINE
     */
    protected function checkEngineFromDB($table) {
        return $this->db->getOne('SELECT ENGINE
        FROM   information_schema.TABLES
        WHERE  TABLE_SCHEMA = ?s AND ENGINE IS NOT NULL
        GROUP BY ENGINE LIMIT 1', $table);
    }

    private function fieldIsForeignKeyInModel($field) {
        if (!empty($field['assoc']['table'])
        && !empty($field['assoc']['field'])
        && !empty($field['assoc']['foreign_key'])
        && $field['assoc']['foreign_key'] === true) {
            return true;
        }
        return false;
    }

    protected function checkFields($table_name, $table) {
        $columns = $this->db->getInd('Field', 'SHOW COLUMNS FROM ?n', $table_name);
        foreach ($table as $field_name => $field) {
            if (!isset($columns[$field_name])) {
                $this->createField($table_name, $field_name, $field);
            } else {
                $this->checkField($table_name, $field_name, $columns[$field_name], $field);
            }
        }
    }

    private function formationFieldQueryParams($field, $field_query) {
        if ($field['type'] == 'enum') {
            $field_query .= '(\''.implode('\',\'', $field['values']).'\') ';
        }
        $field_query .= (isset($field['null']) && $field['null']) ? ' NULL' : ' NOT NULL ';

        $field_query .= isset($field['default']) ? ' DEFAULT ?s' : '';

        return $field_query;
    }

    protected function createField($table_name, $field_name, $field) {
        $field_query = 'ALTER TABLE ?n ADD ?n '.$this->types[$field['type']];
        $field_query = $this->formationFieldQueryParams($field, $field_query);

        if ($this->fieldIsForeignKeyInModel($field)) {
            $field_query .= ", ADD KEY `$field_name` (`$field_name`) ";
            $field_query .= ", ADD FOREIGN KEY (`$field_name`) "
                              ." REFERENCES `{$field['assoc']['table']}` (`{$field['assoc']['field']}`) "
                              ." ON DELETE CASCADE ON UPDATE CASCADE";
        }

        $this->sendFieldQuery($field_query, $table_name, $field_name, $field);
    }

    protected function changeField($table_name, $field_name, $field) {
        $field_query = 'ALTER TABLE ?n MODIFY ?n '.$this->types[$field['type']];
        $field_query = $this->formationFieldQueryParams($field, $field_query);

        $this->sendFieldQuery($field_query, $table_name, $field_name, $field);
    }

    private function sendFieldQuery($field_query, $table_name, $field_name, $field) {
        if (isset($field['default'])) {
            $this->db->query($field_query, $table_name, $field_name, $field['default']);
        } else {
            $this->db->query($field_query, $table_name, $field_name);
        }
    }

    /*
     * Метод проверяет изменились ли настройки поля в модели.
     * (Если изменились, то вызывается метод changeField который меняет
     * настройки измененного поля в бд)
     *
     * @param string $table_name - имя проверяемой таблицы
     * @param string $field_name - имя проверяемого поля
     * @param string $column     - настройки поля из базы
     * @param string $field      - настройки поля из модели
     *
     */

    protected function checkField($table_name, $field_name, $column, $field) {
        $check = true;

        $foreagnKeys = $this->db->getAll('select INFORMATION_SCHEMA.KEY_COLUMN_USAGE.COLUMN_NAME, '
                .'                              INFORMATION_SCHEMA.KEY_COLUMN_USAGE.CONSTRAINT_NAME, '
                .'                              INFORMATION_SCHEMA.KEY_COLUMN_USAGE.REFERENCED_TABLE_NAME, '
                .'                              INFORMATION_SCHEMA.KEY_COLUMN_USAGE.REFERENCED_COLUMN_NAME '
                .'                         from INFORMATION_SCHEMA.KEY_COLUMN_USAGE '
                .'                        where INFORMATION_SCHEMA.KEY_COLUMN_USAGE.TABLE_NAME = ?s '
                .'                          and INFORMATION_SCHEMA.KEY_COLUMN_USAGE.REFERENCED_COLUMN_NAME is not NULL;', $table_name);

        //если поля нет в списке внешних ключей базы
        if (($key = array_search($field_name, array_column($foreagnKeys, 'COLUMN_NAME'))) === false) {
            //если у поля есть настройки внешнего ключа в модели
            if ($this->fieldIsForeignKeyInModel($field)) {
                $check = false;
            }
        }

        if (!substr_count($column['Type'], $this->types_values[$field['type']])) {
            $check = false;
        }

        if (isset($column['Default'], $field['default']) && $column['Default'] != $field['default']) {
            $check = false;
        }

        if (isset($column['Null'], $field['null']) && $field['null'] && $column['Null'] == 'NO') {
            $check = false;
        }

        if (isset($column['Null']) && (!isset($field['null']) || !$field['null']) && $column['Null'] == 'YES') {
            $check = false;
        }

        if (isset($field['values']) && is_array($field['values']) && !empty($field['values'])) {
            $values = str_replace($this->types_values[$field['type']], '', $column['Type']);
            $values = str_replace('(', '', $column['Type']);
            $values = str_replace(')', '', $column['Type']);
            $values = explode(',', $values);
            foreach ($field['values'] as $val) {
                if (!in_array('\''.$val.'\'', $values)) {
                    $check = false;
                }
            }
        }

        if (!$check) {
            $this->changeField($table_name, $field_name, $field);
        }
    }

    public function uploadedFile($id, $file, $path) {
        global $engine_path;
        $filename = '/data/'.$path.'/'.getFolderByNum($id).'/';

        if (!is_dir($engine_path.$filename)) {
            mkdir($engine_path.$filename, 0755, true);
        }
        $subdirs = scandir($engine_path.$filename);
        foreach ($subdirs as $subdir) {
            if ($subdir == '.' || $subdir == '..') {
                continue;
            }

            if (isset($file['tmp_name']) && !empty($file['tmp_name'])) {
                unlink($engine_path.$filename.$subdir);
            }
        }
        move_uploaded_file($file['tmp_name'], $engine_path.$filename.fileName($file['name']));
    }

    public function imageFromSelect($table, $imageField, $items){
      $selectImg = $this->db->getInd("item_id",
                                      "SELECT
                                        ?p.`id` AS `item_id`,
                                        `f`.`id` AS `image_id`,
                                        `f`.`name` AS `image_name`
                                      FROM `files` AS `f`
                                      LEFT JOIN ?p
                                            ON ?p.?p = `f`.`id`
                                      WHERE ?p.`id` IN (?a)", $table, $table, $table, $imageField, $table, $items);

      return $selectImg;
    }
}
