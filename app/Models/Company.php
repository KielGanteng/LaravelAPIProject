<?php
// app/Models/Company.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $table = 'company';
    
    // PENTING: Definisikan primary key yang benar
    protected $primaryKey = 'id_perusahaan';
    
    // Laravel secara default menggunakan timestamps, jadi tidak perlu $timestamps = true
    // Tapi jika sebelumnya diset false, pastikan dihapus atau diset true
    public $timestamps = true;
    
    protected $fillable = [
        'nama_perusahaan',
        'alamat_perusahaan'
    ];

    // Relasi dengan Events
    public function events()
    {
        return $this->hasMany(Event::class, 'id_perusahaan', 'id_perusahaan');
    }
}