<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class SetupCommand extends Command
{
    protected $signature = 'scolarstica:setup';

    protected $description = 'Complete setup wizard for Scolarstica';

    public function handle()
    {
        $this->info('╔════════════════════════════════════════╗');
        $this->info('║     Welcome to Scolarstica Setup       ║');
        $this->info('║   School Management System for Africa  ║');
        $this->info('╚════════════════════════════════════════╝');
        $this->newLine();

        // Step 1: Check .env
        $this->info('📋 Step 1: Environment Configuration');
        if (!File::exists(base_path('.env'))) {
            if ($this->confirm('Create .env file from .env.example?')) {
                Artisan::call('--version');
                shell_exec('copy ' . base_path('.env.example') . ' ' . base_path('.env'));
                $this->info('✓ .env file created');
            } else {
                $this->warn('⚠ .env file required. Please create it manually.');
                return;
            }
        } else {
            $this->info('✓ .env file exists');
        }

        // Step 2: Generate Key
        $this->info('🔑 Step 2: Generating Application Key');
        if (!config('app.key') || config('app.key') === 'base64:') {
            Artisan::call('key:generate');
            $this->info('✓ Application key generated');
        } else {
            $this->info('✓ Application key already exists');
        }

        // Step 3: Database Configuration
        $this->info('🗄️  Step 3: Database Configuration');
        if ($this->confirm('Configure database now?')) {
            $host = $this->ask('Database Host', '127.0.0.1');
            $port = $this->ask('Database Port', '3306');
            $database = $this->ask('Database Name', 'scolarstica');
            $username = $this->ask('Database Username', 'root');
            $password = $this->secret('Database Password');

            $this->updateEnv([
                'DB_HOST' => $host,
                'DB_PORT' => $port,
                'DB_DATABASE' => $database,
                'DB_USERNAME' => $username,
                'DB_PASSWORD' => $password,
            ]);

            $this->info('✓ Database configuration updated');
        } else {
            $this->warn('⚠ Please update .env with database credentials');
        }

        // Step 4: Composer Dependencies
        $this->info('📦 Step 4: PHP Dependencies');
        if ($this->confirm('Install composer dependencies? (may take a minute)')) {
            shell_exec('composer install');
            $this->info('✓ Composer dependencies installed');
        }

        // Step 5: NPM Dependencies
        $this->info('📦 Step 5: JavaScript Dependencies');
        if ($this->confirm('Install npm dependencies?')) {
            shell_exec('npm install');
            $this->info('✓ NPM dependencies installed');
        }

        // Step 6: Run Migrations
        $this->info('📊 Step 6: Database Migrations');
        if ($this->confirm('Run database migrations? (creates tables)')) {
            Artisan::call('migrate', ['--force' => true]);
            $this->info('✓ Database migrations completed');
        }

        // Step 7: Seed Data
        $this->info('🌱 Step 7: Sample Data');
        if ($this->confirm('Seed sample data? (creates demo school & plans)')) {
            Artisan::call('db:seed', ['--force' => true]);
            $this->info('✓ Sample data seeded');
        }

        // Step 8: Build Assets
        $this->info('🎨 Step 8: Build Assets');
        if ($this->confirm('Build CSS and JavaScript assets? (npm run build)')) {
            shell_exec('npm run build');
            $this->info('✓ Assets built');
        }

        // Step 9: Storage Link
        $this->info('📁 Step 9: Storage Link');
        Artisan::call('storage:link');
        $this->info('✓ Storage link created');

        // Final Summary
        $this->newLine();
        $this->info('╔════════════════════════════════════════╗');
        $this->info('║      ✓ Setup Completed Successfully!   ║');
        $this->info('╚════════════════════════════════════════╝');
        $this->newLine();

        $this->line('<bg=blue;fg=white> Next Steps </>');
        $this->line('1. Start the development server:');
        $this->line('   <fg=green>php artisan serve</>');
        $this->newLine();
        $this->line('2. Visit in browser:');
        $this->line('   <fg=green>http://localhost:8000</>');
        $this->newLine();
        $this->line('3. Login with demo credentials:');
        $this->line('   Email: <fg=yellow>admin@demoschool.com</>');
        $this->line('   Password: <fg=yellow>password</>');
        $this->newLine();

        $this->line('For more help, see <fg=green>QUICKSTART.md</> or <fg=green>README.md</>');
        $this->newLine();
    }

    protected function updateEnv($values)
    {
        $envFile = base_path('.env');
        $envContent = File::get($envFile);

        foreach ($values as $key => $value) {
            $pattern = "/^" . preg_quote($key) . "=.*/m";
            $replacement = $key . '=' . (strpos($value, ' ') !== false ? '"' . $value . '"' : $value);
            $envContent = preg_replace($pattern, $replacement, $envContent);
        }

        File::put($envFile, $envContent);
    }
}
