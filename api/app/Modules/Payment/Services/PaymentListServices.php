<?php

namespace App\Modules\Payment\Services;

use App\Helper\FunctionHelper;
use App\Modules\Payment\Services\AbstractPaymentServices;
use App\Modules\Payment\Services\Filters\PaymentSearch;

class PaymentListServices extends AbstractPaymentServices{

    public function getData($request){

        $class = new PaymentSearch($this->repository->getPaymentList());
        $select = $class->apply($request->all());

        $rezArray = [];
        foreach ($select as $payment) {
            $rezArray[$payment->id]['id'] = $payment->id;
            $rezArray[$payment->id]['title'] = $payment->title;
            $rezArray[$payment->id]['text'] = $payment->text;

            $icon = \PCG\Files::getPath('/data/images/files/', 'upload', $payment->icon_id, $payment->icon_name);
            if ($icon) {
                $rezArray[$payment->id]['icon'] = $icon;
            }

            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $payment->image_id, $payment->image_name);
            if ($img) {
                $rezArray[$payment->id]['image'] = $img;
            }

        }

        return array_values($rezArray);
    }
}
