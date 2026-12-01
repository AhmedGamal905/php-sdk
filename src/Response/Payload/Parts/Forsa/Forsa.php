<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\Forsa;

class Forsa
{
    public ?string $admin_fees = null; // "0"
    public ?string $created = null; // "2026-11-30T14:28:06"
    public ?string $deadline = null; // ""
    public ?string $decline_reason = null; // ""
    public ?bool $declined = null; // false
    public ?string $down_payments = null; // "0"
    public ?string $due_now = null; // "0"
    public ?int $id = null; // 3079630
    public ?string $installment_plan = null; // "9 - Months"
    public ?bool $is_online = null; // true
    public mixed $kick_back = null; // null
    public ?bool $liability_settled = null; // false
    public ?int $loan_number = null; // 860037
    public ?string $modified = null; // "2026-11-30T14:28:06"
    public ?string $paid_date = null; // ""
    public ?string $principal = null; // "3800"
    public ?string $product_amount = null; // "3800"
    public ?bool $sent_otp = null; // true
    public ?string $state = null; // "pending"
    public mixed $total_forsa_processing_fees = null; // null
    public mixed $transaction_fees = null; // null
    public ?int $user = null; // 285673
    public ?string $user_mobile = null; // "01027091111"
    public ?string $user_name = null; // "Wael Ahmed "
    public ?bool $valid = null; // true
    public ?bool $valid_from_merchant_side = null; // false
    public ?string $vendor_liability_due_date = null; // "null"
}
