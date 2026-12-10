<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImprovementPlan extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['actions' => 'array', 'week_start' => 'date']; }
}
