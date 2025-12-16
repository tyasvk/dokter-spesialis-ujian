<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseLog extends Model
{
    protected $guarded = [];
    
    // Cast date agar otomatis jadi Carbon object
    protected $casts = [
        'case_date' => 'date',
    ];

    public function user() { return $this->belongsTo(User::class); }
}