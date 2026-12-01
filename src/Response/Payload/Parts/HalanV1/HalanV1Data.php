<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\HalanV1;

class HalanV1Data
{
    public ?Data $data;
    public ?string $message = null; // "success"
    public ?int $status = null; // 200

    public function setData(?Data $data): void
    {
        if (null !== $data) {
            $this->data = $data;
        }
    }

    public function hasData(): bool
    {
        return isset($this->data);
    }

    public function getData(): ?Data
    {
        return $this->data ?? null;
    }
}
