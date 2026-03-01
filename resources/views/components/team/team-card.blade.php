@props(['team'])

@php
    $imageUrl = data_get($team->options, 'image');
@endphp

<!-- Component: Basic blog card -->
<div class="overflow-hidden rounded shadow-sm hover:shadow-lg shadow-slate-400">
    <!-- Image -->
    <figure style="height:200px">
        @if ($imageUrl)
            <img height="200px" src={{ Storage::disk('public')->url($imageUrl) }} alt="card image" class="aspect-video w-full" />
        @else
            {{-- <img src="https://littlejohnremodeling.com/wp-content/uploads/2023/01/human-human-avatar-male-icon-with-png-and-vector-format-for-free-19807.png" alt="card image" class="aspect-video w-full" /> --}}
            <span class="flex justify-center items-center bg-slate-300">
                <svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 24 24">
                    <title>Person</title>
                    <g fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="7" r="5" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 14h.352a3 3 0 0 1 2.976 2.628l.391 3.124A2 2 0 0 1 18.734 22H5.266a2 2 0 0 1-1.985-2.248l.39-3.124A3 3 0 0 1 6.649 14H7" />
                    </g>
                </svg>
            </span>
        @endif
    </figure>
    <!-- Body-->
    <div class="p-6">
        <header class="mb-4 porse dark:prose-invert prose-sm sm:prose lg:prose-md xl:prose-lg mx-auto">
            {!! str($team->value)->markdown()->sanitizeHtml() !!}
        </header>

        <div class="grid grid-cols-8 gap-1">
            @foreach ($team->options as $key => $value)
                @if (str_starts_with($key, 'icon'))
                    <a href="{{ $value }} target="_blank" rel="noopener noreferrer">
                        <x-dynamic-component :component="$key" />
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</div>
