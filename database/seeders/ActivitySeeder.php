<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Корень: Еда
        $food = Activity::create(['name' => 'Еда']);

        $meat = Activity::create(['name' => 'Мясная продукция', 'parent_id' => $food->id]);
        Activity::create(['name' => 'Говядина', 'parent_id' => $meat->id]);
        Activity::create(['name' => 'Свинина', 'parent_id' => $meat->id]);

        $dairy = Activity::create(['name' => 'Молочная продукция', 'parent_id' => $food->id]);
        Activity::create(['name' => 'Молоко', 'parent_id' => $dairy->id]);
        Activity::create(['name' => 'Сыры', 'parent_id' => $dairy->id]);

        Activity::create(['name' => 'Хлебобулочные изделия', 'parent_id' => $food->id]);

        // Корень: Услуги
        $services = Activity::create(['name' => 'Услуги']);
        Activity::create(['name' => 'Уборка', 'parent_id' => $services->id]);
        Activity::create(['name' => 'Консалтинг', 'parent_id' => $services->id]);

        // Корень: IT
        $it = Activity::create(['name' => 'IT']);
        $software = Activity::create(['name' => 'Разработка ПО', 'parent_id' => $it->id]);
        Activity::create(['name' => 'Веб-разработка', 'parent_id' => $software->id]);
        Activity::create(['name' => 'Мобильная разработка', 'parent_id' => $software->id]);

        $hardware = Activity::create(['name' => 'Аппаратное обеспечение', 'parent_id' => $it->id]);
        Activity::create(['name' => 'Серверы', 'parent_id' => $hardware->id]);

        // Дополнительные корни
        Activity::create(['name' => 'Розница']);
        Activity::create(['name' => 'Производство']);
    }
}

