<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    // Pastikan start_time dan end_time ada di sini
    protected $fillable = [
        'user_id',
        'exam_session_id',
        'score',
        'start_time', // <--- Tambahkan ini
        'end_time',   // <--- Tambahkan ini
        'total_questions', // <--- Tambahkan
    'correct_answers', // <--- Tambahkan
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function examSession()
    {
        return $this->belongsTo(ExamSession::class);
    }
    
    public function answers()
    {
        return $this->hasMany(ExamAnswer::class);
    }
}