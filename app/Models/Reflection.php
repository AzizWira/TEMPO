<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reflection extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['week_start' => 'date']; }
    public function user() { return $this->belongsTo(User::class); }
}
