<?php

use App\Models\Meta;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component
{
    #[Computed]
    public function about(){
        return Meta::where('key', '=', 'about')->firstOrFail();
    }
};