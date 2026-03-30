<?php

use App\Models\Course;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component {
    public Course $course;
    public $isEnrolled;

    public function mount($slug)
    {
        $this->course = Course::where('slug', $slug)->firstOrFail();

        $sessionKey = 'viewed_course_' . $this->course->id;

        if (auth()->check()) {
            $this->isEnrolled = auth()->user()->courses()->withoutTrashed()->where('course_id', $this->course->id)->exists();
        }

        if (!session()->has($sessionKey)) {
            $this->course->increment('view_count');
            session()->put($sessionKey, now());
        }
    }

    public function enroll()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // check if already enrolled to prevent duplicates
        if (!$user->enrollments()->where('course_id', $this->course->id)->exists() && $this->course) {
            $user->courses()->attach($this->course->id);

            // Optional: Increment an 'enrollments_count' on the course for fast display
            $this->course->increment('seats_count');
            $this->isEnrolled = true;

            session()->flash('message', 'Successfully enrolled!');
        }

        return redirect()->route('dashboard', ['slug' => $this->course->slug]);
    }
};
?>

<div class="mx-auto p-4 sm:p-4 lg:p-8">
    <div class="mx-auto">
        <div class="flex flex-row flex-wrap items-start justify-center">
            <!-- Featured image -->
            <div class="w-full lg:max-w-xl lg:sticky lg:top-20 mb-10">
                @if ($course->thumbnail)
                    <img src="{{ Storage::disk('public')->url($course->thumbnail) }}" alt="Featured image"
                        class="w-full h-auto mb-8">
                @endif

                <div>
                    <div class="mb-4">
                        <h1 class="text-3xl font-bold mb-2">{{ $course->title }}</h1>
                        <p class="text-gray-500 text-sm">Published on <time
                                datetime="2022-04-05">{{ $course->created_at->diffForHumans() }}</time>
                        </p>
                    </div>
                    @if ($isEnrolled)
                        <flux:button href="{{ route('dashboard', ['id' => $course->id]) }}" icon:trailing="arrow-up-right" class="w-full">
                            Course Catalog
                        </flux:button>
                    @else
                        <flux:button wire:bind:disabled="isEnrolled" wire:click="enroll" wire:loading.attr="disabled"
                            class="w-full text-xl cursor-pointer" variant="primary" color="blue">
                            <span wire:loading.remove> Enroll </span>
                            <span wire:loading>Processing...</span>
                        </flux:button>
                    @endif
                </div>
            </div>

            <!-- Contents -->
            <div class="w-full lg:max-w-1/2">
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
