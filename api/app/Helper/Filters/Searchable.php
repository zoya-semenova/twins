<?php

namespace App\Helper\Filters;

use App\Helper\Generator;
use Illuminate\Database\Query\Builder;


class Searchable extends Generator{

    /**
     * Первоначальный запрос к БД
     *
     */
    protected $dbQuery;
    /**
     * Набор полей фильтрации
     *
     */
    protected $queryCollection;

    public function __construct(Builder $dbQuery) {
        $this->dbQuery = $dbQuery;
    }

    public function apply($request) {
        $query = $this->applyObjectsFromRequest($request, $this->dbQuery);
        if(!empty($request['page']) && !empty($request['limit'])){
            $page = array_shift($request['page']);
            $limit = array_shift($request['limit']);
            $this->queryCollection = $query->paginate($page*$limit);
        }else{
            $this->queryCollection = $query->get();
        }

        return $this->queryCollection;
    }

    public function applyObjectsFromRequest($request, $dbQuery) {
        foreach ($request as $filterName => $value) {

            $object = $this->createFilterObject($filterName);
            if($this->isValidObject($object)) {
                $dbQuery = $object::apply($dbQuery, $value);
            }
        }

        return $dbQuery;
    }


}
