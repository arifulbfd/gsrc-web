<?php

use App\Models\Blog;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    #[Computed]
    public function blogs()
    {
        return Blog::with('user')->orderBy('created_at', 'desc')->take(4)->get();
    }
};
?>

<section id="blogs" class="py-20 bg-white dark:bg-zinc-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Latest Insights
            </h2>
            <p class="text-xl text-gray-600 dark:text-white max-w-3xl mx-auto">
                Stay updated with the latest research, trends, and developments in geospatial technology and spatial
                sciences.
            </p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Blog Item --}}
            @foreach ($this->blogs as $blog)
                <article wire:key='{{ $blog->slug }}'
                    class="bg-white dark:bg-zinc-800  dark:text-white rounded-xl shadow-sm hover:shadow-lg transition-shadow overflow-hidden border border-gray-100">
                    <div class="relative">
                        <img src={{ Storage::url($blog->thumbnail) }} alt={`{{ $blog->title }} blog post illustration`}
                            class="w-full h-48 object-cover" width="600" height="192" />
                        <div class="absolute top-4 left-4">
                            <span class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm font-medium shadow-sm">
                                {{ $blog->tags[0] }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 leading-tight">
                            {{ $blog->title }}
                        </h3>
                        <p class="text-gray-600 dark:text-white text-justify mb-4 leading-relaxed">
                            {!! Str::words(strip_tags($blog->content), 10, '...') !!}
                        </p>

                        <div class="flex items-center justify-between text-sm text-gray-500 dark:text-white mb-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center">
                                    <flux:icon.user class="h-4 w-4 mr-1" />
                                    <span>{{ $blog->user->name }}</span>
                                </div>
                                <div class="flex items-center">
                                    <flux:icon.calendar class="h-4 w-4 mr-1" />
                                    <span>{{ $blog->created_at }}</span>
                                </div>
                            </div>
                        </div>

                        <a href="/blogs/{{ $blog->slug }}" wire:navigate
                            class="text-blue-600 font-medium hover:text-blue-700 dark:text-white transition-colors flex items-center space-x-2">
                            <span>Read More</span>
                            <flux:icon.arrow-right class="h-4 w-4" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="/blogs" wire:navigate
                class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                View All Posts
        </a>
        </div>
    </div>
</section>
