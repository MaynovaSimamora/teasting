<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    public $timestamps = false;
    protected $fillable = ['student_id', 'content_id', 'is_completed', 'completed_at'];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function content()
    {
        return $this->belongsTo(Content::class);
    }
}
