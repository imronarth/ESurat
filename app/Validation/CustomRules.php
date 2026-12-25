<?php

namespace App\Validation;

final class CustomRules
{
    public function customAlpha(?string $value): bool
    {
        return preg_match('/^[a-z .,\-]+$/i', $value ?? '') === 1;
    }
}
