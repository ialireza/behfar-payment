<?php

namespace IAliReza\BehfarPayment\Contracts;

interface BehfarInterface
{
    public function init(array $sections, string $redirectUrl);

    public function verify(string $bipgPaymentId);

    public function settle(string $bipgPaymentId);

    public function reverse(string $bipgPaymentId);
}
