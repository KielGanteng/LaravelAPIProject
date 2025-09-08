<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'id_perusahaan',
        'id_tugas'
    ];

    protected $casts = [
        'date' => 'date'
    ];

    // Relationship dengan Company
    public function company()
    {
        return $this->belongsTo(Company::class, 'id_perusahaan', 'id_perusahaan');
    }

    // Relationship dengan Task
    public function task()
    {
        return $this->belongsTo(Task::class, 'id_tugas', 'id_tugas');
    }
}