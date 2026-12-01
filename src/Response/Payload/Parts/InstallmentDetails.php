<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts;

use Paytabs\Sdk\Enums\InstallmentProvider;
use Paytabs\Sdk\Response\Payload\Parts\Aman\AmanInstallment;
use Paytabs\Sdk\Response\Payload\Parts\Forsa\Forsa;
use Paytabs\Sdk\Response\Payload\Parts\HalanV1\HalanV1Data;
use Paytabs\Sdk\Response\Payload\Parts\Souhoola\Souhoola;
use Paytabs\Sdk\Response\Payload\Parts\ValU\ValU;

class InstallmentDetails
{
    public function __construct(
        public readonly InstallmentProvider $provider,
        public readonly ValU|AmanInstallment|Souhoola|Forsa|HalanV1Data $details,
    ) {}

    public static function fromRawPayload(array|object $raw, \JsonMapper $mapper): ?self
    {
        foreach (InstallmentProvider::cases() as $provider) {
            $value = self::rawValue($raw, $provider->value);

            if (null === $value) {
                continue;
            }

            return new self($provider, $mapper->map((object) $value, $provider->detailsClass()));
        }

        return null;
    }

    /**
     * @template T of object
     * @param class-string<T> $class
     * @return T|null
     */
    public function getDetailsAs(string $class): ?object
    {
        return $this->details instanceof $class ? $this->details : null;
    }

    private static function rawValue(array|object $raw, string $key): mixed
    {
        return is_array($raw) ? ($raw[$key] ?? null) : ($raw->{$key} ?? null);
    }
}
