<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class BeritaAcara extends Model
{

    use HasFactory;

    protected $table = 'berita_acara';

    protected $fillable = [
        'nomor_berita_acara',
        'nomor_kontrak',
        'nama_pekerjaan',
        'nominal_pembayaran',
        'keterangan',
        'tanggal_penyelesaian',
        'status',
        'jenis',
        'created_by',
    ];



    protected static function booted()
    {
        static::creating(function ($model) {


            if (empty($model->nomor_berita_acara)) {
                do {
                    $random = random_int(10000, 99999);
                    $nomorBap = "BAPB-{$random}";
                } while (self::where('nomor_berita_acara', $nomorBap)->exists());

                $model->nomor_berita_acara = $nomorBap;
            }


            if (empty($model->nomor_kontrak)) {

                $date = Carbon::parse(now());

                $yearMonth = $date->format('ym');

                $lastContract = self::where('nomor_kontrak', 'like', $yearMonth . '%')
                    ->orderBy('nomor_kontrak', 'desc')
                    ->first();

                if ($lastContract) {
                    $lastNumber = (int) substr($lastContract->nomor_kontrak, 4);
                    $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
                } else {
                    $nextNumber = '00001';
                }

                $model->nomor_kontrak = $yearMonth . $nextNumber;
            }
        });
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function progresses()
    {
        return $this->hasMany(ProgressBeritaAcara::class);
    }


    public function productLists()
    {
        return $this->hasMany(ProductList::class);
    }


}
