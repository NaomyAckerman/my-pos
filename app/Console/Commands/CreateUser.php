<?php

namespace App\Console\Commands;

use App\Enums\Status;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class CreateUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create new user via CLI';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Create New User ===');

        // Input dasar
        $name = $this->ask('Nama');
        $email = $this->ask('Email');
        $password = $this->secret('Password');

        // Ambil role dari database
        $roles = Role::pluck('name')->toArray();

        if (empty($roles)) {
            $this->error('Role belum tersedia. Silakan buat role terlebih dahulu.');
            return Command::FAILURE;
        }

        // Pilih role
        $role = $this->choice('Pilih Role', $roles);

        // Simpan user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_active' => Status::ACTIVE->value,
        ]);

        // Assign role (Spatie)
        $user->assignRole($role);

        $all_permission = Permission::all();
        Role::where('name', $role)->first()->syncPermissions($all_permission);

        $this->info('User berhasil dibuat!');
        $this->line("Nama  : {$user->name}");
        $this->line("Email : {$user->email}");
        $this->line("Role  : {$role}");


        return Command::SUCCESS;

    }
}
