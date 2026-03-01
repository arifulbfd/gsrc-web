<?php

use App\Models\Course;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {

    #[Computed]
    public function courses()
    {
        return Course::where('is_active', true)->where('status', 'published')->orderBy('enrolment_end')->take(4)->get();
    }
};
?>

<section id="courses" class="py-20 dark:bg-zinc-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold mb-4">
                Our Courses
            </h2>
            <p class="text-xl max-w-3xl mx-auto">
                Comprehensive geospatial education programs designed to advance your skills and career in the spatial
                sciences.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- Course Item --}}
            @foreach($this->courses as $course)
            <article wire:key='{{ $course->slug }}' class="bg-white dark:bg-zinc-800 rounded-xl shadow-sm hover:shadow-lg dark:shadow-blue-50 shadow-zinc-300 transition-shadow overflow-hidden">
                <div class="relative">
                    <img src={{ Storage::url($course->thumbnail) }} alt=`{$course.title} course illustration` class="w-full h-48 object-cover"
                        width="400" height="192" />
                    <div class="absolute top-4 left-4">
                        <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                       {{ $course->level }}
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                       {{ $course->title }}
                    </h3>
                    <p class="text-gray-600 dark:text-white text-justify mb-4 text-sm leading-relaxed">
                        {!! Str::words(strip_tags($course->description), 20, '...') !!}
                    </p>

                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-500 dark:text-white">
                            <flux:icon.clock class="h-4 w-4 mr-2" />
                            <span>{{ $course->duration}}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500 dark:text-white">
                            <flux:icon.user class="h-4 w-4 mr-2" />
                            <span>{{ $course->seats_count }} students</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-500 dark:text-white">
                            <flux:icon.star class="h-4 w-4 mr-2 fill-yellow-400 text-yellow-400" />
                            <span>4.3 rating</span>
                        </div>
                    </div>

                    <a
                    href="/course/{{ $course->slug }}"
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center justify-center space-x-2">
                        <span>Details</span>
                        <ArrowRight class="h-4 w-4" />
                </a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="/courses" wire:navigate
                class="bg-blue-600 text-white border border-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-colors">
                View All Courses
            </a>
        </div>
    </div>
</section>
