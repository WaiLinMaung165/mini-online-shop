<?php

namespace App\Services\Payments;

interface PaymentInterface
{
    public function pay($order, $requestData);
}
