<?php

namespace App\Http\Controllers;

use App\Interfaces\OrganizationRepositoryInterface;
use App\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;
use Auth;
use Arr; 

class OrganizationController extends Controller
{
    private OrganizationRepositoryInterface $offerRepository;

    public function __construct(OrganizationRepositoryInterface $organizationRepository, UserRepositoryInterface $userRepository) 
    {
        $this->repository = $organizationRepository;
        $this->user = $userRepository;
    }

    public function index(){
        
        return view("admin.organizations.list", [
            'organizations' => $this->repository->getAllOrganizations(), 
        ]);
    }

    public function create(Request $request){

        if($request->isMethod("get"))
            return view("admin.organizations.create", [ 
                'users' => $this->user->where(['type' => 'admin'])
            ]);

        $validated = $request->validate([
            'name' => 'required',
            'logo' => 'required',
        ]);

        if($validated){

            $data = $request->except("_token");
            if ($request->hasFile('logo')) {
                $photo = $request->file('logo');
                $fileName = $photo->getClientOriginalName();
                $data['logo'] = 'uploads/brands/' . $fileName;
                $photo->move(public_path('uploads/brands'), $fileName);
            }
            
            $created = $this->repository->createOrganization($data);
            return redirect("/admin/clients")->with("success", "Établissement créé!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la création");

    }

    public function edit(Request $request, $id){
        
        $organization = $this->repository->getOrganizationById($id);

        if($request->isMethod("get")){
          

            return view("admin.organizations.edit", [ 
                'organization' => $organization,
                'users' => $this->user->where(['type' => 'admin'])
            ]);
        }
            

        $validated = $request->validate([
            'name' => 'required',
            'logo' => 'required',
        ]);

        if($validated){

            $data = $request->except("_token");
            
            if ($request->hasFile('logo')) {
                $photo = $request->file('logo');
                $fileName = $photo->getClientOriginalName();
                $data['logo'] = 'uploads/brands/' . $fileName;
                $photo->move(public_path('uploads/brands'), $fileName);
            }

            $updated = $organization->update($data);
            return redirect()->back()->with("success", "Client modifié!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la création");

    }

    public function validateOrganization($id){
       
        $organization = $this->repository->getOrganizationById($id);
        if($organization){
            $newValue = !$organization->published;
            $this->repository->updateOrganization($organization->id, ['published' => $newValue]);
            return redirect()->back()->with("message", "l'établissement a été modifié!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la modification");

    }
}