@if($files->isEmpty())
    <p>No attachments for this quotation.</p>
@else
    <ul class="space-y-3">
        @foreach($files as $file)
            <li><a class="font-semibold text-primary-600 underline" href="{{ route('attachment', $file->id) }}">Download photo {{ $loop->iteration }}</a> <span class="text-sm">{{ number_format($file->size / 1024) }} KB</span></li>
        @endforeach
    </ul>
@endif
