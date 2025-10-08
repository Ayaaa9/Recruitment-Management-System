@extends("master")

@section('title', 'modifié candidat')
@if(Auth::user()->type == "super_admin")
@section('content')

<div class="postuler">   

    <form id="form" class="d-flex justify-content-between" action="{{ url('admin/candidates/edit', ['id' => $candidate->id]) }} }}" method="post" enctype="multipart/form-data" data-parsley-validate>
    @csrf
    <div class="wd-500">
            @csrf
            <div class="form-row">
                <div class="form-group  col-md-6">
                    <label>Nom <span class="tx-danger">*</span></label>
                    <input type="text" name="lastname" class="form-control" placeholder="Nom" value="{{ $candidate->lastname }}"  data-parsley-required>
                </div><!-- form-group -->
                <div class="form-group col-md-6">
                    <label>Prénom <span class="tx-danger">*</span></label>
                    <input type="text" name="firstname" class="form-control " placeholder="Prénom" value="{{ $candidate->firstname }}"  data-parsley-required>
                </div><!-- form-group -->
            </div><!-- d-flex -->

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Email <span class="tx-danger">*</span></label>
                    <input type="email" name="email" class="form-control " placeholder="mail@exemple.com" value="{{$candidate->email }}" data-parsley-required>
                </div>
                <div class="form-group col-md-6">
                    <label>Numéro de téléphone</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">(+212)</span>
                        </div>
                        <input name="phone" id="inputPhoneNumber" type="text" value="{{  $candidate->phone }}" class="form-control" placeholder="0610101010">
                    </div>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Ville de résidence<span class="tx-danger">*</span></label>
                    <input type="text" name="city" class="form-control" value="{{  $candidate->city }}" data-parsley-required="">
                </div>    
                <div class="form-group col-md-6">
                    <label>Titre du poste actuel<span class="tx-danger">*</span></label>
                    <input type="text" name="current_position" class="form-control" value="{{  $candidate->current_position }}" data-parsley-required="">
                </div>    
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Expériences <span class="tx-danger">*</span></label>
                    <textarea id="experience" name="experience" value="{{  $candidate->experience }}" rows="5" cols="50" class="form-control " data-parsley-required>{{  $candidate->experience }}</textarea>
                </div><!-- form-group -->
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Niveau d'experience <span class="tx-danger">*</span></label>
                    <select id="year_experience" name="year_experience" title="niveau experience" 
                      class="form-control">       
                       <option value="0 à 3ans" @if($candidate->year_experience == "0 à 3ans") selected="selected" @endif>0 à 3ans</option>
                       <option value="3 à 5ans" @if($candidate->year_experience == "3 à 5ans") selected="selected" @endif>3 à 5ans</option>
                       <option value="5 à 10ans" @if($candidate->year_experience == "5 à 10ans") selected="selected" @endif>5 à 10ans</option>
                       <option value="+10ans" @if($candidate->year_experience == "+10ans") selected="selected" @endif>+10ans</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-brand-02 pd-x-20">Enregistrer</button>
            @if (Auth::user()->type == "super_admin") 
                <a href="{{ route('generatecv', $candidate->id) }}">Générer cv</a>
            @endif
            
        </div>
        <div class="wd-500">
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Niveau d'étude<span class="tx-danger">*</span></label>
                    <select class="form-control" name="study_level">
                            <option value="? undefined:undefined ?">Sélectionner</option>
                            <option value="bac" @if($candidate->study_level == "bac") selected="selected" @endif>Bac</option>
                            <option value="bac1" @if($candidate->study_level == "bac1") selected="selected" @endif>Bac +1</option>
                            <option value="bac2" @if($candidate->study_level == "bac2") selected="selected" @endif>Bac +2</option>
                            <option value="bac3" @if($candidate->study_level == "bac3") selected="selected" @endif>Bac +3</option>
                            <option value="bac4" @if($candidate->study_level == "bac4") selected="selected" @endif>Bac +4</option>
                            <option value="bac5+" @if($candidate->study_level == "bac5+") selected="selected" @endif>Bac +5 et plus</option>
                    </select>
                </div><!-- form-group -->
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Études & Formation <span class="tx-danger">*</span></label>
                    <textarea id="study" name="study"  rows="5" cols="50" class="form-control " data-parsley-required>{{  $candidate->study }}</textarea>
                </div><!-- form-group -->
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Début <span class="tx-danger">*</span></label>
                    <input type="date" name="start" value="{{  $candidate->start }}" class="form-control"  data-parsley-required>
                </div>
                <div class="form-group col-md-6">
                    <label>fin <span class="tx-danger">*</span></label>
                    <input type="date" name="fin" value="{{  $candidate->fin }}" class="form-control">
                </div>
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>TJM <span class="tx-danger">*</span></label>
                    <input type="text" name="tjm" value="{{  $candidate->tjm }}" class="form-control" placeholder="" data-parsley-required>
                </div><!-- form-group -->
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label for="skill">Compétences <span class="tx-danger">*</span></label>
                    <select class="form-control select2" multiple="multiple" name="skill[]" style="width: 100%;"  >
                    @foreach($skills as $skill)'
                       <option value="{{$skill->value}}" @foreach($candidate->skill as $skill_candidate) @if($skill->value == $skill_candidate->id) selected="selected" @endif @endforeach>{{$skill->label}}</option>
                    @endforeach
                    </select>
                </div><!-- form-group -->
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Langues <span class="tx-danger">*</span></label>
                    <input type="text" name="language" value="{{  $candidate->language }}" class="form-control" placeholder=""  data-parsley-required>
                </div><!-- form-group -->
            </div>
        </div>
    </form>
      
@endsection


@section("deps")
    <script src="{{ asset('lib/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('lib/parsleyjs/i18n/fr.js') }}"></script>
@endsection
@endif