<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Interfaces\CandidateRepositoryInterface;
use Arr;
use Validator;
use App\DataTables\CandidateDataTable;
use App\Models\Candidate;
use App\Models\Skill;
use PDF;
use Auth;

class CandidateController extends Controller
{
    private CandidateRepositoryInterface $candidateRepository;

    public function __construct(CandidateRepositoryInterface $candidateRepository) 
    {
        $this->repository = $candidateRepository;
    }

    public function index(CandidateDataTable $dataTable){
        
        return $dataTable->render('admin.candidates.list');
    }

    public function postuleForm($offer_id) {
        
        $skills = Skill::orderBy('title')->get(['id as value', 'title as label']);
        return view('front.form.postuler', compact('skills','offer_id'));
    }
    public function create(Request $request){
            $validator = $request->validate([
            'lastname' => 'required',
            'firstname' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'experience' => 'required',
            'tjm' => 'required',
            'language' => 'required',
            'start' => 'required'
        ], [
            "lastname.required" => 'Le nom est requis',
            "firstname.required" => 'Le prénom est requis',
            "email.required" => 'E-mail requis',
            "phone.required" => 'Numéro de téléphone requis',
            "tjm.required" => 'Tjm requis',
            "experience.required" => 'Expérience requis',
            "language.required" => 'Langues requis',
            "start.required" => 'Date début requis'
        ]);
        
            $data = $request->except("_token");
            $skill = $data['skill'];
            $candidate = Candidate::create([
                'lastname' => $request->lastname,
                'firstname' => $request->firstname,
                'email' => $request->email,
                'phone'=> $request->phone,
                'city' => $request->city,
                'language' => $request->language,
                'tjm' => $request->tjm,
                'start' => $request->start,
                'study' => $request->study,
                'experience' => $request->experience,
                'offer_id' => $request->offer_id,
                'current_position' => $request->current_position,
                'study_level' => $request->study_level
                
            ]);

            $candidate->skill()->attach($skill);
        
        return redirect("/")->with("success", " créée!");
        
    }

    public function edit(Request $request, $id){

        $candidate = $this->repository->getCandidateById($id);
        
        $skills = Skill::orderBy('title')->get(['id as value', 'title as label']);
        if($request->isMethod("get")){
          
            return view("admin.candidates.edit",  ["candidate" => $candidate, "skills" => $skills]);
        }

        $data = $request->except("_token");
        $candidate->skill()->detach();
        $skills_candidate = $request->skill;
        $candidate->skill()->attach($skills_candidate);
        $updated = $candidate->update($data);
        
        return redirect()->back()->with("message", "candidat modifié avec succès!");
        
    }

    public function loadPdf($id){
        if(Auth::user()->type == "super_admin"){
            $candidate = $this->repository->getCandidateById($id);
            $pdf = PDF::loadView('front.pdf.cv', compact('candidate'));
            return $pdf->download('cv.pdf'); 
        }
    }

    public function validateCandidate($id){
       
        $candidate = $this->repository->getCandidateById($id);
        if($candidate){
            $newValue = !$candidate->validate;
            $this->repository->updateCandidate($candidate->id, ['validate' => $newValue]);
            return redirect()->back()->with("message", "candidat a été modifiée!");
        }


        return redirect()->back()->with("error", "Une erreur survenue lors de la modification");

    }

    

}
