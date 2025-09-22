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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // self-referential parent
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedTinyInteger('level')->default(1);
            $table->timestamps();

            $table->index('parent_id');
            $table->index('level');
        });

        // Попытка добавить FK и CHECK constraint для поддерживаемых СУБД
        try {
            $driver = env('DB_CONNECTION');

            if ($driver === 'mysql') {
                // foreign key with ON DELETE SET NULL
                DB::statement("ALTER TABLE `activities` ADD CONSTRAINT `fk_activities_parent` FOREIGN KEY (`parent_id`) REFERENCES `activities`(`id`) ON DELETE SET NULL");
                // check level between 1 and 3
                DB::statement("ALTER TABLE `activities` ADD CONSTRAINT `chk_activities_level` CHECK (`level` >= 1 AND `level` <= 3)");
            } elseif ($driver === 'pgsql') {
                DB::statement('ALTER TABLE activities ADD CONSTRAINT fk_activities_parent FOREIGN KEY (parent_id) REFERENCES activities(id) ON DELETE SET NULL');
                DB::statement('ALTER TABLE activities ADD CONSTRAINT chk_activities_level CHECK (level >= 1 AND level <= 3)');
            }
        } catch (\Throwable $e) {
            // Игнорируем: не критично для работы — в коде есть проверка глубины
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activities');
    }
};

