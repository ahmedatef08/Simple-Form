<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    protected $table = 'ideas';
    protected $guarded = [];

    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
