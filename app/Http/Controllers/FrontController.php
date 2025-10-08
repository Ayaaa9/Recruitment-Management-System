<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\OfferRepositoryInterface;
use Auth;
use Str;
use Validator;
use Hash;

class FrontController extends Controller
{

    private OfferRepositoryInterface $offerRepository;

    public function __construct(OfferRepositoryInterface $offerRepository) 
    {
        $this->offerRepository = $offerRepository;
    }

    public function index(){

       	$offers = $this->offerRepository->getLimit(6);
        return view("front.index", compact('offers'));
    }
    public function listoffer(){
        $offers = $this->offerRepository->AllOffers();  
        return view("front.offer.list",  compact('offers'));
    }
    
    public function detailOffer($id){
        $offer = $this->offerRepository->getOfferById($id);  
        return view("front.offer.detail",  compact('offer'));
    }
    public function settings(){
        $currentUser = Auth::user();
        $levels = ["Paramètres globaux"];
        return view("auth.settings", ['levels' => $levels, 'user' => $currentUser]);
    }

    public function storeSettings(Request $request){
        
        $validator = $request->validate([
            'email' => 'required|email',
            'password' => 'confirmed',
        ]);
        
        $data = $request->except(['_token', 'password' , 'password_confirmation']);
        
        $user = Auth::user();

        // Transfer the cover to uploads
        if ($request->hasFile('brand')) {
            $brand = $request->file('brand');
            $fileName = time().'.'.$brand->extension();
            $data['brand'] = $fileName;
            $brand->storeAs('uploads/', $fileName, 'azure');
            // To do remove old upload
        }

        if($request->filled('password')){
            $data["password"] = bcrypt($request->password);
        }
        $user->update($data);
        return redirect()->back()->with('message', 'Paramètres mis à jour avec succès');

    }

    



}
