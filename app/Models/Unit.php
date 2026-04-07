<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'short_name',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
