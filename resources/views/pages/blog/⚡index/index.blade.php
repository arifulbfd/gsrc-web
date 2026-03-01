<div class="p-6">
    <div>
        <flux:heading size="xl" level="1">Blog</flux:heading>
        <flux:subheading>Latest news and articles.</flux:subheading>
        <flux:separator class="my-6" />

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($this->blogs as $blog)
                <x-blog.blog-card :$blog />
            @endforeach
        </div>
    </div>
</div>