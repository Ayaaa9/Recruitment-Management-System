<?php

namespace App\Repositories;

use App\Interfaces\OfferRepositoryInterface;
use App\Models\Offer;
use App\Models\User;
use App\Models\Favoris;
use App\Models\Log;
use App\Models\Category;
use App\Models\Organization;
use Carbon\Carbon;
use DB;
use Auth;


class OfferRepository implements OfferRepositoryInterface 
{
    public function getAllOffers($userId = null, $isAdmin = false) 
    {
        if($isAdmin  || !$userId){
            return Offer::orderBy("created_at", "DESC")->get();
        }
        return Offer::orderBy("created_at", "DESC")->where("user_id", $userId)->get();
    }

    public function AllOffers() 
    {
        return Offer::orderBy("created_at", "DESC")->where("published", true)->get();
    }

    public function getOfferById($offerId) 
    {
        return Offer::findOrFail($offerId);
    }
    public function getOfferUserAuth($offerId) 
    {
        $user = Auth::user();   
        return Offer::with(["brand", "category"])->find($offerId);
    }

    public function deleteOffer($offerId) 
    {
        return Offer::destroy($offerId);
    }

    public function createOffer(array $offerDetails) 
    {
        return Offer::create($offerDetails);
    }

    public function updateOffer($offerId, array $newDetails) 
    {
        return Offer::whereId($offerId)->update($newDetails);
    }

    public function where($details) 
    {
        return Offer::where($details)->get();
    }

    public function getLimit($limit = null) 
    {
        return Offer::orderBy("created_at", "DESC")->where("published", true)->limit($limit)->get();
    }

    public function query() 
    {
        return Offer::query();
    }

    public function toggleFavorite($id, $userId){
        
        $data = ["user_id" => $userId, "offer_id" => $id];
        $favoris = Favoris::where($data)->first();
        
        if ($favoris) {
            $favoris->delete();
        } else {
            $favoris = Favoris::create($data);
        }
        return $favoris;
    }


    public function favorites($userDetails){
        $favorisIds = Favoris::where($userDetails)->get()->map(function($favoris){
            return $favoris->offer_id;
        });
        return Offer::whereIn("id", $favorisIds)->orderBy('created_at', 'DESC')->with(["brand", "category"])->get();
    }

    

}