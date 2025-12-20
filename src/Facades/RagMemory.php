<?php

namespace Akira\RagMemory\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Akira\RagMemory\RagMemory
 */
class RagMemory extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Akira\RagMemory\RagMemory::class;
    }
}
