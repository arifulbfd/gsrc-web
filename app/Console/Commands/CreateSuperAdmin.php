<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CreateSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-super-admin 
                            {--force : Force creation even if exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a super admin user from environment variables or defaults';

     public function handle()
    {
        $this->info('Starting super admin creation...');

        // Check if super admin already exists
        $existingSuperAdmin = User::where('role', 'super_admin')->first();

        if ($existingSuperAdmin && !$this->option('force')) {
            $this->warn('Super admin already exists!');
            $this->table(
                ['ID', 'Name', 'Email', 'Role', 'Active'],
                [[
                    $existingSuperAdmin->id,
                    $existingSuperAdmin->name,
                    $existingSuperAdmin->email,
                    $existingSuperAdmin->role,
                    $existingSuperAdmin->is_active ? 'Yes' : 'No'
                ]]
            );
            return Command::SUCCESS;
        }

        // Get credentials from environment or use defaults
        $superAdminData = $this->getSuperAdminData();

        // Validate required fields
        if (!$this->validateData($superAdminData)) {
            return Command::FAILURE;
        }

        try {
            // Update existing or create new
            if ($existingSuperAdmin && $this->option('force')) {
                $this->updateExistingAdmin($existingSuperAdmin, $superAdminData);
            } else {
                $this->createNewAdmin($superAdminData);
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('Failed to create/update super admin: ' . $e->getMessage());
            Log::error('Super admin creation failed', [
                'error' => $e->getMessage(),
                'data' => $superAdminData
            ]);
            return Command::FAILURE;
        }
    }

    /**
     * Get super admin data from environment or defaults
     */
    protected function getSuperAdminData(): array
    {
        return [
            'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
            'email' => env('SUPER_ADMIN_EMAIL', 'superadmin@example.com'),
            'password' => env('SUPER_ADMIN_PASSWORD', $this->generateRandomPassword()),
            'phone' => env('SUPER_ADMIN_PHONE', '+1234567890'),
            'role' => 'super_admin',
            'is_active' => true,
            'institute_name' => env('SUPER_ADMIN_INSTITUTE', 'System'),
            'job' => env('SUPER_ADMIN_JOB', 'System Administrator'),
        ];
    }

    /**
     * Generate a secure random password
     */
    protected function generateRandomPassword(): string
    {
        return 'Admin@' . bin2hex(random_bytes(4)) . rand(100, 999);
    }

    /**
     * Validate required data
     */
    protected function validateData(array $data): bool
    {
        if (empty($data['email'])) {
            $this->error('Email is required for super admin');
            return false;
        }

        if (empty($data['password'])) {
            $this->error('Password is required for super admin');
            return false;
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email format');
            return false;
        }

        return true;
    }

    /**
     * Create new super admin
     */
    protected function createNewAdmin(array $data): void
    {
        $superAdmin = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'],
            'role' => $data['role'],
            'is_active' => $data['is_active'],
            'institute_name' => $data['institute_name'],
            'job' => $data['job'],
        ]);

        $this->info('✅ Super admin created successfully!');
        $this->displayCredentials($superAdmin, $data['password']);
        $this->logCreation($superAdmin, 'created');
    }

    /**
     * Update existing super admin
     */
    protected function updateExistingAdmin(User $admin, array $data): void
    {
        $admin->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'],
            'is_active' => $data['is_active'],
            'institute_name' => $data['institute_name'],
            'job' => $data['job'],
        ]);

        $this->info('✅ Super admin updated successfully!');
        $this->displayCredentials($admin, $data['password']);
        $this->logCreation($admin, 'updated');
    }

    /**
     * Display credentials to user
     */
    protected function displayCredentials(User $admin, string $password): void
    {
        $this->newLine();
        $this->info('================================');
        $this->info('Super Admin Credentials:');
        $this->info('================================');
        $this->info('ID: ' . $admin->id);
        $this->info('Name: ' . $admin->name);
        $this->info('Email: ' . $admin->email);
        $this->info('Password: ' . $password);
        $this->info('Role: ' . $admin->role);
        $this->info('Active: ' . ($admin->is_active ? 'Yes' : 'No'));
        $this->info('================================');
        $this->newLine();
        $this->warn('⚠️  Please change the password immediately after first login!');
    }

    /**
     * Log the creation/update
     */
    protected function logCreation(User $admin, string $action): void
    {
        Log::info("Super admin {$action} via command", [
            'user_id' => $admin->id,
            'email' => $admin->email,
            'action' => $action,
            'timestamp' => now()->toDateTimeString(),
        ]);
    }
}
