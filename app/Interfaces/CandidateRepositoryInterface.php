<?php

namespace App\Interfaces;

interface CandidateRepositoryInterface 
{
    public function getAllCandidate();
    public function getAllValidate();
    public function deleteCandidate($id);
    public function getCandidateById($id);
    public function createCandidate(array $candidateDetails);
    public function updateCandidate($id, array $newDetails);
   
}