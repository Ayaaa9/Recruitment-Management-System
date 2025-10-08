@extends("master")

@section('title', 'Gérer les établissements')


@section("css")
    <style>
        @font-face {
            font-family: "Ionicons";
            src: url("{{ asset('assets/fonts/Ionicons.ttf') }}") format("truetype");
        }
    </style>
@endsection

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
    <div>
        <h4 class="mg-b-0 tx-spacing--1">Gérer vos clients</h4>
    </div>
    <div class="d-none d-md-block">
        @if(in_array(Auth::user()->type, ['super_admin']))
                <a class="btn btn-sm pd-x-15 btn-brand-02 btn-uppercase" href="{{ route('createOrganization') }}"> <i data-feather="plus"></i>Nouvel client</a>
        @endif
    </div>
</div>

<table class="table">
    <thead class="thead-primary">
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nom</th>
            <th scope="col">logo</th>
            <th scope="col"></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($organizations as $organization)
        <tr>
            <th scope="row">{{ $organization->id }}</th>
            <td>{{ $organization->name }}</td>
            <td>{{ $organization->logo }}</td>
            <td>
                @if($organization->published)
                    <a href="#" data-action="{{route('validateOrganization', ['id' => $organization->id])}}" class="btn btn-xs btn-outline-danger validate-btn" data-toggle="tooltip" data-placement="top" title="Désactiver" data-original-title="Désactiver"><i data-feather="x"></i></a>
                @else
                    <a href="#" data-action="{{route('validateOrganization', ['id' => $organization->id])}}" class="btn btn-xs btn-outline-success validate-btn" data-toggle="tooltip" data-placement="top" title="Valider" data-original-title="Valider"><i data-feather="check"></i></a>
                @endif
                <a href="{{ route('editOrganization', ['id' => $organization->id]) }}" class="btn btn-xs btn-outline-success" data-toggle="tooltip" data-placement="top" title="Modifier">
                    <i data-feather="edit-3"></i>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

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
                Êtes-vous sûr de vouloir modifier l'établissement ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="validateAction">Confirmer</button>
            </div>
        </div>
    </div>
</div>
      
@section("deps")
<script type="text/javascript">
    $(document).ready(function() {

        $(document).on("click", ".validate-btn", function() {
            var action = $(this).data("action");
            $("#validateModel").modal('toggle');
            $("#validateAction").click(function(){
            document.location.href = action
            })
        });
    });
</script>
@endsection      
@endsection