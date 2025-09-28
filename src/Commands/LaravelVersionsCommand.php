<?php

namespace act-training\LaravelVersions\Commands;

use Illuminate\Console\Command;

class LaravelVersionsCommand extends Command
{
    public $signature = 'laravel-versions';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
