<?php
/**
 * It is main class of CMS. It is preparing system to work.
 *
 * @author viktor
 */

use PCG\Files;
use PCG\SectionText;
use PCG\Instruct;

class pcgCore {
    public $db;

    public $template;

    public $template_path;

    public $stat = [];

    protected $db_types = ['safemysql'];

    protected $section;

    protected $router;

    const CACHE_FILE = '/data/content/cache';

    const CACHE_PATH = '/template/__cache/';

    const OG_PATH = '/data/content/og_images/upload/';

    const POLITICA_PATH = '/data/content/politic/upload/';

    const TERM_PATH = '/data/content/terms_use/upload/';

    private $hashFolderCache = null;

    private $cachePathDir = '';

    public function __construct($router, $db_params) {
        global $engine_path;
        $timeZone = !empty($GLOBALS['TIME_ZONE']) ? $GLOBALS['TIME_ZONE'] : 'Asia/Yekaterinburg';
        date_default_timezone_set($timeZone);
        $this->db = $this->prepareDB($db_params);
        $router->setDb($this->db);
        $this->router = $router;
        $this->prepareTemplate();
        $this->langAdmin = new langAdminClass($this->template, $engine_path, unserialize(LANG));
        $this->prepareSVG();
        $this->prepareAutoload();
        $this->hashFolderCache = file_exists($engine_path.self::CACHE_FILE) ? file_get_contents($engine_path.self::CACHE_FILE)
                                                                            : null;
        $this->cachePathDir = $engine_path.self::CACHE_PATH.$this->hashFolderCache;

        $this->statPoint('Запуск системы');
    }

    public function createInstruct() {
        global $engine_path, $template;

        /**
         * Доступы для отображения инструкций на сайте.
         */
        $instructDir = $engine_path.Instruct::PATH_DIR;

        if (!empty($_SERVER['QUERY_STRING'])) {
            $fileName = "?".Instruct::fileName($_SERVER['QUERY_STRING']);
            $fileData = Files::getContents($instructDir.$fileName);
            $instructBottomData = [];
            $instructTopData = [];

            if ($fileData) {
                $fileData = json_decode($fileData, true);

                $instructBottomData = $fileData[Instruct::INSTRUCT_BOTTOM];
                $instructTopData = $fileData[Instruct::INSTRUCT_TOP];

                $template->assign_block_vars('instruct', []);

                if ($_SESSION['access']['admin']['instruction_edit']) {
                    $template->assign_block_vars(
                        'instruct.admin_instruct',
                        [
                            'TEXT_TOP'=>$instructTopData,
                            'TEXT_BOTTOM'=>$instructBottomData,
                        ]
                        );
                } else {
                    $template->assign_block_vars(
                        'instruct.no_admin_instruct',
                        [
                            'TEXT_TOP'=>$instructTopData,
                            'TEXT_BOTTOM'=>$instructBottomData,
                        ]
                        );

                    if (!empty($instructTopData)) {
                        $template->assign_block_vars('instruct.no_admin_instruct.top_title', []);
                    }

                    if (!empty($instructBottomData)) {
                        $template->assign_block_vars('instruct.no_admin_instruct.bottom_title', []);
                    }
                }
            }
        }
    }

    public function getRouter() {
        return $this->router;
    }

    public function getCurrentSection() {
        $this->section = $this->router->getCurrentSection();

        if (!$this->section) {
            error404();
        }
        return $this->section;
    }

    public function statPoint($title, $key = null) {
        global $start, $memory;
        $params = [
            'title' => $title,
            'time' => (getmicrotime() - $start),
            'dbStats' => $this->db->getStats(),
            'memory_get_peak_usage_true' => (memory_get_peak_usage(true) - $memory),
        ];

        if ($key === null) {
            $this->stat[] = $params;
        } else {
            $this->stat[$key] = $params;
        }
    }

    public function getAction() {
        $section_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $arr = explode('/', $section_path);
        $ACTION = array_pop($arr);
        $ACTION = str_replace('.php', '', $ACTION);

        if (!isset($ACTION) || empty($ACTION) || $ACTION==ADMIN_PATH) {
            $ACTION = 'index';
        }

        $ACTION = $this->getAdminAccess($ACTION);
        return $ACTION;
    }

    public function getAccess($module, $action) {
        return (isset($_SESSION['access'][$module]) && is_array($_SESSION['access'][$module]) &&
                isset($_SESSION['access'][$module][$action]) && $_SESSION['access'][$module][$action]);
    }

    public function getAdminAccess($ACTION) {
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] && !$this->getAccess('admin', 'admin')) {
            //error403();
            session_destroy();
            redirect($SITE_URL);
        } else {
            if ((!isset($_SESSION['user_id']) || !$_SESSION['user_id']) && !$this->getAccess('admin', 'admin')) {
                $ACTION = 'login';
            }
        }

        return $ACTION;
    }

    protected function prepareAutoload() {
        spl_autoload_register(function($class_name) {
            list($className, $namespaces) = self::prepareVarsAutoload($class_name);
            $classPath = implode(DIRECTORY_SEPARATOR, $namespaces);

            if (file_exists(__DIR__.'/../../../modules/'.$classPath.'/class/'.$className.'.class.php')) {
                include __DIR__.'/../../../modules/'.$classPath.'/class/'.$className.'.class.php'; //TODO make exeption
            }
        });
        spl_autoload_register(function($class_name) {
            list($className, $namespaces) = self::prepareVarsAutoload($class_name);

            if (empty($namespaces)) {
                if (file_exists(__DIR__.'/../classes/'.$className.'.class.php')) {
                    include __DIR__.'/../classes/'.$className.'.class.php'; //TODO make exeption
                }
            } elseif ($namespaces === ['traits']) {
                if (file_exists(__DIR__.'/../traits/'.$className.'.trait.php')) {
                    include __DIR__.'/../traits/'.$className.'.trait.php'; //TODO make exeption
                }
            }
        });
    }

    private static function prepareVarsAutoload($class_name) {
        $namespaces = explode('\\', $class_name);
        $pcg = array_shift($namespaces);
        $className = array_pop($namespaces);

        if ($pcg !== 'PCG') {
            throw new Exception("Namespace does not meet company standards");
        }
        return [$className, $namespaces];
    }

    protected function prepareDB($db_params) {
        $db_interface = in_array($db_params['db_interface'], $this->db_types) ? $db_params['db_interface'] : 'mysqli';

        $db_interface_callable = 'db_'.$db_interface;

        $opt = [
            'host'      => $db_params['db_host'],
            'user'      => $db_params['db_username'],
            'pass'      => $db_params['db_password'],
            'db'        => $db_params['db_database'],
            'port'      => $db_params['db_port'],
            'socket'    => null,
            'pconnect'  => false,
            'charset'   => 'utf8',
            'errmode'   => 'exception', //or 'error'
            'exception' => 'Exception', //Exception class name
        ];

        return ($db_interface == 'safemysql') ? new SafeMySQL($opt) :
            new $db_interface_callable($db_params['db_host'], $db_params['db_database'], $db_params['db_username'], $db_params['db_password'], $db_params['db_port']);
    }

    protected function prepareTemplate() {
        global $engine_path;
        $template_path = (defined('ADMIN_PANEL') || (isset($_GET['admin']) && $_GET['admin'] == 1 && $_SESSION['user_loggedon'])) ? '/template/admin' : '/template';
        $this->template = new Template($engine_path.$template_path);
        $this->template_path = $this->getRouter()->SITE_FOLDER.$template_path;
    }

    protected function prepareSVG() {
        global $engine_path;
        $dir = $engine_path.$this->template_path.'/svg/';

        if (is_dir($dir)) {
            $svgs = scandir($dir);
            $results = [];
            foreach ($svgs as $k => $svg) {
                if ($svg == '.' || $svg == '..') {
                    continue;
                }
                $results['SVG_'.strtoupper(str_replace('.svg', '', $svg))] = file_get_contents($dir.$svg);
            }
            $this->template->assign_vars($results);
        }
    }

    public function makeLanguageMenu() {
        global $template;
        $links = LangSettings::getInstance()->getLinks();
        $template->assign_block_vars('lang_menu', []);

        foreach ($links as $sign => $link) {
            $template->assign_block_vars('lang_menu.item', [
                'LINK'	 => $link,
                'TITLE'	 => $sign,
            ]);

            if ($sign == LangSettings::getInstance()->getCurrentLang()) {
                $template->assign_block_vars('lang_menu.item.active', []);
            } else {
                $template->assign_block_vars('lang_menu.item.inactive', []);
            }
        }
    }

    public function makeMenu($parent = [], $level = 0) {
        global $template, $SITE_FOLDER;

        $menu = $this->ExtractSectionsByPath($this->GetSections(), $this->section);

        if (!is_array($parent) || empty($parent)) {
            $parent = ['section_id' => '0'];
        }

        $block = 'menu_item';

        if ($level > 0) {
            $block .= str_repeat('.item', $level);
        }

        $path = $this->GetSectionPath($menu, $this->section);

        foreach ($menu as $k => $item) {
            if ($item['lang'] != LangSettings::getInstance()->getCurrentLang()) {
                continue;
            }

            if (!isset($item['section_level'])) {
                $item['section_level'] = 0;
            }

            if ($item['section_level'] == $level && $item['section_parent_id'] == $parent['section_id']) {
                if ($item['section_visible'] == 0 || $item['section_active'] == 0) {
                    continue;
                }

                if ($item['section_ext'] == 0) {
                    $item['section_link'] = $SITE_FOLDER.$item['section_link'];
                }

                if ($item['lang'] != LangSettings::getInstance()->getDefaultLang()) {
                    $link = '/'.$item['lang'].$item['section_link'];
                } else {
                    $link = $item['section_link'];
                }
                $template->assign_block_vars($block, [
                    'LINK'	 => $link,
                    'LEVEL'	 => $item['section_level'],
                    'TITLE'	 => htmlspecialchars($item['section_title']),
                ]);
                $template->assign_block_vars($block.'.level'.$item['section_level'], []);

                if(empty($this->section['section_id'])){
                  $this->section['section_id'] = 0;
                }
                if ($item['section_id'] == $this->section['section_id'] && (empty($_GET['action']) || $_GET['action']
                                == 'list') && empty($_GET['id']) && empty($_GET['parent'])) {
                    $template->assign_block_vars($block.'.active', []);
                    $template->assign_block_vars($block.'.level'.$item['section_level'].'.active', [
                    ]);
                } elseif (in_array($item['section_id'], $path)) {
                    $template->assign_block_vars($block.'.parent', []);
                    $template->assign_block_vars($block.'.level'.$item['section_level'].'.parent', [
                    ]);
                } else {
                    $template->assign_block_vars($block.'.inactive', []);
                    $template->assign_block_vars($block.'.level'.$item['section_level'].'.inactive', [
                    ]);
                }

                $this->makeMenu($item, $level + 1);
            }
        }

        if (!defined('MENU')) {
            define("MENU", true);
        }
        $this->statPoint('Сбор меню', 'makeMenu');
    }

    public function GetSections($section_id = 0, $level = 0, $lang = null) {
        global $db;
        static $res = [];
        static $list = null;

        $CURRENT_LANG = LangSettings::getInstance()->getCurrentLang();

        if (isset($res[$section_id])) {
            return $res[$section_id];
        }

        if (is_null($list)) {
            $list = [];
            $where = '';

            if (!is_null($lang)) {
                $where .= ' WHERE `lang`="'.$lang.'"';
            }

            //$where .= ' WHERE `lang`="'.LangSettings::getInstance()->getCurrentLang().'"';

            $query_sel = 'SELECT * FROM sections '.$where.' ORDER BY `section_order`';
            $result_sel = $this->db->query($query_sel) or system_message('Cannot select sections data. '.$db->error(), null, true);
            while ($sel = $this->db->fetch_assoc($result_sel)) {
                $sel['section_parent_id'] = (int) $sel['section_parent_id'];

                if (!isset($list[$sel['section_parent_id']])) {
                    $list[$sel['section_parent_id']] = [];
                }
                $list[$sel['section_parent_id']][$sel['section_id']] = $sel;
            }
            $this->db->free_result($result_sel);
        }

        $int_res = $this->GetSectionsInt($list, $section_id);

        return $int_res;
    }

    public function makeSectionsList($sections, $parent = 0) {
        $tpl = new Template($this->template->root);
        $tpl->set_filenames(['item' => 'default/sections.tpl']);
        $tpl->assign_vars(['TEMPLATE_PATH' => $this->template_path]);
        $temp = $this->langAdmin->setConstWords();
        $tpl->assign_vars($temp);

        $count = 0;

        foreach ($sections as $item) {
            if ($item['section_parent_id'] == $parent && $item['section_system'] != 1) {
                ++$count;

                if ($item['lang'] != LangSettings::getInstance()->getDefaultLang()) {
                    $link = '/'.$item['lang'].$item['section_link'];
                } else {
                    $link = $item['section_link'];
                }

                $tpl->assign_block_vars('section_item', ['ID' => $item['section_id'],
                    'TITLE' => htmlspecialchars($item['section_title']),
                    'URL' => htmlspecialchars($item['section_link']),
                    'LINK' => htmlspecialchars(($item['section_ext'] == 0 ? $this->getRouter()->SITE_URL : '').$link),
                    'PARENT_ID' => $item['section_parent_id'],
                    'ORDER' => $item['section_order'],
                    'LEVEL' => isset($item['section_level']) ? $item['section_level'] : 0,
                    'SUBSECTIONS' => $this->makeSectionsList($sections, $item['section_id']),
                    'EDIT_LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/section_edit.php?id='.$item['section_id'].'&amp;admin=1',
                    'DELETE_LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/section_delete.php?id='.$item['section_id'],
                    'ADD_LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/section_add.php?parent='.$item['section_id'],
                    'LANG' => LangSettings::getInstance()->getLangPropByCode($item['lang'], LangSettings::LANG_NAME),
                ]);
                $tpl->assign_block_vars('section_item.edit', [
                    'LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/section_edit.php?id='.$item['section_id'],
                ]);

                if ($item['section_active'] == 1) {
                    $tpl->assign_block_vars('section_item.text', [
                        'LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/section_text_edit.php?id='.$item['section_id'],
                    ]);
                }

                if (($item['section_link'] != '/' || $item['section_ext'] == 1) && $item['section_system'] != 1) {
                    $tpl->assign_block_vars('section_item.delete', [
                        'LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/section_delete.php?id='.$item['section_id'],
                    ]);
                }
            }
        }

        if ($count > 0) {
            return $tpl->parse('item');
        }
    }

    public function testEngine() {
        if (!defined('IN_ENGINE')) {
            error403();
        }
    }

    protected function GetSectionsInt(&$list, $parent_id = 0, $level = 0) {
        $res = [];

        if (isset($list[$parent_id])) {
            foreach ($list[$parent_id] as $cat) {
                $cat['section_level'] = $level;
                $res[$cat['section_id']] = $cat;
                $res = $res + $this->GetSectionsInt($list, $cat['section_id'], $level + 1);
            }
        }
        return $res;
    }

    protected function GetSectionPath($menu, $section = []) {
        global $template;

        if (!is_array($menu)) {
            $menu = [];
        }
        if(empty($section['section_id'])){
          $section['section_id'] = 0;
        }
        $path = [];
        $path[] = $section['section_id'];
        $prev_parent = $section['section_id'];
        $pmenu = array_reverse($menu);
        $prev_level = isset($section['section_level']) ? $section['section_level'] : 0;
        foreach ($pmenu as $v) {
            if ($v['section_id'] == $prev_parent) { //  || $prev_level==$v['section_level'] || $prev_level<$v['section_level'])
                $path[] = $v['section_id'];
                $prev_parent = $v['section_parent_id'];

                if (!isset($v['section_level']) || $v['section_level'] == 0) {
                    $template->assign_vars(['LEVEL0_SECTION_TITLE' => $v['section_title']]);
                }
            }
        }
        return $path;
    }

    protected function ExtractSectionsByPath($menu, $section = []) {
        global $template, $section;
        reset($menu);
        $path = [];
        $path[] = !empty($section['section_id']) ? $section['section_id'] : '';
        $prev_parent = !empty($section['section_id']) ? $section['section_id'] : '';
        $pmenu = array_reverse($menu);
        $prev_level = isset($section['section_level']) ? $section['section_level'] : 0;
        foreach ($pmenu as $v) {
            if ($v['section_id'] == $prev_parent   || $prev_level==$v['section_level'] || $prev_level<$v['section_level']) {
                $path[] = $v['section_id'];
                $prev_parent = $v['section_parent_id'];
            }
        }
        $res = [];

        foreach ($menu as $v) {
            if ((isset($v['section_level']) && ($v['section_level'] == 0 || in_array($v['section_id'], $path)))
                            || in_array($v['section_parent_id'], $path) || $v['section_parent_id'] == $section['section_id']
                            || $v['section_parent_id'] == $section['section_parent_id']) {
                $res[] = $v;
            }
        }

        reset($res);
        return $res;
    }

    public function loadPlugins() {
        global $engine_path;
        global $start;

        $pluginsPath = realpath($engine_path.'/plugins/');

        if (is_dir($pluginsPath)) {
            $pluginsDirs = scandir($pluginsPath);

            if ($pluginsDirs !== false
            && is_array($pluginsDirs) && !empty($pluginsDirs)) {
                foreach ($pluginsDirs as $onePluginDir) {
                    if (strripos($onePluginDir, '.')  === false
                     && strripos($onePluginDir, '..') === false
                     && $onePluginDir != '/' && $onePluginDir != '\\'
                     && is_dir($pluginsPath.'/'.$onePluginDir)) {
                        $pluginFile = $pluginsPath.'/'.$onePluginDir.'/plugin.php';

                        if (is_file($pluginFile)) {
                            $plugin_info = $this->getPluginInfo($pluginsPath, $onePluginDir);

                            if ((defined('ADMIN_PANEL') && $plugin_info['admin'])
                            || (!defined('ADMIN_PANEL') && $plugin_info['site'])) {
                                $this->loadPlugin($onePluginDir, $plugin_info);
                                $this->statPoint('Загрузка плагина '.$onePluginDir);
                            }
                        }
                    }
                }
            }
        }
    }

    protected function getPluginInfo($plugins_path, $d) {
        $plugin_info = ['admin'	 => false, 'site'	 => true];
        $plugin_info_file = $plugins_path.'/'.$d.'/plugin_info.php';

        if (file_exists($plugin_info_file)) {
            include $plugin_info_file;
        }

        if (!is_array($plugin_info)) {
            $plugin_info = [];
        }

        return $plugin_info;
    }

    protected function loadPlugin($plugin, $plugin_info) {
        global $engine_path, $db, $db_table_prefix, $template, $section, $MSGTYPE_ERROR, $MSGTYPE_WARNING;

        $plugin_filename = $engine_path.'/plugins/'.$plugin.'/plugin.php';

        if (!file_exists($plugin_filename)) {
            return false;
        }

        include $plugin_filename;
        return true;
    }

    public function loadModule($module, $check_exists = true) {
        global $engine_path, $db, $db_table_prefix, $template, $section, $MSGTYPE_ERROR, $MSGTYPE_WARNING;

        define('CURRENT_MODULE_FOLDER', $module);
        $template->assign_vars(['MODULE_NAME'=>$module]);
        $module_filename = $engine_path.'/modules/'.$module.'/module.php';

        if ($check_exists && !file_exists($module_filename)) {
            return false;
        }

        include $module_filename;
        return true;
    }

    public function registerTemplates($templates, $selected, $path) {
        global $template, $engine_path;

        if (is_array($templates[$path])) {
            foreach ($templates[$path] as $pages) {
                if (is_array($pages)) {
                    foreach ($pages as $file=>$item) {
                        $template->assign_block_vars('form.'.$path, [
                            'PATH' => htmlspecialchars($file),
                            'TITLE' => htmlspecialchars($item['title']),
                        ]);

                        if ($file == $selected) {
                            $template->assign_block_vars('form.'.$path.'.selected', []);
                        } else {
                            $template->assign_block_vars('form.'.$path.'.unselected', []);
                        }
                    }
                }
            }
        }
    }

    public function setDefault($SITE_TITLE, $SITE_KEYWORDS, $SITE_DESCRIPTION) {
        global $engine_path;
        $resource_path = (RESOURCE_CACHE && !defined('ADMIN_PANEL')) ? $this->template_path.'/__cache/'.$this->getResourceHash() : $this->template_path.'/resources';

        $ogFile = $this->arrayFiles(self::OG_PATH);

        if (is_array($ogFile) && !empty($ogFile)) {
            $this->template->assign_vars([
                'PAGE_IMG' => $GLOBALS['SITE_URL'].self::OG_PATH.$ogFile[0],
            ]);
        }
        $politicaFile = $this->arrayFiles(self::POLITICA_PATH);
        $politicsLink = '';

        $termFile = $this->arrayFiles(self::TERM_PATH);
        $termsLink = '';

        if (count($politicaFile) > 0) {
            $politicsLink = $GLOBALS['SITE_URL'].self::POLITICA_PATH.$politicaFile[0];
        }

        if (count($termFile) > 0) {
            $termsLink = $GLOBALS['SITE_URL'].self::TERM_PATH.$termFile[0];
        }

        $GLOBALS['POLITICS_LINK'] = $politicsLink;
        $GLOBALS['TERM_USER'] = $termsLink;

        if (is_array($politicaFile) && !empty($politicaFile)) {
            $this->template->assign_vars([
                'POLITICA' => $politicsLink,
            ]);
        }


        if (is_array($termFile) && !empty($termFile)) {
            $this->template->assign_vars([
                'TERM_USER' => $termsLink,
            ]);
        }

        $this->template->assign_vars([
            'SITE_TITLE' => htmlspecialchars($SITE_TITLE),
            'SITE_KEYWORDS' => htmlspecialchars($SITE_KEYWORDS),
            'SITE_DESCRIPTION' => htmlspecialchars($SITE_DESCRIPTION),
            'SITE_URL' => $this->getRouter()->SITE_URL,
            'PAGE_URL' => empty($_SERVER['REQUEST_URI']) ? '' : $GLOBALS['SITE_URL'].$_SERVER['REQUEST_URI'],

            'TEMPLATE_PATH' => $this->template_path,
            'RESOURCE_PATH' => $resource_path,
            'DATA_PATH' => $this->getRouter()->SITE_URL.'/data',
            'USER_LOGIN' => isset($_SESSION['user_login']) && !empty($_SESSION['user_login']) ? htmlspecialchars($_SESSION['user_login']) : 'Гость',
            'USER_NAME' => isset($_SESSION['name']) && !empty($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : (isset($_SESSION['user_login']) && !empty($_SESSION['user_login']) ? htmlspecialchars($_SESSION['user_login']) : 'Гость'),
        ]);

        define('ENGINE_NAME', 'pcgCMS');
        define('ENGINE_VERSION', '2.0');
    }

    protected function arrayFiles($path) {
        global $engine_path;

        $path = $engine_path.$path;

        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        $files = [];

        if ($open = scandir($path)) {
            foreach ($open as $file) {
                if ($file == "." || $file == "..") {
                    continue;
                }
                $files[] = $file;
            }
        }
        return $files;
    }

    private function getResourceHash() {
        global $engine_path;

        if (!$this->hashFolderCache || !is_dir($this->cachePathDir)) {
            $this->updateCache();

            return $this->hashFolderCache;
        }

        if (DEVELOPER_MODE) {
            $this->hashFolderCache = $this->getHashFolderCache();
            $this->cachePathDir = $engine_path.self::CACHE_PATH.$this->hashFolderCache;

            if (!is_dir($this->cachePathDir)) {
                $this->removeCache();
                $this->createCache();
            }
        }

        return $this->hashFolderCache;
    }

    private function getHashFolderCache() {
        global $engine_path;
        $res_path = $engine_path.'/template/resources';
        $resourceContent = $this->getResourceContent($res_path);

        return substr(md5($resourceContent), 0, 6);
    }

    protected function createCache() {
        global $engine_path;
        $this->createCacheFolder();
        file_put_contents($engine_path.self::CACHE_FILE, $this->hashFolderCache);
        chmod($engine_path.self::CACHE_FILE, 0755);
    }

    private function createCacheFolder() {
        global $engine_path;
        $cachepath = self::CACHE_PATH;

        $rv = \PCG\Folders::copyFolder($engine_path.'/template/resources', $engine_path.$cachepath.$this->hashFolderCache);

        if ($rv === 0) {
            $images = self::getImagesNames($cachepath.$this->hashFolderCache);

            $bigImgsPaths = '';

            foreach ($images as $image) {
                if (getimagesize($image)[0] > 1920) {
                    $bigImgPath = str_replace($cachepath.$this->hashFolderCache, '/template/resources', $image);

                    $bigImgsPaths.= $bigImgPath."\n\r";
                }
                \PCG\Files::transformationIMG($image);
            }

            if ($bigImgsPaths === '') {
                \PCG\Files::rm(\PCG\Files::getPathToLogBigImgs());
            } else {
                \PCG\Files::writeInFile(\PCG\Files::getPathToLogBigImgs(), $bigImgsPaths);
            }
        }
    }

    protected function removeCache($pathToModuleCache = false) {
        global $engine_path;
        $cachepath = $pathToModuleCache ? $pathToModuleCache : self::CACHE_PATH;

        if (is_dir($engine_path.$cachepath)) {
            $dirs = scandir($engine_path.$cachepath);
            foreach ($dirs as $dir) {
                if (is_file($engine_path.$cachepath.$dir) && $pathToModuleCache) {
                    unlink($engine_path.$cachepath.$dir);
                }

                if ($dir == '.' || $dir == '..' || is_file($engine_path.$cachepath.$dir)) {
                    continue;
                }
                system("rm -R ".$engine_path.$cachepath.$dir);
            }
        }

        if (!$pathToModuleCache) {
            if (file_exists($engine_path.self::CACHE_FILE)) {
                unlink($engine_path.self::CACHE_FILE);
            }
        }
    }

    public function updateCache() {
        $this->hashFolderCache = $this->getHashFolderCache();
        $this->removeCache('/data/modules_models_hashes/');
        $this->removeCache();

        $this->createCache();
    }

    private static function getImagesNames($filepath) {
        global $engine_path;
        $images = [];

        $extension_whitelist = ["jpg", "jpeg"];

        $files = scandir($engine_path.$filepath);
        foreach ($files as $file) {
            if ($file == '.' || $file == '..') {
                continue;
            } elseif (is_dir($engine_path.$filepath.'/'.$file)) {
                $images = array_merge($images, self::getImagesNames($filepath.'/'.$file));
            } else {
                /* checking extensions */
                $path_info = pathinfo($engine_path.$filepath.'/'.$file);
                $file_extension = $path_info["extension"];

                if (in_array($file_extension, $extension_whitelist)) {
                    $images[] = $engine_path.$filepath.'/'.$file;
                }
            }
        }

        return $images;
    }

    protected function getResourceContent($path) {
        global $engine_path;
        $str = '';
        $files = scandir($path);
        foreach ($files as $file) {
            $filename = $path.'/'.$file;

            if ($file == '.' || $file == '..') {
                continue;
            }

            if (is_dir($filename)) {
                $str .= ' --- DIR: '.$file.' --- '."\r\n";
                $str .= $this->getResourceContent($filename);
            } elseif (file_exists($filename)) {
                $str .= ' --- FILE: '.$file.' --- '."\r\n";
                $str .= file_get_contents($filename);
                $str .= "\r\n";
            }
        }
        return $str;
    }

    public function setLang($CURRENT_LANG) {
        if (!empty($CURRENT_LANG)) {
            $this->template->assign_block_vars($CURRENT_LANG['name'], ['LANG_TITLE' => $CURRENT_LANG['title']]);
        }
    }

    public function setUserMenu() {
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
            $this->template->assign_block_vars('user_menu', [
                'ADMIN_TEXT' => 'Администрирование',
                'ADMIN_LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/',
                'LOGOUT_TEXT' => 'Выйти',
                'LOGOUT_LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/logout.php',
                'CHANGE_PASSWORD_TEXT' => 'Сменить пароль',
                'USER_LOGIN' => isset($_SESSION['user_login']) && !empty($_SESSION['user_login']) ? htmlspecialchars($_SESSION['user_login']) : 'Гость',
                'USER_NAME' => isset($_SESSION['name']) && !empty($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : (isset($_SESSION['user_login']) && !empty($_SESSION['user_login']) ? htmlspecialchars($_SESSION['user_login']) : 'Гость'),
                'CHANGE_PASSWORD_LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/chpassword.php', ]);

            $this->template->assign_block_vars('user_block', [
                'LOGOUT_LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/logout.php',
                'CHANGE_PASSWORD_LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/chpassword.php',
            ]);

            if ($_SESSION['access']['admin']['admin']) {
                $this->template->assign_block_vars('user_block.admin', ['LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/']);
            }
        }

        $this->statPoint('Стандартная обработка системы');
    }

    protected function getPageTitle($SITE_TITLE, $TITLE_TEMPLATE) {
        if (empty($this->section['section_meta_title'])) {
            if (!empty($TITLE_TEMPLATE) && $this->section['section_link'] != '/' && !empty($this->section['section_title'])) {
                $PAGE_TITLE = str_replace(['%SITE_TITLE%', '%SECTION_TITLE%'], [$SITE_TITLE,
                    $this->section['section_title'], ], $TITLE_TEMPLATE);
            } else {
                $PAGE_TITLE = $SITE_TITLE;
            }
        } else {
            $PAGE_TITLE = $this->section['section_meta_title'];
        }

        return $PAGE_TITLE;
    }

    public function setMeta($SITE_TITLE, $TITLE_TEMPLATE) {
        $this->template->assign_vars(['SECTION_TITLE'	 => htmlspecialchars($this->section['section_title']),
            'SECTION_ID'	 => $this->section['section_id'],
            'PAGE_TITLE'	 => htmlspecialchars($this->getPageTitle($SITE_TITLE, $TITLE_TEMPLATE)),
        ]);

        if (!empty($this->section['section_keywords'])) {
            $this->template->assign_vars(['SITE_KEYWORDS' => htmlspecialchars($this->section['section_keywords'])]);
        }

        if (!empty($this->section['section_description'])) {
            $this->template->assign_vars(['SITE_DESCRIPTION' => htmlspecialchars($this->section['section_description'])]);
        }
    }


    public function setSectionText($tplPath='') {
        global $engine_path;

        if ($this->section['section_active'] == 1 && empty($this->section['section_module'])) {
            $tplPage = empty($this->section['appointment']) ? 'default' : $this->section['appointment'];
            /**
             *  Путь по умолчанию директории слишком хардкодный. Подумать как можно исправить.
             */
            $this->template->set_filenames(['static_page' => "../template/page/{$tplPage}.tpl"]);

        }
        if($this->section['section_active'] == 1 && !empty($tplPath)){
            $tplPage = $tplPath;
            /**
            *  Путь по умолчанию директории слишком хардкодный. Подумать как можно исправить.
            */

            $this->template->set_filenames(['static_page' => "../template/{$tplPage}"]);

        }
        if(!empty($this->section['section_module'])){
            return NULL;
        }

            $selectSectionClass =  new SectionText($this->section['section_id']);
            $selectSection = $selectSectionClass->getSectionText();
            $this->template->assign_block_vars('page', [
                'TITLE' => $selectSection['h1'],
                'SUB_TITLE'=> $selectSection['sub_title'],
                'TEXT'=>$selectSection['text'],
            ]);
            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $selectSection['image'], $selectSection['file_name']);

            if ($img) {
                $this->template->assign_block_vars('page.img', ['SRC' => $img]);
            }

            $imgsSlider = $selectSectionClass->getSliderImg();

            if (!empty($imgsSlider) && is_array($imgsSlider)) {

                foreach ($imgsSlider as $slider) {
                    $this->template->assign_block_vars('page.slider', ['SRC' => $slider['img']]);
                }

                if (!empty($_GET['name']) &&  $_GET['name'] == 'slider') {
                    json($imgsSlider);
                }
            }

            $content = $this->template->parse('static_page');
            $this->template->assign_block_vars('section_content', ['CONTENT' => $content]);
            $this->statPoint('Статический контент');

    }

    public function getModuleContent() {
        global $engine_path;
        $module_content = '';

        if (!empty($this->section['section_module'])) {
            $module_loaded = $this->loadModule($this->section['section_module']);

            if (!$module_loaded) {
                $this->template->assign_block_vars('message', ['TEXT' => 'Module failed']);
            } else {
                if (array_key_exists('module', $this->template->files)) {
                    $module_content = $this->template->parse('module');
                } else {
                    if (file_exists($engine_path.'/template/'.$this->section['section_module'].'/module.tpl')) {
                        $this->template->set_filenames(['module' => $this->section['section_module'].'/module.tpl']);
                        $module_content = $this->template->parse('module');
                    }
                }
            }
        }

        $this->statPoint('Загрузка модуля '.$this->section['section_module']);

        return $module_content;
    }

    protected function setComponent($component, $field) {
        global $engine_path;

        if (!empty($this->section['section_'.$field])) {
            if (file_exists($engine_path.'/template/'.$this->section['section_'.$field])) {
                $this->template->set_filenames([$component => $this->section['section_'.$field]]);
            }
        } else {
            if (file_exists($engine_path.'/template/'.$component.'.tpl')) {
                $this->template->set_filenames([$component => $component.'.tpl']);
            }
        }
    }

    /**
     * Метод выводит информацию по Favicon
     *
     * @return шаблонную разметку для отображения контента
     */
    public function getFaviconContent() {
        global $engine_path;
        $icon = '/data/images/favicon/upload/favicon.png';

        if (is_file($engine_path.$icon)) {
            $icon = '/data/images/favicon/180_180/favicon.png';
            $this->template->assign_block_vars('apple_icon', [
                'SRC' => $icon,
            ]);
            $icon = '/data/images/favicon/32_32/favicon.png';
            $this->template->assign_block_vars('icon_32', [
                'SRC' => $icon,
            ]);
            $icon = '/data/images/favicon/16_16/favicon.png';
            $this->template->assign_block_vars('icon_16', [
                'SRC' => $icon,
            ]);
        }
        $filename_theme_color = $engine_path.'/data/content/theme_color.txt';
        $filename_safari_color = $engine_path.'/data/content/safari_color.txt';

        if (file_exists($filename_theme_color) && ($color = file_get_contents($filename_theme_color))) {
            $this->template->assign_block_vars('theme_color', [
                'COLOR' => $color,
            ]);
        }
        $icon = '/data/images/favicon/upload/favicon.svg';

        if (is_file($engine_path.$icon)) {
            $this->template->assign_block_vars('safari_icon', [
                'SRC' => $icon,
                'COLOR' => file_exists($filename_safari_color) && ($color = file_get_contents($filename_safari_color)) ? $color : '',
            ]);
        }
    }

    public function setComponents($module_content) {
        global $engine_path;

        if (!array_key_exists('page', $this->template->files)) {
            $this->setComponent('page', 'template');
        }

        if (!array_key_exists('head', $this->template->files)) {
            $this->setComponent('head', 'head');
        }

        if (!array_key_exists('_tags', $this->template->files)) {
            $this->setComponent('_tags', '_tags');
        }

        if (!array_key_exists('_link_admin', $this->template->files)) {
            $this->setComponent('_link_admin', '_link_admin');
        }

        if (!array_key_exists('footer', $this->template->files)) {
            $this->setComponent('footer', 'footer');
        }

        if (array_key_exists('page', $this->template->files)) {
            if (!empty($module_content)) {
                $this->template->assign_block_vars('section_content', ['CONTENT' => $module_content]);
            }

            $filename_yandex_m = $engine_path.'/data/content/yandex_m.txt';

            if (file_exists($filename_yandex_m) && ($yandex_m = file_get_contents($filename_yandex_m)) && ($yandex_m = trim($yandex_m))) {
                $this->template->assign_vars(['YANDEX_M' => $yandex_m]);
            }

            $this->getFaviconContent();

            $filename_metrics = $engine_path.'/data/content/metrics.txt';
            $metrics_text = '';
            if (file_exists($filename_metrics) && ($metrics = file_get_contents($filename_metrics)) && ($metrics = trim($metrics))) {
                $this->template->assign_vars(['OTHER_M' => $metrics]);
                $metrics_text = $metrics;
            }
            $auto_tags = $this->template->parse('_tags');
            if (isset($_POST['name']) && $_POST['name'] === 'meta') {
                $meta_response = array(
                    'meta' => $auto_tags,
                    'metrics' => $metrics_text
                );
                json($meta_response);
            } else {
                $this->template->assign_vars(['AUTO_TAGS' => $auto_tags]);
                $page = $this->template->parse('head');
                $page .= $this->template->parse('page');
                $page .= $this->template->parse('footer');

                if ($_SESSION['access']['admin']['admin']) {
                    $page .= $this->template->parse('_link_admin');
                }

                if (array_key_exists('stat', $this->template->files)) {
                    $page .= $this->template->parse('stat');
                }

                echo $page;
            }
        }
    }

    public function makeModuleMenu() {
        $MODULES_INSTALLED = $this->findModulesInfo();
        $MODULES_INSTALLED = $this->sortModules($MODULES_INSTALLED);
        $this->setAdminModulesMenu($MODULES_INSTALLED);

        return $MODULES_INSTALLED;
    }

    protected function findModulesInfo() {
        global $engine_path;
        $pcgCore = $this;
        $MODULES_INSTALLED = [];
        $modules_path = $engine_path.'/modules';

        if (file_exists($modules_path)) {
            $modules_dir = opendir($modules_path);
            while ($d = readdir($modules_dir)) {
                if (is_dir($modules_path.'/'.$d) && $d != '.' && $d != '..' && $d != '/' && $d
                                != '\\') {
                    $config_filename = $engine_path.'/modules/'.$d.'/module_info.php';

                    if (file_exists($config_filename) || file_exists($engine_path.'/modules/'.$d.'/module.php')) {
                        $MODULES_INSTALLED[$d] = [];
                    }

                    if (file_exists($config_filename)) {
                        $module_info = [];
                        $modue_info['admin_menu'] = [];
                        include $config_filename;
                        $title = $module_info['title'];

                        if (empty($title)) {
                            $title = $d;
                        }
                        $module_info['title'] = $title;

                        if (empty($module_info['admin_menu_block_link'])) {
                            $module_info['admin_menu_block_link'] = '#';
                        }

                        if (!isset($module_info['sections_available'])) {
                            $module_info['sections_available'] = true;
                        }
                        $MODULES_INSTALLED[$d] = $module_info;
                    }
                }
            }
        }

        return $MODULES_INSTALLED;
    }

    protected function setAdminModulesMenu($MODULES_INSTALLED) {
        $NESTED_MODULES_NAME = [];
        foreach ($MODULES_INSTALLED as $module_name => &$module_info) {
            if (isset($module_info['title_group'])) {
                $module_info['group_admin_menu'][] = [
                    'module_name' => $module_name,
                    'module_info_title' => $module_info['title'],
                    'module_info_link' => $module_info['admin_menu_block_link'],
                    'module_info_admin_menu' => isset($module_info['admin_menu']) ? $module_info['admin_menu'] : [],
                ];

                if (!in_array($module_name, $NESTED_MODULES_NAME)) {
                    foreach ($MODULES_INSTALLED as $module_name_2 => &$module_info_2) {
                        if (isset($module_info_2['title_group']) && $module_name !== $module_name_2
                        && $module_info['title_group'] === $module_info_2['title_group']) {
                            $module_info['group_admin_menu'][] = [
                                'module_name' => $module_name_2,
                                'module_info_title' => $module_info_2['title'],
                                'module_info_link' => $module_info_2['admin_menu_block_link'],
                                'module_info_admin_menu' => isset($module_info_2['admin_menu']) ? $module_info_2['admin_menu'] : [],
                            ];
                            $NESTED_MODULES_NAME[] = $module_name_2;
                        }
                    }
                }
            }
        }

        foreach ($NESTED_MODULES_NAME as &$ONE_MODULE_NAME) {
            unset($MODULES_INSTALLED[$ONE_MODULE_NAME]);
        }

        foreach ($MODULES_INSTALLED as $module_name => &$module_info) {
            if (isset($module_info['title_group'])) {
                $this->template->assign_block_vars('admin_menu.block', [
                    'TITLE' => htmlspecialchars($module_info['title_group']),
                    'LINK'  => htmlspecialchars($module_info['group_link']),
                ]);

                if (isset($module_info['group_link'])) {
                    $this->template->assign_block_vars('admin_menu.block.link', []);
                } else {
                    $this->template->assign_block_vars('admin_menu.block.no_link', []);
                }

                if (isset($module_info['group_admin_menu']) && !empty($module_info['group_admin_menu'])) {
                    $this->template->assign_block_vars('admin_menu.block.submenu', []);
                    foreach ($module_info['group_admin_menu'] as &$params) {
                        if ($params['module_info_title'] !== $module_info['title_group']) {
                            $this->template->assign_block_vars('admin_menu.block.submenu.subblock', [
                                'TITLE' => htmlspecialchars($params['module_info_title']),
                                'LINK' => htmlspecialchars($params['module_info_link']),
                            ]);

                            if ($params['module_info_link'] === '#') {
                                $this->template->assign_block_vars('admin_menu.block.submenu.subblock.no_link', []);
                            } else {
                                $this->template->assign_block_vars('admin_menu.block.submenu.subblock.link', []);
                            }
                        } else {
                            $this->template->assign_block_vars('admin_menu.block.submenu.subblock', []);
                        }

                        foreach ($params['module_info_admin_menu'] as $admin_link => &$admin_link_title) {
                            $this->template->assign_block_vars('admin_menu.block.submenu.subblock.item', [
                                'TITLE' => htmlspecialchars($admin_link_title),
                                'LINK'  => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/module.php?load='.urlencode($params['module_name']).'&amp;action='.htmlspecialchars($admin_link),
                            ]);
                        }
                    }
                }
            } else {
                $this->template->assign_block_vars('admin_menu.block', [
                    'TITLE' => htmlspecialchars($module_info['title']),
                    'LINK'  => htmlspecialchars($module_info['admin_menu_block_link']),
                ]);

                if ($module_info['admin_menu_block_link'] === '#') {
                    $this->template->assign_block_vars('admin_menu.block.nolink', []);
                } else {
                    $this->template->assign_block_vars('admin_menu.block.link', []);
                }

                if (isset($module_info['admin_menu']) && !empty($module_info['admin_menu'])) {
                    $this->template->assign_block_vars('admin_menu.block.submenu', []);
                    foreach ($module_info['admin_menu'] as $admin_link => $admin_link_title) {
                        $this->template->assign_block_vars('admin_menu.block.submenu.item', [
                            'TITLE' => htmlspecialchars($admin_link_title),
                            'LINK'  => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/module.php?load='.urlencode($module_name).'&amp;action='.htmlspecialchars($admin_link),
                        ]);
                    }
                }
            }
        }
    }

    protected function sortModules($MODULES_INSTALLED) {
        uasort($MODULES_INSTALLED, [$this, 'modules_sort_callback']);
        return $MODULES_INSTALLED;
    }

    protected function modules_sort_callback($a, $b) {
        if ($a['order'] === $b['order']) {
            $t = strcmp($a['title'], $b['title']);

            if ($t < 0) {
                return -1;
            } elseif ($t > 0) {
                return 1;
            }
            return 0;
        }

        if ($a['order'] > $b['order']) {
            return 1;
        }
        return -1;
    }

    public function makeDefaultAdminMenu() {
        $this->template->assign_vars(['SITE_LINK'		 => $this->getRouter()->SITE_URL,
            'ENGINE_VERSION' => ENGINE_VERSION, ]);

        $this->template->assign_block_vars('admin_menu', []);

        $this->template->assign_block_vars('admin_menu.block', ['TITLE' => 'Общие',
            'LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/index.php', ]);
        $this->template->assign_block_vars('admin_menu.block.link', []);
        $show_general_submenu = (isset($_SESSION['access']['admin']['general']) && $_SESSION['access']['admin']['general']) || (isset($_SESSION['access']['admin']['templates']) && $_SESSION['access']['admin']['templates']) || (isset($_SESSION['access']['admin']['robots_txt']) && $_SESSION['access']['admin']['robots_txt']);
        $show_admin_submenu = $show_general_submenu || (isset($_SESSION['access']['admin']['users']) && $_SESSION['access']['admin']['users']);

        if ($show_admin_submenu) {
            $this->template->assign_block_vars('admin_menu.block.submenu', []);

            if ($show_general_submenu) {
                $this->template->assign_block_vars('admin_menu.block.submenu.subblock', [
                    'TITLE' => 'Настройки',
                ]);
                $this->template->assign_block_vars('admin_menu.block.submenu.subblock.no_link', []);

                /**
                 * Этот фрагмент кода отвечает за отображение функционала по редактированию шаблонов.
                 * Формально устарел.
                 */
                /*                 if (isset($_SESSION['access']['admin']['templates']) && $_SESSION['access']['admin']['templates']) {
                                    $this->template->assign_block_vars('admin_menu.block.submenu.subblock.item', [
                                        'TITLE' => 'Шаблоны страниц',
                                        'LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/templates.php',
                                    ]);
                                } */

                if (isset($_SESSION['access']['admin']['robots_txt']) && $_SESSION['access']['admin']['robots_txt']) {
                    $this->template->assign_block_vars('admin_menu.block.submenu.subblock.item', [
                        'TITLE' => 'Опции',
                        'LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/robots_txt.php',
                    ]);
                }
            }

            if ($show_general_submenu) {
                $this->template->assign_block_vars('admin_menu.block.submenu.subblock', [
                    'TITLE' => 'Emails',
                ]);
                $this->template->assign_block_vars('admin_menu.block.submenu.subblock.no_link', []);

                if (isset($_SESSION['access']['admin']['email']) && $_SESSION['access']['admin']['email']) {
                    $this->template->assign_block_vars('admin_menu.block.submenu.subblock.item', [
                        'TITLE' => 'Электронные почты',
                        'LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/email.php',
                    ]);
                }

                if (isset($_SESSION['access']['admin']['email']) && $_SESSION['access']['admin']['email']) {
                    $this->template->assign_block_vars('admin_menu.block.submenu.subblock.item', [
                        'TITLE' => 'Типы форм',
                        'LINK' => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/email_type.php',
                    ]);
                }
            }

            if (isset($_SESSION['access']['admin']['users']) && $_SESSION['access']['admin']['users']) {
                $this->template->assign_block_vars('admin_menu.block.submenu.subblock', [
                    'TITLE' => 'Пользователи',
                ]);
                $this->template->assign_block_vars('admin_menu.block.submenu.subblock.no_link', []);

                $this->template->assign_block_vars('admin_menu.block.submenu.subblock.item', [
                    'TITLE'	 => 'Все пользователи',
                    'LINK'	 => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/users.php',
                ]);
                $this->template->assign_block_vars('admin_menu.block.submenu.subblock.item', [
                    'TITLE'	 => 'Добавить пользователя',
                    'LINK'	 => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/user_register.php',
                ]);
            }
            $this->template->assign_block_vars('admin_menu.block.submenu.item', [
                'LINK'	 => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/index.php',
                'TITLE'	 => 'Рабочий стол',
            ]);
        }

        if ($this->getAccess('admin', 'sections')) {
            $this->template->assign_block_vars('admin_menu.block', ['TITLE'	 => 'Страницы и разделы',
                'LINK'	 => $this->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/sections.php', ]);
            $this->template->assign_block_vars('admin_menu.block.link', []);
        }
    }

    public function getId($field = '', $table = '') {
        $path = '/'.trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/').'/';
        $path = substr($path, strlen($this->section['section_link']));
        $path = trim($path, '/');
        $path_array = explode('/', $path);
        $path_array_count = count($path_array);
        $id = '';

        if ($path_array_count && !empty($path_array[$path_array_count - 1])) {
            if (is_numeric($path_array[$path_array_count - 1])) {
                $id = $path_array[$path_array_count - 1];
                $query = 'SELECT ?n FROM ?n WHERE `id` = ?s';
                $url = $this->db->getOne($query, $field, $table, $id);

                if (!empty($url)) {
                    $new_url = str_replace_once($id, $url, $_SERVER['REQUEST_URI']);
                    redirect($new_url, true);
                }
            } else {
                if (!empty($table) && !empty($field)) {
                    $query = 'SELECT id FROM ?n WHERE ?n = ?s';
                    $id = $this->db->getOne($query, $table, $field, $path_array[$path_array_count - 1]);
                }
            }
        }

        return $id;
    }

    public function getCurrentSectionLink() {
        return $this->section['section_link'];
    }
}
