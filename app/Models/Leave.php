<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id', 'start_date', 'end_date', 'type', 'status', 'reason',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
