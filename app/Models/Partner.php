<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'name', 'domain', 'api_url', 'master_api_key', 'status', 'billing_plan'
    ];

    public function metrics()
    {
        return $this->hasMany(PartnerMetric::class);
    }
}
