<?php

declare(strict_types=1);

use Akira\RagMemory\Facades\RagMemory as RagMemoryFacade;
use Akira\RagMemory\RagMemory;

it('resolves the RagMemory facade', function (): void {
    expect(resolve(RagMemory::class))->toBeInstanceOf(RagMemory::class);
    expect(RagMemoryFacade::getFacadeRoot())->toBeInstanceOf(RagMemory::class);
});
