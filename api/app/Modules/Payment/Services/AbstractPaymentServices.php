<?php

namespace App\Modules\Payment\Services;

use App\Modules\Payment\Repository\PaymentRepository;

abstract class AbstractPaymentServices{


    protected $repository;
    
    public function __construct(PaymentRepository $paymentRepository) {
        $this->repository = $paymentRepository;
    }

}
