<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\HalanV1;

class TransactionReceipt
{
    public ?ReceiptField $downPayment;
    public ?ReceiptField $financingAmount;
    public ?ReceiptField $id;
    public ?ReceiptField $installmentPeriod;
    public ?ReceiptField $monthlyInstallment;
    public ?ReceiptField $requiredAmount;
    public ?ReceiptField $status;
    public ?ReceiptField $totalAmount;
    public ?ReceiptField $type;

    public function setDownPayment(?ReceiptField $downPayment): void
    {
        if (null !== $downPayment) {
            $this->downPayment = $downPayment;
        }
    }

    public function setFinancingAmount(?ReceiptField $financingAmount): void
    {
        if (null !== $financingAmount) {
            $this->financingAmount = $financingAmount;
        }
    }

    public function setId(?ReceiptField $id): void
    {
        if (null !== $id) {
            $this->id = $id;
        }
    }

    public function setInstallmentPeriod(?ReceiptField $installmentPeriod): void
    {
        if (null !== $installmentPeriod) {
            $this->installmentPeriod = $installmentPeriod;
        }
    }

    public function setMonthlyInstallment(?ReceiptField $monthlyInstallment): void
    {
        if (null !== $monthlyInstallment) {
            $this->monthlyInstallment = $monthlyInstallment;
        }
    }

    public function setRequiredAmount(?ReceiptField $requiredAmount): void
    {
        if (null !== $requiredAmount) {
            $this->requiredAmount = $requiredAmount;
        }
    }

    public function setStatus(?ReceiptField $status): void
    {
        if (null !== $status) {
            $this->status = $status;
        }
    }

    public function setTotalAmount(?ReceiptField $totalAmount): void
    {
        if (null !== $totalAmount) {
            $this->totalAmount = $totalAmount;
        }
    }

    public function setType(?ReceiptField $type): void
    {
        if (null !== $type) {
            $this->type = $type;
        }
    }
}
