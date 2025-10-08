@extends("master")

@section('title', 'Gérer les catégories')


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
        <h4 class="mg-b-0 tx-spacing--1">Gérer les catégories</h4>
    </div>
    <div class="d-none d-md-block">
        <a class="btn btn-sm pd-x-15 btn-brand-02 btn-uppercase" href="{{ route('createCategory') }}"> <i data-feather="plus"></i>Nouvelle catégorie</a>
    </div>
</div>

<table class="table">
    <thead class="thead-primary">
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nom</th>
            <th scope="col">Icon</th>
            <th scope="col"></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
        <tr>
            <th scope="row">{{ $category->id }}</th>
            <td>{{ $category->name }}</td>
            <td>{{ $category->icon }}</td>
            <td>
                @if($category->published)
                    <a href="#" data-action="{{route('validateCategory', ['id' => $category->id])}}" class="btn btn-xs btn-outline-danger validate-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Désapprouver"><i data-feather="x"></i></a>
                @else
                    <a href="#" data-action="{{route('validateCategory', ['id' => $category->id])}}" class="btn btn-xs btn-outline-success validate-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Approuver"><i data-feather="check"></i></a>
                @endif
                <a href="{{ route('editCategory', ['id' => $category->id]) }}" class="btn btn-xs btn-outline-success" data-toggle="tooltip" data-placement="top" title="Modifier">
                    <i data-feather="edit-3"></i>
                </a>
                <a href="{{ route('deleteCategory', ['id' => $category->id]) }}" class="btn btn-xs btn-outline-danger delete-btn" data-toggle="tooltip" data-placement="top" title="Supprimer"><i data-feather="trash"></i>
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
                Êtes-vous sûr de vouloir modifier la catégorie ?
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