<?php

namespace App\Interfaces;

interface OrganizationRepositoryInterface 
{

    public function getOrganizationById($organizationId);
    public function deleteOrganization($organizationId);
    public function createOrganization(array $organizationDetails);
    public function updateOrganization($organizationId, array $newDetails);
    public function query();
    
}