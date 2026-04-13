<?php

namespace DigiPay;

/**
 * DigiPay PHP SDK
 *
 * Usage:
 *   require_once 'vendor/autoload.php'; // or require each file manually
 *   use DigiPay\DigiPay;
 *
 *   $client = new DigiPay('dpk_YOUR_API_KEY');
 *
 *   $balance = $client->settlements->getBalance();
 *   $payin   = $client->payments->initiate(5000, '237699000000');
 *   $txn     = $client->payments->getStatus($payin['transactionId']);
 *   $payout  = $client->settlements->requestPayout(10000, '237699000000');
 */
class DigiPay
{
    public Payments    $payments;
    public Settlements $settlements;

    public function __construct(
        ?string $apiKey      = null,
        string  $environment = 'production',
        ?string $baseUrl     = null,
        int     $timeout     = 30
    ) {
        $key = $apiKey ?? getenv('DIGIPAY_API_KEY');
        if (!$key) {
            throw new DigiPayException(
                '[DigiPay] apiKey is required. Pass it directly or set DIGIPAY_API_KEY env var.'
            );
        }

        $url = $baseUrl ?? ($environment === 'sandbox'
            ? 'https://sandbox.digitalcertify.tech/v1/api'
            : 'https://digitalcertify.tech/v1/api');

        $http = new HttpClient($key, $url, $timeout);

        $this->payments    = new Payments($http);
        $this->settlements = new Settlements($http);
    }
}
