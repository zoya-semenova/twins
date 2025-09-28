<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of langAdminClass
 *
 * @author lamer
 */
class langAdminClass {
    protected $engine_path;

    protected $filepath;

    protected $wordArray;

    protected $defaultLang;

    const FILE_PATH = '/includes/lang/ru_en.php';

    public function __construct($template, $engine_path, $langs, $filepath = null) {
        global $lang_array;
        $this->defaultLang = LangSettings::getInstance()->getCurrentLang();

        if (is_null($filepath)) {
            $filepath = self::FILE_PATH;
        }
        $this->engine_path = $engine_path;
        $this->template = $template;
        $this->filepath = $filepath;
        $this->filepath = $engine_path.$this->filepath;
        require_once $this->filepath;
        $this->wordArray = $lang_array;
    }

    public function setArrayMeanings($const) {
        $array_words = $this->wordArray;
        foreach ($array_words as $const_word => $word) {
            if ($const_word == $const) {
                return $word[$this->defaultLang];
            }
        }
    }

    public function setConstWords() {
        $array_words = $this->wordArray;
        $array_const = [];
        foreach ($array_words as $const_word => $word) {
            $array_const[$const_word] = $word[$this->defaultLang];
        }
        return $array_const;
    }
}
