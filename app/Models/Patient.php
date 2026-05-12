<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'icu_room',
        'condition',
        'status',
        'doctor_id',
        'family_member_id',
        'admission_date',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
        ];
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function familyMember()
    {
        return $this->belongsTo(User::class, 'family_member_id');
    }

    public function visitRequests()
    {
        return $this->hasMany(VisitRequest::class);
    }
}
