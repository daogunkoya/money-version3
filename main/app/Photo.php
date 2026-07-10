<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    //
    protected $table = 'laravel_photos';

    protected $fillable = [
        'identity_proof',
        'address_proof',

    ];
}
