<?php

namespace Database\Seeders;

use App\Models\User;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    static $seeders = [];

    public function run(): void
    {
        foreach (self::$seeders as $seeder) {
            $this->call($seeder);
        }
    }
}
