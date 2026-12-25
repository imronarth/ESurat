<?php

namespace App\Libraries;

final class FormErrors
{
    public function getErrors(): array
    {
        return session('errors') ?? [];
    }

    public function hasError(string $field): bool
    {
        return isset($this->getErrors()[$field]);
    }

    public function getError(string $field): string
    {
        return $this->getErrors()[$field] ?? '';
    }
}
