@extends('master')

@section('title', 'Modifier compétence')


@section('content')

    <div class="d-sm-flex align-items-center justify-content-between mg-b-20 mg-lg-b-25 mg-xl-b-30">
        <div>
            <h4 class="mg-b-0 tx-spacing--1">Modifier la compétence</h4>
        </div>
    </div>


    <form id="form" class="d-flex justify-content-between" action="{{ url('admin/skills/edit', ['id' => $skill->id]) }}"
        method="post" enctype="multipart/form-data" data-parsley-validate>
        @csrf
        <div class="zd-500">
            <div class="d-md-flex mg-b-30">
                <div class="form-group mg-b-0">
                        <label>Nom de compétence <span class="tx-danger">*</span></label>
                        <input type="text" name="title" class="form-control wd-500 mg-b-10" placeholder="Arabe"
                            value="{{ $skill->title }}" data-parsley-required>
                </div><!-- form-group -->
            </div>
            <button type="submit" class="btn btn-primary pd-x-20">Modifier</button>
        </div>
    </form>

@endsection


@section('deps')
    <script src="{{ asset('lib/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('lib/parsleyjs/i18n/fr.js') }}"></script>
@endsection
