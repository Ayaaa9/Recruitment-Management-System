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
            <h4 class="mg-b-0 tx-spacing--1">Modifier une offre</h4>
        </div>
    </div>
    <form id="form" class="d-flex justify-content-between" action="{{ url('offers/edit', ['id' => $offer->id]) }}"
        method="post" enctype="multipart/form-data" data-parsley-validate>
        <div class="wd-500">
            @csrf
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Titre de votre offre <span class="tx-danger">*</span></label>
                    <input type="text" name="caption" class="form-control wd-500 @error('caption') is-invalid @enderror"
                        placeholder="Offre" value="{{ $offer->caption }}" data-parsley-required>
                    <input value="{{ $offer->coordinates }}" type="hidden" class="form-control" name="coordinates"
                        required>
                </div><!-- form-group -->
            </div><!-- d-flex -->
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Contenu <span class="tx-danger">*</span></label>
                    <textarea type="text" name="content" class="form-control wd-500 @error('content') is-invalid @enderror"
                        placeholder="Lorem ipsum" data-parsley-required>{{ $offer->content }}</textarea>
                </div><!-- form-group -->
            </div><!-- d-flex -->
            <div class="d-md-flex mg-b-30">
                <div class="custom-file">
                    <input value="{{ $offer->photo }}" type="file" accept="image/*" class="custom-file-input"
                        id="coverFile" name="photo" />
                    <label class="custom-file-label" for="coverFile">Photo de l'offre</label>
                </div>
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label for="">Offre Géolocalisée - Adresse </label>
                    <input id="google" value="{{ $offer->address }}" type="text" class="form-control wd-500"
                        name="address" placeholder="1 Rue des Palmiers" autocomplete="off" />
                </div>
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-r-10">
                    <label>Tarif Normal</label>
                    <input value="{{ $offer->percentage }}" type="number" name="percentage"
                        class="form-control  @error('percentage') is-invalid @enderror" placeholder="120"
                        data-parsley-required />
                </div><!-- form-group -->
                <div class="form-group mg-b-0">
                    <label>Valeur de l'offre en MAD</label>
                    <input value="{{ $offer->price }}" type="number" name="price"
                        class="form-control @error('percentage') is-invalid @enderror" placeholder="200"
                        data-parsley-required />
                </div><!-- form-group -->
            </div><!-- d-flex -->
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Villes de l'offre</label>
                    <input id="cities" value="
                        @if(json_decode($offer->cities))
                            @foreach (json_decode($offer->cities) as $key => $city)
                                    {{$city->name}},
                            @endforeach
                        @else
                            {{$offer->cities}}
                        @endif 
                               
                    " type="text" name="cities"
                        class="form-control js-range-slider @error('cities') is-invalid @enderror"
                        placeholder="Marrakech, Agadir, Casablanca" data-parsley-required />
                </div><!-- form-group -->
            </div><!-- d-flex -->
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Catégories <span class="tx-danger">*</span></label>
                    <select name="category_id" class="form-control wd-500 @error('category_id') is-invalid @enderror"
                        data-parsley-required>
                        <option value="" selected>Séléctionner une catégorie</option>
                        @foreach ($categories as $category)
                            <option {{ $offer->category_id == $category->id ? 'selected' : '' }}
                                value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div><!-- form-group -->
            </div><!-- d-flex -->
            @if(Auth::user()->type === "super_admin")
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label>Établissement <span class="tx-danger">*</span></label>
                    <select name="organization_id" class="form-control wd-500 @error('organization_id') is-invalid @enderror"
                        data-parsley-required>
                        <option value="" selected>Séléctionner un établissement</option>
                        @foreach ($organizations as $organization)
                            <option {{ $offer->organization_id == $organization->id ? 'selected' : '' }}
                                value="{{ $organization->id }}">{{ $organization->name }}</option>
                        @endforeach
                    </select>
                </div><!-- form-group -->
            </div><!-- d-flex -->
            @endif
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                    <label for="">Lien externe</label>
                    <input value="{{ $offer->link }}" type="text" class="form-control wd-500" name="link"
                        placeholder="https://google.com" autocomplete="off" />
                </div>
            </div>
            <div class="d-md-flex mg-b-30">
                <div class="custom-control custom-checkbox">
                    <input {{ $offer->promocode ? 'checked' : ''}} name="promocode" type="checkbox" class="custom-control-input" id="customCheck1">
                    <label class="custom-control-label" for="customCheck1">Cet offre nécessite une génération de codes</label>
                </div>
            </div>  
            <button type="submit" class="btn btn-brand-02 pd-x-20">Modifier maintenant</button>
        </div>

        <div class="wd-500 d-flex flex-column">
            <label>Photo de l'offre actuelle:</label>
            <img class="offer-photo" src="{{ $offer->photo_url }}" />
                <div class="zd-500">
                    <div class="d-md-flex mg-b-30">
                        <div class="form-group mg-b-0">
                                <label>Traductions <span class="tx-danger">*</span> 🇲🇦🇫🇷🇬🇧 ⵣ</label><br>
                                <label>Titre de votre offre <span class="tx-danger">*</span></label>
                                <input type="text" name="caption_ar" class="form-control wd-500 mg-b-10" placeholder="Arabe"
                                    value="@if(isset($offer->getTranslations('caption')['ar'])) {{ $offer->getTranslations('caption')['ar'] }} @endif" data-parsley-required>
                                <input type="text" name="caption_fr" class="form-control wd-500  mg-b-10" placeholder="Francais"
                                value="@if(isset($offer->getTranslations('caption')['fr'])) {{ $offer->getTranslations('caption')['fr'] }}  @endif" data-parsley-required>
                                <input type="text" name="caption_en" class="form-control wd-500  mg-b-10" placeholder="Anglais"
                                value="@if(isset($offer->getTranslations('caption')['en'])) {{ $offer->getTranslations('caption')['en'] }}  @endif" data-parsley-required>
                                <input type="text" name="caption_tif" class="form-control wd-500  mg-b-10" placeholder="Tifinagh"
                                value="@if(isset($offer->getTranslations('caption')['tif'])) {{ $offer->getTranslations('caption')['tif'] }} @endif" data-parsley-required>
                        </div><!-- form-group -->
                    </div><!-- d-flex -->
                    <div class="d-md-flex mg-b-30">
                        <div class="form-group mg-b-0">
                                
                                <label>Contenu <span class="tx-danger">*</span></label>
                                <textarea type="text" name="content_ar" class="form-control wd-500 mg-b-10 " placeholder="Arabe" data-parsley-required>@if(isset($offer->getTranslations('content')['ar'])) {{ $offer->getTranslations('content')['ar'] }} @endif</textarea>
                                <textarea type="text" name="content_fr" class="form-control wd-500 mg-b-10 " placeholder="Francais" data-parsley-required>@if(isset($offer->getTranslations('content')['fr'])) {{ $offer->getTranslations('content')['fr'] }} @endif</textarea>
                                <textarea type="text" name="content_en" class="form-control wd-500 mg-b-10 " placeholder="Anglais" data-parsley-required>@if(isset($offer->getTranslations('content')['en'])) {{ $offer->getTranslations('content')['en'] }} @endif</textarea>
                                <textarea type="text" name="content_tif" class="form-control wd-500 mg-b-10 " placeholder="Tifinagh" data-parsley-required>@if(isset($offer->getTranslations('content')['tif'])) {{ $offer->getTranslations('content')['tif'] }} @endif</textarea>
                                
                        </div><!-- form-group -->
                    </div><!-- d-flex -->
                </div>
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
