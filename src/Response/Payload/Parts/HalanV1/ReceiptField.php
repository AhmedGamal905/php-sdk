<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\HalanV1;

class ReceiptField
{
    public ?string $key = null; // "Transaction Number"
    public mixed $value = null; // "01a19c41-a5e4-4b72-b6c6-113bbfab053e"
}
