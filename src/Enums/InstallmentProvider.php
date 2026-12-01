<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Enums;

use Paytabs\Sdk\Response\Payload\Parts\Aman\AmanInstallment;
use Paytabs\Sdk\Response\Payload\Parts\Forsa\Forsa;
use Paytabs\Sdk\Response\Payload\Parts\HalanV1\HalanV1Data;
use Paytabs\Sdk\Response\Payload\Parts\Souhoola\Souhoola;
use Paytabs\Sdk\Response\Payload\Parts\ValU\ValU;

enum InstallmentProvider: string
{
    case ValU = 'valU';
    case Aman = 'aman_installment';
    case Souhoola = 'souhoola';
    case Forsa = 'forsa';
    case HalanV1 = 'halanV1_data';

    /** @return class-string */
    public function detailsClass(): string
    {
        return match ($this) {
            self::ValU => ValU::class,
            self::Aman => AmanInstallment::class,
            self::Souhoola => Souhoola::class,
            self::Forsa => Forsa::class,
            self::HalanV1 => HalanV1Data::class,
        };
    }
}
