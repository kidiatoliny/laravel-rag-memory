<?php

namespace Akira\RagMemory\Commands;

use Illuminate\Console\Command;

class RagMemoryCommand extends Command
{
    public $signature = 'laravel-rag-memory';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
