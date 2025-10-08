<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\SkillRepositoryInterface;
use Arr;

class SkillController extends Controller
{
    private SkillRepositoryInterface $skillRepository;

    public function __construct(SkillRepositoryInterface $skillRepository) 
    {
        $this->repository = $skillRepository;
    }

    public function index(){
        $skills = $this->repository->getAllSkills();
        return view("admin.skills.list", ["skills" =>  $skills
        ]);
    }

    public function create(Request $request){

        if($request->isMethod("get"))
            return view("admin.skills.create");

        $validated = $request->validate([
            'title' => 'required'
        ]);

        if($validated){
            $data = $request->except("_token");
            $created = $this->repository->createSkill($data);
            return redirect("/admin/skills")->with("success", "Compétence créée!");
        }

        return redirect()->back()->with("error", "Une erreur survenue lors de la création");

    }

    public function edit(Request $request, $id){

        $skill = $this->repository->findSkill($id);
        
        if($request->isMethod("get")){
          
            return view("admin.skills.edit",  ["skill" => $skill]);
        }

        $validated = $request->validate([
            'title' => 'required'
        ]);

        if($validated){
            
            $data = $request->except("_token");            
            $updated = $skill->update($data);
            return redirect("/admin/skills")->with("success", "Compétence modifié!");
        }
       
        return redirect()->back()->with("error", "Merci de vérifier vos entrées!");

    }
    public function deleteSkill($id){
        $deleted = $this->repository->deleteSkill($id);
        return redirect()->back()->with("message", "Compétence supprimée");   
    }
    
}
