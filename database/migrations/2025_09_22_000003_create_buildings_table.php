<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->string('address');
            // latitude/longitude — достаточная точность для большинства задач
            $table->double('latitude', 10, 7);
            $table->double('longitude', 10, 7);
            $table->timestamps();

            // composite index для ускорения диапазонных/фильтрующих запросов по координатам
            $table->index(['latitude', 'longitude'], 'idx_lat_lng');
            // индекс по адресу для быстрых поисков по строке
            $table->index('address');
        });

        // Попытка добавить вычисляемую колонку POINT и SPATIAL индекс для MySQL — безопасно в try/catch
        try {
            $driver = env('DB_CONNECTION');
            if ($driver === 'mysql') {
                // Создаём колонку location (POINT) как STORED generated column и spatial индекс
                DB::statement("
                    ALTER TABLE `buildings`
                    ADD COLUMN `location` POINT GENERATED ALWAYS AS (ST_GeomFromText(CONCAT('POINT(', `longitude`, ' ', `latitude`, ')'))) STORED,
                    ADD SPATIAL INDEX `idx_location` (`location`)
                ");
            }
        } catch (\Throwable $e) {
            // Не критично — оставляем только индексы по latitude/longitude
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buildings');
    }
};

