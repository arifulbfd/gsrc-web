<?php

use App\Models\Course;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component {
    public Course $course;

    public function mount($slug)
    {
        $this->course = Course::where('slug', $slug)->firstOrFail();
    }
};
?>

<div class="mx-auto p-4 sm:p-4 lg:p-8">
    <div class="mx-auto">
        <div class="flex flex-row flex-wrap w-full justify-center gap-4">
            <!-- Featured image -->
            <div class="w-full lg:max-w-xl float-start">
                @if ($course->thumbnail)
                    <img src="{{ Storage::disk('public')->url($course->thumbnail) }}" alt="Featured image"
                        class="w-full h-auto mb-8">
                @endif

                <div>
                    <!-- Blog post header -->
                    <div class="mb-4">
                        <h1 class="text-3xl font-bold mb-2">{{ $course->title }}</h1>
                        <p class="text-gray-500 text-sm">Published on <time
                                datetime="2022-04-05">{{ $course->created_at->diffForHumans() }}</time>
                        </p>
                    </div>
                    <flux:button class="w-full text-xl cursor-pointer" variant="primary" color="blue">Enroll Now
                    </flux:button>
                </div>
            </div>

            <div class="w-full lg:max-w-1/2">
                <!-- Blog post content -->
                <div class="fi-prose prose dark:prose-invert prose-sm sm:prose lg:prose-md xl:prose-lg mx-auto">
                    {{ \Filament\Forms\Components\RichEditor\RichContentRenderer::make($course->description) }}
                </div>
            </div>
        </div>


        <div>
            @if ($course->tags)
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach ($course->tags as $tag)
                        <flux:badge variant="subtle" color="zinc">#{{ $tag }}</flux:badge>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
