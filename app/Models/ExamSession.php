<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ExamSession extends Model
{
    protected $guarded = [];

    public function questions() { return $this->hasMany(Question::class); }
    public function results() { return $this->hasMany(ExamResult::class); }
    public function examType() {
    return $this->belongsTo(ExamType::class);
}
}