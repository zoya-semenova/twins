<?php
/**
 * Class of LangSettings
 *
 * @author Natasha
 */
class LangSettings {
    const LANG_NAME = 'title';

    /**
     *
     * @var LangSettings
     */
    private static $langSettings = null;

    /**
     *
     * @var array
     */
    private $languages;

    /**
     *
     * @var string
     */
    private $defaultLang = false;

    /**
     *
     * @var string
     */
    private $currentLang = false;

    private function __construct($languages) {
        $this->languages = unserialize($languages);
    }

    private function __clone() {
    }

    /**
     *
     * @param string $languages
     * @return LangSettings
     */
    public static function getInstance() {
        $languages = LANG;

        if (self::$langSettings === null) {
            self::$langSettings = new self($languages);
        }
        return self::$langSettings;
    }

    /**
     *
     * @return string
     */
    public function getDefaultLang() {
        if ($this->defaultLang === false) {
            foreach ($this->languages as $key => $lang) {
                if (isset($lang['default']) && $lang['default'] === true) {
                    $this->defaultLang = $key;
                    break;
                }
            }
        }
        return $this->defaultLang;
    }

    public function getLangPropByCode($code, $prop) {
        if (isset($this->languages[$code])) {
            if (isset($this->languages[$code][$prop])) {
                return $this->languages[$code][$prop];
            }
        }
        return '';
    }

    public function getListForDropdown() {
        $result = [];
        foreach ($this->languages as $code => $lang) {
            $result[] = [
                'CODE'    => $code,
                'TITLE'   => $lang['title'],
                'DEFAULT' => $lang['default'],
            ];
        }
        return $result;
    }

    /**
     *
     * @return array
     */
    public function getLanguages() {
        return $this->languages;
    }

    /**
     *
     * @param string $code
     * @return string
     */
    public function getLanguage($code) {
        if (isset($this->languages[$code])) {
            return $code;
        }
        return $this->getDefaultLang();
    }

    /**
     *
     * @return string
     */
    public function getCurrentLang() {
        if ($this->currentLang === false) {
            if (isset($_SERVER['REQUEST_URI'])) {
                $section_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                $section_parts = explode('/', $section_path);
                foreach ($section_parts as $section_part) {
                    if (empty($section_part)) {
                        continue;
                    }
                    $LANG = $this->getLanguages();

                    if (isset($LANG[$section_part]) && !empty($LANG[$section_part]) && is_array(($LANG[$section_part]))) {
                        $this->currentLang = $this->getLanguage($section_part);
                        break;
                    }
                }
            }

            if ($this->currentLang === false) {
                $this->currentLang = $this->getDefaultLang();
            }
        }
        return $this->currentLang;
    }

    public function getCurrentLangInfo() {
        $langInfo = $this->languages[$this->getCurrentLang()];
        $langInfo['name'] = $this->getCurrentLang();
        return $langInfo;
    }

    /**
     *
     * @return array
     */
    public function getLinks() {
        $section_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $lang_part = '/'.$this->getCurrentLang().'/';
        $path = str_replace($lang_part, '/', $section_path);
        $res = [];
        foreach ($this->getLanguages() as $key => $lang) {
            if ($key != $this->getDefaultLang()) {
                $res[$key] = '/'.$key.$path;
            } else {
                $res[$key] = $path;
            }
        }
        return $res;
    }
}
