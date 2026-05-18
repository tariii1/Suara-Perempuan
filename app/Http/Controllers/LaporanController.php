<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara manual agar Laravel tidak bingung
    protected $table = 'laporans';

    protected $fillable = [
        'title',       // Judul kasus / identitas kasus
        'category',    // Kategori tempat (misal: Tempat Kerja)
        'description', // Deskripsi kejadian
        'urgency',     // Tingkat urgensi (Rendah, Sedang, Tinggi)
        'status',      // Status (Pending, Proses, Selesai)
    ];
}   