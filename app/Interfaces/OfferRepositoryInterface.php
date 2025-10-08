<?php

namespace App\Interfaces;

interface OfferRepositoryInterface 
{
    public function getAllOffers($userId, $isAdmin = false);
    public function getOfferById($offerId);
    public function getOfferUserAuth($offerId);
    public function deleteOffer($offerId);
    public function createOffer(array $offerDetails);
    public function updateOffer($offerId, array $newDetails);
    public function getLimit($limit = null);
    public function AllOffers();
    public function query();
    public function toggleFavorite($id, $userId);
    public function favorites($details);
    
}