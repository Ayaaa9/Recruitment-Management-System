<?php

namespace App\Interfaces;

interface skillRepositoryInterface 
{
    
    public function findSkill($skillId);
    public function createSkill(array $skillDetails);
    public function updateSkill($skillId, array $newDetails); 
    public function getAllSkills();
    public function deleteSkill($id);
}