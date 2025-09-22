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
        Schema::create('phones', function (Blueprint $table) {
            $table->id();
            $table->string('number');
            $table->unsignedBigInteger('organization_id');
            $table->timestamps();

            $table->index('organization_id');
            $table->index('number');
        });

        // Попытка добавить FK-констрейнт для поддерживаемых драйверов
        try {
            $driver = env('DB_CONNECTION');
            if ($driver === 'mysql') {
                DB::statement("ALTER TABLE `phones` ADD CONSTRAINT `fk_phones_organization` FOREIGN KEY (`organization_id`) REFERENCES `organizations`(`id`) ON DELETE CASCADE");
            } elseif ($driver === 'pgsql') {
                DB::statement('ALTER TABLE phones ADD CONSTRAINT fk_phones_organization FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE');
            }
        } catch (\Throwable $e) {
            // Ignore if DB doesn't support it
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('phones');
    }
};

