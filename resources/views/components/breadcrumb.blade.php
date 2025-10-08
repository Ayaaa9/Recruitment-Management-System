<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-style1 mg-b-10">
    <li class="breadcrumb-item"><a href="{{ url('') }}">Digi Recrute</a></li>
    @foreach($levels as $level)
    <li class="breadcrumb-item active" aria-current="page">{{ $level }}</li>
    @endforeach
    </ol>
</nav>