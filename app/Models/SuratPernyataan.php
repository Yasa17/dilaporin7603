<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratPernyataan extends Model
{
    //
    protected $table = 'surat_pernyataan';


    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, "user_id");
    }

    public function sppd()
    {
        return $this->hasOne(Sppd::class, "surat_pernyataan_id");
    }

}
