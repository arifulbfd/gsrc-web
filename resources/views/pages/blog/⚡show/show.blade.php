<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <!-- Blog post header -->
        <div class="py-8">
            <h1 class="text-3xl font-bold mb-2">{{ $blog->title }}</h1>
            <p class="text-gray-500 text-sm">Published on <time datetime="2022-04-05">{{ $blog->created_at }}</time></p>
        </div>

        <!-- Featured image -->
        @if ($blog->thumbnail)
            <img src="{{ Storage::disk('public')->url($blog->thumbnail) }}" alt="Featured image" class="w-full h-auto mb-8">
        @endif
        <!-- Blog post content -->
        <div class="prose dark:prose-invert prose-sm sm:prose lg:prose-lg xl:prose-xl mx-auto">
            {!! $blog->content !!}
        </div>

        <div>
            @if ($blog->tags)
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach ($blog->tags as $tag)
                        <flux:badge variant="subtle" color="zinc">#{{ $tag }}</flux:badge>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>