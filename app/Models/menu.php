<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class menu extends Model
{
    use SoftDeletes;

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
