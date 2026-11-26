<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the first admin account on a fresh database (e.g. a new production
 * server) so the panel can be reached without running the seeders.
 *
 * Runs only while the users table is empty and never touches existing
 * accounts. The password comes from ADMIN_SEED_PASSWORD (never committed);
 * in production a missing password fails the migration instead of silently
 * leaving the site without an admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('users')->exists()) {
            return;
        }

        $password = config('app.admin_seed_password');

        if (blank($password)) {
            if (app()->isProduction()) {
                throw new RuntimeException('ADMIN_SEED_PASSWORD is not set: add it to .env (then run config:cache) to create the first admin user.');
            }

            return;
        }

        DB::table('users')->insert([
            'name' => 'إدارة مفتاح الإبداع',
            'email' => config('app.admin_seed_email') ?: 'admin@creativity-keys.com',
            'password' => Hash::make($password),
            'role' => 'admin',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Data migration: rolling back keeps the account, deleting it could lock everyone out.
     */
    public function down(): void
    {
        //
    }
};
