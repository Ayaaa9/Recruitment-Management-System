<?php

namespace App\Repositories;

use App\Interfaces\OrganizationRepositoryInterface;
use App\Models\Organization;
use Auth;

class OrganizationRepository implements OrganizationRepositoryInterface 
{
   
    public function getAllOrganizations() 
    {
        if(in_array(Auth::user()->type, ['super_admin', 'admin'])){
            return Organization::all();
        }
        return Organization::where('owner_id', Auth::id())->get();
    }
    public function getOrganizationById($userId) 
    {
        return Organization::findOrFail($userId);
    }

    public function deleteOrganization($organizationId)
    {
        return Organization::destroy($organizationId);
    }

    public function createOrganization(array $organizationDetails) 
    {
        return Organization::create($organizationDetails);
    }

    public function updateOrganization($organizationId, array $newDetails)
    {
        return Organization::whereId($organizationId)->update($newDetails);
    }

    public function query() 
    {
        return Organization::query();
    }


}