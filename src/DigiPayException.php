<?php

namespace DigiPay;

/**
 * DigiPay API Exception
 */
class DigiPayException extends \RuntimeException
{
    private ?int $statusCode;
    private mixed $raw;

    public function __construct(string $message, ?int $statusCode = null, mixed $raw = null)
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
        $this->raw = $raw;
    }

    public function getStatusCode(): ?int { return $this->statusCode; }
    public function getRaw(): mixed       { return $this->raw; }
}
