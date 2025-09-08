<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = "tasks";
    
    // Primary key custom jika menggunakan id_tugas
    protected $primaryKey = 'id_tugas';
    
    protected $fillable = [
        'nama_tugas',
        'deskripsi',
        'deadline',
        'status',
        'id_perusahaan',
        'user_identifier'
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    /**
     * Relasi dengan Company (Many to One)
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'id_perusahaan', 'id_perusahaan');
    }

    /**
     * Relasi dengan Event (One to Many)
     */
    public function events()
    {
        return $this->hasMany(Event::class, 'id_tugas', 'id_tugas');
    }

    /**
     * Scope untuk filter berdasarkan user identifier
     */
    public function scopeForUser($query, $userIdentifier)
    {
        return $query->where('user_identifier', $userIdentifier);
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter berdasarkan deadline
     */
    public function scopeDeadlineBefore($query, $date)
    {
        return $query->where('deadline', '<=', $date);
    }

    /**
     * Get events yang terkait dengan task ini
     */
    public function getTaskEvents()
    {
        return $this->events()->get();
    }

    /**
     * Check apakah task sudah overdue
     */
    public function isOverdue()
    {
        return $this->deadline && $this->deadline->isPast() && $this->status !== 'completed';
    }
}