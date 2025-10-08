<?php

use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use  App\Http\Controllers\StatsController;
use  App\Http\Controllers\CandidateController;
use  App\Http\Controllers\SkillController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [FrontController::class, "index"])->name("index");

Route::get('/offres', [FrontController::class, "listoffer"])->name("frontOffers");

Route::get('/offres/{id}', [FrontController::class, "detailOffer"])->name("detailOffer");

Route::post('/candidate/create', [CandidateController::class, "create"])->name("createCandidate"); 
Route::get('/candidate/postule/{offer_id}', [CandidateController::class, "postuleForm"])->name("postuleCandidate");

Route::middleware(['auth', 'restrict:super_admin'])->group( function(){
    Route::get("/users/create", [UserController::class, "create"])->name("createUser");
    Route::post("/users/create", [UserController::class, "createBusinessAccount"])->name("createBusinessAccount");
    Route::post("/users/edit", [UserController::class, "editBusinessAccount"])->name("editBusinessAccount");
});



Route::middleware(["auth"])->prefix('admin')->group( function(){

    Route::get('/logout',  [AuthController::class, "logout"])->name("logout");

    Route::get('/dashboard', [StatsController::class, "index"])->name("dashboard");

    // Integrations partenaires


    Route::get('/settings',  [UserController::class, "settings"])->name("settings");
    Route::post('/storeSettings',  [UserController::class, "storeSettings"]);
    Route::post('/updateInformations',  [UserController::class, "updateInfos"]);
    Route::get('/user', [UserController::class, "index"])->name("listUsers");
    Route::get('/user/delete/{id}', [UserController::class, "deleteUser"])->name("deleteUser");
    Route::get('/user/card/{id}', [UserController::class, "card"])->name("cardUser");
    Route::get('/user/{type}', [UserController::class, "index"])->name("listUsersByType");

   

    Route::get('/categories', [CategoryController::class, "index"])->name("listCategories");
    Route::match(['get', 'post'], '/categories/create', [CategoryController::class, "create"])->name("createCategory");
    Route::match(['get', 'post'], '/categories/edit/{id}', [CategoryController::class, "edit"])->name("editCategory");

    Route::get('/categories/delete/{id}', [CategoryController::class, "deleteCategory"])->name("deleteCategory");


    Route::get('/skills', [SkillController::class, "index"])->name("listSkills");
    Route::match(['get', 'post'], '/skills/create', [SkillController::class, "create"])->name("createSkill");
    Route::match(['get', 'post'], '/skills/edit/{id}', [SkillController::class, "edit"])->name("editSkill");

    Route::get('/skills/delete/{id}', [SkillController::class, "deleteSkill"])->name("deleteSkill");
    
    
    Route::get('/offers', [OfferController::class, "index"])->name("listOffers");

    Route::match(['get', 'post'], '/offers/create', [OfferController::class, "create"])->name("createOffer");
    Route::match(['get', 'post'], '/offers/edit/{id}', [OfferController::class, "edit"])->name("editOffer");
    
    Route::get('/offers/delete/{id}', [OfferController::class, "deleteOffer"])->name("deleteOffer");
    
    Route::get('/reporting', [OfferController::class, "logs"])->name("reporting");
    Route::get('/reporting/download', [OfferController::class, "export"])->name("exportReporting");
    Route::get('/offers/validate/{id}', [OfferController::class, "validateOffer"])->name("validateOffer");
    Route::get('/categories/validate/{id}', [CategoryController::class, "validateCategory"])->name("validateCategory");
    Route::get('/clients/validate/{id}', [OrganizationController::class, "validateOrganization"])->name("validateOrganization");
    Route::get("/users/activate/{id}", [UserController::class, "toggleVerified"])->name("toggleVerified");
    Route::get("/clients", [OrganizationController::class, "index"])->name('listOrganizations');
    Route::get('/candidates', [CandidateController::class, "index"])->name("listcandidates");
    Route::match(['get', 'post'], '/candidates/edit/{id}', [CandidateController::class, "edit"])->name("editCandidate");
    Route::match(["get", "post"], "/clients/create", [OrganizationController::class, "create"])->name('createOrganization');
    Route::match(['get', 'post'], '/clients/edit/{id}', [OrganizationController::class, "edit"])->name('editOrganization');
    Route::get('/generatecv/{id}', [CandidateController::class, 'loadPdf'])->name('generatecv');

});



Route::get('/admin/login', [AuthController::class, "login"])->name("login");
Route::post('/attempt', [AuthController::class, "attempt"])->name("attemptLogin");


Route::get('/mailtest',  function(){
    return view("mails.welcome");
});



