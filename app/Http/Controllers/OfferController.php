<?php

namespace App\Http\Controllers;

use App\Interfaces\OrganizationRepositoryInterface;
use Illuminate\Http\Request;
use App\Interfaces\OfferRepositoryInterface;
use App\Interfaces\CategoryRepositoryInterface;
use Auth;
use App\DataTables\OffersDataTable;
use Storage;
use Excel;
use Arr;


class OfferController extends Controller
{
    private OfferRepositoryInterface $offerRepository;

    public function __construct(OfferRepositoryInterface $offerRepository, CategoryRepositoryInterface $categoryRepository, OrganizationRepositoryInterface $organizationRepository) 
    {
        $this->repository = $offerRepository;
        $this->category = $categoryRepository;
        $this->organizations = $organizationRepository;
    }

    public function index(OffersDataTable $dataTable){

        $categories = $this->category->getAllCategories();

        return $dataTable->render("admin.offers.list", ['categories' => $categories]);
    }

    public function deleteOffer($id){

        $deleted = $this->repository->deleteOffer($id);

        if($deleted){
            return redirect()->back()->with("message", "Offre supprimée");
        }

        return redirect()->back()->with("error", "Offre ne peut pas être supprimée");
    }

    public function create(Request $request){

        if($request->isMethod("get"))
            return view("admin.offers.create", [
                "categories" => $this->category->getAllCategories(),
                "organizations" => $this->organizations->getAllOrganizations()
            ]);

        $validated = $request->validate([
            'photo' => 'required',
            'caption' => 'required',
            'category_id' => 'required',
        ], $messages = [
            'category_id.required' => 'La catégorie est requise',
            'required' => 'Le champ :attribute est requis.',
            'photo.required' => 'La photo de couverture est requise',
        ]);



        if($validated){

            $data = $request->except("_token");
            $data["user_id"] = Auth::user()->id;
            
            if(!$request->has("organization_id")){
                $data["organization_id"] = Auth::user()->organization ?  Auth::user()->organization->id : null;
            }

            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $fileName = $photo->getClientOriginalName();
                $data['photo'] = 'uploads/offers/' . $fileName;
                $photo->move(public_path('uploads/offers'), $fileName);
            }

            

            $created = $this->repository->createOffer($data);
            return redirect("admin/offers")->with("success", "Offre créée!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la création");

    }

    public function validateOffer($id){
       
        $offer = $this->repository->getOfferById($id);
        if($offer){
            $newValue = !$offer->published;
            $this->repository->updateOffer($offer->id, ['published' => $newValue]);
            return redirect()->back()->with("message", "l'offre a été modifiée!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la modification");

    }

    public function edit(Request $request, $id){

        if($request->isMethod("get")){
            return view("admin.offers.edit", [
                "categories" => $this->category->getAllCategories(),
                "offer" => $this->repository->getOfferById($id),
                "organizations" => $this->organizations->getAllOrganizations()
            ]);
        }
            
        
        $validated = $request->validate([
            'caption' => 'required',
            'content' => 'required',
            'category_id' => 'required',
        ], $messages = [
            'category_id.required' => 'La catégorie est requise',
            'required' => 'Le champ :attribute est requis.'
        ]);

        if($validated){
            $data = $request->except("_token");
            
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $fileName = $photo->getClientOriginalName();
                $data['photo'] = 'uploads/offers/' . $fileName;
                $photo->move(public_path('uploads/offers'), $fileName);
            }

            
            $updated = $this->repository->updateOffer($id, $data);

            return redirect("admin/offers")->with("success", "Offre modifiée!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la création");

    }

    public function favoriteOffer($id){

        $userId =  Auth::user()->id;
        $toggeled = $this->repository->toggleFavorite($id, $userId);
        return array("data" => $toggeled, "success" => true);

    }

    public function getFaved($id){

        $offer =  $this->repository->getOfferById($id);
        $data = false;
        if($offer){
            $data = $offer->faved;
        }
        return array("data" => $data, "success" => true);

    }


}
