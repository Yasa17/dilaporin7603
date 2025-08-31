<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documentation extends Model
{
    //

    protected $table = 'documentation';

    protected $fillable = ['image', 'sppd_id'];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class);
    }

}
