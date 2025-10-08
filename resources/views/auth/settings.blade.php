@extends('master')

@section('title', 'Paramètres globaux')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
        <div>
            <h4 class="mg-b-0 tx-spacing--1">Paramètres globaux</h4>
            <p class="tx-gray-500 mg-t-10">Paramètrez votre compte, votre marque éventuellement disponible sur l'application
                mobile.</p>
        </div>
    </div>

    <form id="form" class="d-flex justify-content-between"
        action="{{ action('App\Http\Controllers\UserController@storeSettings') }}" enctype="multipart/form-data" method="post"
        data-parsley-validate>
        <div class="wd-500">
            @csrf
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Nom complet</label>
                    <input type="text" name="name" class="form-control wd-500" placeholder="John doe"
                        value="{{ $user->name }}" required>
                </div><!-- form-group -->
            </div><!-- d-flex -->
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="">Mot de passe</span> </label>
                    <input id="password" type="password" class="form-control" name="password" placeholder="Mot de passe"
                        data-parsley-equalto="#confirm">
                </div>
                <div class="form-group col-md-6">
                    <label for="">Confirmation de mot de passe</label>
                    <input id="confirm" type="password" class="form-control" name="password_confirmation"
                        placeholder="***" data-parsley-equalto="#password">
                </div>
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Email <span class="tx-danger">*</span></label>
                    <input type="email" name="email" class="form-control wd-500" placeholder="John doe"
                        value="{{ $user->email }}" required>
                </div><!-- form-group -->
            </div><!-- d-flex -->
            <div class="d-md-flex mg-b-30 form-row">
                <div class="form-group mg-b-0 col-md-6">
                    <label>Numéro de téléphone</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">(+212)</span>
                        </div>
                        <input name="phone" id="inputPhoneNumber" type="text" value="{{ $user->phone }}"
                            class="form-control" placeholder="0610101010">
                    </div>
                </div>


            </div><!-- d-flex -->
            <div class="form-group row mg-b-0">
                <div class="col-sm-10">
                    <button type="submit" class="btn btn-brand-02"><i data-feather="lock"></i> Mettre à jour mes
                        informations</button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('deps')
    <script src="{{ asset('lib/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('lib/parsleyjs/i18n/fr.js') }}"></script>
@endsection
