<?php

namespace Database\Seeders;

use App\Models\GlobalSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        GlobalSetting::current();
        $this->call(TemplateContentSeeder::class);
    }
}
