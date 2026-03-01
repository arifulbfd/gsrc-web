<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

    <head>
        @include('partials.head')
        @fluxAppearance
        {{-- @filamentStyles() --}}
    </head>

    <body class="flex! flex-col min-h-screen bg-white dark:bg-zinc-800">
        <flux:header sticky container class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden mr-2" icon="bars-2" inset="left" />

            <x-app-logo href="{{ route('home') }}" wire:navigate />

            <flux:navbar class="-mb-px max-lg:hidden">
                <flux:navbar.item icon="layout-grid" :href="route('dashboard')"
                    :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:navbar.item>

                <flux:navbar.item icon="newspaper" :href="route('blogs')" :current="request()->routeIs('blogs')"
                    wire:navigate>
                    {{ __('Blogs') }}
                </flux:navbar.item>

                <flux:navbar.item icon="book-open" :href="route('courses')" :current="request()->routeIs('courses')"
                    wire:navigate>
                    {{ __('Courses') }}
                </flux:navbar.item>

                <flux:navbar.item icon="user-plus" :href="route('team')" :current="request()->routeIs('team')"
                    wire:navigate>
                    {{ __('Teams') }}
                </flux:navbar.item>

                <flux:navbar.item icon="information-circle" :href="route('about')"
                    :current="request()->routeIs('about')" wire:navigate>
                    {{ __('About') }}
                </flux:navbar.item>

                <flux:navbar.item icon="map-pin" :href="route('contact')" :current="request()->routeIs('contact')"
                    wire:navigate>
                    {{ __('Contact') }}
                </flux:navbar.item>
            </flux:navbar>

            <flux:spacer />

            <flux:navbar class="me-1.5 space-x-0.5 rtl:space-x-reverse py-0!">
                <flux:tooltip :content="__('Search')" position="bottom">
                    <flux:navbar.item class="h-10! [&>div>svg]:size-5" icon="magnifying-glass" href="#"
                        :label="__('Search')" />
                </flux:tooltip>
                <flux:tooltip :content="__('Repository')" position="bottom">
                    <flux:navbar.item class="h-10 max-lg:hidden [&>div>svg]:size-5" icon="folder-git-2"
                        href="https://github.com/laravel/livewire-starter-kit" target="_blank"
                        :label="__('Repository')" />
                </flux:tooltip>
                <flux:tooltip :content="__('Documentation')" position="bottom">
                    <flux:navbar.item class="h-10 max-lg:hidden [&>div>svg]:size-5" icon="book-open-text"
                        href="https://laravel.com/docs/starter-kits#livewire" target="_blank" label="Documentation" />
                </flux:tooltip>
                @guest
                    <flux:tooltip :content="__('Login')" position="bottom">
                        <flux:navbar.item class="h-10! [&>div>svg]:size-5" icon="user" href="/login" label="Login"
                            wire:navigate />
                    </flux:tooltip>
                @endguest
            </flux:navbar>

            @auth
                <x-desktop-user-menu />
            @endauth
        </flux:header>

        <!-- Mobile Menu -->
        <flux:sidebar collapsible="mobile" sticky
            class="lg:hidden border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse
                    class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')">
                    <flux:sidebar.item icon="layout-grid" :href="route('dashboard')"
                        :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    <flux:navbar.item icon="newspaper" :href="route('blogs')" :current="request()->routeIs('blogs')"
                        wire:navigate>
                        {{ __('Blogs') }}
                    </flux:navbar.item>

                    <flux:navbar.item icon="book-open" :href="route('courses')"
                        :current="request()->routeIs('courses')" wire:navigate>
                        {{ __('Courses') }}
                    </flux:navbar.item>

                    <flux:navbar.item icon="user-plus" :href="route('team')" :current="request()->routeIs('team')"
                        wire:navigate>
                        {{ __('Teams') }}
                    </flux:navbar.item>

                    <flux:navbar.item icon="information-circle" :href="route('about')"
                        :current="request()->routeIs('about')" wire:navigate>
                        {{ __('About') }}
                    </flux:navbar.item>

                    <flux:navbar.item icon="map-pin" :href="route('contact')" :current="request()->routeIs('contact')"
                        wire:navigate>
                        {{ __('Contact') }}
                    </flux:navbar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit"
                    target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire"
                    target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>
        </flux:sidebar>

        {{ $slot }}

        <x-footer />
        @fluxScripts
        {{-- @filamentScripts() --}}
    </body>

</html>
