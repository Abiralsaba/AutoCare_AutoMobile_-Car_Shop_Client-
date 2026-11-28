@extends('layouts.store')
@section('content')
<x-page-heading :title="$title" :description="$description" :parents="$parents"/>
<div class="container inner-section">
    @if($projects->isEmpty())
        <x-empty-state title="Workshop projects will appear here" icon="car" description="Talk to the workshop about the work you have in mind."><a class="btn btn-primary" href="{{ route('quote') }}">Request a Quote</a></x-empty-state>
    @else
        <div class="project-grid">
            @foreach($projects as $project)
                @php $gallery = $images->get($project->id, collect()); @endphp
                @php $before = $gallery->firstWhere('stage', 'before'); @endphp
                @php $after = $gallery->firstWhere('stage', 'after'); @endphp
                <article class="panel">
                    <h2>{{ $project->name }}</h2><p>{{ $project->description }}</p>
                    @if($before && $after)<div data-comparison data-before="{{ Storage::url($before->path) }}" data-after="{{ Storage::url($after->path) }}"><img src="{{ Storage::url($after->path) }}" alt="{{ $after->alt ?? 'Vehicle after service' }}" loading="lazy"></div>@endif
                    @foreach($gallery->where('stage', 'gallery') as $image)<figure><img src="{{ Storage::url($image->path) }}" alt="{{ $image->alt ?? $project->name }}" loading="lazy"></figure>@endforeach
                </article>
            @endforeach
        </div>
        <div class="pagination">{{ $projects->links() }}</div>
    @endif
</div>
@endsection
