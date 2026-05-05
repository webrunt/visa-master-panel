<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerMetric extends Model
{
    protected $fillable = [
        'partner_id', 'total_applications', 'approved_applications', 'pending_applications', 'recorded_at'
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }
}
