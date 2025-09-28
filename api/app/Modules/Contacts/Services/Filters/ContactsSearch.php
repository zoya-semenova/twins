<?php

namespace App\Modules\Contacts\Services\Filters;

use App\Helper\Filters\Searchable;

class ContactsSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
