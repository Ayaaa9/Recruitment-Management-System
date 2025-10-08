@extends("master")

@section('title', 'Modifier le client')


@section('content')

<div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
    <div>
        <h4 class="mg-b-0 tx-spacing--1">Modifier le client</h4>
    </div>
</div>


<form id="form" class="d-flex justify-content-between" action="{{ url('admin/clients/edit', ['id' => $organization->id]) }}" method="post" enctype="multipart/form-data" data-parsley-validate>
    @csrf
    <div class="zd-500">
        <div class="d-md-flex mg-b-30">
            <div class="form-group mg-b-0">
                <label>Nom de client *</label>
                <input type="text" name="name" class="form-control wd-500 mg-b-10" placeholder="Nom client" value="{{ $organization->name }}" data-parsley-required>
            </div><!-- form-group -->
        </div>
        <div class="d-md-flex mg-b-30">
            <div class="form-group mg-b-0">
                <label for="">Personnaliser logo client *</label>
                <div class="custom-file">
                    <input value="{{ $organization->logo }}" type="file" accept="image/*" class="custom-file-input"
                        id="coverFile" name="logo" data-parsley-required/>
                    <label class="custom-file-label" for="coverFile">Logo client</label>
                </div>
            </div>
        </div>
        <div class="d-md-flex mg-b-30">
            <div class="form-group mg-b-0">
                <label for="caption">À propos de client *</label>
                 <textarea id="about_us" class="form-control" name="about_us" rows="5" cols="50" data-parsley-required>{{ $organization->about_us }}
                </textarea>
            </div>
        </div>
        
        
        @if(Auth::user()->type == 'super_admin')
        <div class="d-md-flex mg-b-30">
            <div class="form-group mg-b-0">
                <label for="type">Responsable</span></label>
                <select class="form-control" name="owner_id">
                    <option value="">Séléctionner un responsable</option>
                    @foreach ($users as $user)
                        <option {{ $user->id == $organization->owner_id ? 'selected' : '' }} value="{{ $user->id }}">{{ $user->email }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @endif

        <button type="submit" class="btn btn-brand-02 pd-x-20">Modifié maintenant</button>
  </div>
</form>
      
@endsection


@section("deps")
    <script src="{{ asset('lib/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('lib/parsleyjs/i18n/fr.js') }}"></script>
@endsection