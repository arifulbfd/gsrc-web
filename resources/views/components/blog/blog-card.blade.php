@props(['blog'])


<div wire:key='{{ $blog->slug }}' class="group flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white transition-all hover:shadow-lg dark:border-zinc-700 dark:bg-zinc-900">
    <a href="{{ route('blog.show', $blog->slug) }}" wire:navigate class="block aspect-video w-full overflow-hidden bg-zinc-100 dark:bg-zinc-800">
        @if($blog->thumbnail)
            <img src="{{ Storage::disk('public')->url($blog->thumbnail) }}" alt="{{ $blog->title }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-zinc-400">
                <flux:icon.photo class="size-10" />
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-2 mb-3">
            <flux:badge variant="neutral" size="sm" inset="top bottom">Article</flux:badge>
            <flux:text variant="subtle" size="sm">{{ $blog->created_at->format('M d, Y') }}</flux:text>
        </div>

        <a href="{{ route('blog.show', $blog->slug) }}" wire:navigate class="block group-hover:text-primary-600">
            <flux:heading size="lg" class="line-clamp-2">
                {{ $blog->title }}
            </flux:heading>
        </a>

        <flux:text variant="subtle" class="mt-3 line-clamp-3 flex-1">
            {{ str($blog->content)->limit(120) }}
        </flux:text>

        <div class="mt-6 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="size-7 rounded-full bg-zinc-200 dark:bg-zinc-700"></div>
                <flux:text size="sm" weight="medium">{{ $blog->author->name ?? 'Admin' }}</flux:text>
            </div>
            
            <flux:button href="{{ route('blog.show', $blog->slug) }}" variant="ghost" size="sm" icon-trailing="chevron-right" wire:navigate>
                Read
            </flux:button>
        </div>
    </div>
</div>