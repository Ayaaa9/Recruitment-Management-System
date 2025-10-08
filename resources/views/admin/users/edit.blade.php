@extends("master")

@section('title', 'Fiche utilisateur')


@section('content')
 
<style>
.btn-primary svg {
    filter: brightness(10);
    -webkit-filter: brightness(10);
}
</style>
<div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
    <div>
        <h4 class="mg-b-0 tx-spacing--1">la fiche utilisateur</h4>
    </div>
</div>


<div>
    <form method="POST" action="{{ action('App\Http\Controllers\UserController@updateInfos') }}">
    @csrf
    <input type="hidden" value="{{ $user->id }}" name="user_id" />
    <ul class="pd-l-0">
        <li class="list-group-item d-flex align-items-center">
            <img src="{{ $user->verified ? asset('assets/img/verified.png') : asset('assets/img/unverified.png')  }}" class="wd-30 rounded-circle mg-r-15" alt="">
            <div>
                <span class="d-block tx-11 text-muted">Nom complet</span>
                <input value="{{ $user->name }}" type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror" placeholder="Name"
                        data-parsley-required />
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">Date de naissance</span>
                <input value="{{ $user->birthdate }}" type="date" name="birthdate"
                        class="form-control @error('birthdate') is-invalid @enderror" placeholder="Date de naissance"
                        data-parsley-required />
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">Ville</span>
                <input value="{{ $user->city }}" type="text" name="city"
                        class="form-control @error('city') is-invalid @enderror" placeholder="Ville"
                        data-parsley-required />
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">C.I.N</span>
                <input value="{{ $user->cin }}" type="text" name="cin"
                        class="form-control @error('cin') is-invalid @enderror" placeholder="C.I.N.E"
                        data-parsley-required />
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">Numéro de téléphone</span>
                <input value="{{ $user->phone }}" type="text" name="phone"
                        class="form-control @error('phone') is-invalid @enderror" placeholder="0674545743"
                        data-parsley-required />
            </div>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <div>
                <span class="d-block tx-11 text-muted">Numéro de série du pass</span>
                <h6 class="tx-13 tx-inverse tx-semibold mg-b-0">{{ Str::limit($user->serial_number, 100) }}</h6>
            </div>
        </li>
        @if($user->type == "user")
        @php
            $comment = $user->comment;
                if($user->comment) {
                    $comment = '';
            }
        @endphp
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
        <li class="list-group-item d-flex align-items-center cin">
            <div class="wd-100p">
                <span class="d-block tx-11 text-muted">Selfie</span>
                <div class="d-flex justify-content-between">
                    <img src="{{ $user->selfie_url }}" class="img-thumbnail" alt="Selfie">
                </div>
            </div>
        </li>
        @endif
        
        <div class="actions-btn">
        <button type="submit" class="mr-2 mg-t-10 btn btn-brand-02 btn-sm pd-x-10 btn-uppercase"> <i data-feather="save"></i> Modifier les informations</button>
        
            <a href="#" data-action='{{ route("toggleVerified", ["id" => $user->id]) }}' class="mr-2 mg-t-10 btn btn-primary btn-sm pd-x-10 btn-uppercase validate-btn">
                <i data-feather="x"></i>
                @if($user->verified == 0)
                Activer
                @else
                Désactiver
                @endif            
            </a>

            @if($user->verified == 0)
            <a href="#" data-action='{{ route("incompleteUser", ["id" => $user->id, "comment" => $comment] ) }}' class="mr-2 mg-t-10 btn btn-primary btn-sm pd-x-10 btn-uppercase complete-btn">
                <i data-feather="plus-circle"></i>Dossier incomplet</a>

            <a href="#" data-action='{{ route("refuseUser", ["id" => $user->id, "comment" => $comment] ) }}' class="mr-2 mg-t-10 btn btn-primary btn-sm pd-x-10 btn-uppercase refused-btn"><svg version="1.0" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" viewBox="0 0 512.000000 512.000000"
                    preserveAspectRatio="xMidYMid meet">
                    <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#dc3545" stroke="none">
                       <path d="M2330 5110 c-494 -48 -950 -230 -1350 -538 -195 -150 -448 -432 -594
                          -662 -63 -99 -186 -351 -230 -471 -51 -139 -103 -344 -128 -504 -31 -200 -31
                          -550 0 -750 43 -273 114 -500 237 -750 132 -269 269 -460 489 -681 221 -220
                          412 -357 681 -489 247 -121 469 -192 745 -237 195 -31 565 -31 760 0 276 45
                          498 116 745 237 269 132 460 269 681 489 220 221 357 412 489 681 123 250 194
                          477 237 750 31 200 31 550 0 750 -43 273 -114 500 -237 750 -132 269 -269 460
                          -489 681 -221 220 -412 357 -681 489 -246 121 -474 193 -740 235 -147 23 -475
                          34 -615 20z m494 -475 c358 -50 659 -167 938 -365 50 -36 93 -70 95 -75 2 -6
                          -656 -669 -1461 -1474 -1253 -1253 -1467 -1463 -1480 -1452 -25 21 -161 230
                          -210 321 -265 502 -310 1117 -122 1656 105 300 268 557 500 790 327 327 719
                          525 1171 594 154 23 421 26 569 5z m1446 -873 c387 -547 487 -1255 266 -1888
                          -105 -300 -268 -557 -500 -790 -331 -330 -722 -527 -1181 -595 -420 -62 -889
                          19 -1265 217 -91 49 -300 185 -321 210 -11 13 199 227 1452 1480 805 805 1468
                          1463 1474 1461 5 -2 39 -45 75 -95z"/>
                    </g>
                 </svg>
                 Dossier rejete</a>
            @endif     
        </div>
                    
    </ul> 
    </form>
</div>



<div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" id="validateModel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir valider le Pass ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="validateAction">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" id="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer l'utilisateur ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="deleteAction">Supprimer</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" id="refusedModal" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Motifs de refus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <textarea id="comment" type="textarea" name="comment" class="form-control" rows="5" cols="50" placeholder="commentaire" value=""></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="refusedAction">Envoyer</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" id="completModal" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Dossier incomplet</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <textarea id="comment_complete" type="textarea" name="comment" class="form-control" rows="5" cols="50" placeholder="commentaire" value=""></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="completeAction">Envoyer</button>
            </div>
        </div>
    </div>
</div>

@endsection


@section('deps')
<script type="text/javascript">

    $(document).ready(function() {
    

        $(document).on("click", ".validate-btn", function() {
            var action = $(this).data("action");
            $("#validateModel").modal('toggle');
            $("#validateAction").click(function(){
            document.location.href = action
            })
        });

        $(document).on('click', ".delete-btn", function() {
            var action = $(this).data("action");
            $("#deleteModal").modal('toggle');
            $("#deleteAction").click(function(){
            document.location.href = action
            })
        });
        $(document).on('click', ".refused-btn", function() {
            var action = $(this).data("action");
            $("#refusedModal").modal('toggle');
            $("#refusedAction").click(function(){
                var comment = $("#comment").val();
                document.location.href = action.concat("/", comment)
            })
        });
        
        $(document).on('click', ".complete-btn", function() {
            var action = $(this).data("action");
            $("#completModal").modal('toggle');
            $("#completeAction").click(function(){
                var comment = $("#comment_complete").val();
                document.location.href = action.concat("/", comment)
            })
        });
    } );

   

</script>
    
@endsection


