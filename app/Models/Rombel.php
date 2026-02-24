<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    use LogsActivity;
    use HasFactory;

    protected $fillable = [
        'name',
        'wali_kelas',
        'jurusan',
        'tingkat',
    ];

    public function students()
    {
        return $this->hasMany(User::class, 'kelas', 'name');
    }
}
