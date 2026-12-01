<?php

declare(strict_types=1);

namespace Paytabs\Sdk\Response\Payload\Parts\Souhoola;

class Souhoola
{
    public ?Data $data;
    public ?bool $isSuccess = null; // true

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
