<?php

use App\Models\Course;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component
{
    #[Computed()]
    public function courses()
    {
        return Course::all()->sortByDesc('created_at');
    }
};
?>

<div class="p-6">
    <flux:heading size="xl" level="1">Courses</flux:heading>
    <flux:subheading>Latest Courses.</flux:subheading>
    <flux:separator class="my-6" />

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
         @foreach ($this->courses as $course)
        <x-course.course-card :$course />
        @endforeach
    </div>
</div>
