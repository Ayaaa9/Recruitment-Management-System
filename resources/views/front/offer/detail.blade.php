@extends('front.app')
@section('content')
<div class="detail-offer container mb-5 mt-5"> 
    <div>
      <h2>{{ $offer->caption }}</h2>
    </div>    
    <div class="main_detail">
      <div class="card_desc">
        <h3>Description du poste</h3>
        <div>
          {{ $offer->content }}
        </div>
      </div>
      <div class="card_client">
        <h3>À propos de client</h3>
        <div>
          {{ $offer->brand->about_us }}
        </div>
      </div>
      <div class="card_profil">
        <h3>Profil recherché</h3>
        <div>
          {{ $offer->profil_search }}
        </div>
      </div>
    </div>
    <div class="sidebar_detail">
      <div>
        <span></span>
        <span></span>
      </div>
      <div>
        <span>Type de contrat</span>
        <span>{{ $offer->type_contract }}</span>
      </div>
      <div>
        <span></span>
        <span></span>
      </div>
      <div>
        <a class="btn btn-sm pd-x-15 btn-brand-02 btn-uppercase" href="{{ route('postuleCandidate', $offer->id) }}">Postuler</a>
      </div>
    </div>
</div>   
@endsection

    