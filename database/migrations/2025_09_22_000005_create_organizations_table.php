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
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('building_id')->nullable();
            $table->timestamps();

            $table->index('building_id');
            $table->index('name');
        });

        try {
            $driver = env('DB_CONNECTION');
            if ($driver === 'mysql') {
                DB::statement("ALTER TABLE `organizations` ADD CONSTRAINT `fk_organizations_building` FOREIGN KEY (`building_id`) REFERENCES `buildings`(`id`) ON DELETE SET NULL");
            } elseif ($driver === 'pgsql') {
                DB::statement('ALTER TABLE organizations ADD CONSTRAINT fk_organizations_building FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE SET NULL');
            }
        } catch (\Throwable $e) {
            // Ignore if DB does not support altering or driver differs
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('organizations');
    }
};

