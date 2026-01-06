<?php

namespace MajidGaravand\NovinoPay;

use Illuminate\Http\RedirectResponse;

class RequestResponse
{
    /** @var int */
    private $code;

    /** @var string|null */
    private $authority;

    /** @var string|null */
    private $transId;

    /** @var int|null */
    private $paymentUrl;

    public function __construct(array $result)
    {
        $this->code = (int)$result['status'];

        if ($this->success()) {
            $this->authority = $result['data']['authority'];
            $this->transId = $result['data']['trans_id'];
            $this->paymentUrl = $result['data']['payment_url'];
        }
    }

    public function success(): bool
    {
        return $this->code === 100;
    }

    public function url(): string
    {
        if (! $this->success()) {
            return '';
        }

        return $this->paymentUrl;
    }

    public function redirect(): ?RedirectResponse
    {
        $url = $this->url();

        return $url ? redirect($url) : null;
    }

    public function authority(): string
    {
        return $this->authority;
    }

    public function transId(): string
    {
        return $this->transId;
    }

    public function error(): Error
    {
        return new Error($this->code);
    }
}
