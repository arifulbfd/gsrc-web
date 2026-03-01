<?php

use App\Models\Meta;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

new class extends Component {
    public function teams()
    {
        Log::info(Meta::where('key', '=', 'team')->get());
        return Meta::where('key', '=', 'team')->get();
    }
};
?>

<section id="team" class="py-20 bg-gray-50 dark:bg-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Our Expert Team
            </h2>
            <p class="text-xl text-gray-600 dark:text-white max-w-3xl mx-auto">
                Meet the dedicated researchers, educators, and innovators driving advancement in geospatial sciences.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- Team Member Card --}}

            @foreach ($this->teams() as $team)
                <div wire:key={{ $team->id }}
                    class="bg-white dark:bg-zinc-800 rounded-xl dark:shadow-amber-100 shadow-sm hover:shadow-lg transition-shadow overflow-hidden">
                    <div class="relative">
                        @isset($team->options['image'])
                            <img src={{ Storage::disk('public')->url($team->options['image']) }} alt="member.name member.role"
                                class="w-full h-64 object-cover" width="400" height="256" />
                        @endisset
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">
                            {{ $team->options['name'] ?? '' }}
                        </h3>
                        <p class="text-blue-600 dark:text-amber-300 font-medium mb-2">
                            {{ $team->options['role'] ?? '' }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-white mb-3">
                            {{ $team->options['specialization'] ?? '' }}
                        </p>
                        <p class="text-sm text-gray-700 dark:text-white mb-4 leading-relaxed">
                            {{ $team->options['bio'] ?? '' }}
                        </p>

                        <div class="flex space-x-3">
                            <a href="#"
                                class="text-gray-400 dark:text-white hover:text-blue-600 transition-colors"
                                aria-label="member.name LinkedIn profile">
                                <x-icon.linkedin class="h-5 w-5" />
                            </a>
                            <a href="#"
                                class="text-gray-400 dark:text-white hover:text-blue-600 transition-colors"
                                aria-label="member.name LinkedIn profile">
                                <x-icon.email class="h-5 w-5" />
                            </a>
                            <a href="#"
                                class="text-gray-400 dark:text-white hover:text-blue-600 transition-colors"
                                aria-label="member.name LinkedIn profile">
                                <x-icon.facebook class="h-5 w-5" />
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
