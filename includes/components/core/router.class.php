<?php
/**
 * It is router class of pcgCMS.
 *
 * @author viktor
 */
class Router {
    use \PCG\traits\CallNoExistMethods;

    public $SITE_URL;

    public $PROXY_URL;

    public $SITE_FOLDER;

    public $SITE_DOMAIN;

    public $db=null;

    protected $section;

    protected $includeRules = [];

    protected $metod = ['GET'=>'GET', 'POST'=>'POST', 'PUT'=>'PUT', 'DELETE'=>'DELETE', 'UPDATE'=>'UPDATE'];

    public function __construct($url) {
        $this->setSiteUrl($url);
        $this->setProxyUrl($url);
    }

    public function setDb($db) {
        if ($this->db === null) {
            $this->db = $db;
        }
    }

    /**
     * Метод формирования пути от корня сайта.
     *
     * @return string
     */
    public function getSiteRequestPath(){

      $siteServerUri =  parse_url($_SERVER['SERVER_NAME'].str_replace('//', '/', $_SERVER['REQUEST_URI']));
      $configSiteUrlArray = explode('//',$this->PROXY_URL);
      $path = str_replace($configSiteUrlArray[1], '',$siteServerUri['path']);//parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

      return $path;
    }


    public function getCurrentSection() {
        $section_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $current_lang = LangSettings::getInstance()->getCurrentLang();

        if ($_SERVER['REQUEST_URI'] !== preg_replace("|//+|", "/", $_SERVER['REQUEST_URI'])) {
            redirect(preg_replace("|//+|", "/", $_SERVER['REQUEST_URI']), true);
        }

        $section_parts = array_flip(explode('/', $section_path)); //Меняем местами ключи и значения
        unset($section_parts[$current_lang]); //Удаляем элемент массива
        $section_parts = array_flip($section_parts);  //Меняем местами ключи и значени
        $section_path = implode('/', $section_parts);

        $section_path = '/'.trim($section_path, '/').'/';
        $section_path = substr($section_path, strlen($this->SITE_FOLDER), strlen($section_path)- strlen($this->SITE_FOLDER) - 1);
        $section_path .= '/';
        $section_path = str_replace('//', '/', $section_path);

        $query_section = 'SELECT * FROM sections '
                .'         WHERE '
                .'             ((LOCATE(`section_link`, ?s) = 1 AND `section_module` <> \'\') '
                .'             OR (`section_link` = ?s)) AND `section_active` = 1'
                .'             AND `lang`=?s '
                .'         ORDER BY `section_link` '
                .'         DESC';

        $result_section = $this->db->query($query_section, $section_path, $section_path, $current_lang);
        $section = $this->db->fetch_assoc($result_section);
        $this->db->free_result($result_section);

        if (!$section) {
            error404();
        }

        if (str_replace($section['section_link'], '', $section_path) == $section_path) {
            $url = str_replace($section_path, $section['section_link'], $_SERVER['REQUEST_URI']);
            redirect($url, true);
        }
        $this->section = $section;
        return $section;
    }

    public function addIncludeRule() {
        if(defined('PCG_MIGRATE')){
            return false;
        }
        $args = func_get_args();
        list($metod, $tpl, $action, $args) = $this->argumentRule($args);

        if (!empty($metod) && $metod !== $_SERVER['REQUEST_METHOD']) {
            return false;
        }

        if (empty($tpl)) {
            return $this->setEmptyRule($action);
        } //Only for empty first arg
        if (empty($args)) {
            return $this->setStaticRule($tpl, $action);
        } //For rule without argument
        $this->checkRule($tpl, $args); //Check count of placeholders and templates
        $matches = $this->getMaches($tpl);

        if (empty($matches)) {
            return false;
        }

        return $this->setIncludeRule($matches, $args, $action);
    }

    protected function argumentRule($args) {
        $metod = isset($this->metod[reset($args)]) ? array_shift($args) : '';
        $tpl = array_shift($args);
        $action = array_pop($args);
        return [$metod, $tpl, $action, $args];
    }

    public function getRule($mod_path) {
        global $engine_path;
        if(!empty($GLOBALS['MIGRATION_SCRIPT'])){
            return ['action'=>$engine_path.'/template/config.php'];
        }
        if (!empty($_GET['action']) && file_exists($mod_path.$_GET['action'].'.php')) {
            return ['action'=>$mod_path.$_GET['action'].'.php', 'ids' => []];
        }

        if (empty($this->includeRules)) {
            error404();
        }
        $rule = array_pop($this->includeRules);
        $this->includeRules = [];
        $rule['name_action'] = $rule['action'];
        $rule['action'] = $mod_path.$rule['action'].'.php';

        if (file_exists($rule['action'])) {
            return $rule;
        }
    }

    protected function setEmptyRule($action) {
        if (!empty($this->getCurrentPath()) && !defined('ADMIN_PANEL')) {
            return false;
        }
        $this->includeRules[] = ['action' => $action, 'ids' => []];
        return true;
    }

    protected function setStaticRule($tpl, $action) {
        if ($this->getCurrentPath() !== $tpl  && !defined('ADMIN_PANEL')) {
            return false;
        }
        $this->includeRules[] = ['action' => $action, 'ids' => [], 'tpl'=>$tpl];
        return true;
    }

    protected function setIncludeRule($matches, $args, $action) {
        $ids = $this->findUrl($matches, $args);

        if ($ids === false) {
            return false;
        }
        $this->includeRules[] = ['action' => $action, 'ids' => $ids];
        return true;
    }

    protected function findUrl($matches, $args) {
        array_shift($matches);
        $ids = [];
        foreach ($matches as $key => $value) {
            $template = array_shift($args);
            $base = explode(':', $template);

            if (count($base) <= 1 || count($base) >3) {
                $this->error("Template format ($template) is wrong. Required format [table:field] or [table:field:field2]");
            }
            $id = $this->db->getOne('SELECT `id` FROM ?n WHERE ?n=?s', $base[0], $base[1], $value);

            if (empty($id) && count($base) == 3) {
                $id = $this->db->getOne('SELECT `id` FROM ?n WHERE ?n=?s', $base[0], $base[2], $value);

                if (!empty($id)) {
                    if ($url = $this->db->getOne('SELECT ?n FROM ?n WHERE ?n=?s', $base[1], $base[0], $base[2], $value)) {
                        $prev = '';
                        $next = '';
                        for ($i = 0; $i < count($matches); $i++) {
                            if ($i < $key) {
                                $prev .= '.+\/';
                            }

                            if ($i > $key) {
                                $next .= '.+\/';
                            }
                        }
                        $uri = str_replace('/', '\/', $this->section['section_link']);
                        $new_url = preg_replace(
                            '/^('.$uri.')('.$prev.')('.$id.'\/)('.$next.')(.*)$/',
                            '${1}${2}'.$url.'/${4}${5}',
                            $_SERVER['REQUEST_URI']
                        );
                        redirect($new_url, true);
                    }
                }
            }

            if (empty($id)) {
                return false;
            }
            $ids[] = $id;
        }
        return $ids;
    }

    protected function getMaches($tpl) {
        $match = str_replace('?i', '(\d+)', $tpl);
        $match = str_replace('?s', '([a-zA-Z0-9_-]+)', $match);
        $match = str_replace('?a', '([a-zA-Z0-9_-]+)', $match);
        $match = '~'.$match.'~u';

        preg_match($match, $this->getCurrentPath(), $matches);

        if (!empty($matches) && $matches[0] !== $this->getCurrentPath()) {
            return false;
        }
        return $matches;
    }

    protected function checkRule($tpl, $placeholders) {
        $array = preg_split('~(\?[sia])~u', $tpl, null, PREG_SPLIT_DELIM_CAPTURE);

        $anum  = count($placeholders);
        $pnum  = floor(count($array) / 2);

        if ($pnum != $anum) {
            $this->error("Number of args ($anum) doesn't match number of placeholders ($pnum) in [$tpl]");
        }
    }

    protected function getCurrentPath() {
        $path = '/'.trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $path = substr($path, strlen($this->getCurrentSection()['section_link']));

        if (LangSettings::getInstance()->getCurrentLang() !== LangSettings::getInstance()->getDefaultLang()) {
            $path = trim(str_replace_once(LangSettings::getInstance()->getCurrentLang(), '', $path), '/');
        }
        return $path;
    }

    private function error($err) {
        $err  = __CLASS__.": ".$err;
        throw new Exception($err);
    }

    protected function setSiteUrl($SITE_URL) {
        $site_url_parsed = parse_url(rtrim($SITE_URL, '\\/'));

        $site_url_string = '';
        $site_url_string = !empty($site_url_parsed['scheme']) ? $site_url_parsed['scheme'].'://' : (strtolower(substr($_SERVER['SERVER_PROTOCOL'], 0, 5)) == 'https' ? 'https' : 'http').'://';
        $site_url_string .= $site_url_parsed['host'];

        if (isset($site_url_parsed['port']) && $site_url_parsed['port']) {
            $site_url_string .= ':'.$site_url_parsed['port'];
        }

        $site_url_string .= isset($site_url_parsed['path']) ? $site_url_parsed['path'] : '';

        $this->SITE_URL = rtrim($site_url_string, '\\/');
        $this->SITE_DOMAIN = isset($site_url_parsed['scheme']) ? rtrim($site_url_parsed['scheme'].'://'.$site_url_parsed['host'], '\\/') : '';
        $this->SITE_FOLDER = isset($site_url_parsed['path']) ? rtrim($site_url_parsed['path'], '\\/') : '';
    }

    protected function setProxyUrl($PROXY_URL) {
      $site_url_string = $this->getUrlString($PROXY_URL);

      $this->PROXY_URL = rtrim($site_url_string, '\\/');
    }

    protected function getUrlString($url) {
      $site_url_parsed = parse_url(rtrim($url, '\\/'));

      $site_url_string = !empty($site_url_parsed['scheme']) ? $site_url_parsed['scheme'].'://' : (strtolower(substr($_SERVER['SERVER_PROTOCOL'], 0, 5)) == 'https' ? 'https' : 'http').'://';
      $site_url_string .= $site_url_parsed['host'];

      if (isset($site_url_parsed['port']) && $site_url_parsed['port']) {
          $site_url_string .= ':'.$site_url_parsed['port'];
      }

      $site_url_string .= isset($site_url_parsed['path']) ? $site_url_parsed['path'] : '';

      return $site_url_string;
    }
}
