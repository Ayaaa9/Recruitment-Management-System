<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favoris extends Model
{
    use HasFactory;

    protected $table= "favoris";

    protected $fillable = [
        'user_id',
        'offer_id',
    ];


    public function user(){
        return $this->belongsTo("App\Models\User", "user_id");
    }

    public function offer(){
        return $this->belongsTo("App\Models\Offer", "offer_id");
    }

}
