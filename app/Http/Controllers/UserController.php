<?php

namespace App\Http\Controllers;

use App\Interfaces\OrganizationRepositoryInterface;
use Illuminate\Http\Request;
use App\Interfaces\UserRepositoryInterface;
use App\Interfaces\OfferRepositoryInterface;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserRegistered;
use App\Mail\ResetPassword;
use Auth;
use Str;
use Validator;
use Hash;
use App\DataTables\UsersDataTable;
use App\Notifications\StatusNotification;
use App\Notifications\RefusedNotification;
use App\notifications\IncompleteNotification;

class UserController extends Controller
{
    private UserRepositoryInterface $userRepository;

    private OfferRepositoryInterface $offerRepository;

    public function __construct(UserRepositoryInterface $userRepository, OrganizationRepositoryInterface $organizationRepository, OfferRepositoryInterface $offerRepository) 
    {
        $this->repository = $userRepository;
        $this->organizations = $organizationRepository;
        $this->offerRepository = $offerRepository;
    }

    public function card($id){
        $user = $this->repository->getUserById($id);
        $levels = ["Liste des utilisateurs", "Voir la fiche utilisateur"];
        if($user){
            $view = "admin.users.edit";
            if(in_array($user->type, ['super_partner', 'admin'])){
                $view = "users.partner";
                return view($view, [
                    'user' => $user,
                    'levels'=> $levels,
                    "offers" => $this->repository->myOffers(),
                    "organizations" => $this->organizations->getAllOrganizations()
                ]);
            }
            if(in_array($user->type, ['partner'])){
                $view = "admin.users.agent";
                return view($view, [
                    'user' => $user,
                    'levels'=> $levels,
                    "offers" => $this->repository->myOffers(),
                    "organizations" => $this->organizations->getAllOrganizations()
                ]);
            }
            return view($view, ['user' => $user, 'levels'=> $levels]);
        }
        return redirect()->back()->with("error", "Utilisateur introuvable!");

    }

    public function index(UsersDataTable $dataTable){


        switch (auth()->user()->type) {
            case 'super_admin':
                $showCreateBtn = true;
                $inactive = $this->repository->query()->where(["verified" => false])->count();
                break;
            case 'admin':
                $showCreateBtn = true;
                $inactive = $this->repository->query()->where(["verified" => false])->count();
                break;
            default:
                $showCreateBtn = false;
                $inactive = $this->repository->query()->whereHas("location", function($query){
                    return $query->where('owner_id', Auth::user()->id);
                })->where(["verified" => false])->count();
                break;
        }
        
        return  $dataTable->render('admin.users.list', ["showCreateBtn" => $showCreateBtn, "inactifs" => $inactive]);
    }

    public function settings(){
        $currentUser = Auth::user();
        $levels = ["Paramètres globaux"];
        return view("auth.settings", ['user' => $currentUser]);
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

    public function toggleVerified($id){
        $user = $this->repository->getUserById($id);
        if($user){
            if($user->verified != 1){
                $user->comment = "";
                $user->status = "verified";
            }
            else {
                $user->comment = "";
                $user->status = "disable";
            }
            $this->repository->updateUser($id, ["verified" => !$user->verified, "status" => $user->status]);
            $user->notify(new StatusNotification());
        }
        return redirect()->back()->with("message", "Utilisateur modifié avec succés!");
    }

    public function refuseUser(Request $request){
        $id = $request->id;
        $comment = $request->comment;
        $user = $this->repository->getUserById($id);
        $user->comment = $comment;
        $user->status = "reject";
        $user->save();
        if($user){
            $user->notify(new RefusedNotification());
        }
        return redirect()->back()->with("message", "Utilisateur est réfuse avec succés!");
    }
    public function incompleteUser(Request $request){
        $id = $request->id;
        $comment = $request->comment;
        $user = $this->repository->getUserById($id);
        $user->comment = $comment;
        $user->status = "incomplete";
        $user->save();
        if($user){
            $user->notify(new IncompleteNotification());
        }
        return redirect()->back()->with("message", "Un email destiné à informer l'utilisateur de compléter l'inscription!");
    }

    public function create(){
        
        $allowedTypes = [];

        switch (auth()->user()->type) {
            case 'super_admin':
                $allowedTypes = [...$allowedTypes, 'admin', 'super_admin'];
                break;
            default:
                abort(401);
                $allowedTypes = ['user'];
                break;
        }

        return view("admin.users.create", ["canCreate" => $allowedTypes, "offers" => $this->repository->myOffers()]);
    }

    public function createBusinessAccount(Request $request){

        $allowedTypes = [];

        switch (auth()->user()->type) {
            case 'super_admin':
                $allowedTypes = [...$allowedTypes, 'admin', 'super_partner'];
                break;
            default:
                abort(401);
                $allowedTypes = ['user'];
                break;
        }
        $data = $request->except(['_token']);
        
        
        

        $validator = $request->validate([
            'name' => 'required',
            'firstname' => 'required',
            'email' => 'email|unique:users',
            'type' => 'required|in:' . implode(',', $allowedTypes),
            'phone' => $data['type'] == "partner" ? 'unique:users' : "required|unique:users",
            'password' => 'required|unique:users'
        ], [
            "name.required" => 'Le nom est requis',
            "firstname.required" => 'Le prénom est requis',
            "email.unique" => 'Email est déjà utilisé',
            "phone.unique" => 'Ce numéro de téléphone est déjà utilisé',
            "phone.required" => 'Numéro de téléphone requis',
            "password.required" => 'Le mot de passe est requis',
            "type.in" => 'Vous ne pouvez pas créer ce type de compte',
        ]);
    
        $data["password"] = bcrypt($data['password']);
   
        $created = $this->repository->createUser($data);
        
        
        if($created){
            return redirect()->back()->with("message", "Utilisateur créé avec succés!");
        }

        return redirect()->back()->with("message", "Une erreur d'est produite lors de la création!");

    }

    public function editBusinessAccount(Request $request){
        
        $allowedTypes = [];
        
        switch (auth()->user()->type) {
            case 'super_admin':
                $allowedTypes = [...$allowedTypes, 'admin'];
                break;
            default:
                abort(401);
                $allowedTypes = ['user'];
                break;
        }

        $request->validate([
            'name' => 'required',
            'firstname' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ], [
            "name.required" => 'Le nom est requis',
            "firstname.required" => 'Le prénom est requis',
            "email.required" => 'Email est requis',
            "email.email" => 'Email n\'est pas valide',
            "phone.unique" => 'Ce numéro de téléphone est déjà utilisé',
        ]);

        $data["offer_id"] = null;
        $data = $request->except(['_token', 'user_id', 'password_confirmation']);
        

        if($request->filled('password')){
            $data["password"] = bcrypt($data['password']);
        }

        if($request->filled('offer_id')){
            $data["offer_id"] = $request->input('offer_id');
        }
        
        $updated = $this->repository->updateUser($request->input("user_id") , $data);

        if($updated){
            return redirect()->back()->with("message", "Utilisateur modifié avec succés!");
        }

        return redirect()->back()->with("message", "Une erreur d'est produite lors de la modification!");

    }

    public function notifications(){

        $user = Auth::user();

        if($user)
            return array("data" => Auth::user()->notifications, "success" => true);
        
        return array("data" => [], "success" => false);
    }

    public function notificationsCount(){
        $user = Auth::user();

        if($user)
            return array("data" => Auth::user()->unreadNotifications()->count(), "success" => true);
        
        return array("data" => null, "success" => false);
    }

    public function markAsRead(){
        $user = Auth::user();
        if($user){
            Auth::user()->notifications->markAsRead();
            return array("data" => Auth::user()->notifications, "success" => true);
        }
        return array("data" => [], "success" => false);
    }

    public function updateUser(Request $request){
        
        
        
        $user = Auth::user();
        $data = $request->only("email");

        // Transfer the cover to uploads
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $fileName = time().'.'.$photo->getClientOriginalExtension();
            $photo->storeAs('uploads/', $fileName, 'azure');
            $data["photo"] = $fileName;
            // To do remove old upload
        }

        if($request->filled('password') && $user->setup == null){

            $validator = Validator::make($request->all(), [
                'password' => 'confirmed|min:6',
                'currentPassword' => 'required',
            ], [
                "password.confirmed" => 'Vous devez confirmer le nouveau mot de passe',
                "password.min" => 'Le mot de passe doit contenir au moins 6 caractères',
                'currentPassword.required' => "L'ancien mot de passe est requis"
            ]);

            if($validator->fails()){
                return array("data" => [], "errors" => $validator->errors(),  "success" => false);
            }

            if(Hash::check($request->input('currentPassword'), $user->password)){
                $data["password"] = bcrypt($request->password);
            } else {
                return array("data" => [],"message" => "Le mot de passe est incorrecte",  "success" => false);
            }
            
        }

        if($request->filled('password') && $user->setup !== '') {
            // Special case of password reset
            $validator = Validator::make($request->all(), [
                'password' => 'confirmed|min:6'
            ], [
                "password.confirmed" => 'Vous devez confirmer le nouveau mot de passe',
                "password.min" => 'Le mot de passe doit contenir au moins 6 caractères',
            ]);

            if($validator->fails()){
                return array("data" => [], "errors" => $validator->errors(),  "success" => false);
            }

            $data["password"] = bcrypt($request->password);

        }

        // Setup for the first time
        if($user->setup !== null){
            $data["setup"] = null;
        }
        
        $user->update($data);

        return array("success" => true, "message" => "Paramètres mis à jour avec succès", "data" => $user);

    }



    public function forgotPassword(Request $request){

        $email = $request->input("email");
        
        $user = $this->repository->where(["email" => $email])->first();

        if($user){
            $user->setup = Str::random(30);
            Mail::to($user)->send(new ResetPassword($user));
            return array("success" => $user->save(), "message" => "", "data" => $user);
        }

        return array("success" => false, "message" => __('messages.emailNotFound'), "data" => null);
    }

    public function deleteUser($id){

        $currentUser= Auth::user()->type;
        $deleted = false;
        if( in_array($currentUser, ["super_admin"]) ){
            $deleted = $this->repository->deleteUser($id);
        }
       
        if($deleted){
            return redirect()->back()->with("message", "Utilisateur supprimée");
        }

        return redirect()->back()->with("error", "Utilisateur ne peut pas être supprimé");
    }

    public function updateInfos(Request $request){
        
        $validator = $request->validate([
            'name' => 'required',
            'city' => 'required',
            'phone' => 'required',
            'user_id' => 'required'
        ]);
        
        $data = $request->except(['_token']);
        
        $userId = $request->input('user_id');
        $user = $this->repository->getUserById($userId);

        $user->update($data);
        return redirect()->back()->with('message', 'Informations mises à jour avec succès');

    }

    

}
