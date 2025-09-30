<?php

namespace App\Domain\Shared\ValueObjects;

use Illuminate\Support\Str;

class Uuid
{
    private string $value;

    public function __construct(?string $value = null)
    {
        $this->value = $value ?? (string) Str::uuid();
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value();
    }
}
