@extends('front.app')
@section('content')
<div class="postuler container">   

    <form id="form" class="d-flex justify-content-between" action="{{ action('App\Http\Controllers\CandidateController@create') }}" method="post" enctype="multipart/form-data" data-parsley-validate>
        <div class="wd-500">
            @csrf
            <input type="hidden" name="offer_id" value="{{ $offer_id }}">
            <div class="form-row">
                <div class="form-group  col-md-6">
                    <label>Nom <span class="tx-danger">*</span></label>
                    <input type="text" name="lastname" class="form-control" placeholder="Nom" value="{{ old('lastname') }}"  data-parsley-required>
                </div><!-- form-group -->
                <div class="form-group col-md-6">
                    <label>Prénom <span class="tx-danger">*</span></label>
                    <input type="text" name="firstname" class="form-control " placeholder="Prénom" value="{{ old('firstname') }}"  data-parsley-required>
                </div><!-- form-group -->
            </div><!-- d-flex -->
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Email <span class="tx-danger">*</span></label>
                    <input type="email" name="email" class="form-control " placeholder="mail@exemple.com" value="{{ old('email') }}" data-parsley-required>
                </div>
                <div class="form-group col-md-6">
                    <label>Numéro de téléphone</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">(+212)</span>
                        </div>
                        <input name="phone" id="inputPhoneNumber" type="text" value="{{  old("phone") }}" class="form-control" placeholder="0610101010">
                    </div>
                </div><!-- form-group -->
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Ville de résidence<span class="tx-danger">*</span></label>
                    <input type="text" name="city" class="form-control"  data-parsley-required>
                </div>    
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Niveau d'experience <span class="tx-danger">*</span></label>
                    <select id="year_experience" name="year_experience" title="niveau experience" 
                      class="form-control">       
                       <option value="0 à 3ans">0 à 3ans</option>
                       <option value="3 à 5ans">3 à 5ans</option>
                       <option value="5 à 10ans">5 à 10ans</option>
                       <option value="+10ans">+10ans</option>
                    </select>
                </div>    
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Expérience <span class="tx-danger">*</span></label>
                    <textarea id="experience" name="experience" rows="5" cols="50" class="form-control " data-parsley-required></textarea>
                </div><!-- form-group -->
            </div>
            <button type="submit" class="btn btn-primary pd-x-20">Postuler maintenant</button>
        </div>
        <div class="wd-500">
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Niveau d'étude<span class="tx-danger">*</span></label>
                    <select class="form-control" name="study_level">
                            <option value="? undefined:undefined ?">Sélectionner</option>
                            <option value="bac">Bac</option>
                            <option value="bac1">Bac +1</option>
                            <option value="bac2">Bac +2</option>
                            <option value="bac3">Bac +3</option>
                            <option value="bac4">Bac +4</option>
                            <option value="bac5+">Bac +5 et plus</option>
                    </select>
                </div><!-- form-group -->
            </div>
            
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Études & Formation <span class="tx-danger">*</span></label>
                    <textarea id="study" name="study" rows="5" cols="50" class="form-control " data-parsley-required></textarea>
                </div><!-- form-group -->
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Titre du poste actuel<span class="tx-danger">*</span></label>
                    <input type="text" name="current_position" class="form-control"  data-parsley-required>
                </div><!-- form-group -->
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Date disponibilité à partir <span class="tx-danger">*</span></label>
                    <input type="date" name="start" class="form-control"  data-parsley-required>
                </div>
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>TJM <span class="tx-danger">*</span></label>
                    <input type="text" name="tjm" class="form-control" placeholder="" data-parsley-required>
                </div><!-- form-group -->
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Compétences <span class="tx-danger">*</span></label>
                    <select class="form-control select2" multiple="multiple" data-placeholder="" name="skill[]" style="width: 100%;"  data-parsley-required>
                    @foreach($skills as $skill)
                       <option value="{{$skill->value}}">{{$skill->label}}</option>
                    @endforeach
                    </select>
                </div><!-- form-group -->
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Langues <span class="tx-danger">*</span></label>
                    <input type="text" name="language" class="form-control" placeholder=""  data-parsley-required>
                </div><!-- form-group -->
            </div>
        </div>
    </form>
      
@endsection


@section("deps")
    <script src="{{ asset('lib/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('lib/parsleyjs/i18n/fr.js') }}"></script>
@endsection
