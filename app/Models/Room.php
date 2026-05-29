<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'CategoryID', // Pastikan casing sesuai dengan migrasi
        'nameroom',
        'Deskripsi',  // Pastikan casing sesuai dengan migrasi
        'kondisi',
        'status',
    ];

    /**
     * Get the category that owns the room.
     */
    public function category()
    {
        // Sesuaikan 'CategoryID' jika nama foreign key Anda berbeda di tabel rooms
        return $this->belongsTo(Category::class, 'CategoryID');
    }
}
