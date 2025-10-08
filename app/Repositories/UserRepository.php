<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use App\Models\Log;
use App\Models\Offer;
use Auth;

class UserRepository implements UserRepositoryInterface 
{
    public function getAllUsers() 
    {
        return User::where("type", "user")->orderBy("created_at", "DESC")->get();
    }
    public function getUserById($userId) 
    {
        return User::findOrFail($userId);
    }
    public function deleteUser($userId) 
    {
        return User::destroy($userId);
    }

    public function createUser(array $userDetailes) 
    {
        return User::create($userDetailes);
    }

    public function updateUser($userId, array $newDetails) 
    {
        return User::whereId($userId)->update($newDetails);
    }

    public function where($details)
    {
        return User::where($details)->orderBy("created_at", "DESC")->get();
    }

    public function query() 
    {
        return User::query();
    }


    public function myOffers()
    {
        if (in_array(Auth::user()->type, ["admin", "super_admin"])) {
            return Offer::all();
        } else {
            return Offer::whereHas("brand", function($query){
                return $query->where('owner_id',  Auth::user()->id);
            })->get();
        }
    }


}