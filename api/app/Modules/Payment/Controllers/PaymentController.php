<?php

namespace App\Modules\Payment\Controllers;

use App\Modules\Payment\Services\PaymentListServices;
use App\Modules\Payment\Services\PaymentTopServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class PaymentController extends BaseController{

    protected $paymentListServices, $paymentTopServices;
    public function __construct(
        PaymentListServices $paymentListServices,
        PaymentTopServices $paymentTopServices
    )
    {
        $this->paymentListServices = $paymentListServices;
        $this->paymentTopServices = $paymentTopServices;
    }

    public function list(Request $request){
        $rez = $this->paymentListServices->getData($request);
        return ['payment'=>$rez];
    }

    public function topBlock(){
        return ['topBlock'=>$this->paymentTopServices->getData()];
    }


}
