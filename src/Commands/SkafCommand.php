<?php

namespace Primapwd\Skaf\Commands;

use Illuminate\Console\Command;

class SkafCommand extends Command
{
    public $signature = 'skaf';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
