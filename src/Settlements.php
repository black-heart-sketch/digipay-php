<?php

namespace DigiPay;

class Settlements
{
    public function __construct(private HttpClient $http) {}

    /**
     * Retrieve your current balance, total revenue, and commission paid.
     */
    public function getBalance(): array
    {
        return $this->http->get('/settlements/balance');
    }

    /**
     * Withdraw funds to a Mobile Money number.
     *
     * @param  float  $amount         Amount in XAF. Must not exceed your balance.
     * @param  string $recipientPhone e.g. "237699000000"
     * @return array  settlementId, amount, recipientPhone, status, createdAt
     */
    public function requestPayout(float $amount, string $recipientPhone): array
    {
        if ($amount <= 0)       throw new DigiPayException('[DigiPay] amount must be > 0.');
        if (!$recipientPhone)   throw new DigiPayException('[DigiPay] recipientPhone is required.');

        return $this->http->post('/settlements/request', [
            'amount'         => $amount,
            'recipientPhone' => $recipientPhone,
        ]);
    }
}
