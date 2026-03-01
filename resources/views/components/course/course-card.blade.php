@props(['course'])

<div wire:key='{{ $course->slug }}' class="overflow-hidden rounded shadow-md shadow-slate-400">
    <a href="{{ route('course.show', $course->slug) }}">
        <!-- Image -->
        <figure>
            <img src={{ Storage::url($course->thumbnail) }} alt="card image" class="w-full h-48 object-cover"
                width="400" height="192" />
        </figure>
        <!-- Body-->
        <div class="p-6">
            <header class="mb-4">
                <flux:heading class="text-xl font-medium">{{ $course->title }}</flux:heading>
                <flux:text class="text-sm "> {{ $course->created_at->format('M d, Y') }}</flux:text>
            </header>
            <flux:text>
                Experience the simple pleasures of a world with no cars, and only gentle walks through palm tree
                forests,
                and fallen coconuts. An island that’s home to extraordinary cliffs, swelling oceans, and mammoth manta
                rays.
            </flux:text>
        </div>
    </a>
</div>
