<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \Spatie\Activitylog\Models\Activity as ActivityLog;

class Activity extends ActivityLog
{
    use HasFactory, HasUuids;
}
