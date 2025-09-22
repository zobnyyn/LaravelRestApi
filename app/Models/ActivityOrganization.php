<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ActivityOrganization extends Pivot
{
    protected $table = 'activity_organization';

    // Разрешаем автоматические timestamps
    public $timestamps = true;
}
