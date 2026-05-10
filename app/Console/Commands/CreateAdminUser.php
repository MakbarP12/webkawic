<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create {--email= : Admin email} {--password= : Admin password} {--name= : Admin name}';
    protected $description = 'Create a new admin user';

    public function handle()
    {
        $email = $this->option('email') ?? $this->ask('Enter admin email');
        $password = $this->option('password') ?? $this->secret('Enter admin password');
        $name = $this->option('name') ?? $this->ask('Enter admin name');

        if (User::where('email', $email)->exists()) {
            $this->error("User with email {$email} already exists!");
            return 1;
        }

        try {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]);

            $this->info("Admin user created successfully!");
            $this->line("Email: {$user->email}");
            $this->line("Name: {$user->name}");
            $this->line("Role: {$user->role}");

            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to create admin user: " . $e->getMessage());
            return 1;
        }
    }
}
