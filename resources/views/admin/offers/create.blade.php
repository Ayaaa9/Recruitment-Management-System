@extends('master')

@section('title', 'Nouvelle catégorie')

@section('css')
    <!--Plugin CSS file with desired skin-->
    <link rel="stylesheet" href="{{ asset('lib/ion-rangeslider/css/ion.rangeSlider.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('lib/bootstrap-tagsinput/bootstrap-tagsinput.css') }}" rel="stylesheet">

@endsection

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
        <div>
            <h4 class="mg-b-0 tx-spacing--1">Nouvelle offre</h4>
        </div>
    </div>
    <form id="form" class="d-flex justify-content-between"
        action="{{ action('App\Http\Controllers\OfferController@create') }}" method="post" enctype="multipart/form-data"
        data-parsley-validate>
        @csrf
        <div class="wd-500 d-flex flex-column">
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Titre de votre offre <span class="tx-danger">*</span></label>
                    <input type="text" name="caption" class="form-control wd-500 @error('caption') is-invalid @enderror"
                        placeholder="Titre de votre offre" value="{{ old('caption') }}" data-parsley-required>
                    <input type="hidden" class="form-control" name="coordinates" required>
                </div>
            </div>
            
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Contenu <span class="tx-danger">*</span></label>
                    <textarea type="text" name="content" cols="50" rows="5" class="form-control wd-500 @error('content') is-invalid @enderror"
                        placeholder="Lorem ipsum" data-parsley-required>{{ old('content') }}</textarea>
                </div>
            </div>
            @if(Auth::user()->type === "super_admin")
                <div class="d-md-flex mg-b-30">
                    <div class="form-group mg-b-0">
                        <label>Client <span class="tx-danger">*</span></label>
                        <select name="organization_id" class="form-control wd-500 @error('organization_id') is-invalid @enderror"
                            data-parsley-required>
                            <option value="" selected>Séléctionner un client</option>
                            @foreach ($organizations as $organization)
                                <option value="{{ $organization->id }}">{{ $organization->name }}</option>
                            @endforeach
                        </select>
                    </div><!-- form-group -->
                </div><!-- d-flex -->
                @endif
                <div class="d-md-flex mg-b-30">
                    <div class="form-group mg-b-0">
                        <label>Catégories <span class="tx-danger">*</span></label>
                        <select name="category_id" class="form-control wd-500 @error('category_id') is-invalid @enderror"
                            data-parsley-required>
                            <option value="" selected>Séléctionner une catégorie</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div><!-- form-group -->
                </div>  
                <div class="d-md-flex mg-b-30">
                    <div class="custom-file">
                        <input value="{{ old('photo') }}" type="file" accept="image/*" class="custom-file-input"
                            id="coverFile" name="photo" />
                        <label class="custom-file-label" for="coverFile">Photo de l'offre<span
                                class="tx-danger">*</span></label>
                    </div>
                </div>
        </div>
        <div class="wd-500">
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Profil recherché<span class="tx-danger">*</span></label>
                    <textarea type="text" name="profil_search" cols="50" rows="5" class="form-control wd-500 "
                        placeholder="Lorem ipsum" data-parsley-required>{{ old('profil_search') }}</textarea>
                </div>
            </div>
                <div class="d-md-flex mg-b-30">
                    <div class="form-group mg-b-0">
                        <label>Valeur de l'offre en MAD</label>
                        <input type="number" name="price" class="form-control @error('percentage') is-invalid @enderror"
                            placeholder="2000" data-parsley-required />
                    </div><!-- form-group -->
                </div>
                <div class="form-group mg-b-0">
                    <label>Type de contrat <span class="tx-danger">*</span></label>
                    <select name="type_contract" class="form-control wd-500"
                        data-parsley-required>
                        <option value="" selected>Séléctionner le type</option>
                        <option value="cdi">CDI</option>
                        <option value="cdd">CDD</option>
                    </select>
                </div>
                <div class="d-md-flex mg-b-30">
                    <div class="form-group mg-b-0">
                        <label for="">Offre Géolocalisée - Adresse </label>
                        <input id="google" value="" type="text" class="form-control wd-500" name="address"
                            placeholder="1 Rue des Palmiers" autocomplete="off" />
                    </div>
                </div><!-- d-flex -->
                <div class="d-md-flex mg-b-30">
                    <div class="form-group mg-b-0">
                        <label>Villes de l'offre</label>
                        <input id="cities" value="{{ old('cities') }}" type="text" name="cities"
                            class="form-control js-range-slider @error('cities') is-invalid @enderror"
                            placeholder="Marrakech, Agadir, Casablanca" data-parsley-required />
                    </div><!-- form-group -->
                </div><!-- d-flex -->
                <!-- d-flex -->
                
                <button type="submit" class="btn btn-brand-02 pd-x-20">Créer</button>
            </div>
            

    </form>
@endsection


@section('deps')
    <script src="{{ asset('lib/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('lib/parsleyjs/i18n/fr.js') }}"></script>
    <script src="{{ asset('lib/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('lib/bootstrap-tagsinput/bootstrap-tagsinput.min.js') }}"></script>
    <script src="{{ asset('lib/typeahead.js/typeahead.bundle.min.js') }}"></script>
    <script type="text/javascript"
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAZ9q5lyU4xp22g2_y_C4UtjJBwisbXf6k&libraries=places&callback=initMap"></script>
    <script type="text/javascript">
        var cities = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace('name'),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            prefetch: {
                url: "{{ asset('assets/data/ville.json') }}",
                filter: function(list) {
                    return $.map(list, function(cityname) {
                        return {
                            name: cityname
                        };
                    });
                }
            }
        });

        cities.initialize();

        var elt = $('#cities');
        elt.tagsinput({
            typeaheadjs: {
                name: 'cities',
                displayKey: 'name',
                valueKey: 'name',
                source: cities.ttAdapter()
            }
        });

        var input = document.getElementById('google');
        var autocomplete = new google.maps.places.Autocomplete(input);

        google.maps.event.addListener(autocomplete, 'place_changed', function() {
            var place = autocomplete.getPlace();
            var lat = place.geometry.location.lat();
            var lng = place.geometry.location.lng();

            $('input[name="coordinates"]').val(lat + ',' + lng)

        });
    </script>
@endsection
