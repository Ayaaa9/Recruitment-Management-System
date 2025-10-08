@extends("master")

@section('title', 'Gérer les offres')


@section("css")
<link href="{{ asset('assets/css/ionicons.min.css') }}" rel="stylesheet">
@endsection 

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
    <div>
        <h4 class="mg-b-0 tx-spacing--1">Gérer les offres</h4>
    </div>
    <div class="d-md-block">
        <a class="btn btn-sm pd-x-15 btn-brand-02 btn-uppercase" href="{{ route('createOffer') }}"> <i data-feather="plus"></i>Nouvelle offre</a>
    </div>
</div>


{!! $dataTable->table(['class' => 'table table-striped table-sm']) !!}

@endsection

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
                Êtes-vous sûr de vouloir valider l'offre ?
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
                Êtes-vous sûr de vouloir supprimer l'offre ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="deleteAction">Supprimer</button>
            </div>
        </div>
    </div>
</div>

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
        } );
    </script>
@endsection
