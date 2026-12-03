<?php

namespace App\Models\Concerns;

use App\Support\Localized;

trait HasEnglishCopy
{
    public function localized(string $attribute): string
    {
        return Localized::pick(
            $this->getAttribute($attribute),
            $this->getAttribute($attribute.'_en'),
        );
    }
}
