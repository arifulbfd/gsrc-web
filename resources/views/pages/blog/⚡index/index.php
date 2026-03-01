<?php

use App\Models\Blog;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component
{
    #[Computed]
    public function blogs()
    {
        return Blog::all();
    }
};
