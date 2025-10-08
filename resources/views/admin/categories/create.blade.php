@extends("master")

@section('title', 'Nouvelle catégorie')


@section('content')

<div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
    <div>
        <h4 class="mg-b-0 tx-spacing--1">Nouvelle catégorie</h4>
    </div>
</div>


<form id="form" class="d-flex justify-content-between" action="{{ action('App\Http\Controllers\CategoryController@create') }}" method="post" enctype="multipart/form-data" data-parsley-validate>
    @csrf
    <div class="zd-500">
        <div class="d-md-flex mg-b-30">
            <div class="form-group mg-b-0">
                <label>Nom de la catégorie <span class="tx-danger">*</span></label>
                <input type="text" name="name" class="form-control wd-500 mg-b-10" placeholder="Nom de la catégorie" data-parsley-required>
            </div><!-- form-group -->
        </div><!-- d-flex -->
        <div class="d-md-flex mg-b-30">
            <div class="form-group mg-b-0">
                <label>Icon *</label>
                <div class="custom-file">
                    <input  type="file" accept="image/*" class="custom-file-input"
                        id="coverFile" name="icon" data-parsley-required/>
                    <label class="custom-file-label" for="coverFile">Icon</label>
                </div>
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