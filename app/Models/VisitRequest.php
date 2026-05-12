<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_member_id',
        'patient_id',
        'visit_time',
        'status',
        'meeting_link',
        'notes',
        'rejection_reason',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'visit_time' => 'datetime',
        ];
    }

    public function familyMember()
    {
        return $this->belongsTo(User::class, 'family_member_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function videoRoom()
    {
        return $this->hasOne(VideoRoom::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}
