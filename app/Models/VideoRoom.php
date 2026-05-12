<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_name',
        'doctor_id',
        'family_id',
        'visit_request_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function family()
    {
        return $this->belongsTo(User::class, 'family_id');
    }

    public function visitRequest()
    {
        return $this->belongsTo(VisitRequest::class);
    }
}
