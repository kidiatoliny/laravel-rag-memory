<?php

declare(strict_types=1);

use Akira\RagMemory\RagMemory;

it('can instantiate RagMemory', function (): void {
    $instance = resolve(RagMemory::class);

    expect($instance)->toBeInstanceOf(RagMemory::class);
});
