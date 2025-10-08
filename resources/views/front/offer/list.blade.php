@extends('front.app')
@section('content')

<div class="page_offers container mb-5 mt-5">
	<div class="mb-5">
		<h2>Toutes les offres</h2>
	</div>
@foreach($offers as $offer)
	<div class="job d-flex">
		<div class="job_block w-75">
			<div class="job-info">
				<a class="job-title" href="/offres/{{ $offer->id }}">{{ $offer->caption }}</a>
			</div>	
			<div class="category-offer">
				{{ $offer->category->name }}
			</div>
			<div class="snapshot">
				<div class="snapshot-item">
						<i class="fa fa-building-o"></i>{{ $offer->brand->name }}
				</div>
				<div>		 
					<i class="fa fa-map-marker"></i>
					{{ $offer->cities }}
				</div>	
				<div class="snapshot-item">
				<i class="fa fa-suitcase"></i>
					{{ $offer->type_contract }}
				</div>
			</div>
			<div>
				<a href="/offres/{{ $offer->id }}">
					<p class="description">
						{{ $offer->content }}
					</p>
				</a>
			</div>
		</div>	
		<div class="job-company-picture w-25 text-center">
				<span class="img"><img src="{{ $offer->brand->logo }}" height="130" /></span>
		</div>
	</div>
@endforeach
</div>
@endsection

