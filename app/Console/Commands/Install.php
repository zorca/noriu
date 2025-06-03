<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class Install extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting database migrations...');
        Artisan::call('migrate:fresh --force');

        $this->info('Starting database seeding...');
        User::factory()->create([
            'name' => 'root',
            'email' => 'root@noriukalbeti.lt',
            'password' => Hash::make('zSoxsKllQkujPwWylGPnzAoLEocmmFbQ'),
        ]);
    }
}
