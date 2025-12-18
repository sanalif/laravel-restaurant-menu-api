<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class menu extends Model
{
    protected $fillable = [
        'restoran_id',
        'nama',
        'harga',
        'jumlah'
    ];

    public function restoran()
    {
        return $this->belongsTo(Restoran::class);
    }

}
