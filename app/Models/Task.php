<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'task';
    protected $primaryKey = 'id_tugas';

    protected $fillable = [
        'nama_tugas'
    ];

    // Relationship dengan Events
    public function events()
    {
        return $this->hasMany(Event::class, 'id_tugas', 'id_tugas');
    }
}
