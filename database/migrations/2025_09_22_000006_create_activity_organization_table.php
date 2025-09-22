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
        Schema::create('activity_organization', function (Blueprint $table) {
            $table->unsignedBigInteger('activity_id');
            $table->unsignedBigInteger('organization_id');
            $table->timestamps();

            $table->primary(['activity_id', 'organization_id']);
            $table->index('activity_id');
            $table->index('organization_id');
        });

        try {
            $driver = env('DB_CONNECTION');
            if ($driver === 'mysql') {
                DB::statement("ALTER TABLE `activity_organization` ADD CONSTRAINT `fk_actorg_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities`(`id`) ON DELETE CASCADE");
                DB::statement("ALTER TABLE `activity_organization` ADD CONSTRAINT `fk_actorg_organization` FOREIGN KEY (`organization_id`) REFERENCES `organizations`(`id`) ON DELETE CASCADE");
            } elseif ($driver === 'pgsql') {
                DB::statement('ALTER TABLE activity_organization ADD CONSTRAINT fk_actorg_activity FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE');
                DB::statement('ALTER TABLE activity_organization ADD CONSTRAINT fk_actorg_organization FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE');
            }
        } catch (\Throwable $e) {
            // Ignore if DB driver doesn't support altering or constraint creation
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activity_organization');
    }
};

