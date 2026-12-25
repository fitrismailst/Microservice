<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalLog extends Model
{
    protected $connection = 'mysql_log';

    protected $fillable = [
        'proposal_id',
        'actor_id',
        'tahap',
        'aksi',
        'catatan',
    ];

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    public function actor()
    {
        return $this->belongsTo(StaffRole::class, 'actor_id');
    }
}
