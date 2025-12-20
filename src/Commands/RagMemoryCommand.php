<?php

declare(strict_types=1);

namespace Akira\RagMemory\Commands;

use Illuminate\Console\Command;

final class RagMemoryCommand extends Command
{
    public $signature = 'laravel-rag-memory';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
