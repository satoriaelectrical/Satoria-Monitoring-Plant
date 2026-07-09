<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class scheduleAtSeconds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedule:seconds';

    protected $description = 'Handle the execution of scheduled tasks every second.';

    public function handle()
    {
        while (true) {
            $this->call('schedule:run');

            sleep(1);
        }
    }
}
