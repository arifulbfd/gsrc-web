<?php

use App\Models\Blog;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component {
    public Blog $blog;

    public function mount($slug)
    {
        $this->blog = Blog::with('user')->where('slug', $slug)->firstOrFail();
    }
};
