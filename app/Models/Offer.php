<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Auth;
use Carbon\Carbon;
use Storage;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'caption',
        'content',
        'published',
        'photo',
        'candidate_id',
        'user_id',
        'category_id',
        'address',
        'cities',
        "organization_id"
    ];
 
    public function brand(){
        return $this->belongsTo("App\Models\Organization", "organization_id");
    }    
    public function category(){
        return $this->belongsTo("App\Models\Category", "category_id");
    }

    public function favorites(){
        return $this->hasMany('App\Models\Favoris', "offer_id");
    }

}
