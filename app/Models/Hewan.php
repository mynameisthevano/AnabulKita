<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',    // ID Pemilik
        'nama', 
        'jenis', 
        'kelamin',    // BARU: Jantan/Betina
        'umur', 
        'vaksin',     // BARU: Sudah/Belum
        'steril',     // BARU: Sudah/Belum
        'deskripsi', 
        'no_hp', 
        'foto'
    ];

    // --- RELASI KE USER ---
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}