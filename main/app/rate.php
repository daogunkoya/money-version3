<?php

namespace App;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Webpatser\Uuid\Uuid;

class Rate extends Model
{
    //
    protected $primaryKey = 'id';

    protected $table = 'laravel_rates';

    protected $fillable = ['rate', 'user_id', 'currency_id', 'bou_rate', 'sold_rate'];


    // date serialization undo
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user()
    {
        return $this->belongsTo('App\User')->withDefault(function ($user) {
            $user->name = 'All';
        });
    }

    public static function todays_rate()
    {
        return Rate::orderBy('id', 'desc')->select('rate')->take(1)->first();
    }

    public function currency()
    {
        return $this->belongsTo('App\Currency', 'currency_id');
    }
}
