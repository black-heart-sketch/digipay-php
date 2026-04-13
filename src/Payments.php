<?php

namespace DigiPay;

class Payments
{
    public function __construct(private HttpClient $http) {}

    /**
     * Initiate a Mobile Money pay-in.
     *
     * @param  float       $amount         Amount in XAF (> 0)
     * @param  string      $customerPhone  e.g. "237699000000"
     * @param  string|null $customerEmail
     * @param  array|null  $metadata       Arbitrary key/value pairs
     * @param  string|null $webhookUrl
     * @return array       transactionId, amount, baseAmount, commissionAmount, status, ...
     */
    public function initiate(
        float   $amount,
        string  $customerPhone,
        ?string $customerEmail = null,
        ?array  $metadata      = null,
        ?string $webhookUrl    = null
    ): array {
        if ($amount <= 0)         throw new DigiPayException('[DigiPay] amount must be > 0.');
        if (!$customerPhone)      throw new DigiPayException('[DigiPay] customerPhone is required.');

        $payload = ['amount' => $amount, 'customerPhone' => $customerPhone];
        if ($customerEmail) $payload['customerEmail'] = $customerEmail;
        if ($metadata)      $payload['metadata']      = $metadata;
        if ($webhookUrl)    $payload['webhookUrl']    = $webhookUrl;

        return $this->http->post('/payments/initiate', $payload);
    }

    /**
     * Get current status and details of a transaction.
     *
     * @param  string $transactionId
     * @return array
     */
    public function getStatus(string $transactionId): array
    {
        if (!$transactionId) throw new DigiPayException('[DigiPay] transactionId is required.');
        return $this->http->get("/payments/transactions/$transactionId");
    }
}
