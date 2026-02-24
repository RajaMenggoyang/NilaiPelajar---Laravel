<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Nilai extends Model
{
    use LogsActivity;
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_name',
        'subject',
        'score',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
