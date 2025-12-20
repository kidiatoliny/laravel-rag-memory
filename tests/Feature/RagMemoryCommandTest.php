<?php

declare(strict_types=1);

it('runs the rag-memory command', function (): void {
    $this->artisan('laravel-rag-memory')
        ->expectsOutput('All done')
        ->assertExitCode(0);
});
