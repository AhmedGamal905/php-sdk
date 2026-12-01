<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\Aman;

class AmanInstallment
{
    public ?string $adminFees = null; // "0.00"
    public ?string $balance = null; // "2546"
    public ?string $cardNo = null; // "9000########5943"
    public ?string $comment = null; // "Success"
    public ?string $firstDueDate = null; // "1/5/2027 12:00:00 AM"
    public ?string $lastDueDate = null; // "6/5/2027 12:00:00 AM"
    public ?string $merchant = null; // "8539"
    public ?string $mobileNumber = null; // "+201003522222"
    public ?string $monthlyAmount = null; // "299.83"
    public ?string $months = null; // "6"
    public ?string $requestedAmount = null; // "1799.00"
    public ?int $resultID = null; // 0
    public ?string $resultMessage = null; // "Success"
    public ?string $trxNo = null; // "6345959"
}
