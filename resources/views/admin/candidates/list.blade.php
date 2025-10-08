@extends("master")

@section('title', 'Gérer les candidats')


@section("css")
<link href="{{ asset('assets/css/ionicons.min.css') }}" rel="stylesheet">
@endsection 

@section('content')

    <div class="mb-3">
        <h4 class="mg-b-0 tx-spacing--1">Gestion les candidats</h4>
    </div>

{!! $dataTable->table(['class' => 'table table-striped table-sm']) !!}

@endsection



@section('deps')
{!! $dataTable->scripts() !!}
<script src="//cdn.datatables.net/1.10.11/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">

    $(document).ready(function() {
    

        
    } );

   

</script>
    
@endsection