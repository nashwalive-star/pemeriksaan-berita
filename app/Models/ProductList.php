<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductList extends Model
{
    //

    protected $fillable = [
        'name',
        'quantity',
        'condition',
        'berita_acara_id'
    ];

    public function beritaAcara()
    {
        return $this->belongsTo(BeritaAcara::class);
    }



}
