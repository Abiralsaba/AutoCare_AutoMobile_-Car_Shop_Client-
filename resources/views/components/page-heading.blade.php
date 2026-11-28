@props(['title', 'description' => null, 'parents' => []])
<header class="page-heading">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            @foreach($parents as $label => $link)<span aria-hidden="true">/</span><a href="{{ $link }}">{{ $label }}</a>@endforeach
            <span aria-hidden="true">/</span><span aria-current="page">{{ $title }}</span>
        </nav>
        <h1>{{ $title }}</h1>
        @if($description)<p>{{ $description }}</p>@endif
    </div>
</header>
