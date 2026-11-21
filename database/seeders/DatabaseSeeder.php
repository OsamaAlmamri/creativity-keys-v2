<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed data is not user activity.
        ActivityLog::$enabled = false;

        $this->seedAdminUsers();

        $this->call([
            SettingSeeder::class,
            ServiceCategorySeeder::class,
            ServiceSeeder::class,
            GalleryItemSeeder::class,
            ReviewSeeder::class,
            ContactMessageSeeder::class,
            ArticleSeeder::class,
        ]);
    }

    /**
     * إنشاء حسابات الإدارة الأولية.
     *
     * محلياً تُستخدم كلمة مرور تجريبية، أما في الإنتاج فيجب ضبط ADMIN_SEED_PASSWORD
     * وإلا يتم تخطي إنشاء الحسابات. لا يتم أبداً استبدال كلمة مرور حساب موجود.
     */
    protected function seedAdminUsers(): void
    {
        $password = app()->environment('local', 'testing')
            ? 'password123'
            : config('app.admin_seed_password');

        if (blank($password)) {
            $this->command?->warn('ADMIN_SEED_PASSWORD is not set: skipping admin user creation.');

            return;
        }

        $accounts = [
            ['email' => 'admin@creativity-keys.com', 'name' => 'إدارة مفتاح الإبداع', 'role' => 'admin'],
            ['email' => 'manager@creativity-keys.com', 'name' => 'مشرف فرع جدة', 'role' => 'manager'],
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($password),
                    'role' => $account['role'],
                    'phone' => '0543075802',
                    'is_active' => true,
                ]
            );
        }
    }
}
