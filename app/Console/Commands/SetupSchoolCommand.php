<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SetupSchoolCommand extends Command
{
    protected $signature = 'school:setup {--name=Demo\ School} {--email=admin@school.com}';
    protected $description = 'Setup a new school in the system';

    public function handle()
    {
        $this->info('Setting up School Management System...');

        // Check if database is set up
        try {
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            $this->error('Database connection failed. Please configure your database in .env');
            return 1;
        }

        // Run migrations
        $this->info('Running migrations...');
        $this->call('migrate', ['--force' => true]);

        // Run seeders
        $this->info('Seeding initial data...');
        $this->call('db:seed');

        // Build frontend assets
        $this->info('Building frontend assets...');
        $this->call('npm', ['install']);
        $this->call('npm', ['run', 'build']);

        $this->info('✓ School Management System setup complete!');
        $this->info('');
        $this->info('Login with:');
        $this->info('  Email: admin@demoschool.com');
        $this->info('  Password: password');
        $this->info('');
        $this->info('Visit: http://localhost:8000/login');

        return 0;
    }
}
