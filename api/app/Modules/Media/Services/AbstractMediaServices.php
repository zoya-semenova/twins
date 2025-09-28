<?php

namespace App\Modules\Media\Services;

use App\Helper\FunctionHelper;
use App\Modules\Media\Repository\MediaRepository;
use Carbon\Carbon;

abstract class AbstractMediaServices{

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

    protected $montOne = [
        '01' => 'январь',
        '02' => 'февраль',
        '03' => 'март',
        '04' => 'апрель',
        '05' => 'май',
        '06' => 'июнь',
        '07' => 'июль',
        '08' => 'август',
        '09' => 'сентябрь',
        '10' => 'октябрь',
        '11' => 'ноябрь',
        '12' => 'декабрь',
    ];

    protected $repository;

    public function __construct(MediaRepository $newsRepository) {
        $this->repository = $newsRepository;
    }

    protected function getPaginationData($select){
        $paginate = [];

        if($select instanceof \Illuminate\Pagination\LengthAwarePaginator){
            $nextCountItem = $select->total()-$select->lastItem();
            $paginate['remainderValue'] = $nextCountItem;
        }
        return $paginate;
    }

}
