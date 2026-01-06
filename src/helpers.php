<?php

use MajidGaravand\NovinoPay\NovinoPay;

if (! function_exists('novinopay')) {
    function novinopay(): NovinoPay
    {
        return new NovinoPay();
    }
}
