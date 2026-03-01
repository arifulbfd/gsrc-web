<?php

use App\Models\Meta;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component
{
    #[Computed]
    public function teams()
    {
        Log::info(Meta::where('key', '=', 'team')->get());
        return Meta::where('key', '=', 'team')->get();
    }
};
