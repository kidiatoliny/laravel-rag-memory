<?php

declare(strict_types=1);

namespace Akira\RagMemory\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Akira\RagMemory\RagMemory
 */
final class RagMemory extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Akira\RagMemory\RagMemory::class;
    }
}
