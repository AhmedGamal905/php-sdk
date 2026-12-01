<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\HalanV1;

class Data
{
    /** @var \Paytabs\Sdk\Response\Payload\Parts\HalanV1\IssuedLoan[] */
    public array $issuedLoans = [];
    public ?TransactionReceipt $transactionReceipt;
    public ?TransactionStatus $transactionStatus;

    public function setTransactionReceipt(?TransactionReceipt $transactionReceipt): void
    {
        if (null !== $transactionReceipt) {
            $this->transactionReceipt = $transactionReceipt;
        }
    }

    public function setTransactionStatus(?TransactionStatus $transactionStatus): void
    {
        if (null !== $transactionStatus) {
            $this->transactionStatus = $transactionStatus;
        }
    }

    public function hasTransactionReceipt(): bool
    {
        return isset($this->transactionReceipt);
    }

    public function getTransactionReceipt(): ?TransactionReceipt
    {
        return $this->transactionReceipt ?? null;
    }

    public function hasTransactionStatus(): bool
    {
        return isset($this->transactionStatus);
    }

    public function getTransactionStatus(): ?TransactionStatus
    {
        return $this->transactionStatus ?? null;
    }
}
