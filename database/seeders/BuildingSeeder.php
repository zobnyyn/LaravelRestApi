<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Building;

class BuildingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $items = [
            ['address' => 'Red Square, Moscow, Russia', 'latitude' => 55.7539, 'longitude' => 37.6208],
            ['address' => 'Kremlin, Moscow, Russia', 'latitude' => 55.7520, 'longitude' => 37.6175],
            ['address' => 'Saint Petersburg, Palace Square', 'latitude' => 59.9398, 'longitude' => 30.3146],
            ['address' => 'Novosibirsk, Kirova St', 'latitude' => 55.0415, 'longitude' => 82.9346],
            ['address' => 'Yekaterinburg, Vaynera St', 'latitude' => 56.8389, 'longitude' => 60.6057],
            ['address' => 'Kazan, Bauman St', 'latitude' => 55.7903, 'longitude' => 49.1347],
            ['address' => 'Sochi, Kurortny Prospekt', 'latitude' => 43.5855, 'longitude' => 39.7231],
            ['address' => 'Vladivostok, Svetlanskaya St', 'latitude' => 43.1155, 'longitude' => 131.8855],
            ['address' => 'Kaliningrad, Leninskiy Prospekt', 'latitude' => 54.7104, 'longitude' => 20.4522],
            ['address' => 'Samara, Kirova St', 'latitude' => 53.1959, 'longitude' => 50.1005],
        ];

        foreach ($items as $item) {
            Building::create($item);
        }
    }
}

