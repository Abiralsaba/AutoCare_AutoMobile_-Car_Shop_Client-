@props(['title', 'icon' => 'package', 'description'])
<div {{ $attributes->class('empty-state') }}>
    <x-store-icon :name="$icon" :size="33"/>
    <h2>{{ $title }}</h2>
    <p>{{ $description }}</p>
    @if($slot->isNotEmpty())<div class="button-row">{{ $slot }}</div>@endif
</div>
