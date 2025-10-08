<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Auth;
use Storage;
use Carbon\Carbon;
use App\Models\User;


class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'about_us',
        'owner_id'
    ];

    public function offers(){
        return $this->hasMany("App\Models\Offer", "organization_id");
    }

}
