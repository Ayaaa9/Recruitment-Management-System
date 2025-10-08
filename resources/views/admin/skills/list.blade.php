@extends("master")

@section('title', 'Gérer les compétences')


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
        <h4 class="mg-b-0 tx-spacing--1">Gérer les compétences</h4>
    </div>
    <div class="d-none d-md-block">
        <a class="btn btn-sm pd-x-15 btn-brand-02 btn-uppercase" href="{{ route('createSkill') }}"> <i data-feather="plus"></i>Nouvelle compétence</a>
    </div>
</div>

<table class="table">
    <thead class="thead-primary">
        <tr>
            <th scope="col">ID</th>
            <th scope="col">titre</th>
            <th scope="col"></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($skills as $skill)
        <tr>
            <th scope="row">{{ $skill->id }}</th>
            <td>{{ $skill->title }}</td>
            <td>
                <a href="{{ route('editSkill', ['id' => $skill->id]) }}" class="btn btn-xs btn-outline-success" data-toggle="tooltip" data-placement="top" title="Modifier">
                    <i data-feather="edit-3"></i>
                </a>

                <a href="{{ route('deleteSkill', ['id' => $skill->id]) }}" class="btn btn-xs btn-outline-danger delete-btn" data-toggle="tooltip" data-placement="top" title="Supprimer"><i data-feather="trash"></i>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection