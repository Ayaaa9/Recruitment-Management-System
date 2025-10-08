<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'phone',
        'experience',
        'study',
        'language',
        'start',
        'user_id',
        'tjm',
        'duration',
        'fin',
        'offer_id',
        'created_at',
        'updated_at',
        'assignment_date',
        'year_experience',
        'validate',
        'status',
        'city',
        'current_position',
        'study_level'
    ];
    public function user(){
        return $this->belongsTo("App\Models\User", "user_id");
    }

    public function offer(){
        return $this->belongsTo("App\Models\Offer", "offer_id");
    }
    public function skill() {
        return $this->belongsToMany('App\Models\Skill', 'candidate_skill')
            ->withPivot('candidate_id', 'skill_id');
    }

}
