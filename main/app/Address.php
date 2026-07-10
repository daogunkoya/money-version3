<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Address extends Model
{
    use HasFactory;

    protected $table = 'laravel_addresses';

    protected $fillable = [
        'postcode', 'town', 'county', 'country', 'address', 'user_id',
    ];

    public function agentcustomer()
    {
        return $this->hasOne('App\AgentCustomer');
    }
}
