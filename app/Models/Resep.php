<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';

    protected $fillable = [
        'user_id','nama','kategori','waktu_masak',
        'tingkat_kesulitan','porsi','isi_resep'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}