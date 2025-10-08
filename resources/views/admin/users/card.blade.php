@extends("master")

@section('title', 'Fiche utilisateur')


@section('content')

<div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
    <div>
        <h4 class="mg-b-0 tx-spacing--1">Voir la fiche utilisateur</h4>
    </div>

    <div class="d-none d-md-block">
        <a class="btn btn-sm pd-x-15 {{$user->verified ? 'btn-danger' : 'btn-success'}} btn-uppercase" href="{{ route("toggleVerified", ['id' => $user->id])}}"> <i data-feather="toggle-left"></i> Modifier le status du Pass</a>
    </div>
</div>


<div>
    <ul class="pd-l-0">
        <li class="list-group-item d-flex align-items-center">
            <img src="{{ $user->verified ? asset('assets/img/verified.png') : asset('assets/img/unverified.png')  }}" class="wd-30 rounded-circle mg-r-15" alt="">
            <div>
                <span class="d-block tx-11 text-muted">Nom complet</span>
                <h6 class="tx-13 tx-inverse tx-semibold mg-b-0">{{ $user->name }}</h6>
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">Date de naissance</span>
                <h6 class="tx-13 tx-inverse tx-semibold mg-b-0">{{ $user->birthdate }}</h6>
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">Ville</span>
                <h6 class="tx-13 tx-inverse tx-semibold mg-b-0">{{ $user->city }}</h6>
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">C.I.N</span>
                <h6 class="tx-13 tx-inverse tx-semibold mg-b-0">{{ $user->cin }}</h6>
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">Numéro de téléphone</span>
                <h6 class="tx-13 tx-inverse tx-semibold mg-b-0">{{ $user->phone }}</h6>
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">Numéro de série du pass</span>
                <h6 class="tx-13 tx-inverse tx-semibold mg-b-0">{{ Str::limit($user->serial_number, 100) }}</h6>
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center cin">
            <div class="wd-100p">
                <span class="d-block tx-11 text-muted">Photo d'identité</span>
                <div class="d-flex justify-content-between">
                    <img src="{{ $user->cin_url }}" class="img-thumbnail" alt="ID">
                    <div>
                        <img src="data:image/png;base64, {!! base64_encode($user->qrcode) !!} ">
                    </div>
                </div>
            </div>
        </li>
        @if($user->type === "user")
        <li class="list-group-item d-flex align-items-center cin">
            <div class="wd-100p">
                <span class="d-block tx-11 text-muted">Selfie</span>
                <div class="d-flex justify-content-between">
                    <img src="{{ $user->selfie_url }}" class="img-thumbnail" alt="Selfie">
                </div>
            </div>
        </li>
        @endif
    </ul> 
</div>
      
@endsection


