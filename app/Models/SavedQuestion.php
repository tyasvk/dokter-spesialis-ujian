<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedQuestion extends Model
{
    protected $guarded = [];

    public function user() { return $this->belongsTo(User::class); }
    public function question() { return $this->belongsTo(Question::class); }
}