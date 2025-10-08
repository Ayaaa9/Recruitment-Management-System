@extends('front.app')
@section('content')
<div class="home">   
    <div class="banner_part position-relative">
        <div class="overlay"></div>
        <img src="{{ asset('assets/img/hero_section.jpeg') }}" class="hero_section">
        <div class="container hero_text">
            <div class="banner_text_iner">
                <h1>Bienvenue sur la plateforme Digi Recrut.
                </h1>
                <p style="">lorem ipsum lorem ipsum</p>
                <div class="banner_btn">
                    <div class="">
                        <button class="start_blck btn btn-brand-02 mtauto">Commencer</button>
                    </div>
                    
                </div>

            </div>
        </div>
    </div>
    <section class="about_part" id="recrutement">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-6 col-lg-6">
                    <div class="about_text">
                        <h2 class="recrutement-title">À propos Digi Recrute</h2>
                        <p>lorem ipsum lorem ipsum  lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum lorem ipsum </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-6">
                    <img src="{{ asset('assets/img/digi_recrut.png') }}" width="100%">
                </div>
            </div>
        </div>
    </section>

    <section class="review_part bg_1 section_padding">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section_tittle" style="margin-bottom : 0px;">
                        <h2 class="float-left">Les offres</h2> <p class="float-right"><a href="/offres">Toutes les offres</a></p>
                    </div>
                </div>
                <div class="col-md-12">
                   <div class="container-fixed stacked-cards stacked-cards-slide">
                        <ul class="row offers-slider">
                        @foreach($offers as $offer)
                        <li>
                          <div id="card_offer">
                            <div class="text-center">
                              <a href="{{ route('detailOffer', ['id' => $offer->id]) }}">
                                <img class="offer_im" src="{{ $offer->photo }}">
                              </a>  
                            </div>
                            <div class="mt-4">
                              <a href="{{ route('detailOffer', ['id' => $offer->id]) }}">
                                <h3>{{ $offer->caption }}</h3>
                              </a>
                              <p>{!! $offer->content !!} </p>
                            </div>
                          </div> 
                        </li>
                        @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
	<section class="section_process">
		<div class="container">
            <div class="section_tittle mb-5">
                <h2 style="font-family: 'AvenirBlack';font-size: 30px;">Procédure de recrutement</h2>
            </div>
            <div class="section_body">
    			<div class="item_process">
    				<h2>Vous créez votre espace candidat</h2>
    				<img src="{{ asset('assets/img/manager.png') }}">
    				<p>Vous postulez à une offre </p>
    			</div>

    			<div class="item_process">
    				<h2>Nous étudions votre candidature</h2>
    				<img src="{{ asset('assets/img/cv.png') }}">
    				<p>Nous prendrons contact avec vous</p>
    			</div>

    			<div class="item_process">
    				<h2>vous êtes contacté par nos soins</h2>
    				<img src="{{ asset('assets/img/operator.png') }}">
    				<p>Nous échangeons avec vous vos compétences</p>
    			</div>

    			<div class="item_process">
    				<h2>Nous vous rencontrons en entretien </h2>
    				<img src="{{ asset('assets/img/interview.png') }}">
    				<p>Vous nous faites part de vos motivations en présence d'un chargé RH</p>
    			</div>

    			<div class="item_process">
    				<h2>Bienvenu chez nous </h2>
    				<img src="{{ asset('assets/img/handshake.png') }}">
    				<p>Nous rédigeons une proposition et préparons  ensemble notre futur collaboration</p>
    			</div>
            </div>
		</div>
	</section>
	<section class="about_part bg_2">
        <div class="container">
			<div class="row">
                <div class="col-xl-12">
                    <div class="section_tittle mb-5">
                        <h2 style="font-family: 'AvenirBlack';font-size: 30px;">Les entreprises référencées</h2>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-sm-12 col-lg-12 ">
                    <div class="customer_logos">
                      <div class=""><img src="{{ asset('assets/img/partenaire/add232.jpg') }}" width="100%"></div>
                      <div class=""><img src="{{ asset('assets/img/partenaire/carr2525865.jpg') }}" width="100%"></div>
                      <div class=""><img src="{{ asset('assets/img/partenaire/ccta20222.jpg') }}" width="100%"></div>
					  <div class=""><img src="{{ asset('assets/img/partenaire/cnssss585859463.jpg') }}" width="100%"></div>
                      <div class=""><img src="{{ asset('assets/img/partenaire/culture20245.jpg') }}" width="100%"></div>
                      <div class=""><img src="{{ asset('assets/img/partenaire/enable20202.jpg') }}" width="100%"></div>
                      <div class=""><img src="{{ asset('assets/img/partenaire/fine20254.jpg') }}" width="100%"></div>
                      <div class=""><img src="{{ asset('assets/img/partenaire/kpmm5454.jpg') }}" width="100%"></div>
					</div>
                </div>
            </div>
        </div>
    </section>
	
</div>   
@endsection

@section('deps')
<script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script type="text/javascript">

    $(document).ready(function() {
        $('.start_blck').click(function() {
            setTimeout(function() {
                location.href = '/#recrutement';    // replace your URL
            }, 500);

        });
        
        $('.offers-slider').slick({
          dots: true,
          infinite: true,
          speed: 500,
          autoplay:true,
          slidesToShow: 4,
          slidesToScroll: 1,
          responsive: [
            {
              breakpoint: 1024,
              settings: {
                slidesToShow: 3,
                slidesToScroll: 3,
                infinite: true,
                dots: true
              }
            },
            {
              breakpoint: 600,
              settings: {
                slidesToShow: 2,
                slidesToScroll: 2
              }
            },
            {
              breakpoint: 480,
              settings: {
                slidesToShow: 1,
                slidesToScroll: 1
              }
            }
          ]
        });
        $('.customer_logos').slick({
          dots: true,
          infinite: true,
          speed: 500,
          autoplay:true,
          slidesToShow: 4,
          slidesToScroll: 1,
          responsive: [
            {
              breakpoint: 1024,
              settings: {
                slidesToShow: 3,
                slidesToScroll: 3,
                infinite: true,
                dots: true
              }
            },
            {
              breakpoint: 600,
              settings: {
                slidesToShow: 2,
                slidesToScroll: 2
              }
            },
            {
              breakpoint: 480,
              settings: {
                slidesToShow: 1,
                slidesToScroll: 1
              }
            }
          ]
        });
        
    });

   

</script>
    
@endsection