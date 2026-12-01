<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\HalanV1;

class TransactionStatus
{
    public ?int $code = null; // 1000
    public ?string $message = null; // "success"
}
