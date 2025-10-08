@extends("master")

@section("title", "Se connecter à votre compte")

@section("content")
<div class="media align-items-stretch justify-content-center ht-100p pos-relative">
    <form class="sign-wrapper" action="{{ action('App\Http\Controllers\AuthController@attempt') }}" method="post" data-parsley-validate >
        @csrf
        <div class="wd-500">
            <h3 class="tx-color-01 mg-b-5 text-center">Espace client</h3>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="exemple@mail.com" required>
            </div>
            <div class="form-group">
                <div class="d-flex justify-content-between mg-b-5">
                    <label class="mg-b-0-f">Mot de passe</label>
                    <a href="" class="tx-13">Mot de passe oublié?</a>
                </div>
                <input type="password" name="password" class="form-control" placeholder="Entrez votre mot de passe" required>
            </div>
            <button class="btn btn-brand-02 btn-block">Se connecter</button>
        </div>
    </form><!-- sign-wrapper -->
</div>
@endsection


@section("deps")
<script src="{{ asset('lib/parsleyjs/parsley.min.js') }}"></script>
<script src="{{ asset('lib/parsleyjs/i18n/fr.js') }}"></script>
@endsection