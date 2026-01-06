<?php

namespace MajidGaravand\NovinoPay;

class VerificationResponse
{
    /** @var int */
    private $code;

    /** @var int|null */
    private $amount;

    /** @var string|null */
    private $cardPan;

    /** @var int|null */
    private $transactionId;

    /** @var string|null */
    private $authority;

    /** @var string|null */
    private $referenceId;


    public function __construct(array $result)
    {
        $this->code = (int)$result['status'];

        if ($this->success()) {
            $this->amount = $result['data']['amount'];
            $this->cardPan = $result['data']['card_pan'];
            $this->transactionId = $result['data']['trans_id'];
            $this->referenceId = $result['data']['ref_id'];
            $this->authority = $result['data']['authority'];
        }
    }

    public function success(): bool
    {
        return $this->code === 100;
    }

    public function amount(): int
    {
        return $this->amount;
    }

    public function cardPan(): string
    {
        return $this->cardPan;
    }

    public function transactionId(): int
    {
        return $this->transactionId;
    }

    public function referenceId(): string
    {
        return $this->referenceId;
    }

    public function authority(): string
    {
        return $this->authority;
    }

    public function error(): Error
    {
        return new Error($this->code);
    }
}
