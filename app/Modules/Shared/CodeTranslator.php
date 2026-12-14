<?php

namespace App\Modules\Shared;

use App\Enums\BusinessCode;

class CodeTranslator
{
    public function translate(
        ?BusinessCode $code,
        array $params = [],
        ?string $context = null,
    ): ?string {
        if (! $code) {
            return null;
        }

        $key = $context
            ? "business_codes.{$context}.{$code->value}"
            : "business_codes.{$code->value}";

        return __($key, $params);
    }
}