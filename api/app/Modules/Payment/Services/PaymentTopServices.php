<?php

namespace App\Modules\Payment\Services;
use App\Helper\FunctionHelper;


class PaymentTopServices extends AbstractPaymentServices{

    public function getData(){

        $select =  $this->repository->getPaymentTopBlock();

        $rezArray['id'] = $select->id;
        $rezArray['title'] = $select->title;
        $rezArray['text'] = $select->text;
        $rezArray['image'] = FunctionHelper::fileImagePath($select->image_id, $select->image_name);

        return  $rezArray;
    }

}
