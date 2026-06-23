<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveTransaction extends Model
{
    use HasFactory;

    protected $fillable = ['agent_id', 'leave_id', 'change', 'balance_after', 'reason', 'performed_by'];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function leave()
    {
        return $this->belongsTo(Leave::class);
    }
}
