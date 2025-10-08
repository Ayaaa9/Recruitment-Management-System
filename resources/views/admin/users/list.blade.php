@extends("master")

@section('title', 'Gérer les utilisateurs')


@section("css")
<link href="{{ asset('assets/css/ionicons.min.css') }}" rel="stylesheet">
@endsection 
<style>
.btn-outline-danger:hover svg {
    filter: brightness(10);
    -webkit-filter: brightness(10);
}
</style>

@section('content')

    <div class="mb-3">
        <h4 class="mg-b-0 tx-spacing--1">Gestion des utilisateurs</h4>
    </div>
<div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
    
    <div class="d-flex">
        <div>
            <label for="city">Recherche</label>
            <input type="text" name="recherche" id="recherche" class="form-control" placeholder="recherche">
        </div>
    </div>
    <div class="d-md-block">
        @if (in_array(Auth::user()->type, ['super_admin']))
        <a class="btn btn-sm pd-x-15 btn-outline-dark  btn-uppercase" href="{{ route('createUser') }}"> <i data-feather="plus"></i> Créer accès client</a>
        @endif
        
    </div>
</div>

{!! $dataTable->table(['class' => 'table table-striped table-sm']) !!}

@endsection



@section('deps')
{!! $dataTable->scripts() !!}
<script src="//cdn.datatables.net/1.10.11/js/jquery.dataTables.min.js"></script>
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
        $('#recherche').change(function(){
            $('#users').DataTable().draw();
        });
        
    } );

   

</script>
    
@endsection