<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\CategoryRepositoryInterface;
use Arr;

class CategoryController extends Controller
{
    private CategoryRepositoryInterface $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository) 
    {
        $this->repository = $categoryRepository;
    }

    public function index(){
        $categories = $this->repository->getAllCategories();
        return view("admin.categories.list", ["categories" =>  $categories
        ]);
    }

    public function create(Request $request){

        if($request->isMethod("get"))
            return view("admin.categories.create");

        $validated = $request->validate([
            'name' => 'required',
            'icon' => 'required'
        ]);
        if($validated){
            if ($request->hasFile('icon')) {
                $image = $request->file('icon');
                $fileName = $image->getClientOriginalName();
                $data['icon'] = 'uploads/category/' . $fileName;
                $image->move(public_path('uploads/category'), $fileName);
            }
            $data['name'] = $request->name;
            $created = $this->repository->createCategory($data);
            return redirect("/admin/categories")->with("success", "Catégorie créée!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la création");

    }

    public function edit(Request $request, $id){

        $category = $this->repository->getCategoryById($id);
        
        if($request->isMethod("get")){
          
            return view("admin.categories.edit",  ["category" => $category]);
        }

        $validated = $request->validate([
            'name' => 'required',
            'icon' => 'required'
        ]);

        if($validated){
            if ($request->hasFile('icon')) {
                $image = $request->file('icon');
                $fileName = $image->getClientOriginalName();
                $data['icon'] = 'uploads/category/' . $fileName;
                $image->move(public_path('uploads/category'), $fileName);
            }
            
            $data['name'] = $request->name;
            $updated = $category->update($data);
            return redirect()->back()->with("message", "Catégorie modifiée avec succès!");
        }
       
        return redirect()->back()->with("error", "Merci de vérifier vos entrées!");

    }

    public function validateCategory($id){
       
        $category = $this->repository->getCategoryById($id);
        if($category){
            $newValue = !$category->published;
            $this->repository->updateCategory($category->id, ['published' => $newValue]);
            return redirect()->back()->with("message", "la catégorie a été modifiée!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la modification");

    }
    public function deleteCategory($id){
        $deleted = $this->repository->deleteCategory($id);
        return redirect()->back()->with("message", "Catégorie supprimée");
        
    }
    

}
