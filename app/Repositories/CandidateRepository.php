<?php

namespace App\Repositories;

use App\Interfaces\CandidateRepositoryInterface;
use App\Models\Candidate;

class CandidateRepository implements CandidateRepositoryInterface 
{
    public function getAllCandidate() 
    {
        return Candidate::orderBy("created_at", "DESC")->get();
    }

    public function getAllValidate() 
    {
        return Candidate::where("validate", true)->orderBy("created_at", "DESC")->get();
    }

    public function getCandidateById($id) 
    {
        return Candidate::with('skill')->findOrFail($id);
    }

    public function deleteCandidate($id) 
    {
        Candidate::destroy($id);
    }

    public function createCandidate(array $candidateDetails) 
    {
        return Candidate::create($candidateDetails);
    }

    public function updateCandidate($id, array $newDetails) 
    {
        return Candidate::whereId($id)->update($newDetails);
    }

}