<div class="p-6">
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-2 lg:gap-4">
        @foreach ($this->teams as $team)
            <x-team.team-card :$team/>
        @endforeach
    </div>
</div>
