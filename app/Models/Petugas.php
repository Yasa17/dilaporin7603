<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'petugas';

    public function sppd()
    {
        return $this->belongsTo(Sppd::class);
    }
}
