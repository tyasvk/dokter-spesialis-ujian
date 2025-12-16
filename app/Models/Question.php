<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Question extends Model
{
    protected $guarded = [];

    // Helper untuk mendapatkan URL gambar lengkap
    public function getImageUrlAttribute()
    {
        return $this->image_path 
            ? Storage::url($this->image_path) 
            : null;
    }

    public function examSession()
{
    return $this->belongsTo(ExamSession::class);
}
}