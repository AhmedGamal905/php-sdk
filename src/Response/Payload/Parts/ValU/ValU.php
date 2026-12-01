<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\ValU;

class ValU
{
    public ?string $admin_fees = null; // "0.00"
    public ?string $discount = null; // "0.00"
    public ?string $down_payment = null; // "0.00"
    public ?string $due_amount = null; // "200.00"
    public ?string $emi = null; // "200.00"
    public ?string $expense = null; // "0.00"
    public ?string $financed_amount = null; // "200.00"
    public ?string $first_emi_due_date = null; // "01/01/2027"
    public ?string $last_installment_date = null; // "01/01/2027"
    public ?string $loan_number = null; // "CL22212620216215"
    public ?string $product_price = null; // "200.00"
    public ?int $tenure = null; // 1
}
