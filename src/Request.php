<?php

namespace MajidGaravand\NovinoPay;

use Illuminate\Support\Facades\Http;

class Request
{
    /** @var string */
    private $merchantId;

    /** @var int */
    private $amount;

    /** @var string */
    private $description;

    /** @var string */
    private $callbackUrl;

    /** @var string */
    private $mobile;

    /** @var string */
    private $email;

    public function __construct(string $merchantId, int $amount)
    {
        $this->merchantId = $merchantId;
        $this->amount = $amount;
    }

    public function send(): RequestResponse
    {
        $url = 'https://api.novinopay.com/payment/ipg/v2/request';


        $data = [
            'merchant_id' => $this->merchantId,
            'amount' => $this->amount,
            'description' => $this->description,
            'callback_url' => $this->callbackUrl,
        ];

        if ($this->mobile) {
            $data['mobile'] = $this->mobile;
        }

        if ($this->email) {
            $data['email'] = $this->email;
        }

        $response = Http::asJson()->acceptJson()->post($url, $data);

        return new RequestResponse($response->json());
    }

    public function description(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function callbackUrl(string $callbackUrl): self
    {
        $this->callbackUrl = $callbackUrl;

        return $this;
    }

    public function mobile(string $mobile): self
    {
        $this->mobile = $mobile;

        return $this;
    }

    public function email(string $email): self
    {
        $this->email = $email;

        return $this;
    }
}
