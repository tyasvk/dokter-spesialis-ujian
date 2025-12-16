<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Material extends Model
{
    protected $guarded = [];

    // Helper URL
    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    public function getCoverUrlAttribute()
    {
        return $this->cover_path 
            ? Storage::url($this->cover_path) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->title) . '&background=random&size=200'; // Default jika tidak ada cover
    }
}