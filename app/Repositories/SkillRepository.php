<?php

namespace App\Repositories;

use App\Interfaces\SkillRepositoryInterface;
use App\Models\Skill;
use Auth;
use Str;

class SkillRepository implements SkillRepositoryInterface 
{

    public function findSkill($skillId) 
    {
        return Skill::where("id", $skillId)->first();
    }
    public function getAllSkills() 
    {
        return Skill::orderBy("created_at", "DESC")->get();
    }

    public function createSkill(array $skillDetails) 
    {
        return Skill::create($skillDetails);
    }

    public function updateSkill($skillId, array $newDetails) 
    {
        return Skill::whereId($skillId)->update($newDetails);
    }

    public function deleteSkill($id) {
        return Skill::destroy($id);
    }    
    

}