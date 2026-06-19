<?php

namespace Modules\User\Database\Seeder;

use Illuminate\Database\Seeder;
use Modules\User\Models\Colleague;
use Modules\User\Models\User;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $userFactory = User::factory()->make(
            ['status' => User::STATUS_ACTIVE]
        );

        $user = User::firstOrCreate(
            [
                'personal_code' => 1111,
            ],
            $userFactory->except('personal_code')
        );

        $user->colleague()->firstOrCreate(
            [],
            Colleague::factory()->make([
                'first_name' => "ادمین",
                'last_name' => "سامانه",
            ])->toArray()
        );

        $this->command->info("Added new user with personal_code: " . $user->personal_code);
    }
}
