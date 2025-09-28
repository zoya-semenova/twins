<?php

namespace PCG\filterAllies;

class FilterAllies {
    protected $db;

    protected $engine_path;

    protected $request;

    public function __construct($request) {
        global $db, $engine_path;
        $this->db = $db;
        $this->engine_path = $engine_path;
        $this->request = $request;
        $this->filterAlliesData = $this->selectMetaData();
    }

    protected function selectMetaData() {
        return $this->db->getRow('SELECT `meta_title`, `meta_description` FROM `filterCatalogAllies` WHERE `filter_url` = ?s', $this->request);
    }

    public function noEmptyData(){
        if(empty($this->filterAlliesData)){
            return false;
        }
        return true;
    }

    public function getMetaTitle(){
        return $this->filterAlliesData['meta_title'];
    }

    public function getMetaDescription(){
        return $this->filterAlliesData['meta_description'];
    }

}
