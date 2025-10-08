<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\UserRepositoryInterface;
use App\Interfaces\OfferRepositoryInterface;
use App\Interfaces\CandidateRepositoryInterface;
use Auth;

class StatsController extends Controller
{
    private UserRepositoryInterface $userRepository;
    private OfferRepositoryInterface $offerRepository;
    private CandidateRepositoryInterface $candidatRepository;

    public function __construct(UserRepositoryInterface $userRepository, OfferRepositoryInterface $offerRepository, CandidateRepositoryInterface $candidatRepository) 
    {
        $this->repository = $userRepository;
        $this->offer = $offerRepository;
        $this->candidat = $candidatRepository;
    }

    public function index(){

        $users = [
            "active" => $this->repository->query()->where(["verified" => true])->count(),
            "inactive" => $this->repository->query()->where(["verified" => false])->count(), 
            "all" => $this->repository->getAllUsers()->count()
        ];
        $partners = $this->repository->where(["type" => "admin"])->count();
        
        
        $user = Auth::user();
        $offers = $this->offer->getAllOffers(null, false)->count();
        $offer_partner = $this->offer->getAllOffers($user->id, false)->count();
        $offersPartnerPending = $this->offer->where(['published' => false, 'user_id' => $user->id])->count();
        $offersPending = $this->offer->where(['published' => false])->count();
        $candidates = $this->candidat->getAllCandidate()->count();
        

        return view("welcome", [
            "users" => $users,
            "partners" => $partners,
            "candidats" => $candidates,
            'offersPending' => $offersPending,
            'offers' => $offers,
            'offer_partner' => $offer_partner,
            'offersPartnerPending' => $offersPartnerPending,
            
        ]);
    }




}
