@extends('master')


@section('title', 'Dashboard')

@section('css')

<link rel="stylesheet" href="{{ asset('assets/css/dashforge.dashboard.css') }}">
@endsection

@section('content')
<div class="container pd-x-0 pd-lg-x-10 pd-xl-x-0">
    <div class="justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
         <h4 class="mg-b-0 tx-spacing--1">Bonjour {{ Auth::user()->name }}</h4>
    </div>
    <div class="row"> 
        <div class="pd-l-0 col-lg-8 col-xl-9">
            <div class="row">
                @if(Auth::user()->type == 'super_admin')   
                <div class="col-sm-6 col-lg-4">
                    <div class="card card-body">
                    <h6 class="tx-uppercase tx-11 tx-spacing-1 tx-color-02 tx-semibold mg-b-8">Utilisateurs</h6>
                    <div class="d-flex d-lg-block d-xl-flex align-items-end">
                        <h3 class="tx-normal tx-rubik mg-b-0 mg-r-5 lh-1"> <i data-feather="user"></i> {{ $users["all"] }}</h3>
                        <p class="tx-11 tx-color-03 mg-b-0">Dont <span class="tx-bold"> {{ $partners }} </span> Clients</p>
                    </div>
                    </div>
                </div>
                @endif
                <div class="col-sm-6 col-lg-4">
                    <div class="card card-body">
                    <h6 class="tx-uppercase tx-11 tx-spacing-1 tx-color-02 tx-semibold mg-b-8">Les offres listées</h6>
                    <div class="d-flex d-lg-block d-xl-flex align-items-end">
                        <h3 class="tx-normal tx-rubik mg-b-0 mg-r-5 lh-1">
                        @if(Auth::user()->type == 'super_admin')    
                        {{ $offers }}
                        @endif
                        @if(Auth::user()->type == 'admin')
                        {{ $offer_partner }}
                        @endif
                        </h3>
                        <p class="tx-11 tx-color-03 mg-b-0">sur <span class="tx-medium tx-success">
                        @if(Auth::user()->type == 'super_admin')    
                        {{ $offersPending }}
                        @endif
                        @if(Auth::user()->type == 'admin')
                        {{ $offersPartnerPending }}
                        @endif
                        <i class="icon ion-md-arrow-up"></i></span> offres en attente d'approbation</p>
                    </div>
                    </div>
                </div>
                @if(Auth::user()->type == 'super_admin')  
                <div class="col-sm-6 col-lg-4">
                    <div class="card card-body">
                    <h6 class="tx-uppercase tx-11 tx-spacing-1 tx-color-02 tx-semibold mg-b-8">Utilisateur</h6>
                    <div class="d-flex d-lg-block d-xl-flex align-items-end">
                        <h3 class="tx-normal tx-rubik mg-b-0 mg-r-5 lh-1"><i data-feather="smartphone"></i> {{ $users["active"] }}</h3>
                        <p class="tx-11 tx-color-03 mg-b-0">avec {{ $users["inactive"] }} Inactifs</p>
                    </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection


@section('deps')
<script src="{{ asset('lib/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('lib/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('lib/morris.js/morris.min.js') }}"></script>
<script src="{{ asset('lib/raphael/raphael.min.js') }}"></script>

@endsection