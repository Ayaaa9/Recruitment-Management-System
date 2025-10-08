@extends("master")

@section('title', 'Nouvelle catégorie')



<?php 

    function getName($name){
        switch($name){
            case "admin":
                return "Administrateur";
                break;
            case "super_admin":
                return "Super Administrateur";
                break;
            default:
                return "Utilisateur";
                break;
        }
    }

?>
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
    <div>
        <h4 class="mg-b-0 tx-spacing--1">Création d'accès</h4>
    </div>
</div>


<form id="form" class="d-flex justify-content-between" action="{{ action('App\Http\Controllers\UserController@createBusinessAccount') }}" method="post" enctype="multipart/form-data" data-parsley-validate>
    <div class="wd-500">
        @csrf
        <div class="form-row">
            <div class="form-group  col-md-6">
                <label>Nom <span class="tx-danger">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="Nom" value="{{ old('name') }}"  data-parsley-required>
            </div><!-- form-group -->
            <div class="form-group col-md-6">
                <label>Prénom <span class="tx-danger">*</span></label>
                <input type="text" name="firstname" class="form-control " placeholder="Prénom" value="{{ old('firstname') }}"  data-parsley-required>
            </div><!-- form-group -->
        </div><!-- d-flex -->
        <div class="d-md-flex mg-b-30">
            <div class="form-group mg-b-0">
                <label>Nom d'utilisateur <span class="tx-danger">*</span></label>
                <input type="text" name="cin" class="form-control wd-500" placeholder="Nom d'utilisateur" value="{{ old('cin') }}"  data-parsley-required>
            </div><!-- form-group -->
        </div><!-- d-flex -->
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="">Mot de passe</span> </label>
                <input id="password" value="" type="text" class="form-control" name="password" placeholder="Mot de passe" data-parsley-equalto="#confirm" data-parsley-required>
            </div>
            <div class="form-group col-md-6">
                <label for="">Confirmation de mot de passe</label>
                <input id="confirm" type="text" class="form-control" name="password_confirmation" placeholder="Confirmation de mot de passe" data-parsley-equalto="#password" data-parsley-required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="type">Type d'accés</span></label>
                <select class="form-control" name="type" id="type">
                    @foreach ($canCreate as $item)
                        <option value="{{ $item }}" {{ old('type') == $item ? 'selected' : ''}}>{{ getName($item) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label>Numéro de téléphone</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">(+212)</span>
                    </div>
                    <input name="phone" id="inputPhoneNumber" type="text" value="{{  old("phone") }}" class="form-control" placeholder="0610101010">
                </div>
            </div>
        </div>
        <div class="d-md-flex mg-b-30">
            <div class="form-group mg-b-0">
                <label>Email <span class="tx-danger">*</span></label>
                <input type="email" name="email" class="form-control wd-500" placeholder="mail@exemple.com" value="{{ old('email') }}" data-parsley-required>
            </div><!-- form-group -->
        </div><!-- d-flex -->
        <button type="submit" class="btn btn-brand-02 pd-x-20">Créer</button>
  </div>
</form>
      
@endsection


@section("deps")
    <script src="{{ asset('lib/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('lib/parsleyjs/i18n/fr.js') }}"></script>
@endsection