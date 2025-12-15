<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressBeritaAcara extends Model
{
    protected $fillable = [
        'berita_acara_id',
        'status',
        'keterangan',
        'created_by',
        'signature_path'
    ];

    public function beritaAcara()
    {
        return $this->belongsTo(BeritaAcara::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
