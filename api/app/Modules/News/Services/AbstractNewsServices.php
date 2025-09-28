<?php

namespace App\Modules\News\Services;

use App\Helper\FunctionHelper;
use App\Modules\News\Repository\NewsRepository;
use Carbon\Carbon;

abstract class AbstractNewsServices{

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

    public function __construct(NewsRepository $newsRepository) {
        $this->repository = $newsRepository;
    }

    protected function getDateFinish($param) {
        if (!empty($param->end_date) && ($param->end_date != '0000-00-00 00:00:00')) {
            $dateEnd = datePrepareToList($param->end_date, 'n', 'n', 'y');
        }
        return !empty($dateEnd) ? ($param->end_date < Carbon::now() ? "Акция завершена" : "До $dateEnd") : "";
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
