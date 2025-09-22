<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Phone;
use App\Models\Organization;

class PhoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $orgIds = Organization::pluck('id')->toArray();

        if (empty($orgIds)) {
            return;
        }

        foreach ($orgIds as $orgId) {
            // создаём 1-3 телефонов на организацию
            $count = rand(1, 3);
            for ($i = 0; $i < $count; $i++) {
                // Генерируем тестовый номер: +7 (XXX) XXX-XX-XX
                $num = sprintf('+7 (%03d) %03d-%02d-%02d', rand(900, 999), rand(100, 999), rand(10, 99), rand(10, 99));
                Phone::create([
                    'number' => $num,
                    'organization_id' => $orgId,
                ]);
            }
        }
    }
}

