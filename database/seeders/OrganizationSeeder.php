<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organization;
use App\Models\Building;
use App\Models\Activity;
use Illuminate\Support\Arr;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $buildings = Building::pluck('id')->toArray();
        $activities = Activity::pluck('id')->toArray();

        if (empty($buildings) || empty($activities)) {
            // Нечего связать
            return;
        }

        $orgs = [
            ['name' => 'ООО Ромашка'],
            ['name' => 'ЗАО Продукты'],
            ['name' => 'ИП Иванов'],
            ['name' => 'Торговый Дом Восток'],
            ['name' => 'Сервис Плюс'],
            ['name' => 'IT Solutions'],
            ['name' => 'Молочный завод'],
            ['name' => 'Мясокомбинат'],
            ['name' => 'Розничная сеть'],
            ['name' => 'Производственная компания'],
        ];

        foreach ($orgs as $i => $data) {
            $buildingId = Arr::random($buildings);
            $organization = Organization::create(array_merge($data, ['building_id' => $buildingId]));

            // Присоединяем 1-3 случайных видов деятельности
            $count = rand(1, min(3, count($activities)));
            $attach = Arr::random($activities, $count);
            if (! is_array($attach)) {
                $attach = [$attach];
            }
            $organization->activities()->attach($attach);
        }
    }
}

