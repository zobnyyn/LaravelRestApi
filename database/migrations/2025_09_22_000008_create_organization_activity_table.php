<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateOrganizationActivityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
            // Если уже есть pivot-таблица с любым из имён, не создаём дубликат
            if (Schema::hasTable('activity_organization') || Schema::hasTable('organization_activity')) {
                return;
            }

            Schema::create('organization_activity', function (Blueprint $table) {
                $table->unsignedBigInteger('organization_id');
                $table->unsignedBigInteger('activity_id');
                $table->timestamps();

                $table->primary(['organization_id', 'activity_id']);
                $table->index('organization_id');
                $table->index('activity_id');
            });

            try {
                $driver = env('DB_CONNECTION');
                if ($driver === 'mysql') {
                    DB::statement("ALTER TABLE `organization_activity` ADD CONSTRAINT `fk_orgact_organization` FOREIGN KEY (`organization_id`) REFERENCES `organizations`(`id`) ON DELETE CASCADE");
                    DB::statement("ALTER TABLE `organization_activity` ADD CONSTRAINT `fk_orgact_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities`(`id`) ON DELETE CASCADE");
                } elseif ($driver === 'pgsql') {
                    DB::statement('ALTER TABLE organization_activity ADD CONSTRAINT fk_orgact_organization FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE');
                    DB::statement('ALTER TABLE organization_activity ADD CONSTRAINT fk_orgact_activity FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE');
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
        Schema::dropIfExists('organization_activity');
    }
}
