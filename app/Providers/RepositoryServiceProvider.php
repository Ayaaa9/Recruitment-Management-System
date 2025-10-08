<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Interfaces\CategoryRepositoryInterface;

use App\Repositories\CategoryRepository;
use App\Repositories\UserRepository;

use App\Interfaces\UserRepositoryInterface;

use App\Interfaces\OfferRepositoryInterface;
use App\Repositories\OfferRepository;

use App\Interfaces\SkillRepositoryInterface;
use App\Repositories\SkillRepository;

use App\Repositories\OrganizationRepository;
use App\Interfaces\OrganizationRepositoryInterface;

use App\Repositories\CandidateRepository;
use App\Interfaces\CandidateRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(OfferRepositoryInterface::class, OfferRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(SkillRepositoryInterface::class, SkillRepository::class);
        $this->app->bind(OrganizationRepositoryInterface::class, OrganizationRepository::class);
        $this->app->bind(CandidateRepositoryInterface::class, CandidateRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
